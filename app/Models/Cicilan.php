<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cicilan extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi (fillable)
    protected $fillable = [
        'peminjam_id',      // Relasi ke tabel peminjam
        'tanggal_bayar',    // Tanggal saat pembayaran cicilan
        'jumlah',           // Jumlah cicilan yang dibayar
        'keterangan',       // Keterangan tambahan (misalnya: "Cicilan ke-2")
    ];

    // Relasi: Cicilan dimiliki oleh satu Peminjam
    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class);
    }
}
