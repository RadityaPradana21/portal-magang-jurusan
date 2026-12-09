<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $email = mb_strtolower(trim((string) $request->validated('email')));
        $password = (string) $request->validated('password');
        $key = 'login:' . sha1($email . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.',
            ]);
        }

        $user = User::where('email', $email)->first();
        $credentialsValid = $user && Hash::check($password, $user->password);

        if (! $credentialsValid || $user->status === 'suspended') {
            RateLimiter::hit($key, 900);
            DB::table('login_attempts')->insert([
                'email' => $email,
                'ip' => $request->ip(),
                'success' => false,
                'created_at' => now(),
            ]);
            AuditLogger::log('login.failed', $request);

            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        RateLimiter::clear($key);
        DB::table('login_attempts')->insert([
            'email' => $email,
            'ip' => $request->ip(),
            'success' => true,
            'created_at' => now(),
        ]);

        $requiresTwoFactor = (bool) config('auth.require_two_factor', false)
            && in_array($user->role, ['admin', 'hr'], true)
            && $user->status !== 'pending';

        if ($requiresTwoFactor) {
            if (! $user->two_factor_confirmed_at) {
                Auth::login($user);
                $request->session()->regenerate();
                $request->session()->forget('two_factor_user_id');

                return redirect()->route('two-factor.setup');
            }

            $request->session()->put('two_factor_user_id', $user->id);
            $request->session()->regenerate();

            return redirect()->route('two-factor.challenge');
        }

        Auth::login($user);
        $request->session()->regenerate();
        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();
        AuditLogger::log('login.success', $request, userId: $user->id);

        if ($user->role === 'hr' && $user->status === 'pending') {
            return redirect()->route('hr.pending');
        }

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'hr' => redirect()->route('hr.dashboard'),
            default => redirect()->route('mahasiswa.dashboard'),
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
