@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Riwayat Peminjaman - {{ $peminjam->nama }}</h1>
    <a href="{{ route('peminjam.show', $peminjam) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <strong>Nama:</strong> {{ $peminjam->nama }}
            </div>
            <div class="col-md-3">
                <strong>No Identitas:</strong> {{ $peminjam->no_identitas }}
            </div>
            <div class="col-md-3">
                <strong>Total Peminjaman:</strong> {{ $riwayat->count() }}
            </div>
            <div class="col-md-3">
                <strong>Peminjaman Aktif:</strong> {{ $riwayat->where('status', 'Dipinjam')->count() }}
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Lengkap</h5>
    </div>
    <div class="card-body">
        @if($riwayat->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayat as $index => $peminjaman)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $peminjaman->barang->nama_barang }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $peminjaman->barang->kategori }}</span>
                            </td>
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
                            <td>
                                <a href="{{ route('peminjaman.show', $peminjaman) }}" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($peminjaman->status == 'Dipinjam')
                                    <form action="{{ route('peminjaman.kembalikan', $peminjaman) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-sm" onclick="return confirm('Kembalikan barang ini?')">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada riwayat peminjaman</h5>
                <p class="text-muted">Peminjam ini belum pernah melakukan peminjaman</p>
            </div>
        @endif
    </div>
</div>
@endsection