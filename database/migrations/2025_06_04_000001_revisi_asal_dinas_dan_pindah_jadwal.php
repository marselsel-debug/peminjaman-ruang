<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Setiap kolom ditambahkan hanya jika belum ada (aman dijalankan ulang)
        $kolom = [
            'asal_dinas' => fn (Blueprint $t) => $t->string('asal_dinas', 150)->nullable(),   // diketik bebas, opsional
            'jadwal_asli' => fn (Blueprint $t) => $t->string('jadwal_asli')->nullable(),       // ringkasan jadwal sebelum dipindahkan
            'dipindah_pada' => fn (Blueprint $t) => $t->timestamp('dipindah_pada')->nullable(),
            'alasan_pindah' => fn (Blueprint $t) => $t->text('alasan_pindah')->nullable(),
        ];

        foreach ($kolom as $nama => $buat) {
            if (!Schema::hasColumn('bookings', $nama)) {
                Schema::table('bookings', function (Blueprint $t) use ($buat) {
                    $buat($t);
                });
            }
        }

        // Bidang tidak wajib lagi (bila asal dinas diisi)
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('bidang_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        foreach (['asal_dinas', 'jadwal_asli', 'dipindah_pada', 'alasan_pindah'] as $nama) {
            if (Schema::hasColumn('bookings', $nama)) {
                Schema::table('bookings', function (Blueprint $t) use ($nama) {
                    $t->dropColumn($nama);
                });
            }
        }
    }
};
