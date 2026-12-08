<?php

namespace Database\Seeders;

use App\Models\LandingPageSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed only authentic operational user accounts and default portal settings (no dummy film records).
     */
    public function run(): void
    {
        // 1. Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@lsf.go.id'],
            [
                'name' => 'Dimas Prasetyo, S.Kom.',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'nip' => '198905152015011001',
                'organization' => 'Lembaga Sensor Film RI',
                'avatar_initials' => 'DP',
                'is_active' => true,
            ]
        );

        // 2. Akun Tenaga Sensor
        User::updateOrCreate(
            ['email' => 'verifikator@lsf.go.id'],
            [
                'name' => 'Dra. Ratna Kusuma, M.Si.',
                'password' => Hash::make('password123'),
                'role' => 'tenaga_sensor',
                'nip' => '197603212003122003',
                'organization' => 'Subkomisi Penilaian LSF RI',
                'avatar_initials' => 'RK',
                'is_active' => true,
            ]
        );

        // 3. Akun Pengunjung / Produser Film
        User::updateOrCreate(
            ['email' => 'pengunjung@example.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('pengunjung123'),
                'role' => 'pengunjung',
                'organization' => 'PT. Produksi Film Nusantara',
                'avatar_initials' => 'BS',
                'is_active' => true,
            ]
        );

        // 4. Pengaturan default Landing Page
        $defaults = [
            'hero_title' => 'Portal Resmi Pengajuan Sensor Film Indonesia',
            'hero_subtitle' => 'Platform terintegrasi untuk pengajuan klasifikasi usia film dan materi audio-visual kepada Lembaga Sensor Film Republik Indonesia.',
            'hero_cta_text' => 'Ajukan Klasifikasi Film',
            'about_text' => 'Lembaga Sensor Film (LSF) Republik Indonesia bertugas menelaah dan mengklasifikasikan film berdasarkan UU No. 33 Tahun 2009 tentang Perfilman dan PP No. 18 Tahun 2014.',
            'announcement' => '',
            'show_stats' => '1',
        ];

        foreach ($defaults as $key => $value) {
            LandingPageSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
