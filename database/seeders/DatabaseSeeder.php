<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Company;
use App\Models\Consent;
use App\Models\Cv;
use App\Models\JobPosting;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('UjiPortal#2026');

        $this->makeUser('admin@portal.test', 'Administrator', 'admin', $password);
        $hr1 = $this->makeUser('hr1@portal.test', 'HR PT Maju Jaya', 'hr', $password);
        $hr2 = $this->makeUser('hr2@portal.test', 'HR CV Karya Digital', 'hr', $password);
        $this->makeUser('hr3@portal.test', 'HR PT Karya Baru', 'hr', $password);
        $this->makeUser('hr4@portal.test', 'HR CV Uji Dua', 'hr', $password);

        $company1 = Company::create([
            'user_id' => $hr1->id,
            'name' => 'PT Maju Jaya',
            'verification_status' => 'verified',
        ]);
        $company2 = Company::create([
            'user_id' => $hr2->id,
            'name' => 'CV Karya Digital',
            'verification_status' => 'verified',
        ]);

        $jobs = [
            ['Magang Web Developer', 'magang', $company1, 30, 'published'],
            ['Staf Jaringan', 'kerja', $company2, 30, 'published'],
            ['Magang UI/UX', 'magang', $company1, 30, 'published'],
            ['Junior Data Analyst', 'kerja', $company2, 30, 'published'],
            ['Magang Mobile Developer', 'magang', $company1, 30, 'published'],
            ['Programmer Backend PHP', 'kerja', $company2, 30, 'published'],
            ['Magang QA Tester', 'magang', $company1, 30, 'published'],
            ['Staf IT Support', 'kerja', $company2, 30, 'published'],
            ['Magang Cyber Security', 'magang', $company1, 30, 'published'],
            ['Admin Sistem Informasi', 'kerja', $company2, 30, 'published'],
            ['Magang DevOps', 'magang', $company1, 30, 'published'],
            ['Frontend Developer', 'kerja', $company2, 30, 'closed'],
            ['Data Analyst Intern', 'magang', $company1, 30, 'pending_review'],
            ['Magang Konten Digital', 'magang', $company2, 30, 'pending_review'],
            ['Staf Administrasi', 'kerja', $company1, 30, 'pending_review'],
            ['Admin Gudang', 'kerja', $company2, 30, 'draft'],
            ['Staf Marketing', 'kerja', $company1, 30, 'rejected'],
            ['Magang Desain Grafis', 'magang', $company1, 30, 'closed'],
            ['Programmer Lawas', 'kerja', $company2, -1, 'published'],
        ];

        $jobModels = [];
        foreach ($jobs as [$title, $type, $company, $days, $status]) {
            $jobModels[$title] = JobPosting::create([
                'company_id' => $company->id,
                'title' => $title,
                'type' => $type,
                'location' => 'Surabaya',
                'description' => 'Deskripsi '.$title,
                'requirements' => 'Persyaratan '.$title,
                'deadline' => now()->addDays($days)->toDateString(),
                'status' => $status,
            ]);
        }

        $students = [];
        for ($i = 1; $i <= 5; $i++) {
            $students[$i] = $this->makeUser("mhs{$i}@portal.test", "Mahasiswa {$i}", 'mahasiswa', $password);
            if ($i <= 3) {
                StudentProfile::create([
                    'user_id' => $students[$i]->id,
                    'nim' => '2208201000'.$i,
                    'phone' => '08123456789'.$i,
                    'prodi' => 'Sistem Informasi',
                    'angkatan' => 2022,
                ]);
                foreach (['pengolahan_profil', 'berbagi_cv_ke_mitra'] as $purpose) {
                    Consent::create([
                        'user_id' => $students[$i]->id,
                        'purpose' => $purpose,
                        'version' => 'v1',
                        'granted_at' => now(),
                    ]);
                }
                $this->seedCv($students[$i]);
            }
        }

        $applicationSeeds = [
            [1, 'Magang Web Developer', 'submitted'],
            [2, 'Magang Web Developer', 'reviewed'],
            [3, 'Magang Web Developer', 'submitted'],
            [1, 'Magang UI/UX', 'shortlisted'],
            [3, 'Magang UI/UX', 'interview'],
            [2, 'Staf Jaringan', 'accepted'],
            [3, 'Staf Jaringan', 'withdrawn'],
            [1, 'Junior Data Analyst', 'submitted'],
        ];

        foreach ($applicationSeeds as [$studentNumber, $jobTitle, $status]) {
            $student = $students[$studentNumber];
            Application::create([
                'job_id' => $jobModels[$jobTitle]->id,
                'user_id' => $student->id,
                'cv_id' => $student->cvs()->latest('id')->first()->id,
                'cover_note' => 'Saya tertarik pada posisi ini.',
                'status' => $status,
            ]);
        }

        $hapus = $this->makeUser('hapus@portal.test', 'Akun Hapus', 'mahasiswa', $password);
        StudentProfile::create([
            'user_id' => $hapus->id,
            'nim' => '22082010009',
            'phone' => '081234567899',
            'prodi' => 'Sistem Informasi',
            'angkatan' => 2022,
        ]);
        Consent::create([
            'user_id' => $hapus->id,
            'purpose' => 'berbagi_cv_ke_mitra',
            'version' => 'v1',
            'granted_at' => now(),
        ]);
        $this->seedCv($hapus);
        Application::create([
            'job_id' => $jobModels['Magang DevOps']->id,
            'user_id' => $hapus->id,
            'cv_id' => $hapus->cvs()->latest('id')->first()->id,
            'cover_note' => 'Lamaran uji penghapusan akun.',
            'status' => 'submitted',
        ]);
    }

    private function makeUser(string $email, string $name, string $role, string $password): User
    {
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $user->forceFill([
            'role' => $role,
            'status' => 'active',
            'email_verified_at' => now(),
        ])->save();

        return $user;
    }

    private function seedCv(User $user): void
    {
        $storedName = bin2hex(random_bytes(20)).'.pdf';
        $path = storage_path('app/private/cv/'.$storedName);
        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0700, true);
        }
        file_put_contents($path, "%PDF-1.4\n% data uji\n");

        Cv::create([
            'user_id' => $user->id,
            'original_name' => 'cv-uji.pdf',
            'stored_name' => $storedName,
            'mime' => 'application/pdf',
            'size_bytes' => filesize($path),
            'sha256' => hash_file('sha256', $path),
            'scan_status' => 'clean',
            'uploaded_at' => now(),
        ]);
    }
}
