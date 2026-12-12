<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AccessReviewRequest;
use App\Http\Requests\Admin\AuditIndexRequest;
use App\Http\Requests\Admin\CompanyIndexRequest;
use App\Http\Requests\Admin\JobIndexRequest;
use App\Http\Requests\Admin\RejectCompanyRequest;
use App\Http\Requests\Admin\RejectJobRequest;
use App\Http\Requests\Admin\UserIndexRequest;
use App\Http\Requests\Admin\AdminRequest;
use App\Models\Company;
use App\Models\JobPosting;
use App\Models\User;
use App\Services\AuditLogger;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'Mitra menunggu verifikasi' => Company::where('verification_status', 'pending')->count(),
            'Pengguna aktif' => User::where('status', 'active')->count(),
            'Lowongan menunggu moderasi' => JobPosting::where('status', 'pending_review')->count(),
            'Aktivitas audit hari ini' => DB::table('audit_logs')->whereDate('created_at', today())->count(),
        ];

        $pendingCompanies = Company::query()
            ->leftJoin('users', 'users.id', '=', 'companies.user_id')
            ->select('companies.*', 'users.name as hr_name')
            ->where('verification_status', 'pending')
            ->latest('companies.created_at')
            ->limit(5)
            ->get();

        $pendingJobs = JobPosting::query()
            ->leftJoin('companies', 'companies.id', '=', 'job_postings.company_id')
            ->select('job_postings.*', 'companies.name as company_name')
            ->where('job_postings.status', 'pending_review')
            ->latest('job_postings.created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingCompanies', 'pendingJobs'));
    }

    public function companies(CompanyIndexRequest $request): View
    {
        $filters = $request->validated();
        $companies = Company::query()
            ->leftJoin('users', 'users.id', '=', 'companies.user_id')
            ->select('companies.*', 'users.name as hr_name')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('companies.verification_status', $status))
            ->when($filters['q'] ?? null, function ($query, $search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('companies.name', 'like', '%'.$search.'%')
                        ->orWhere('users.name', 'like', '%'.$search.'%');
                });
            })
            ->latest('companies.created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.mitra.index', compact('companies', 'filters'));
    }

    public function approveCompany(AdminRequest $request, Company $company): RedirectResponse
    {
        abort_unless($company->verification_status === 'pending', 409);

        DB::transaction(function () use ($request, $company): void {
            $company->verification_status = 'verified';
            $company->verified_by = $request->user()->id;
            $company->verified_at = now();
            $company->rejection_reason = null;
            $company->save();

            AuditLogger::log(
                'admin.company.approved',
                $request,
                entityType: 'company',
                entityId: $company->id,
                detail: ['verification_status' => 'verified'],
                strict: true,
            );
        });

        return back()->with('success', 'Mitra berhasil disetujui.');
    }

    public function rejectCompany(RejectCompanyRequest $request, Company $company): RedirectResponse
    {
        abort_unless($company->verification_status === 'pending', 409);
        $reason = $request->validated('reason');

        DB::transaction(function () use ($request, $company, $reason): void {
            $company->verification_status = 'rejected';
            $company->verified_by = $request->user()->id;
            $company->verified_at = null;
            $company->rejection_reason = $reason;
            $company->save();

            AuditLogger::log(
                'admin.company.rejected',
                $request,
                entityType: 'company',
                entityId: $company->id,
                detail: ['verification_status' => 'rejected'],
                strict: true,
            );
        });

        return back()->with('success', 'Keputusan penolakan Mitra berhasil disimpan.');
    }

    public function users(UserIndexRequest $request): View
    {
        $filters = $request->validated();
        $users = User::query()
            ->whereIn('role', ['admin', 'hr', 'mahasiswa'])
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['q'] ?? null, function ($query, $search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'filters'));
    }

    public function suspendUser(AdminRequest $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403);
        abort_unless($user->status === 'active', 409);

        DB::transaction(function () use ($request, $user): void {
            $user->status = 'suspended';
            $user->save();

            AuditLogger::log(
                'admin.user.suspended',
                $request,
                entityType: 'user',
                entityId: $user->id,
                detail: ['status' => 'suspended'],
                strict: true,
            );
        });

        return back()->with('success', 'Akun berhasil ditangguhkan.');
    }

    public function activateUser(AdminRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->status === 'suspended', 409);

        DB::transaction(function () use ($request, $user): void {
            $user->status = 'active';
            $user->save();

            AuditLogger::log(
                'admin.user.activated',
                $request,
                entityType: 'user',
                entityId: $user->id,
                detail: ['status' => 'active'],
                strict: true,
            );
        });

        return back()->with('success', 'Akun berhasil diaktifkan.');
    }

    public function jobs(JobIndexRequest $request): View
    {
        $filters = $request->validated();
        $jobs = JobPosting::query()
            ->leftJoin('companies', 'companies.id', '=', 'job_postings.company_id')
            ->select('job_postings.*', 'companies.name as company_name')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('job_postings.status', $status))
            ->when($filters['q'] ?? null, function ($query, $search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('job_postings.title', 'like', '%'.$search.'%')
                        ->orWhere('companies.name', 'like', '%'.$search.'%');
                });
            })
            ->latest('job_postings.created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.lowongan.index', compact('jobs', 'filters'));
    }

    public function approveJob(AdminRequest $request, JobPosting $job): RedirectResponse
    {
        abort_unless($job->status === 'pending_review', 409);
        abort_unless($job->company()->where('verification_status', 'verified')->exists(), 409);

        $this->updateJobDecision($request, $job, 'published', null, 'admin.job.approved');

        return back()->with('success', 'Lowongan berhasil disetujui dan diterbitkan.');
    }

    public function rejectJob(RejectJobRequest $request, JobPosting $job): RedirectResponse
    {
        abort_unless($job->status === 'pending_review', 409);
        $this->updateJobDecision($request, $job, 'rejected', $request->validated('reason'), 'admin.job.rejected');

        return back()->with('success', 'Lowongan berhasil ditolak.');
    }

    public function closeJob(AdminRequest $request, JobPosting $job): RedirectResponse
    {
        abort_unless($job->status === 'published', 409);
        $this->updateJobDecision($request, $job, 'closed', null, 'admin.job.closed');

        return back()->with('success', 'Lowongan berhasil ditutup.');
    }

    public function auditLogs(AuditIndexRequest $request): View
    {
        $filters = $request->validated();
        $logs = DB::table('audit_logs')
            ->leftJoin('users', 'users.id', '=', 'audit_logs.user_id')
            ->select([
                'audit_logs.id',
                'audit_logs.user_id',
                'audit_logs.action',
                'audit_logs.entity_type',
                'audit_logs.entity_id',
                'audit_logs.created_at',
                'users.name as actor_name',
            ])
            ->when($filters['from'] ?? null, fn ($query, $date) => $query->whereDate('audit_logs.created_at', '>=', $date))
            ->when($filters['to'] ?? null, fn ($query, $date) => $query->whereDate('audit_logs.created_at', '<=', $date))
            ->when($filters['action'] ?? null, fn ($query, $action) => $query->where('audit_logs.action', $action))
            ->when($filters['user_id'] ?? null, fn ($query, $userId) => $query->where('audit_logs.user_id', $userId))
            ->latest('audit_logs.created_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.audit.index', compact('logs', 'filters'));
    }

    public function accessReview(AccessReviewRequest $request): View
    {
        $month = $request->validated('month', now()->format('Y-m'));
        $start = CarbonImmutable::createFromFormat('!Y-m', $month);
        $end = $start->addMonth();
        $entityType = 'access_review_'.$month;
        $accounts = User::query()
            ->whereIn('role', ['admin', 'hr'])
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $userIds = $accounts->getCollection()->pluck('id');
        $loginCounts = DB::table('audit_logs')
            ->select('user_id', DB::raw('COUNT(*) as total'))
            ->whereIn('user_id', $userIds)
            ->where('action', 'login.success')
            ->where('created_at', '>=', $start)
            ->where('created_at', '<', $end)
            ->groupBy('user_id')
            ->pluck('total', 'user_id');
        $reviewedIds = DB::table('audit_logs')
            ->where('action', 'access.reviewed')
            ->where('entity_type', $entityType)
            ->whereIn('entity_id', $userIds)
            ->pluck('entity_id')
            ->all();

        $accounts->getCollection()->transform(function (User $account) use ($loginCounts, $reviewedIds): User {
            $account->setAttribute('monthly_login_count', (int) ($loginCounts[$account->id] ?? 0));
            $account->setAttribute('access_reviewed', in_array($account->id, $reviewedIds, true));

            return $account;
        });

        return view('admin.access-review.index', compact('accounts', 'month'));
    }

    public function markAccessReviewed(AccessReviewRequest $request, User $user): RedirectResponse
    {
        abort_unless(in_array($user->role, ['admin', 'hr'], true), 404);
        $month = $request->validated('month');

        AuditLogger::log(
            'access.reviewed',
            $request,
            entityType: 'access_review_'.$month,
            entityId: $user->id,
            detail: ['month' => $month, 'status' => $user->status],
            strict: true,
        );

        return redirect()->route('admin.access-review.index', ['month' => $month])
            ->with('success', 'Akses akun berhasil ditandai telah ditinjau.');
    }

    private function updateJobDecision(
        AdminRequest $request,
        JobPosting $job,
        string $status,
        ?string $note,
        string $action,
    ): void {
        DB::transaction(function () use ($request, $job, $status, $note, $action): void {
            $job->status = $status;
            $job->reviewed_by = $request->user()->id;
            $job->reviewed_at = now();
            $job->review_note = $note;
            $job->save();

            AuditLogger::log(
                $action,
                $request,
                entityType: 'job_posting',
                entityId: $job->id,
                detail: ['status' => $status],
                strict: true,
            );
        });
    }
}
