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
        Schema::create('members', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->string('nomor_anggota')->unique();
            $t->string('nama');
            $t->string('kelas')->nullable();
            $t->string('kontak')->nullable();
            $t->string('status')->default('aktif');
            $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->timestamps();
        });
        Schema::create('books', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();
            $t->string('judul');
            $t->string('pengarang');
            $t->string('penerbit')->nullable();
            $t->year('tahun')->nullable();
            $t->foreignId('category_id')->constrained();
            $t->unsignedInteger('jumlah_eksemplar');
            $t->unsignedInteger('jumlah_tersedia');
            $t->timestamps();
        });
        Schema::create('loans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('member_id')->constrained();
            $t->foreignId('book_id')->constrained();
            $t->date('tanggal_pinjam');
            $t->date('jatuh_tempo');
            $t->date('tanggal_kembali')->nullable();
            $t->string('status')->default('dipinjam');
            $t->timestamps();
        });
        Schema::create('fines', function (Blueprint $t) {
            $t->id();
            $t->foreignId('loan_id')->constrained();
            $t->unsignedInteger('hari_terlambat');
            $t->unsignedInteger('nominal');
            $t->boolean('lunas')->default(false);
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perpus_tables');
    }
};
