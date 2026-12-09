<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Company::class);
        $this->authorize('viewAny', JobPosting::class);
        $this->authorize('viewAny', User::class);

        $stats = [
            'Mitra menunggu' => Company::where('verification_status', 'pending')->count(),
            'Lowongan menunggu' => JobPosting::where('status', 'pending_review')->count(),
            'Pengguna aktif' => User::where('status', 'active')->count(),
        ];

        $recent = JobPosting::with('company')->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }

}
