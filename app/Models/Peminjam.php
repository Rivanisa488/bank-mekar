<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{
    use HasFactory;

    // Menentukan field yang bisa diisi massal (fillable)
    protected $fillable = [
        'nama',
        'alamat',
        'tanggal_pinjam',
        'tanggal_kembali',
        'foto',
    ];

    /**
     * Relasi: Satu peminjam bisa memiliki banyak cicilan.
     * Digunakan saat menampilkan semua cicilan milik peminjam tertentu.
     */
    public function cicilans()
    {
        return $this->hasMany(Cicilan::class);
    }
}
