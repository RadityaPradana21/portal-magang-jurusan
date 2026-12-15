<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHrCompanyVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $company = Company::where('user_id', $request->user()->id)->first();
        $verificationStatus = $company?->getAttribute('verification_status');

        if ($verificationStatus === 'verified') {
            return $next($request);
        }

        if ($request->routeIs('hr.dashboard')) {
            return $next($request);
        }

        if (! $company && $request->routeIs('hr.perusahaan.edit', 'hr.perusahaan.store')) {
            return $next($request);
        }

        if (
            $verificationStatus === 'rejected'
            && $request->routeIs('hr.perusahaan.edit', 'hr.perusahaan.update')
        ) {
            return $next($request);
        }

        return redirect()->route('hr.dashboard');
    }
}
