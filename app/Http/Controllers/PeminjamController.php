<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peminjams = Peminjam::all();
        return view('peminjam.index', compact('peminjams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peminjam.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:75',
            'no_identitas' => 'required|string|max:50|unique:peminjam,no_identitas',
            'kontak' => 'required|string|max:55'
        ]);

        Peminjam::create($validated);

        return redirect()->route('peminjam.index')
            ->with('success', 'Peminjam berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjam $peminjam)
    {
        $peminjam->load(['peminjaman.barang']);
        return view('peminjam.show', compact('peminjam'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peminjam $peminjam)
    {
        return view('peminjam.edit', compact('peminjam'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Peminjam $peminjam)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:75',
            'no_identitas' => 'required|string|max:50|unique:peminjam,no_identitas,' . $peminjam->id,
            'kontak' => 'required|string|max:55'
        ]);

        $peminjam->update($validated);

        return redirect()->route('peminjam.index')
            ->with('success', 'Peminjam berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peminjam $peminjam)
    {
        // Cek apakah peminjam memiliki peminjaman aktif
        if ($peminjam->peminjamanAktif()->exists()) {
            return redirect()->route('peminjam.index')
                ->with('error', 'Peminjam tidak dapat dihapus karena masih memiliki peminjaman aktif');
        }

        $peminjam->delete();

        return redirect()->route('peminjam.index')
            ->with('success', 'Peminjam berhasil dihapus');
    }

    /**
     * Get peminjaman history of a peminjam
     */
    public function riwayat(Peminjam $peminjam)
    {
        $riwayat = $peminjam->peminjaman()
            ->with('barang')
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        return view('peminjam.riwayat', compact('peminjam', 'riwayat'));
    }

    /**
     * Get active peminjaman of a peminjam
     */
    public function peminjamanAktif(Peminjam $peminjam)
    {
        $aktif = $peminjam->peminjamanAktif()
            ->with('barang')
            ->get();

        return response()->json($aktif);
    }
}