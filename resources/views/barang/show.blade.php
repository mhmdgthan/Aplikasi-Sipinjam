@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Detail Barang</h1>
    <div>
        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit me-1"></i>Edit
        </a>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Barang</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="40%"><strong>Nama Barang</strong></td>
                        <td>{{ $barang->nama_barang }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kategori</strong></td>
                        <td><span class="badge bg-secondary">{{ $barang->kategori }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Jumlah Total</strong></td>
                        <td>{{ $barang->jumlah_total }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jumlah Dipinjam</strong></td>
                        <td>{{ $barang->peminjaman()->where('status', 'Dipinjam')->count() }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jumlah Tersedia</strong></td>
                        <td>
                            @php
                                $dipinjam = $barang->peminjaman()->where('status', 'Dipinjam')->count();
                                $tersedia = $barang->jumlah_total - $dipinjam;
                            @endphp
                            <span class="badge {{ $tersedia > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $tersedia }}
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
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Peminjaman</h5>
            </div>
            <div class="card-body">
                @if($barang->peminjaman->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barang->peminjaman->take(5) as $peminjaman)
                                <tr>
                                    <td>{{ $peminjaman->peminjam->nama }}</td>
                                    <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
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
                    @if($barang->peminjaman->count() > 5)
                        <div class="text-center">
                            <small class="text-muted">Menampilkan 5 data terakhir</small>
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