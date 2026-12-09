<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApprovePartnerRequest;
use App\Http\Requests\Admin\RejectPartnerRequest;
use App\Models\Company;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Company::class);

        $q = mb_substr(trim((string) $request->query('q')), 0, 100);
        $items = Company::with('owner')
            ->when($q !== '', fn ($query) => $query
                ->where('name', 'like', '%' . addcslashes($q, '%_\\') . '%')
                ->orWhereHas('owner', fn ($owner) => $owner->where('email', 'like', '%' . addcslashes($q, '%_\\') . '%')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.partners.index', compact('items', 'q'));
    }

    public function show(Request $request, Company $company): View
    {
        $this->authorize('viewAny', Company::class);

        return view('admin.partners.show', compact('company'));
    }

    public function approve(ApprovePartnerRequest $request, Company $company): RedirectResponse
    {
        $this->authorize('manage', $company);

        if ($company->verification_status !== 'pending') {
            return back()->with('error', 'Status Mitra tidak dapat diubah.');
        }

        $company->forceFill([
            'verification_status' => 'verified',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'rejection_reason' => null,
        ])->save();
        $company->owner()->update(['status' => 'active']);

        AuditLogger::log('mitra.approve', $request, userId: $request->user()->id,
            entityType: 'company', entityId: $company->id, strict: true);

        return back()->with('status', 'Mitra berhasil disetujui.');
    }

    public function reject(RejectPartnerRequest $request, Company $company): RedirectResponse
    {
        $this->authorize('manage', $company);

        if ($company->verification_status !== 'pending') {
            return back()->with('error', 'Status Mitra tidak dapat diubah.');
        }

        $company->forceFill([
            'verification_status' => 'rejected',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'rejection_reason' => $request->validated('reason'),
        ])->save();

        AuditLogger::log('mitra.reject', $request, userId: $request->user()->id,
            entityType: 'company', entityId: $company->id, strict: true);

        return back()->with('status', 'Mitra berhasil ditolak.');
    }
}
