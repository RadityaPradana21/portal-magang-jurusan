<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\JobPosting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('UjiPortal#2026');

        $createAccount = function (string $email, string $name, string $role, string $status) use ($password): User {
            $user = User::where('email', $email)->first() ?? new User();
            $user->forceFill([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => $role,
                'status' => $status,
                'email_verified_at' => now(),
            ]);
            $user->save();

            return $user;
        };

        $admin = $createAccount('admin@portal.test', 'Admin Portal', 'admin', 'active');
        $hr1 = $createAccount('hr1@portal.test', 'HR Maju Jaya', 'hr', 'active');
        $hr2 = $createAccount('hr2@portal.test', 'HR Karya Digital', 'hr', 'active');
        $hr3 = $createAccount('hr3@portal.test', 'HR Karya Baru', 'hr', 'pending');

        foreach ([
            ['mhs1@portal.test', 'Mahasiswa Satu'],
            ['mhs2@portal.test', 'Mahasiswa Dua'],
            ['mhs3@portal.test', 'Mahasiswa Tiga'],
        ] as [$email, $name]) {
            $createAccount($email, $name, 'mahasiswa', 'active');
        }

        $maju = Company::updateOrCreate(['user_id' => $hr1->id], [
            'name' => 'PT Maju Jaya',
            'verification_status' => 'verified',
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        $karya = Company::updateOrCreate(['user_id' => $hr2->id], [
            'name' => 'CV Karya Digital',
            'verification_status' => 'verified',
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        $baru = Company::updateOrCreate(['user_id' => $hr3->id], [
            'name' => 'PT Karya Baru',
            'verification_status' => 'pending',
        ]);

        JobPosting::updateOrCreate([
            'company_id' => $maju->id,
            'title' => 'Data Analyst Intern',
        ], [
            'type' => 'magang',
            'description' => 'Lowongan data analyst untuk pengujian modul Admin.',
            'status' => 'pending_review',
        ]);

        JobPosting::updateOrCreate([
            'company_id' => $karya->id,
            'title' => 'Magang Konten Digital',
        ], [
            'type' => 'magang',
            'description' => 'Lowongan konten digital untuk pengujian modul Admin.',
            'status' => 'pending_review',
        ]);

        JobPosting::updateOrCreate([
            'company_id' => $karya->id,
            'title' => 'Frontend Developer',
        ], [
            'type' => 'kerja',
            'description' => 'Lowongan frontend untuk pengujian penutupan Lowongan.',
            'status' => 'published',
        ]);
    }
}
