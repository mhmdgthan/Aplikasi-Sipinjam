@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Tambah Peminjaman</h1>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Form Tambah Peminjaman</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="peminjam_id" class="form-label">Peminjam</label>
                        <select class="form-select @error('peminjam_id') is-invalid @enderror" id="peminjam_id" name="peminjam_id" required>
                            <option value="">Pilih Peminjam</option>
                            @foreach($peminjams as $peminjam)
                                <option value="{{ $peminjam->id }}" {{ old('peminjam_id') == $peminjam->id ? 'selected' : '' }}>
                                    {{ $peminjam->nama }} - {{ $peminjam->no_identitas }}
                                </option>
                            @endforeach
                        </select>
                        @error('peminjam_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="barang_id" class="form-label">Barang</label>
                        <select class="form-select @error('barang_id') is-invalid @enderror" id="barang_id" name="barang_id" required>
                            <option value="">Pilih Barang</option>
                            @foreach($barangs as $barang)
                                @php
                                    $dipinjam = $barang->peminjaman()->where('status', 'Dipinjam')->count();
                                    $tersedia = $barang->jumlah_total - $dipinjam;
                                @endphp
                                <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }} 
                                        {{ $tersedia <= 0 ? 'disabled' : '' }}>
                                    {{ $barang->nama_barang }} - {{ $barang->kategori }} 
                                    (Tersedia: {{ $tersedia }})
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                        <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror" 
                               id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                        @error('tanggal_pinjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_kembali" class="form-label">Tanggal Rencana Kembali (Opsional)</label>
                        <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror" 
                               id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}">
                        @error('tanggal_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="Dipinjam" {{ old('status', 'Dipinjam') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="Dikembalikan" {{ old('status') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                            <option value="Terlambat" {{ old('status') == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary me-md-2">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection