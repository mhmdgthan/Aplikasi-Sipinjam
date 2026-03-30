@extends('layouts.app')

@section('title', 'Detail Peminjam')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Detail Peminjam</h1>
    <div>
        <a href="{{ route('peminjam.riwayat', $peminjam) }}" class="btn btn-info me-2">
            <i class="fas fa-history me-1"></i>Riwayat
        </a>
        <a href="{{ route('peminjam.edit', $peminjam) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit me-1"></i>Edit
        </a>
        <a href="{{ route('peminjam.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Peminjam</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="40%"><strong>Nama</strong></td>
                        <td>{{ $peminjam->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>No Identitas</strong></td>
                        <td>{{ $peminjam->no_identitas }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kontak</strong></td>
                        <td>{{ $peminjam->kontak }}</td>
                    </tr>
                    <tr>
                        <td><strong>Total Peminjaman</strong></td>
                        <td>{{ $peminjam->peminjaman->count() }}</td>
                    </tr>
                    <tr>
                        <td><strong>Peminjaman Aktif</strong></td>
                        <td>
                            @php
                                $aktif = $peminjam->peminjamanAktif()->count();
                            @endphp
                            <span class="badge {{ $aktif > 0 ? 'bg-warning' : 'bg-success' }}">
                                {{ $aktif }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Peminjaman Aktif</h5>
            </div>
            <div class="card-body">
                @php
                    $peminjamanAktif = $peminjam->peminjamanAktif()->with('barang')->get();
                @endphp
                @if($peminjamanAktif->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjamanAktif as $peminjaman)
                                <tr>
                                    <td>{{ $peminjaman->barang->nama_barang }}</td>
                                    <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-warning">{{ $peminjaman->status }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                        <p class="text-muted mb-0">Tidak ada peminjaman aktif</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Peminjaman Terakhir</h5>
            </div>
            <div class="card-body">
                @if($peminjam->peminjaman->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjam->peminjaman->sortByDesc('tanggal_pinjam')->take(5) as $peminjaman)
                                <tr>
                                    <td>{{ $peminjaman->barang->nama_barang }}</td>
                                    <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                                    <td>
                                        {{ $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>
                                        <span class="badge 
                                            @if($peminjaman->status == 'Dipinjam') bg-warning
                                            @elseif($peminjaman->status == 'Dikembalikan') bg-success
                                            @else bg-danger
                                            @endif">
                                            {{ $peminjaman->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($peminjam->peminjaman->count() > 5)
                        <div class="text-center">
                            <a href="{{ route('peminjam.riwayat', $peminjam) }}" class="btn btn-outline-primary btn-sm">
                                Lihat Semua Riwayat
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-history fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Belum ada riwayat peminjaman</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection