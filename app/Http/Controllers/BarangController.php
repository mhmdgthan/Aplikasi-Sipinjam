<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs = Barang::all();
        return view('barang.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:75',
            'kategori' => 'required|in:Elektronik,Alat_Tulis,Olahraga,Laboratorium,Lainnya',
            'jumlah_total' => 'required|integer|min:0'
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        $barang->load('peminjaman.peminjam');
        return view('barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:75',
            'kategori' => 'required|in:Elektronik,Alat_Tulis,Olahraga,Laboratorium,Lainnya',
            'jumlah_total' => 'required|integer|min:0'
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        // Cek apakah barang sedang dipinjam
        if ($barang->peminjaman()->where('status', 'Dipinjam')->exists()) {
            return redirect()->route('barang.index')
                ->with('error', 'Barang tidak dapat dihapus karena sedang dipinjam');
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus');
    }

    /**
     * Get available stock of barang
     */
    public function checkStock(Barang $barang)
    {
        $jumlahDipinjam = $barang->peminjaman()
            ->where('status', 'Dipinjam')
            ->count();
        
        $jumlahTersedia = $barang->jumlah_total - $jumlahDipinjam;

        return response()->json([
            'jumlah_total' => $barang->jumlah_total,
            'jumlah_dipinjam' => $jumlahDipinjam,
            'jumlah_tersedia' => $jumlahTersedia
        ]);
    }

    public function userIndex()
    {
        $barangs = Barang::all();
        return view('user.barang.index', compact('barangs'));
    }
}