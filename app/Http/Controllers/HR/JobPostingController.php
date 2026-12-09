<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Http\Requests\HR\StoreJobPostingRequest;
use App\Http\Requests\HR\UpdateJobPostingRequest;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobPostingController extends Controller
{
    public function index(Request $request): View
    {
        $company = $request->user()->company;
        abort_unless($company !== null, 403);

        $items = $company->jobPostings()
            ->withCount('applications')
            ->latest()
            ->paginate(10);

        return view('hr.lowongan.index', compact('items'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->company !== null, 403);

        return view('hr.lowongan.form', ['item' => null]);
    }

    public function store(StoreJobPostingRequest $request): RedirectResponse
    {
        $company = $request->user()->company;
        abort_unless($company !== null, 403);

        $validated = $request->validated();
        $validated['status'] = 'draft';
        $company->jobPostings()->create($validated);

        return redirect()
            ->route('hr.lowongan.index')
            ->with('success', 'Lowongan berhasil disimpan sebagai draft.');
    }

    public function edit(Request $request, JobPosting $lowongan): View
    {
        $this->authorize('update', $lowongan);

        return view('hr.lowongan.form', ['item' => $lowongan]);
    }

    public function update(UpdateJobPostingRequest $request, JobPosting $lowongan): RedirectResponse
    {
        $this->authorize('update', $lowongan);
        $lowongan->update($request->validated());

        return redirect()
            ->route('hr.lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function submit(Request $request, JobPosting $lowongan): RedirectResponse
    {
        $this->authorize('submit', $lowongan);
        $lowongan->update(['status' => 'pending_review']);

        return redirect()
            ->route('hr.lowongan.index')
            ->with('success', 'Lowongan berhasil diajukan untuk moderasi.');
    }

    public function destroy(Request $request, JobPosting $lowongan): RedirectResponse
    {
        $this->authorize('delete', $lowongan);
        $lowongan->delete();

        return redirect()
            ->route('hr.lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }

    public function close(Request $request, JobPosting $lowongan): RedirectResponse
    {
        $this->authorize('close', $lowongan);
        $lowongan->update(['status' => 'closed']);

        return redirect()
            ->route('hr.lowongan.index')
            ->with('success', 'Lowongan berhasil ditutup.');
    }
}
