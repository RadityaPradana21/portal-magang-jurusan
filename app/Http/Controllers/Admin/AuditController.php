<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AuditFilterRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function index(AuditFilterRequest $request): View
    {
        $this->authorize('viewAnyAuditLog');

        $validated = $request->validated();
        $items = DB::table('audit_logs')
            ->leftJoin('users', 'users.id', '=', 'audit_logs.user_id')
            ->when($validated['date'] ?? null, fn ($query, $date) =>
                $query->whereDate('audit_logs.created_at', $date))
            ->when($validated['action'] ?? null, fn ($query, $action) =>
                $query->where('audit_logs.action', $action))
            ->when($validated['user_id'] ?? null, fn ($query, $userId) =>
                $query->where('audit_logs.user_id', $userId))
            ->select(
                'audit_logs.*',
                'users.name as user_name',
                'users.email as user_email',
            )
            ->orderByDesc('audit_logs.created_at')
            ->paginate(10)
            ->withQueryString();

        $actions = DB::table('audit_logs')->distinct()->orderBy('action')->pluck('action');

        return view('admin.audit.index', compact('items', 'actions', 'validated'));
    }
}
