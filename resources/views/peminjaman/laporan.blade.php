@extends('layouts.app')

@section('title', 'Laporan Peminjaman')
@section('page-title', 'Laporan Peminjaman')
@section('breadcrumb', 'Laporan')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-800">Laporan Peminjaman</h2>
    <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition">
        <i class="fas fa-print"></i>
        <span>Cetak Laporan</span>
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
    <div class="p-6">
        <form method="GET" action="{{ route('peminjaman.laporan') }}">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="{{ request('tanggal_mulai') }}">
                </div>
                <div>
                    <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition">
                        <i class="fas fa-search"></i>
                        <span>Filter</span>
                    </button>
                    <a href="{{ route('peminjaman.laporan') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition">
                        <i class="fas fa-refresh"></i>
                        <span>Reset</span>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 text-center">
        <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-list text-blue-500 text-xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</h3>
        <p class="text-sm text-gray-600">Total Peminjaman</p>
    </div>
    
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 text-center">
        <div class="w-12 h-12 bg-yellow-50 rounded-lg flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-clock text-yellow-500 text-xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-800">{{ $stats['dipinjam'] }}</h3>
        <p class="text-sm text-gray-600">Sedang Dipinjam</p>
    </div>
    
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 text-center">
        <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-check-circle text-green-500 text-xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-800">{{ $stats['dikembalikan'] }}</h3>
        <p class="text-sm text-gray-600">Sudah Dikembalikan</p>
    </div>
    
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 text-center">
        <div class="w-12 h-12 bg-red-50 rounded-lg flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-800">{{ $stats['terlambat'] }}</h3>
        <p class="text-sm text-gray-600">Terlambat</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Detail Laporan</h3>
    </div>
    <div class="p-6">
        @if($peminjamans->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Peminjam</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Barang</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Kembali</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Durasi</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($peminjamans as $index => $peminjaman)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $peminjaman->peminjam->nama }}</div>
                                    <div class="text-sm text-gray-500">{{ $peminjaman->peminjam->no_identitas }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $peminjaman->barang->nama_barang }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $peminjaman->barang->kategori }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($peminjaman->tanggal_kembali)
                                    {{ $peminjaman->tanggal_pinjam->diffInDays($peminjaman->tanggal_kembali) }} hari
                                @else
                                    {{ $peminjaman->tanggal_pinjam->diffInDays(now()) }} hari
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($peminjaman->status == 'Dipinjam')
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        {{ $peminjaman->status }}
                                    </span>
                                @elseif($peminjaman->status == 'Dikembalikan')
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ $peminjaman->status }}
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                        {{ $peminjaman->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-chart-bar text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada data untuk periode ini</h3>
                <p class="text-gray-500">Silakan pilih periode yang berbeda atau hapus filter untuk melihat semua data</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<style>
@media print {
    .no-print { display: none !important; }
    .sidebar { display: none !important; }
    .topbar { display: none !important; }
    body { background: white !important; }
    .bg-gray-50 { background: white !important; }
}
</style>
@endpush