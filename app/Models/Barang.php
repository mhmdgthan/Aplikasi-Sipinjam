<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    
    public $timestamps = false;

    protected $fillable = [
        'nama_barang',
        'kategori',
        'jumlah_total'
    ];

    protected $casts = [
        'jumlah_total' => 'integer',
    ];

    /**
     * Relasi ke Peminjaman (One to Many)
     * Satu barang bisa dipinjam berkali-kali
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'barang_id');
    }

    /**
     * Mendapatkan jumlah barang yang sedang dipinjam
     */
    public function getJumlahDipinjamAttribute()
    {
        return $this->peminjaman()
            ->where('status', 'Dipinjam')
            ->count();
    }

    /**
     * Mendapatkan jumlah barang yang tersedia
     */
    public function getJumlahTersediaAttribute()
    {
        return $this->jumlah_total - $this->jumlah_dipinjam;
    }
}