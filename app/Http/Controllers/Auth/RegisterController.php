<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Company;
use App\Models\Consent;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated) {
            $role = $validated['role'];
            $user = new User();
            $user->forceFill([
                'name' => $validated['name'],
                'email' => mb_strtolower(trim($validated['email'])),
                'password' => $validated['password'],
                'role' => $role,
                'status' => $role === 'hr' ? 'pending' : 'active',
                'email_verified_at' => now(),
                'password_changed_at' => now(),
            ]);
            $user->save();

            if ($role === 'hr') {
                Company::create([
                    'user_id' => $user->id,
                    'name' => $validated['company_name'],
                    'verification_status' => 'pending',
                ]);
            } else {
                foreach (['pengolahan_profil', 'berbagi_cv_ke_mitra'] as $purpose) {
                    Consent::create([
                        'user_id' => $user->id,
                        'purpose' => $purpose,
                        'version' => 'v1',
                        'granted_at' => now(),
                    ]);
                }
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return $user->role === 'hr'
            ? redirect()->route('hr.pending')
            : redirect()->route('mahasiswa.dashboard');
    }
}
