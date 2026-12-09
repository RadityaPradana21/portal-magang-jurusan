<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SuspendUserRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $q = mb_substr(trim((string) $request->query('q')), 0, 100);
        $items = User::query()
            ->when($q !== '', fn ($query) => $query
                ->where('name', 'like', '%' . addcslashes($q, '%_\\') . '%')
                ->orWhere('email', 'like', '%' . addcslashes($q, '%_\\') . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('items', 'q'));
    }

    public function suspend(SuspendUserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('suspend', $user);

        $user->forceFill(['status' => 'suspended'])->save();
        AuditLogger::log('user.suspend', $request, userId: $request->user()->id,
            entityType: 'user', entityId: $user->id, strict: true);

        return back()->with('status', 'Pengguna berhasil dinonaktifkan.');
    }

    public function activate(SuspendUserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('activate', $user);

        $user->forceFill(['status' => 'active'])->save();
        AuditLogger::log('user.activate', $request, userId: $request->user()->id,
            entityType: 'user', entityId: $user->id, strict: true);

        return back()->with('status', 'Pengguna berhasil diaktifkan.');
    }
}
