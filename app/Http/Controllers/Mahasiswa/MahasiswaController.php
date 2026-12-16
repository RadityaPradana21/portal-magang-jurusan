<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplyApplicationRequest;
use App\Http\Requests\DeleteAccountRequest;
use App\Http\Requests\StudentProfileRequest;
use App\Http\Requests\UploadCvRequest;
use App\Models\Application;
use App\Models\Consent;
use App\Models\Cv;
use App\Models\JobPosting;
use App\Models\StudentProfile;
use App\Services\AuditLogger;
use App\Services\UploadScanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class MahasiswaController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $applications = $user->applications()->with('job')->latest()->limit(5)->get();
        $cv = $user->cvs()->whereNull('deleted_at')->latest('id')->first();

        $stats = [
            'Total Lamaran' => $user->applications()->count(),
            'Lamaran Aktif' => $user->applications()->whereNotIn('status', ['accepted', 'rejected', 'withdrawn'])->count(),
        ];

        return view('mahasiswa.dashboard', compact('stats', 'applications', 'cv'));
    }

    public function profile(Request $request)
    {
        $profile = $request->user()->studentProfile;
        $cv = $request->user()->cvs()->whereNull('deleted_at')->latest('id')->first();

        return view('mahasiswa.profile', compact('profile', 'cv'));
    }

    public function updateProfile(StudentProfileRequest $request)
    {
        $request->user()->studentProfile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $request->validated(),
        );

        AuditLogger::log('student.profile.updated', $request);

        return back()->with('success', 'Profil berhasil disimpan.');
    }

    public function uploadCv(UploadCvRequest $request, UploadScanner $scanner)
    {
        $file = $request->file('cv');
        $sizeBytes = $file->getSize();
        $storedName = bin2hex(random_bytes(20));
        $mime = (string) $file->getMimeType();
        $absolutePath = storage_path('app/private/cv/'.$storedName.'.pdf');

        if ($sizeBytes === 0) {
            return back()->withErrors(['cv' => 'Berkas CV kosong atau tidak valid.']);
        }

        if ($sizeBytes > 5242880) {
            return back()->withErrors(['cv' => 'Ukuran CV melebihi 5 MB.']);
        }

        if ($mime !== 'application/pdf') {
            return back()->withErrors(['cv' => 'Berkas PDF tidak valid.']);
        }

        if (! is_dir(dirname($absolutePath))) {
            mkdir(dirname($absolutePath), 0700, true);
        }

        $file->move(dirname($absolutePath), basename($absolutePath));
        $header = file_get_contents($absolutePath, false, null, 0, 5);
        if ($header !== '%PDF-') {
            $this->discardUploadedCv($absolutePath);
            AuditLogger::log('cv.upload.rejected', $request);

            return back()->withErrors(['cv' => 'Isi berkas bukan PDF yang valid.']);
        }

        try {
            $scanStatus = $scanner->scan($absolutePath);
        } catch (\Throwable $exception) {
            $this->discardUploadedCv($absolutePath);
            Log::error('cv.scan_failed', ['exception' => $exception::class]);
            AuditLogger::log('cv.upload.rejected', $request, detail: ['scan_status' => UploadScanner::ERROR]);

            return back()->withErrors(['cv' => 'Berkas tidak dapat dipindai. Silakan coba lagi.']);
        }

        if ($scanStatus === UploadScanner::INFECTED) {
            $this->discardUploadedCv($absolutePath);
            AuditLogger::log('cv.upload.rejected', $request, detail: ['scan_status' => $scanStatus]);

            return back()->withErrors(['cv' => 'Berkas tidak aman dan ditolak.']);
        }

        if (! in_array($scanStatus, [UploadScanner::CLEAN, UploadScanner::ERROR], true)) {
            $this->discardUploadedCv($absolutePath);
            AuditLogger::log('cv.upload.rejected', $request, detail: ['scan_status' => $scanStatus]);

            return back()->withErrors(['cv' => 'Berkas tidak dapat dipindai. Silakan coba lagi.']);
        }

        if ($scanStatus === UploadScanner::ERROR) {
            Log::warning('cv.scan_unavailable');
        }

        $originalName = basename(str_replace('\\', '/', $file->getClientOriginalName()));
        $originalName = preg_replace('/[\x00-\x1F\x7F]/', '', $originalName) ?? '';
        $originalName = mb_substr($originalName, 0, 255);

        $cv = new Cv();
        $cv->user_id = $request->user()->id;
        $cv->original_name = $originalName !== '' ? $originalName : 'CV.pdf';
        $cv->stored_name = $storedName.'.pdf';
        $cv->mime = 'application/pdf';
        $cv->size_bytes = $sizeBytes;
        $cv->sha256 = hash_file('sha256', $absolutePath);
        $cv->scan_status = $scanStatus;
        $cv->uploaded_at = now();
        $cv->save();

        AuditLogger::log(
            'cv.upload',
            $request,
            entityType: 'cv',
            entityId: $cv->id,
            detail: ['scan_status' => $scanStatus],
        );

        $message = $scanStatus === UploadScanner::ERROR
            ? 'CV berhasil disimpan, tetapi belum dapat dipindai. CV belum bisa digunakan untuk melamar.'
            : 'CV berhasil diunggah.';

        return back()->with('success', $message);
    }

    public function jobs(Request $request)
    {
        $querySearch = $request->query('q');
        $search = is_string($querySearch) ? trim($querySearch) : '';
        if (mb_strlen($search) > 500) {
            throw ValidationException::withMessages([
                'q' => 'Kata kunci pencarian tidak boleh lebih dari 500 karakter.',
            ]);
        }

        $queryType = $request->query('type');
        $type = is_string($queryType) ? $queryType : null;

        $jobs = JobPosting::query()
            ->with('company')
            ->where('status', 'published')
            ->whereHas('company', fn ($query) => $query->where('verification_status', 'verified'))
            ->where(function ($query) {
                $query->whereNull('deadline')->orWhere('deadline', '>=', now()->toDateString());
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', '%'.$search.'%')
                        ->orWhere('location', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($type, ['magang', 'kerja'], true), fn ($query) => $query->where('type', $type))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.jobs.index', compact('jobs', 'search', 'type'));
    }

    public function jobShow(JobPosting $job)
    {
        if ($job->status !== 'published'
            || $job->company->verification_status !== 'verified'
            || ($job->deadline !== null && $job->deadline->lt(today()))) {
            abort(404);
        }

        $existing = auth()->user()->applications()->where('job_id', $job->id)->first();

        return view('mahasiswa.jobs.show', compact('job', 'existing'));
    }

    public function applyForm(JobPosting $job)
    {
        $this->ensureJobCanReceiveApplication($job);
        $user = auth()->user();
        $existing = $user->applications()->where('job_id', $job->id)->exists();
        if ($existing) {
            return redirect()->route('mahasiswa.lowongan.show', $job)->with('error', 'Anda sudah melamar lowongan ini.');
        }

        $cv = $user->cvs()->whereNull('deleted_at')->latest('id')->first();
        $hasSafeCv = $cv && $cv->scan_status === UploadScanner::CLEAN;
        $hasConsent = $user->consents()
            ->where('purpose', 'berbagi_cv_ke_mitra')
            ->whereNull('revoked_at')
            ->exists();

        return view('mahasiswa.jobs.apply', compact('job', 'hasSafeCv', 'hasConsent'));
    }

    public function apply(ApplyApplicationRequest $request, JobPosting $job)
    {
        $this->ensureJobCanReceiveApplication($job);
        $user = $request->user();

        $cv = $user->cvs()->whereNull('deleted_at')->latest('id')->first();
        if (! $cv || $cv->scan_status !== UploadScanner::CLEAN) {
            return back()->withErrors(['cv' => 'Unggah CV yang telah dinyatakan aman sebelum melamar.']);
        }

        $consent = $user->consents()
            ->where('purpose', 'berbagi_cv_ke_mitra')
            ->whereNull('revoked_at')
            ->latest('granted_at')
            ->first();
        if (! $consent) {
            return back()->withErrors(['consent' => 'Persetujuan berbagi CV ke mitra diperlukan.']);
        }

        try {
            $application = DB::transaction(function () use ($request, $job, $user, $cv) {
                $existing = Application::where('job_id', $job->id)
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->first();
                if ($existing) {
                    throw new \RuntimeException('duplicate');
                }

                $application = new Application();
                $application->job_id = $job->id;
                $application->user_id = $user->id;
                $application->cv_id = $cv->id;
                $application->cover_note = $request->validated()['cover_note'] ?? null;
                $application->status = 'submitted';
                $application->save();

                return $application;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', 'Anda sudah melamar lowongan ini.');
        }

        AuditLogger::log('application.submitted', $request, entityType: 'application', entityId: $application->id);

        return redirect()->route('mahasiswa.lamaran.index')->with('success', 'Lamaran berhasil dikirim.');
    }

    public function applications(Request $request)
    {
        $applications = $request->user()->applications()->with(['job.company'])->latest()->paginate(10);

        return view('mahasiswa.applications.index', compact('applications'));
    }

    public function withdraw(Request $request, Application $application)
    {
        $this->authorize('withdraw', $application);

        $application->status = 'withdrawn';
        $application->status_changed_by = $request->user()->id;
        $application->status_changed_at = now();
        $application->save();

        AuditLogger::log('application.withdrawn', $request, entityType: 'application', entityId: $application->id);

        return back()->with('success', 'Lamaran berhasil ditarik.');
    }

    public function consents(Request $request)
    {
        $active = $request->user()->consents()
            ->where('purpose', 'berbagi_cv_ke_mitra')
            ->whereNull('revoked_at')
            ->latest('granted_at')
            ->get();
        $history = $request->user()->consents()->latest('granted_at')->get();

        return view('mahasiswa.consents', compact('active', 'history'));
    }

    public function revokeConsent(Request $request)
    {
        $consent = $request->user()->consents()
            ->where('purpose', 'berbagi_cv_ke_mitra')
            ->whereNull('revoked_at')
            ->latest('granted_at')
            ->first();

        if ($consent) {
            $consent->revoked_at = now();
            $consent->save();
        }

        AuditLogger::log('consent.revoked', $request);

        return back()->with('success', 'Persetujuan berbagi CV dicabut.');
    }

    public function grantConsent(Request $request)
    {
        $consent = new Consent();
        $consent->user_id = $request->user()->id;
        $consent->purpose = 'berbagi_cv_ke_mitra';
        $consent->version = 'v1';
        $consent->granted_at = now();
        $consent->save();

        AuditLogger::log('consent.granted', $request);

        return back()->with('success', 'Persetujuan berbagi CV diberikan kembali.');
    }

    public function deleteAccount(DeleteAccountRequest $request)
    {
        $user = $request->user();

        DB::transaction(function () use ($user, $request) {
            DB::table('data_deletion_requests')->insert([
                'user_id' => $user->id,
                'requested_at' => now(),
                'processed_at' => now(),
                'processed_by' => null,
            ]);

            foreach ($user->cvs()->get() as $cv) {
                $path = storage_path('app/private/cv/'.$cv->stored_name);
                if (is_file($path)) {
                    @unlink($path);
                }
                $cv->deleted_at = now();
                $cv->save();
            }

            Application::where('user_id', $user->id)->update([
                'user_id' => null,
                'cv_id' => null,
            ]);
            $user->studentProfile()->delete();
            DB::table('users')->where('id', $user->id)->delete();
        });

        AuditLogger::log('account.deleted', $request, $user->id, 'user', $user->id);
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Akun Anda telah dihapus.');
    }

    public function deleteAccountForm(Request $request)
    {
        return view('mahasiswa.delete-account');
    }

    private function discardUploadedCv(string $absolutePath): void
    {
        if (is_file($absolutePath) && ! @unlink($absolutePath)) {
            Log::error('cv.upload_cleanup_failed');
        }
    }

    private function ensureJobCanReceiveApplication(JobPosting $job): void
    {
        if ($job->status !== 'published'
            || $job->company->verification_status !== 'verified'
            || ($job->deadline !== null && $job->deadline->lt(today()))) {
            abort(404);
        }
    }
}
