<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $company = $request->user()->company;

        $stats = [
            'vacancies_active' => $company?->vacancies()->where('status', 'open')->count() ?? 0,
            'applicants_total' => $this->applicationsFor($company)->count(),
            'interview_total' => $this->applicationsFor($company)->where('status', 'interview')->count(),
            'accepted_total' => $this->applicationsFor($company)->where('status', 'accepted')->count(),
        ];

        $latestApplicants = $this->applicationsFor($company)
            ->with(['user', 'vacancy'])
            ->latest()
            ->take(5)
            ->get();

        return view('hr.dashboard', compact('company', 'stats', 'latestApplicants'));
    }

    private function applicationsFor(?Company $company): Builder
    {
        $query = Application::query();

        if ($company === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas('vacancy', function (Builder $query) use ($company) {
            $query->where('company_id', $company->id);
        });
    }
}
