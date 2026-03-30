@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Detail Peminjaman</h1>
    <div>
        @if($peminjaman->status == 'Dipinjam')
            <form action="{{ route('peminjaman.kembalikan', $peminjaman) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success me-2" onclick="return confirm('Kembalikan barang ini?')">
                    <i class="fas fa-undo me-1"></i>Kembalikan
                </button>
            </form>
        @endif
        <a href="{{ route('peminjaman.edit', $peminjaman) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit me-1"></i>Edit
        </a>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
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
                        <td>{{ $peminjaman->peminjam->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>No Identitas</strong></td>
                        <td>{{ $peminjaman->peminjam->no_identitas }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kontak</strong></td>
                        <td>{{ $peminjaman->peminjam->kontak }}</td>
                    </tr>
                </table>
                <div class="mt-3">
                    <a href="{{ route('peminjam.show', $peminjaman->peminjam) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-1"></i>Lihat Detail Peminjam
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-box me-2"></i>Informasi Barang</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="40%"><strong>Nama Barang</strong></td>
                        <td>{{ $peminjaman->barang->nama_barang }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kategori</strong></td>
                        <td><span class="badge bg-secondary">{{ $peminjaman->barang->kategori }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Jumlah Total</strong></td>
                        <td>{{ $peminjaman->barang->jumlah_total }}</td>
                    </tr>
                </table>
                <div class="mt-3">
                    <a href="{{ route('barang.show', $peminjaman->barang) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-1"></i>Lihat Detail Barang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Informasi Peminjaman</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <strong>Tanggal Pinjam:</strong><br>
                        <span class="text-primary">{{ $peminjaman->tanggal_pinjam->format('d F Y') }}</span>
                    </div>
                    <div class="col-md-3">
                        <strong>Tanggal Kembali:</strong><br>
                        @if($peminjaman->tanggal_kembali)
                            <span class="text-success">{{ $peminjaman->tanggal_kembali->format('d F Y') }}</span>
                        @else
                            <span class="text-muted">Belum dikembalikan</span>
                        @endif
                    </div>
                    <div class="col-md-3">
                        <strong>Status:</strong><br>
                        <span class="badge 
                            @if($peminjaman->status == 'Dipinjam') bg-warning
                            @elseif($peminjaman->status == 'Dikembalikan') bg-success
                            @else bg-danger
                            @endif fs-6">
                            {{ $peminjaman->status }}
                        </span>
                    </div>
                    <div class="col-md-3">
                        <strong>Durasi:</strong><br>
                        @if($peminjaman->tanggal_kembali)
                            {{ $peminjaman->tanggal_pinjam->diffInDays($peminjaman->tanggal_kembali) }} hari
                        @else
                            {{ $peminjaman->tanggal_pinjam->diffInDays(now()) }} hari (berjalan)
                        @endif
                    </div>
                </div>
                
                @if($peminjaman->status == 'Dipinjam')
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Barang ini masih dalam status dipinjam.
                    </div>
                @elseif($peminjaman->status == 'Terlambat')
                    <div class="alert alert-danger mt-3">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Terlambat:</strong> Peminjaman ini sudah melewati batas waktu.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection