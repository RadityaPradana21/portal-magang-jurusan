<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Http\Requests\HR\UpdateApplicationStatusRequest;
use App\Models\Application;
use App\Models\JobPosting;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ApplicantController extends Controller
{
    public function index(Request $request, JobPosting $lowongan): View
    {
        $this->authorize('view', $lowongan);

        $items = $lowongan->applications()
            ->with(['user.studentProfile', 'cv'])
            ->latest()
            ->paginate(10);

        return view('hr.applicant.index', compact('lowongan', 'items'));
    }

    public function show(Request $request, Application $lamaran): View
    {
        $this->authorize('view', $lamaran);
        $lamaran->load(['user.studentProfile', 'job', 'cv']);

        $showIdentity = in_array($lamaran->status, ['shortlisted', 'interview', 'accepted', 'rejected'], true);

        return view('hr.applicant.show', compact('lamaran', 'showIdentity'));
    }

    public function updateStatus(UpdateApplicationStatusRequest $request, Application $lamaran): RedirectResponse
    {
        $this->authorize('updateStatus', $lamaran);

        $next = $request->validated('status');
        if (! $this->isAllowedTransition($lamaran->status, $next)) {
            throw ValidationException::withMessages([
                'status' => 'Perpindahan status Lamaran tidak sesuai urutan yang sah.',
            ]);
        }

        $lamaran->update([
            'status' => $next,
            'status_changed_by' => $request->user()->id,
            'status_changed_at' => now(),
        ]);

        return redirect()
            ->route('hr.lamaran.show', $lamaran)
            ->with('success', 'Status Lamaran berhasil diperbarui.');
    }

    public function downloadCv(Request $request, Application $lamaran): BinaryFileResponse
    {
        $this->authorize('downloadCv', $lamaran);
        $lamaran->load(['cv', 'user']);

        abort_unless(
            $lamaran->cv !== null
                && $lamaran->cv->scan_status === 'clean'
                && $lamaran->status !== 'withdrawn',
            404,
        );

        $path = storage_path('app/private/cvs/'.$lamaran->cv->stored_name);
        abort_unless(
            preg_match('/\A[A-Za-z0-9_-]{40}\z/', $lamaran->cv->stored_name) === 1
                && is_file($path),
            404,
        );

        AuditLogger::log(
            'cv.download',
            $request,
            $request->user()->id,
            'cv',
            $lamaran->cv->id,
            ['cv_id' => $lamaran->cv->id],
            true,
        );

        $name = $this->downloadName($lamaran->user->name);

        return response()->download($path, $name, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function isAllowedTransition(string $from, string $to): bool
    {
        $allowed = [
            'submitted' => ['reviewed'],
            'reviewed' => ['shortlisted', 'rejected'],
            'shortlisted' => ['interview', 'rejected'],
            'interview' => ['accepted', 'rejected'],
            'accepted' => [],
            'rejected' => [],
            'withdrawn' => [],
        ];

        return in_array($to, $allowed[$from] ?? [], true);
    }

    private function downloadName(string $applicantName): string
    {
        $name = preg_replace('/[^A-Za-z0-9 -]/', '', $applicantName);
        $name = trim(preg_replace('/\s+/', ' ', $name ?? ''));

        return 'CV-'.$name.'.pdf';
    }
}
