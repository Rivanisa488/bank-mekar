<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi: membuat tabel cicilans
     */
    public function up(): void
    {
        Schema::create('cicilans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjam_id')
                  ->constrained('peminjams') // pastikan nama tabel referensi sesuai
                  ->onDelete('cascade');     // jika peminjam dihapus, semua cicilannya ikut dihapus
            $table->date('tanggal_bayar');
            $table->decimal('jumlah', 15, 2); // Kolom yang benar    // Nominal cicilan
            $table->string('keterangan')->nullable(); // Optional catatan
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi: hapus tabel cicilans
     */
    public function down(): void
    {
        Schema::dropIfExists('cicilans');
    }
};
