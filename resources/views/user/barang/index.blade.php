@extends('layouts.user')

@section('title', 'Daftar Barang')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Daftar Barang</h1>
            <p class="text-gray-600">Pilih barang yang ingin dipinjam</p>
        </div>
        <a href="{{ route('user.dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 p-4 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 p-4 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($barangs as $barang)
            @php
                $jumlahDipinjam = $barang->peminjaman()->where('status', 'Dipinjam')->count();
                $jumlahTersedia = $barang->jumlah_total - $jumlahDipinjam;
            @endphp
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="mb-4">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $barang->nama_barang }}</h3>
                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                        {{ $barang->kategori }}
                    </span>
                </div>
                
                <div class="mb-4 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total:</span>
                        <span class="font-medium">{{ $barang->jumlah_total }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Tersedia:</span>
                        <span class="font-medium {{ $jumlahTersedia > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $jumlahTersedia }}
                        </span>
                    </div>
                </div>

                @if($jumlahTersedia > 0)
                    <button onclick="pinjamBarang({{ $barang->id }}, '{{ $barang->nama_barang }}')" 
                            class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg transition duration-200">
                        <i class="fas fa-handshake mr-2"></i>Pinjam
                    </button>
                @else
                    <button disabled class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-lg cursor-not-allowed">
                        <i class="fas fa-times mr-2"></i>Tidak Tersedia
                    </button>
                @endif
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Pinjam -->
<div id="pinjamModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
        <h3 class="text-lg font-semibold mb-4">Pinjam Barang</h3>
        <form id="pinjamForm" method="POST" action="{{ route('user.peminjaman.store') }}">
            @csrf
            <input type="hidden" id="barang_id" name="barang_id">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Barang:</label>
                <p id="nama_barang" class="text-gray-800 font-medium"></p>
            </div>
            
            <div class="mb-6">
                <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Pinjam:
                </label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required
                       min="{{ date('Y-m-d') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div class="flex space-x-3">
                <button type="button" onclick="closePinjamModal()" 
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg transition duration-200">
                    Batal
                </button>
                <button type="submit" 
                        class="flex-1 bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg transition duration-200">
                    Pinjam
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function pinjamBarang(id, nama) {
    document.getElementById('barang_id').value = id;
    document.getElementById('nama_barang').textContent = nama;
    document.getElementById('tanggal_pinjam').value = new Date().toISOString().split('T')[0];
    document.getElementById('pinjamModal').classList.remove('hidden');
    document.getElementById('pinjamModal').classList.add('flex');
}

function closePinjamModal() {
    document.getElementById('pinjamModal').classList.add('hidden');
    document.getElementById('pinjamModal').classList.remove('flex');
}
</script>
@endsection