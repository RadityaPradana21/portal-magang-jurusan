<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    use Concerns\SanitizesTextInput;

    public function index(): RedirectResponse
    {
        return redirect()->route('hr.company-profile.edit');
    }

    public function edit(Request $request): View
    {
        $company = $request->user()->company ?? new Company();

        return view('hr.company.edit', compact('company'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->sanitizeTextInput($request, [
            'name',
            'industry',
            'description',
            'address',
            'website',
            'phone',
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'industry' => ['required', 'string', 'min:2', 'max:100'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'phone' => ['required', 'string', 'min:8', 'max:20'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'name.required' => 'Nama perusahaan wajib diisi.',
            'name.min' => 'Nama perusahaan minimal :min karakter.',
            'name.max' => 'Nama perusahaan maksimal :max karakter.',
            'industry.required' => 'Industri wajib diisi.',
            'industry.min' => 'Industri minimal :min karakter.',
            'industry.max' => 'Industri maksimal :max karakter.',
            'description.required' => 'Deskripsi perusahaan wajib diisi.',
            'description.min' => 'Deskripsi perusahaan minimal :min karakter.',
            'description.max' => 'Deskripsi perusahaan maksimal :max karakter.',
            'address.required' => 'Alamat wajib diisi.',
            'address.min' => 'Alamat minimal :min karakter.',
            'address.max' => 'Alamat maksimal :max karakter.',
            'website.url' => 'Alamat website harus berupa URL yang valid.',
            'website.max' => 'Alamat website maksimal :max karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.min' => 'Nomor telepon minimal :min karakter.',
            'phone.max' => 'Nomor telepon maksimal :max karakter.',
            'logo.image' => 'Logo harus berupa berkas gambar.',
            'logo.mimes' => 'Logo hanya boleh berformat JPG, JPEG, atau PNG.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $logo = $validated['logo'] ?? null;
        unset($validated['logo']);

        $user = $request->user();
        $company = $user->company;
        $oldLogoPath = $company?->logo_path;

        if ($logo !== null) {
            $validated['logo_path'] = $logo->store('company-logos', 'public');
        }

        $company = $user->company()->updateOrCreate([], $validated);

        if ($logo !== null && $oldLogoPath !== null) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        return redirect()
            ->route('hr.company-profile.edit')
            ->with('success', 'Profil perusahaan berhasil disimpan.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $company = $request->user()->company;
        abort_unless($company instanceof Company, 403);

        $logoPath = $company->logo_path;
        $company->delete();

        if ($logoPath !== null) {
            Storage::disk('public')->delete($logoPath);
        }

        return redirect()
            ->route('hr.company-profile.edit')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
