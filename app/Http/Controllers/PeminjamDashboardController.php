<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Peminjam;

class PeminjamDashboardController extends Controller
{
    public function dashboard()
    {
        $peminjamId = session('peminjam_id');
        $peminjam = Peminjam::find($peminjamId);
        
        $barangs = Barang::all();
        $myPeminjaman = Peminjaman::where('peminjam_id', $peminjamId)
                                 ->with('barang')
                                 ->orderBy('created_at', 'desc')
                                 ->get();
        
        return view('peminjam.dashboard', compact('barangs', 'myPeminjaman', 'peminjam'));
    }

    public function pinjam(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'tanggal_kembali' => 'nullable|date|after:today'
        ]);

        $barang = Barang::find($request->barang_id);
        $dipinjam = $barang->peminjaman()->where('status', 'Dipinjam')->count();
        
        if ($dipinjam >= $barang->jumlah_total) {
            return back()->with('error', 'Barang tidak tersedia');
        }

        Peminjaman::create([
            'peminjam_id' => session('peminjam_id'),
            'barang_id' => $request->barang_id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'Dipinjam'
        ]);

        return back()->with('success', 'Berhasil meminjam barang');
    }
}