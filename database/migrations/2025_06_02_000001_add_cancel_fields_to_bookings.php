<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $t) {
            $t->text('alasan_batal')->nullable()->after('catatan_admin');
            $t->timestamp('dibatalkan_pada')->nullable()->after('alasan_batal');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $t) {
            $t->dropColumn(['alasan_batal', 'dibatalkan_pada']);
        });
    }
};
