<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ApplicantController extends Controller
{
    use Concerns\SanitizesTextInput;

    public function index(Request $request): View
    {
        $company = $this->companyFor($request);
        $applicants = Application::with(['user', 'vacancy'])
            ->whereHas('vacancy', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->latest()
            ->paginate(10);

        return view('hr.applicants.index', compact('applicants'));
    }

    public function show(Request $request, int $application): View
    {
        $application = $this->ownedApplication($request, $application);
        $application->load(['user', 'vacancy.company']);

        return view('hr.applicants.show', compact('application'));
    }

    public function updateStatus(Request $request, int $application): RedirectResponse
    {
        $application = $this->ownedApplication($request, $application);
        $this->sanitizeTextInput($request, ['hr_notes']);

        $validated = $request->validate([
            'status' => ['required', 'in:submitted,reviewed,interview,accepted,rejected'],
            'hr_notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ], [
            'status.required' => 'Status lamaran wajib dipilih.',
            'status.in' => 'Status lamaran tidak valid.',
            'hr_notes.string' => 'Catatan HR harus berupa teks.',
            'hr_notes.max' => 'Catatan HR maksimal :max karakter.',
        ]);

        if (
            in_array($application->status, ['accepted', 'rejected'], true)
            && $validated['status'] !== $application->status
        ) {
            throw ValidationException::withMessages([
                'status' => 'Lamaran berstatus final dan tidak dapat diubah kembali.',
            ]);
        }

        $application->update($validated);

        return redirect()
            ->route('hr.applicants.show', $application)
            ->with('success', 'Status lamaran berhasil diperbarui.');
    }

    public function destroy(Request $request, int $application): RedirectResponse
    {
        $application = $this->ownedApplication($request, $application);
        $application->delete();

        return redirect()
            ->route('hr.applicants.index')
            ->with('success', 'Lamaran berhasil dihapus.');
    }

    public function cv(Request $request, int $application): Response
    {
        $application = $this->ownedApplication($request, $application);
        abort_unless(
            preg_match('#\Acvs/[A-Za-z0-9._-]+\.pdf\z#i', $application->cv_path) === 1
                && Storage::disk('public')->exists($application->cv_path),
            404,
        );

        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        return Storage::disk('public')->response(
            $application->cv_path,
            'cv.pdf',
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
            ],
            $disposition,
        );
    }

    private function companyFor(Request $request): Company
    {
        $company = $request->user()->company;
        abort_unless($company instanceof Company, 403);

        return $company;
    }

    private function ownedApplication(Request $request, int $id): Application
    {
        $company = $this->companyFor($request);
        $application = Application::with('vacancy')->findOrFail($id);
        abort_unless($application->vacancy->company_id === $company->id, 403);

        return $application;
    }
}
