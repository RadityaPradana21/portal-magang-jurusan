<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Company;
use App\Models\Consent;
use App\Models\Cv;
use App\Models\JobPosting;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (App::environment('production')) {
            throw new RuntimeException('Seeder data uji tidak boleh dijalankan di produksi.');
        }

        $password = env('SEED_PASSWORD', 'UjiPortal#2026');
        $users = [];

        $accountData = [
            'admin@portal.test' => ['Admin Portal', 'admin', 'active'],
            'hr1@portal.test' => ['HR PT Maju Jaya', 'hr', 'active'],
            'hr2@portal.test' => ['HR CV Karya Digital', 'hr', 'active'],
            'hr3@portal.test' => ['HR PT Karya Baru', 'hr', 'pending'],
            'hr4@portal.test' => ['HR CV Uji Dua', 'hr', 'pending'],
            'mhs1@portal.test' => ['Mahasiswa Satu', 'mahasiswa', 'active'],
            'mhs2@portal.test' => ['Mahasiswa Dua', 'mahasiswa', 'active'],
            'mhs3@portal.test' => ['Mahasiswa Tiga', 'mahasiswa', 'active'],
            'mhs4@portal.test' => ['Mahasiswa Empat', 'mahasiswa', 'active'],
            'mhs5@portal.test' => ['Mahasiswa Lima', 'mahasiswa', 'active'],
            'reset@portal.test' => ['Mahasiswa Reset', 'mahasiswa', 'active'],
            'ganti@portal.test' => ['Mahasiswa Ganti', 'mahasiswa', 'active'],
            'hapus@portal.test' => ['Mahasiswa Hapus', 'mahasiswa', 'active'],
        ];

        foreach ($accountData as $email => [$name, $role, $status]) {
            $user = new User();
            $user->forceFill([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => $role,
                'status' => $status,
                'email_verified_at' => now(),
            ]);
            $user->save();
            $users[$email] = $user;
        }

        $admin = $users['admin@portal.test'];
        $hr1 = $users['hr1@portal.test'];
        $hr2 = $users['hr2@portal.test'];
        $hr3 = $users['hr3@portal.test'];
        $hr4 = $users['hr4@portal.test'];

        $companies = [
            'maju' => Company::create([
                'user_id' => $hr1->id,
                'name' => 'PT Maju Jaya',
                'verification_status' => 'verified',
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]),
            'karya' => Company::create([
                'user_id' => $hr2->id,
                'name' => 'CV Karya Digital',
                'verification_status' => 'verified',
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]),
            'baru' => Company::create([
                'user_id' => $hr3->id,
                'name' => 'PT Karya Baru',
                'verification_status' => 'pending',
            ]),
            'uji' => Company::create([
                'user_id' => $hr4->id,
                'name' => 'CV Uji Dua',
                'verification_status' => 'pending',
            ]),
        ];

        $studentData = [
            'mhs1@portal.test' => ['22082010001', '081111110001', 'Teknik Informatika', 2022],
            'mhs2@portal.test' => ['22082010002', '081111110002', 'Teknik Informatika', 2022],
            'mhs3@portal.test' => ['22082010003', '081111110003', 'Sistem Informasi', 2023],
            'hapus@portal.test' => ['22082010004', '081111110004', 'Teknik Informatika', 2022],
        ];

        foreach ($studentData as $email => [$nim, $phone, $prodi, $angkatan]) {
            StudentProfile::create([
                'user_id' => $users[$email]->id,
                'nim' => $nim,
                'phone' => $phone,
                'prodi' => $prodi,
                'angkatan' => $angkatan,
            ]);

            foreach (['pengolahan_profil', 'berbagi_cv_ke_mitra'] as $purpose) {
                Consent::create([
                    'user_id' => $users[$email]->id,
                    'purpose' => $purpose,
                    'version' => 'v1',
                    'granted_at' => now(),
                ]);
            }
        }

        $cvByEmail = [];
        $minimalPdf = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF";

        foreach (['mhs1@portal.test', 'mhs2@portal.test', 'mhs3@portal.test', 'hapus@portal.test'] as $email) {
            $storedName = Str::random(40);
            Storage::disk('local')->put('private-cvs/'.$storedName, $minimalPdf);

            $cvByEmail[$email] = Cv::create([
                'user_id' => $users[$email]->id,
                'original_name' => 'cv-valid.pdf',
                'stored_name' => $storedName,
                'mime' => 'application/pdf',
                'size_bytes' => strlen($minimalPdf),
                'sha256' => hash('sha256', $minimalPdf),
                'scan_status' => 'clean',
                'uploaded_at' => now(),
            ]);
        }

        $day = now()->startOfDay();
        $jobs = [
            ['Magang Web Developer', 'maju', 'magang', 'published', $day->copy()->addDays(30)],
            ['Staf Jaringan', 'karya', 'kerja', 'published', $day->copy()->addDays(45)],
            ['Magang UI/UX', 'maju', 'magang', 'published', $day->copy()->addDays(35)],
            ['Junior Data Analyst', 'karya', 'kerja', 'published', $day->copy()->addDays(40)],
            ['Magang Mobile Developer', 'maju', 'magang', 'published', $day->copy()->addDays(25)],
            ['Programmer Backend PHP', 'karya', 'kerja', 'published', $day->copy()->addDays(50)],
            ['Magang QA Tester', 'maju', 'magang', 'published', $day->copy()->addDays(20)],
            ['Staf IT Support', 'karya', 'kerja', 'published', $day->copy()->addDays(55)],
            ['Magang Cyber Security', 'maju', 'magang', 'published', $day->copy()->addDays(15)],
            ['Admin Sistem Informasi', 'karya', 'kerja', 'published', $day->copy()->addDays(60)],
            ['Magang DevOps', 'maju', 'magang', 'published', $day->copy()->addDays(28)],
            ['Frontend Developer', 'karya', 'kerja', 'published', $day->copy()->addDays(22)],
            ['Data Analyst Intern', 'maju', 'magang', 'pending_review', $day->copy()->addDays(30)],
            ['Magang Konten Digital', 'karya', 'magang', 'pending_review', $day->copy()->addDays(30)],
            ['Staf Administrasi', 'maju', 'kerja', 'pending_review', $day->copy()->addDays(30)],
            ['Admin Gudang', 'karya', 'kerja', 'draft', $day->copy()->addDays(30)],
            ['Staf Marketing', 'maju', 'kerja', 'rejected', $day->copy()->addDays(30)],
            ['Magang Desain Grafis', 'maju', 'magang', 'closed', $day->copy()->addDays(30)],
            ['Programmer Lawas', 'karya', 'kerja', 'published', $day->copy()->subDay()],
        ];

        $jobByTitle = [];
        foreach ($jobs as [$title, $companyKey, $type, $status, $deadline]) {
            $jobByTitle[$title] = JobPosting::create([
                'company_id' => $companies[$companyKey]->id,
                'title' => $title,
                'type' => $type,
                'location' => $companyKey === 'maju' ? 'Yogyakarta' : 'Bandung',
                'description' => 'Deskripsi uji '.$title.'.',
                'requirements' => 'Persyaratan uji '.$title.'.',
                'deadline' => $deadline,
                'status' => $status,
            ]);
        }

        $applications = [
            ['mhs1@portal.test', 'Magang Web Developer', 'submitted'],
            ['mhs2@portal.test', 'Magang Web Developer', 'reviewed'],
            ['mhs3@portal.test', 'Magang Web Developer', 'submitted'],
            ['mhs1@portal.test', 'Magang UI/UX', 'shortlisted'],
            ['mhs3@portal.test', 'Magang UI/UX', 'interview'],
            ['mhs2@portal.test', 'Staf Jaringan', 'accepted'],
            ['mhs3@portal.test', 'Staf Jaringan', 'withdrawn'],
            ['mhs1@portal.test', 'Junior Data Analyst', 'submitted'],
            ['hapus@portal.test', 'Magang DevOps', 'submitted'],
        ];

        foreach ($applications as [$email, $title, $status]) {
            Application::create([
                'job_id' => $jobByTitle[$title]->id,
                'user_id' => $users[$email]->id,
                'cv_id' => $cvByEmail[$email]->id,
                'status' => $status,
            ]);
        }
    }
}
