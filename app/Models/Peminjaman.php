<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    
    public $timestamps = false;

    protected $fillable = [
        'peminjam_id',
        'barang_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    /**
     * Relasi ke Peminjam (Many to One)
     * Banyak peminjaman dimiliki oleh satu peminjam
     */
    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class, 'peminjam_id');
    }

    /**
     * Relasi ke Barang (Many to One)
     * Banyak peminjaman untuk satu barang
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    /**
     * Scope untuk mendapatkan peminjaman yang sedang dipinjam
     */
    public function scopeDipinjam($query)
    {
        return $query->where('status', 'Dipinjam');
    }

    /**
     * Scope untuk mendapatkan peminjaman yang sudah dikembalikan
     */
    public function scopeDikembalikan($query)
    {
        return $query->where('status', 'Dikembalikan');
    }

    /**
     * Scope untuk mendapatkan peminjaman yang terlambat
     */
    public function scopeTerlambat($query)
    {
        return $query->where('status', 'Terlambat');
    }

    /**
     * Cek apakah peminjaman terlambat
     */
    public function isTerlambat()
    {
        if ($this->status === 'Dipinjam' && $this->tanggal_kembali) {
            return now()->greaterThan($this->tanggal_kembali);
        }
        return false;
    }
}