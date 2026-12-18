<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            // akun yang sudah ada (admin awal) otomatis menjadi admin
            $t->string('role', 20)->default('admin')->after('password'); // admin | operator | pimpinan
            $t->boolean('aktif')->default(true)->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['role', 'aktif']);
        });
    }
};
