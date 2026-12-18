<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $t) {
            $t->id();
            $t->string('nama')->unique();
            $t->unsignedSmallInteger('kapasitas')->nullable();
            $t->timestamps();
        });

        Schema::create('bidangs', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->timestamps();
        });

        Schema::create('seksis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('bidang_id')->constrained()->cascadeOnDelete();
            $t->string('nama');
            $t->timestamps();
        });

        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();
            $t->string('nama_kegiatan');
            $t->date('tanggal');
            $t->time('jam_mulai');
            $t->time('jam_selesai');
            $t->foreignId('room_id')->constrained()->restrictOnDelete();
            $t->string('nama_penginisiasi');
            $t->string('no_hp', 20);
            $t->foreignId('bidang_id')->constrained()->restrictOnDelete();
            $t->foreignId('seksi_id')->nullable()->constrained()->nullOnDelete();
            $t->text('keterangan')->nullable();
            $t->string('file_path')->nullable();
            $t->string('file_nama_asli')->nullable();
            $t->string('status', 20)->default('menunggu'); // menunggu | disetujui | ditolak
            $t->text('catatan_admin')->nullable();
            $t->timestamps();

            $t->index(['room_id', 'tanggal', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('seksis');
        Schema::dropIfExists('bidangs');
        Schema::dropIfExists('rooms');
    }
};
