<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApproveJobRequest;
use App\Http\Requests\Admin\CloseJobRequest;
use App\Http\Requests\Admin\RejectJobRequest;
use App\Models\JobPosting;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobModerationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', JobPosting::class);

        $status = in_array((string) $request->query('status'), [
            'pending_review', 'published', 'rejected', 'closed',
        ], true) ? (string) $request->query('status') : null;

        $items = JobPosting::with('company.owner')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.jobs.index', compact('items', 'status'));
    }

    public function show(Request $request, JobPosting $job): View
    {
        $this->authorize('manage', $job);

        return view('admin.jobs.show', compact('job'));
    }

    public function approve(ApproveJobRequest $request, JobPosting $job): RedirectResponse
    {
        $this->authorize('manage', $job);

        if ($job->status !== 'pending_review') {
            return back()->with('error', 'Status Lowongan tidak dapat diubah.');
        }

        $job->forceFill([
            'status' => 'published',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'review_note' => null,
        ])->save();

        AuditLogger::log('job.approve', $request, userId: $request->user()->id,
            entityType: 'job_posting', entityId: $job->id, strict: true);

        return back()->with('status', 'Lowongan berhasil disetujui.');
    }

    public function reject(RejectJobRequest $request, JobPosting $job): RedirectResponse
    {
        $this->authorize('manage', $job);

        if ($job->status !== 'pending_review') {
            return back()->with('error', 'Status Lowongan tidak dapat diubah.');
        }

        $job->forceFill([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'review_note' => $request->validated('note'),
        ])->save();

        AuditLogger::log('job.reject', $request, userId: $request->user()->id,
            entityType: 'job_posting', entityId: $job->id, strict: true);

        return back()->with('status', 'Lowongan berhasil ditolak.');
    }

    public function close(CloseJobRequest $request, JobPosting $job): RedirectResponse
    {
        $this->authorize('manage', $job);

        if ($job->status === 'closed') {
            return back()->with('error', 'Lowongan sudah ditutup.');
        }

        $job->forceFill([
            'status' => 'closed',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ])->save();

        AuditLogger::log('job.close', $request, userId: $request->user()->id,
            entityType: 'job_posting', entityId: $job->id, strict: true);

        return back()->with('status', 'Lowongan berhasil ditutup.');
    }
}
