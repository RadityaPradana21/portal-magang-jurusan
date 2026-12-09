<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PragmaRX\Google2FAQRCode\Google2FA;

class TwoFactorController extends Controller
{
    public function setup(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, ['admin', 'hr'], true)) {
            abort(403);
        }

        $google2fa = new Google2FA();
        $secret = $request->session()->get('two_factor_setup_secret')
            ?? $google2fa->generateSecretKey();
        $request->session()->put('two_factor_setup_secret', $secret);
        $qrCode = $google2fa->getQRCodeInline(config('app.name', 'Portal Magang'), $user->email, $secret);

        return view('auth.two-factor.setup', [
            'qrCode' => $qrCode,
            'secret' => $secret,
        ]);
    }

    public function confirm(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $secret = $request->session()->get('two_factor_setup_secret');
        $user = $request->user();
        $google2fa = new Google2FA();

        if (! $secret || ! $user || ! $google2fa->verifyKey($secret, (string) $request->code, 1)) {
            throw ValidationException::withMessages([
                'code' => 'Kode 2FA tidak valid.',
            ]);
        }

        $recoveryCodes = collect(range(1, 8))->map(
            fn () => bin2hex(random_bytes(5))
        )->all();

        $user->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => $recoveryCodes,
            'two_factor_last_timestamp' => null,
        ])->save();
        $request->session()->forget('two_factor_setup_secret');

        $request->session()->flash('recovery_codes', $recoveryCodes);

        return redirect()->route('two-factor.recovery');
    }

    public function challenge(Request $request): View|RedirectResponse
    {
        $userId = $request->session()->get('two_factor_user_id');

        if (! $userId) {
            return redirect()->route('login');
        }

        return view('auth.two-factor.challenge');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $userId = $request->session()->get('two_factor_user_id');
        $user = $userId ? User::find($userId) : null;
        $key = 'two-factor:' . sha1((string) $userId . '|' . $request->ip());

        if (! $user || ! $user->two_factor_secret) {
            $request->session()->forget('two_factor_user_id');

            return redirect()->route('login');
        }

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'code' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.',
            ]);
        }

        $google2fa = new Google2FA();
        $timestamp = $google2fa->verifyKeyNewer(
            $user->two_factor_secret,
            (string) $request->code,
            $user->two_factor_last_timestamp,
            1
        );

        if (! $timestamp) {
            RateLimiter::hit($key, 900);
            throw ValidationException::withMessages([
                'code' => 'Kode 2FA tidak valid.',
            ]);
        }

        RateLimiter::clear($key);
        $user->forceFill([
            'two_factor_last_timestamp' => $timestamp,
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();
        $request->session()->forget('two_factor_user_id');
        Auth::login($user);
        $request->session()->regenerate();
        AuditLogger::log('login.success', $request, userId: $user->id);

        return $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('hr.dashboard');
    }

    public function recovery(Request $request): View
    {
        abort_unless($request->user(), 403);
        $codes = $request->session()->get('recovery_codes');
        abort_unless(is_array($codes), 404);

        return view('auth.two-factor.recovery', ['codes' => $codes]);
    }
}
