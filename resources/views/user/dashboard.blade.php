@extends('layouts.user')

@section('title', 'Dashboard Peminjam')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard Peminjam</h1>
        <p class="text-gray-600">Selamat datang, {{ auth()->user()->name }}!</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Lihat Barang -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-boxes text-blue-500 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Lihat Barang</h3>
                    <p class="text-gray-600 text-sm">Cari barang yang tersedia</p>
                </div>
            </div>
            <a href="{{ route('user.barang.index') }}" class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg transition duration-200 inline-block text-center">
                <i class="fas fa-search mr-2"></i>Lihat Barang
            </a>
        </div>

        <!-- Riwayat Peminjaman -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-history text-green-500 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Riwayat Peminjaman</h3>
                    <p class="text-gray-600 text-sm">Lihat peminjaman Anda</p>
                </div>
            </div>
            <a href="{{ route('user.peminjaman.index') }}" class="w-full bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-lg transition duration-200 inline-block text-center">
                <i class="fas fa-list mr-2"></i>Lihat Riwayat
            </a>
        </div>
    </div>
</div>
@endsection