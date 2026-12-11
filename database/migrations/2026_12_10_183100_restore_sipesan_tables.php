<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('santri')) {
            Schema::create('santri', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('nis', 30)->unique();
                $table->string('nama_santri', 150);
                $table->enum('jenis_kelamin', ['L', 'P']);
                $table->string('tempat_lahir', 100)->nullable();
                $table->date('tanggal_lahir')->nullable();
                $table->string('kelas', 50);
                $table->string('nama_orang_tua', 150)->nullable();
                $table->string('no_telepon', 20)->nullable();
                $table->text('alamat')->nullable();
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('tagihan_spp')) {
            Schema::create('tagihan_spp', function (Blueprint $table) {
                $table->id();
                $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
                $table->unsignedTinyInteger('bulan');
                $table->year('tahun');
                $table->decimal('nominal', 12, 2);
                $table->date('tanggal_jatuh_tempo');
                $table->text('keterangan')->nullable();
                $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pembayaran')) {
            Schema::create('pembayaran', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tagihan_id')->constrained('tagihan_spp')->cascadeOnDelete();
                $table->string('kode_pembayaran', 50)->unique();
                $table->date('tanggal_pembayaran');
                $table->decimal('jumlah_bayar', 12, 2);
                $table->enum('metode_pembayaran', ['tunai', 'transfer']);
                $table->string('bukti_pembayaran', 255)->nullable();
                $table->enum('status', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
                $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->dateTime('tanggal_verifikasi')->nullable();
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('tagihan_spp');
        Schema::dropIfExists('santri');
    }
};
