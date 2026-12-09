<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', mb_strtolower(trim((string) $request->email)))->first();

        if (! $user || ! Hash::check((string) $request->password, $user->password) || $user->status !== 'active') {
            AuditLogger::log('login.failed', $request);
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        Auth::login($user);
        $request->session()->regenerate();
        AuditLogger::log('login.success', $request, userId: $user->id);

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'hr' => redirect('/hr/dashboard'),
            default => redirect('/mahasiswa/dashboard'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        $userId = $request->user()?->id;
        AuditLogger::log('logout', $request, userId: $userId);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
