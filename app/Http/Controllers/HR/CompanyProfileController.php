<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Http\Requests\HR\UpdateCompanyRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $company = $request->user()->company;
        abort_unless($company !== null, 403);
        $this->authorize('update', $company);

        return view('hr.company.edit', compact('company'));
    }

    public function update(UpdateCompanyRequest $request): RedirectResponse
    {
        $company = $request->user()->company;
        abort_unless($company !== null, 403);
        $this->authorize('update', $company);

        $company->update($request->validated());

        return redirect()
            ->route('hr.perusahaan.edit')
            ->with('success', 'Profil Perusahaan berhasil disimpan.');
    }
}
