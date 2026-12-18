<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('bookings', 'jumlah_peserta')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->integer('jumlah_peserta')->nullable()->after('keterangan');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The legacy migration also creates this column; keep it when rolling back this duplicate.
    }
};
