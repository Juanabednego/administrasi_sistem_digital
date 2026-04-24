<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_surat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('jenis_surat', 50);
            $table->string('nomor_surat', 50)->nullable();
            $table->string('keperluan', 255);
            $table->json('data_tambahan')->nullable();
            $table->string('berkas_ktp')->nullable();
            $table->string('berkas_kk')->nullable();
            $table->string('berkas_lain')->nullable();
            $table->enum('status', ['menunggu', 'diproses', 'disetujui', 'ditolak'])->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_at')->nullable();
            $table->string('file_output')->nullable();
            $table->timestamps();
        });

        Schema::create('nomor_surat', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_surat', 50);
            $table->year('tahun');
            $table->unsignedInteger('urutan')->default(0);
            $table->unique(['jenis_surat', 'tahun']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surat');
        Schema::dropIfExists('nomor_surat');
    }
};
