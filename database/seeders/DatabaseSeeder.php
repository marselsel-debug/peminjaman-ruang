<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('admin.password');
        if (! is_string($adminPassword) || $adminPassword === '') {
            throw new RuntimeException('Set ADMIN_PASSWORD before running the database seeder.');
        }

        // Ruangan
        foreach ([['Gedung B', 50], ['Command Center', 30]] as [$nama, $kap]) {
            Room::updateOrCreate(['nama' => $nama], ['kapasitas' => $kap]);
        }

        // ------------------------------------------------------------------
        // CONTOH data bidang & seksi. WAJIB disesuaikan dengan struktur
        // organisasi yang sebenarnya, lalu jalankan: php artisan migrate:fresh --seed
        // ------------------------------------------------------------------
        $struktur = [
            'Sekretariat' => [
                'Subbagian Umum dan Kepegawaian',
                'Subbagian Keuangan dan Perencanaan',
            ],
            'Bidang Informasi dan Komunikasi Publik' => [
                'Seksi Pengelolaan Informasi dan Opini Publik',
                'Seksi Pengelolaan Media dan Komunikasi Publik',
                'Seksi Layanan Informasi Publik',
            ],
            'Bidang Aplikasi Informatika' => [
                'Seksi Pengembangan Aplikasi',
                'Seksi Tata Kelola Pemerintahan Digital (e-Government)',
                'Seksi Layanan Data dan Integrasi Sistem',
            ],
            'Bidang Infrastruktur TIK' => [
                'Seksi Jaringan dan Infrastruktur',
                'Seksi Pusat Data dan Keamanan Informasi',
            ],
            'Bidang Statistik dan Persandian' => [
                'Seksi Statistik Sektoral',
                'Seksi Persandian dan Keamanan Informasi',
            ],
        ];

        foreach ($struktur as $bidangNama => $seksis) {
            $bidang = Bidang::firstOrCreate(['nama' => $bidangNama]);
            foreach ($seksis as $s) {
                $bidang->seksis()->firstOrCreate(['nama' => $s]);
            }
        }

        // Akun admin awal; kredensial berasal dari konfigurasi lingkungan.
        User::updateOrCreate(
            ['email' => config('admin.email')],
            ['name' => config('admin.name'), 'password' => Hash::make($adminPassword)]
        );
    }
}
