<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Peminjam;
use App\Models\Barang;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with(['peminjam', 'barang']);

        $allowedStatus = ['Dipinjam', 'Dikembalikan', 'Terlambat'];
        if ($request->filled('status') && in_array($request->status, $allowedStatus)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal_pinjam') && strtotime($request->tanggal_pinjam)) {
            $query->whereDate('tanggal_pinjam', $request->tanggal_pinjam);
        }

        $peminjamans = $query->orderBy('tanggal_pinjam', 'desc')->get();

        return view('peminjaman.index', compact('peminjamans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $peminjams = Peminjam::all();
        $barangs = Barang::all();
        return view('peminjaman.create', compact('peminjams', 'barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjam_id' => 'required|exists:peminjam,id',
            'barang_id' => 'required|exists:barang,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:Dipinjam,Dikembalikan,Terlambat'
        ]);

        // Cek ketersediaan barang
        $barang = Barang::find($validated['barang_id']);
        $jumlahDipinjam = $barang->peminjaman()
            ->where('status', 'Dipinjam')
            ->count();

        if ($jumlahDipinjam >= $barang->jumlah_total) {
            return redirect()->back()
                ->with('error', 'Barang tidak tersedia, semua sudah dipinjam')
                ->withInput();
        }

        Peminjaman::create($validated);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['peminjam', 'barang']);
        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peminjaman $peminjaman)
    {
        $peminjams = Peminjam::all();
        $barangs = Barang::all();
        return view('peminjaman.edit', compact('peminjaman', 'peminjams', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'peminjam_id' => 'required|exists:peminjam,id',
            'barang_id' => 'required|exists:barang,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:Dipinjam,Dikembalikan,Terlambat'
        ]);

        $peminjaman->update($validated);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dihapus');
    }

    /**
     * Mark peminjaman as returned
     */
    public function kembalikan(Peminjaman $peminjaman)
    {
        $peminjaman->update([
            'tanggal_kembali' => now(),
            'status' => 'Dikembalikan'
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Barang berhasil dikembalikan');
    }

    /**
     * Get peminjaman by status
     */
    public function getByStatus($status)
    {
        $peminjamans = Peminjaman::with(['peminjam', 'barang'])
            ->where('status', $status)
            ->get();

        return response()->json($peminjamans);
    }

    /**
     * Check and update late peminjaman
     */
    public function checkTerlambat()
    {
        $terlambat = Peminjaman::where('status', 'Dipinjam')
            ->whereNotNull('tanggal_kembali')
            ->where('tanggal_kembali', '<', now())
            ->update(['status' => 'Terlambat']);

        return redirect()->back()
            ->with('success', $terlambat . ' peminjaman diupdate menjadi terlambat');
    }

    /**
     * Get laporan peminjaman
     */
    public function laporan(Request $request)
    {
        $query = Peminjaman::with(['peminjam', 'barang']);

        if ($request->filled('tanggal_mulai') && strtotime($request->tanggal_mulai)) {
            $query->whereDate('tanggal_pinjam', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir') && strtotime($request->tanggal_akhir)) {
            $query->whereDate('tanggal_pinjam', '<=', $request->tanggal_akhir);
        }

        $peminjamans = $query->get();

        // Statistik
        $stats = [
            'total' => $peminjamans->count(),
            'dipinjam' => $peminjamans->where('status', 'Dipinjam')->count(),
            'dikembalikan' => $peminjamans->where('status', 'Dikembalikan')->count(),
            'terlambat' => $peminjamans->where('status', 'Terlambat')->count(),
        ];

        return view('peminjaman.laporan', compact('peminjamans', 'stats'));
    }

    public function userIndex()
    {
        $peminjamans = Peminjaman::with(['barang'])
            ->whereHas('peminjam', function($query) {
                $query->where('kontak', auth()->user()->email);
            })
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();
        
        return view('user.peminjaman.index', compact('peminjamans'));
    }

    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
        ]);

        // Cek ketersediaan barang
        $barang = Barang::find($validated['barang_id']);
        $jumlahDipinjam = $barang->peminjaman()->where('status', 'Dipinjam')->count();

        if ($jumlahDipinjam >= $barang->jumlah_total) {
            return redirect()->back()->with('error', 'Barang tidak tersedia');
        }

        // Buat atau cari peminjam berdasarkan user yang login
        $peminjam = Peminjam::firstOrCreate(
            ['kontak' => auth()->user()->email],
            ['nama' => auth()->user()->name, 'no_identitas' => auth()->user()->email]
        );

        Peminjaman::create([
            'peminjam_id' => $peminjam->id,
            'barang_id' => $validated['barang_id'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'status' => 'Dipinjam'
        ]);

        return redirect()->route('user.peminjaman.index')->with('success', 'Peminjaman berhasil diajukan');
    }
}