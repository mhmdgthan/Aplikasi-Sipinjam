<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{
    use HasFactory;

    protected $table = 'peminjam';
    
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'no_identitas',
        'kontak'
    ];

    /**
     * Relasi ke Peminjaman (One to Many)
     * Satu peminjam bisa melakukan banyak peminjaman
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'peminjam_id');
    }

    /**
     * Mendapatkan peminjaman yang sedang aktif (belum dikembalikan)
     */
    public function peminjamanAktif()
    {
        return $this->hasMany(Peminjaman::class, 'peminjam_id')
            ->where('status', 'Dipinjam');
    }

    /**
     * Mendapatkan riwayat peminjaman
     */
    public function riwayatPeminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'peminjam_id')
            ->whereIn('status', ['Dikembalikan', 'Terlambat']);
    }
}