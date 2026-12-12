<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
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
            'role' => 'mahasiswa',
            'status' => 'active',
        ];

        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($key, 900);
            AuditLogger::log('login.failed', $request);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        AuditLogger::log('login.success', $request, userId: (int) Auth::id());

        return redirect()->intended(route('mahasiswa.dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            $user->forceFill([
                'role' => 'mahasiswa',
                'status' => 'active',
            ])->save();

            foreach (['pengolahan_profil', 'berbagi_cv_ke_mitra'] as $purpose) {
                Consent::create([
                    'user_id' => $user->id,
                    'purpose' => $purpose,
                    'version' => 'v1',
                    'granted_at' => now(),
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        AuditLogger::log('register.student', $request, userId: $user->id);

        return redirect()->route('mahasiswa.dashboard');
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
