Ganti ini kode ini jadi ini:

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        // ===== Tabel Users =====
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->rememberToken();
            $table->timestamps();
        });

        // ===== Tabel Menu Sehat =====
        Schema::create('menu_sehat', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu');
            $table->integer('kalori');
            $table->float('protein');
            $table->float('lemak');
            $table->float('karbohidrat');
            $table->string('kategori');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // ===== Tabel Kalkulator Gizi =====
        Schema::create('kalkulator_gizi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('usia');
            $table->float('berat_badan');
            $table->float('tinggi_badan');
            $table->enum('jenis_kelamin', ['laki-laki', 'perempuan']);
            $table->enum('aktivitas', ['rendah', 'sedang', 'tinggi']);
            $table->float('total_kebutuhan_kalori')->nullable();
            $table->timestamps();
        });

        // ===== Tabel Edukasi Gizi =====
        Schema::create('edukasi_gizi', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('konten');
            $table->string('sumber')->nullable();
            $table->string('kategori')->nullable();
            $table->timestamps();
        });

        // ===== Tabel Pengingat =====
        Schema::create('pengingat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('jenis_pengingat', ['minum', 'makan']);
            $table->time('waktu');
            $table->boolean('status')->default(false);
            $table->timestamps();
        });

        // ===== Tabel Data Gizi Pribadi =====
        Schema::create('data_gizi_pribadi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal');
            $table->float('kalori_harian')->nullable();
            $table->float('protein')->nullable();
            $table->float('lemak')->nullable();
            $table->float('karbohidrat')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // ===== Tabel Informasi Pasar =====
        Schema::create('informasi_pasar', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bahan');
            $table->integer('harga_per_kg');
            $table->text('kandungan_gizi')->nullable();
            $table->string('lokasi_pasar')->nullable();
            $table->date('tanggal_update');
            $table->timestamps();
        });

        // ===== Tabel Manajemen Informasi =====
        Schema::create('manajemen_informasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            $table->enum('jenis_data', ['menu', 'edukasi', 'pasar']);
            $table->enum('aksi', ['tambah', 'ubah', 'hapus']);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel jika migrasi di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('manajemen_informasi');
        Schema::dropIfExists('informasi_pasar');
        Schema::dropIfExists('data_gizi_pribadi');
        Schema::dropIfExists('pengingat');
        Schema::dropIfExists('edukasi_gizi');
        Schema::dropIfExists('kalkulator_gizi');
        Schema::dropIfExists('menu_sehat');
        Schema::dropIfExists('users');
    }
};
