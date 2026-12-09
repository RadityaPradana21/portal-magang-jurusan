<?php

namespace App\Http\Controllers\HR;

use App\Models\Application;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController
{
    public function __invoke(Request $request): View
    {
        $company = $request->user()->company;
        abort_unless($company !== null, 403);

        $jobs = JobPosting::where('company_id', $company->id);
        $jobIds = (clone $jobs)->pluck('id');

        $stats = [
            'Lowongan aktif' => (clone $jobs)->where('status', 'published')->count(),
            'Lamaran baru' => Application::whereIn('job_id', $jobIds)->where('status', 'submitted')->count(),
            'Total Pelamar' => Application::whereIn('job_id', $jobIds)->count(),
        ];

        $recent = Application::whereIn('job_id', $jobIds)
            ->with(['user', 'job'])
            ->latest()
            ->take(5)
            ->get();

        return view('hr.dashboard', compact('stats', 'recent'));
    }
}
