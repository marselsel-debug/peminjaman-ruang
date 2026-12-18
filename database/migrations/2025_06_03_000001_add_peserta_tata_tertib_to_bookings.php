<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Setiap kolom ditambahkan hanya jika belum ada (aman dijalankan ulang)
        if (!Schema::hasColumn('bookings', 'jumlah_peserta')) {
            Schema::table('bookings', function (Blueprint $t) {
                $t->unsignedSmallInteger('jumlah_peserta')->nullable()->after('keterangan');
            });
        }

        if (!Schema::hasColumn('bookings', 'tata_tertib')) {
            Schema::table('bookings', function (Blueprint $t) {
                $t->text('tata_tertib')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['jumlah_peserta', 'tata_tertib'] as $kolom) {
            if (Schema::hasColumn('bookings', $kolom)) {
                Schema::table('bookings', function (Blueprint $t) use ($kolom) {
                    $t->dropColumn($kolom);
                });
            }
        }
    }
};
