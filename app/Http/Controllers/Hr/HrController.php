<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hr\ChangeApplicationStatusRequest;
use App\Http\Requests\Hr\CompanyProfileRequest;
use App\Http\Requests\Hr\JobPostingRequest;
use App\Models\Application;
use App\Models\Company;
use App\Models\JobPosting;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HrController extends Controller
{
    public function dashboard(Request $request): View
    {
        $company = Company::where('user_id', $request->user()->id)->first();
        $stats = [
            'Total Lowongan' => $company?->jobPostings()->count() ?? 0,
            'Menunggu moderasi' => $company?->jobPostings()->where('status', 'pending_review')->count() ?? 0,
            'Lowongan terbit' => $company?->jobPostings()->where('status', 'published')->count() ?? 0,
            'Total Pelamar' => $company
                ? Application::whereHas('job', fn ($query) => $query->where('company_id', $company->id))->whereNotNull('user_id')->count()
                : 0,
        ];
        $recentJobs = $company
            ? $company->jobPostings()->withCount('applications')->latest()->limit(5)->get()
            : collect();

        return view('hr.dashboard', compact('company', 'stats', 'recentJobs'));
    }

    public function companyProfile(Request $request): View
    {
        $company = Company::where('user_id', $request->user()->id)->first();
        if ($company) {
            $this->authorize('view', $company);
        } else {
            $this->authorize('create', Company::class);
        }

        return view('hr.perusahaan.edit', compact('company'));
    }

    public function storeCompany(CompanyProfileRequest $request): RedirectResponse
    {
        $this->authorize('create', Company::class);
        $company = Company::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
            'verification_status' => 'pending',
        ]);

        AuditLogger::log(
            'hr.company.created',
            $request,
            entityType: 'company',
            entityId: $company->id,
        );

        return redirect()->route('hr.perusahaan.edit')->with('success', 'Profil Perusahaan tersimpan dan menunggu verifikasi Admin.');
    }

    public function updateCompany(CompanyProfileRequest $request): RedirectResponse
    {
        $company = Company::where('user_id', $request->user()->id)->firstOrFail();
        $this->authorize('update', $company);

        DB::transaction(function () use ($request, $company): void {
            $company->fill($request->validated());
            if ($company->verification_status === 'rejected') {
                $company->verification_status = 'pending';
                $company->verified_by = null;
                $company->verified_at = null;
                $company->rejection_reason = null;
            }
            $company->save();

            AuditLogger::log(
                'hr.company.updated',
                $request,
                entityType: 'company',
                entityId: $company->id,
            );
        });

        return back()->with('success', 'Profil Perusahaan berhasil diperbarui.');
    }

    public function jobs(Request $request): View
    {
        $this->authorize('viewAny', JobPosting::class);
        $company = Company::where('user_id', $request->user()->id)->first();
        $jobs = $company
            ? $company->jobPostings()->withCount('applications')->latest()->paginate(15)
            : JobPosting::query()->whereKey(-1)->paginate(15);

        return view('hr.lowongan.index', compact('jobs', 'company'));
    }

    public function createJob(): View
    {
        $this->authorize('create', JobPosting::class);

        return view('hr.lowongan.form', ['item' => null]);
    }

    public function storeJob(JobPostingRequest $request): RedirectResponse
    {
        $this->authorize('create', JobPosting::class);
        $company = Company::where('user_id', $request->user()->id)->firstOrFail();
        $job = $company->jobPostings()->create([
            ...$request->validated(),
            'status' => 'draft',
        ]);

        AuditLogger::log(
            'hr.job.created',
            $request,
            entityType: 'job_posting',
            entityId: $job->id,
        );

        return redirect()->route('hr.lowongan.index')->with('success', 'Lowongan berhasil disimpan sebagai draf.');
    }

    public function editJob(Request $request, int $job): View
    {
        $item = $this->ownedJob($request, $job);
        $this->authorize('update', $item);

        return view('hr.lowongan.form', compact('item'));
    }

    public function updateJob(JobPostingRequest $request, int $job): RedirectResponse
    {
        $item = $this->ownedJob($request, $job);
        $this->authorize('update', $item);
        $item->fill($request->validated())->save();

        AuditLogger::log(
            'hr.job.updated',
            $request,
            entityType: 'job_posting',
            entityId: $item->id,
        );

        return redirect()->route('hr.lowongan.index')->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function deleteJob(Request $request, int $job): RedirectResponse
    {
        $item = $this->ownedJob($request, $job);
        $this->authorize('delete', $item);
        $item->delete();

        AuditLogger::log(
            'hr.job.deleted',
            $request,
            entityType: 'job_posting',
            entityId: $item->id,
        );

        return redirect()->route('hr.lowongan.index')->with('success', 'Draf Lowongan berhasil dihapus.');
    }

    public function submitJob(Request $request, int $job): RedirectResponse
    {
        $item = $this->ownedJob($request, $job);
        $this->authorize('submit', $item);
        $item->status = 'pending_review';
        $item->save();

        AuditLogger::log(
            'hr.job.submitted',
            $request,
            entityType: 'job_posting',
            entityId: $item->id,
            detail: ['status' => 'pending_review'],
            strict: true,
        );

        return back()->with('success', 'Lowongan berhasil diajukan untuk moderasi.');
    }

    public function closeJob(Request $request, int $job): RedirectResponse
    {
        $item = $this->ownedJob($request, $job);
        $this->authorize('close', $item);
        $item->status = 'closed';
        $item->save();

        AuditLogger::log(
            'hr.job.closed',
            $request,
            entityType: 'job_posting',
            entityId: $item->id,
            detail: ['status' => 'closed'],
            strict: true,
        );

        return back()->with('success', 'Lowongan berhasil ditutup.');
    }

    public function applicants(Request $request, int $job): View
    {
        $item = $this->ownedJob($request, $job);
        $this->authorize('view', $item);
        $applications = $item->applications()
            ->whereNotNull('user_id')
            ->with(['user', 'cv'])
            ->latest()
            ->paginate(15);

        return view('hr.pelamar.index', ['job' => $item, 'applications' => $applications]);
    }

    public function applicant(Request $request, int $application): View
    {
        $item = $this->ownedApplication($request, $application);
        $this->authorize('viewForHr', $item);
        $availableStatuses = [
            'submitted' => ['reviewed', 'rejected'],
            'reviewed' => ['shortlisted', 'rejected'],
            'shortlisted' => ['interview', 'rejected'],
            'interview' => ['accepted', 'rejected'],
        ][$item->status] ?? [];

        return view('hr.pelamar.show', ['application' => $item, 'availableStatuses' => $availableStatuses]);
    }

    public function updateApplicationStatus(ChangeApplicationStatusRequest $request, Application $application): RedirectResponse
    {
        $item = $this->ownedApplication($request, $application->id);
        $this->authorize('updateStatusForHr', $item);
        $status = $request->validated('status');
        $item->status = $status;
        $item->status_changed_by = $request->user()->id;
        $item->status_changed_at = now();
        $item->save();

        AuditLogger::log(
            'hr.application.status_changed',
            $request,
            entityType: 'application',
            entityId: $item->id,
            detail: ['status' => $status],
            strict: true,
        );

        return redirect()->route('hr.pelamar.show', $item)->with('success', 'Status Lamaran berhasil diperbarui.');
    }

    public function downloadCv(Request $request, int $application): BinaryFileResponse
    {
        $item = $this->ownedApplication($request, $application);
        $this->authorize('downloadCvForHr', $item);
        $cv = $item->cv;
        abort_unless(preg_match('/\A[a-f0-9]{40}(?:\.pdf)?\z/', $cv->stored_name) === 1, 404);
        $path = storage_path('app/private/cv/'.$cv->stored_name);
        abort_unless(is_file($path) && is_readable($path), 404);

        $downloadName = basename(str_replace('\\', '/', $cv->original_name));
        $downloadName = str_replace(["\r", "\n", '"'], '', $downloadName);
        if ($downloadName === '') {
            $downloadName = 'CV.pdf';
        }

        AuditLogger::log(
            'cv.download',
            $request,
            entityType: 'cv',
            entityId: $cv->id,
            detail: ['application_id' => $item->id, 'job_id' => $item->job_id],
            strict: true,
        );

        return response()->download($path, $downloadName, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function ownedJob(Request $request, int $jobId): JobPosting
    {
        $company = Company::where('user_id', $request->user()->id)->firstOrFail();

        return $company->jobPostings()->withCount('applications')->findOrFail($jobId);
    }

    private function ownedApplication(Request $request, int $applicationId): Application
    {
        return Application::query()
            ->whereNotNull('user_id')
            ->whereHas('job.company', fn ($query) => $query->where('companies.user_id', $request->user()->id))
            ->with(['user', 'cv', 'job.company'])
            ->findOrFail($applicationId);
    }
}
