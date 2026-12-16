<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Company;
use App\Models\Consent;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $email = $request->validated('email');
        $key = 'login:'.sha1($email.'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan masuk. Silakan coba lagi nanti.',
            ]);
        }

        $credentials = [
            'email' => $email,
            'password' => $request->validated('password'),
            'status' => 'active',
        ];

        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($key, 900);
            AuditLogger::log('login.failed', $request);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $dashboardRoutes = [
            'admin' => 'admin.dashboard',
            'hr' => 'hr.dashboard',
            'mahasiswa' => 'mahasiswa.dashboard',
        ];
        $role = $request->user()?->role;
        $dashboardRoute = $role === null ? null : ($dashboardRoutes[$role] ?? null);

        if ($dashboardRoute === null) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            RateLimiter::hit($key, 900);
            AuditLogger::log('login.failed', $request);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        AuditLogger::log('login.success', $request, userId: (int) Auth::id());

        return redirect()->intended(route($dashboardRoute));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $role = $validated['role'];

        $user = DB::transaction(function () use ($validated, $role): User {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            $user->forceFill([
                'role' => $role,
                'status' => 'active',
            ])->save();
            $userId = (int) $user->getKey();

            if ($role === 'hr') {
                Company::create([
                    'user_id' => $userId,
                    'name' => $validated['company_name'],
                    'verification_status' => 'pending',
                ]);
            }

            $purposes = $role === 'mahasiswa'
                ? ['pengolahan_profil', 'berbagi_cv_ke_mitra']
                : ['pengolahan_profil'];

            foreach ($purposes as $purpose) {
                Consent::create([
                    'user_id' => $userId,
                    'purpose' => $purpose,
                    'version' => 'v1',
                    'granted_at' => now(),
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        AuditLogger::log(
            $role === 'hr' ? 'register.hr' : 'register.student',
            $request,
            userId: (int) $user->getKey(),
        );

        return redirect()->route($role === 'hr' ? 'hr.dashboard' : 'mahasiswa.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        AuditLogger::log('logout', $request, userId: $request->user()->id);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
