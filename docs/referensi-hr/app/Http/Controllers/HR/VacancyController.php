<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Vacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VacancyController extends Controller
{
    use Concerns\SanitizesTextInput;

    public function index(Request $request): View
    {
        $company = $this->companyFor($request);
        $this->sanitizeTextInput($request, ['search']);

        $filters = $request->validate([
            'status' => ['nullable', 'in:all,open,closed'],
            'search' => ['nullable', 'string', 'max:150'],
        ], [
            'status.in' => 'Filter status tidak valid.',
            'search.max' => 'Pencarian maksimal :max karakter.',
        ]);

        $query = $company->vacancies()->withCount('applications');
        if (($filters['status'] ?? 'all') !== 'all') {
            $query->where('status', $filters['status']);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->input('search').'%');
        }

        $vacancies = $query->latest()->paginate(10)->withQueryString();

        return view('hr.vacancies.index', [
            'vacancies' => $vacancies,
            'statusFilter' => $filters['status'] ?? 'all',
            'search' => $request->input('search', ''),
        ]);
    }

    public function create(Request $request): View
    {
        $this->companyFor($request);

        $vacancy = new Vacancy();

        return view('hr.vacancies.form', compact('vacancy'));
    }

    public function store(Request $request): RedirectResponse
    {
        $company = $this->companyFor($request);
        $validated = $this->validateVacancy($request, true);
        $validated['status'] = $validated['status'] ?? 'open';

        $company->vacancies()->create($validated);

        return redirect()
            ->route('hr.vacancies.index')
            ->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function edit(Request $request, int $vacancy): View
    {
        $vacancy = $this->ownedVacancy($request, $vacancy);

        return view('hr.vacancies.form', compact('vacancy'));
    }

    public function update(Request $request, int $vacancy): RedirectResponse
    {
        $vacancy = $this->ownedVacancy($request, $vacancy);
        $vacancy->update($this->validateVacancy($request, false));

        return redirect()
            ->route('hr.vacancies.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Request $request, int $vacancy): RedirectResponse
    {
        $vacancy = $this->ownedVacancy($request, $vacancy);
        $vacancy->delete();

        return redirect()
            ->route('hr.vacancies.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }

    public function toggleStatus(Request $request, int $vacancy): RedirectResponse
    {
        $vacancy = $this->ownedVacancy($request, $vacancy);
        $vacancy->update([
            'status' => $vacancy->status === 'open' ? 'closed' : 'open',
        ]);

        return redirect()
            ->route('hr.vacancies.index')
            ->with('success', 'Status lowongan berhasil diperbarui.');
    }

    private function validateVacancy(Request $request, bool $creating): array
    {
        $this->sanitizeTextInput($request, [
            'title',
            'location',
            'description',
            'requirements',
        ]);

        $deadlineRules = $creating
            ? ['required', 'date', 'after_or_equal:today']
            : ['required', 'date'];

        return $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'type' => ['required', 'in:magang,kerja'],
            'location' => ['required', 'string', 'min:2', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'requirements' => ['required', 'string', 'min:10', 'max:5000'],
            'quota' => ['required', 'integer', 'min:1', 'max:1000'],
            'deadline' => $deadlineRules,
            'status' => ['sometimes', 'required', 'in:open,closed'],
        ], [
            'title.required' => 'Judul lowongan wajib diisi.',
            'title.min' => 'Judul lowongan minimal :min karakter.',
            'title.max' => 'Judul lowongan maksimal :max karakter.',
            'type.required' => 'Jenis lowongan wajib dipilih.',
            'type.in' => 'Jenis lowongan harus magang atau kerja.',
            'location.required' => 'Lokasi wajib diisi.',
            'location.min' => 'Lokasi minimal :min karakter.',
            'location.max' => 'Lokasi maksimal :max karakter.',
            'description.required' => 'Deskripsi lowongan wajib diisi.',
            'description.min' => 'Deskripsi lowongan minimal :min karakter.',
            'description.max' => 'Deskripsi lowongan maksimal :max karakter.',
            'requirements.required' => 'Persyaratan wajib diisi.',
            'requirements.min' => 'Persyaratan minimal :min karakter.',
            'requirements.max' => 'Persyaratan maksimal :max karakter.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa bilangan bulat.',
            'quota.min' => 'Kuota minimal :min orang.',
            'quota.max' => 'Kuota maksimal :max orang.',
            'deadline.required' => 'Batas pendaftaran wajib diisi.',
            'deadline.date' => 'Batas pendaftaran harus berupa tanggal yang valid.',
            'deadline.after_or_equal' => 'Batas pendaftaran tidak boleh sebelum hari ini.',
            'status.in' => 'Status lowongan tidak valid.',
        ]);
    }

    private function companyFor(Request $request): Company
    {
        $company = $request->user()->company;
        abort_unless($company instanceof Company, 403);

        return $company;
    }

    private function ownedVacancy(Request $request, int $id): Vacancy
    {
        $company = $this->companyFor($request);
        $vacancy = Vacancy::findOrFail($id);
        abort_unless($vacancy->company_id === $company->id, 403);

        return $vacancy;
    }
}
