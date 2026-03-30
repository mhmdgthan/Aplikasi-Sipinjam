@extends('layouts.app')

@section('title', 'Data Peminjam')
@section('page-title', 'Data Peminjam')
@section('breadcrumb', 'Data Peminjam')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-800">Daftar Peminjam</h2>
    <button onclick="openModal('createModal')" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition">
        <i class="fas fa-plus"></i>
        <span>Tambah Peminjam</span>
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    @if($peminjams->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No Identitas</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kontak</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($peminjams as $index => $peminjam)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                                <div class="text-sm font-medium text-gray-900">{{ $peminjam->nama }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $peminjam->no_identitas }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $peminjam->kontak }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $aktif = $peminjam->peminjamanAktif()->count();
                            @endphp
                            @if($aktif > 0)
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    {{ $aktif }} Peminjaman Aktif
                                </span>
                            @else
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Tidak Ada Peminjaman
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <button onclick="showPeminjam({{ $peminjam->id }}, '{{ $peminjam->nama }}', '{{ $peminjam->no_identitas }}', '{{ $peminjam->kontak }}', {{ $aktif }})" class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50 transition">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('peminjam.riwayat', $peminjam) }}" class="text-gray-600 hover:text-gray-900 p-2 rounded-lg hover:bg-gray-50 transition">
                                    <i class="fas fa-history"></i>
                                </a>
                                <button onclick="editPeminjam({{ $peminjam->id }}, '{{ $peminjam->nama }}', '{{ $peminjam->no_identitas }}', '{{ $peminjam->kontak }}')" class="text-yellow-600 hover:text-yellow-900 p-2 rounded-lg hover:bg-yellow-50 transition">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('peminjam.destroy', $peminjam) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50 transition" onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-12">
            <i class="fas fa-users text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada data peminjam</h3>
            <p class="text-gray-500 mb-4">Klik tombol "Tambah Peminjam" untuk menambah data</p>
            <button onclick="openModal('createModal')" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg inline-flex items-center space-x-2 transition">
                <i class="fas fa-plus"></i>
                <span>Tambah Peminjam</span>
            </button>
        </div>
    @endif
</div>

<!-- Create Modal -->
<div id="createModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0" id="createModalContent">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Tambah Peminjam</h3>
            </div>
            <form action="{{ route('peminjam.store') }}" method="POST">
                @csrf
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No Identitas</label>
                        <input type="text" name="no_identitas" placeholder="NIM/NIP/NIK" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kontak</label>
                        <input type="text" name="kontak" placeholder="No HP/Email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-2">
                    <button type="button" onclick="closeModal('createModal')" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0" id="editModalContent">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Edit Peminjam</h3>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" id="edit_nama" name="nama" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No Identitas</label>
                        <input type="text" id="edit_no_identitas" name="no_identitas" placeholder="NIM/NIP/NIK" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kontak</label>
                        <input type="text" id="edit_kontak" name="kontak" placeholder="No HP/Email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-2">
                    <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Show Modal -->
<div id="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full transform transition-all duration-300 scale-95 opacity-0" id="showModalContent">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Detail Peminjam</h3>
            </div>
            <div class="px-6 py-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-4">Informasi Peminjam</h4>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-700">Nama:</span>
                                <p class="text-sm text-gray-900" id="show_nama"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">No Identitas:</span>
                                <p class="text-sm text-gray-900" id="show_no_identitas"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Kontak:</span>
                                <p class="text-sm text-gray-900" id="show_kontak"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Total Peminjaman:</span>
                                <p class="text-sm text-gray-900" id="show_total_peminjaman"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Peminjaman Aktif:</span>
                                <p class="text-sm text-gray-900" id="show_aktif"></p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-4">Peminjaman Aktif</h4>
                        <div class="space-y-2 max-h-48 overflow-y-auto" id="show_peminjaman_aktif">
                            <!-- Peminjaman aktif akan dimuat di sini -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-2">
                <button type="button" onclick="showRiwayat()" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">Lihat Riwayat</button>
                <button type="button" onclick="closeModal('showModal')" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentPeminjamId = null;

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    const content = document.getElementById(modalId + 'Content');
    
    modal.classList.remove('hidden');
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    const content = document.getElementById(modalId + 'Content');
    
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

function editPeminjam(id, nama, no_identitas, kontak) {
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_no_identitas').value = no_identitas;
    document.getElementById('edit_kontak').value = kontak;
    document.getElementById('editForm').action = `/peminjam/${id}`;
    openModal('editModal');
}

function showPeminjam(id, nama, no_identitas, kontak, aktif) {
    currentPeminjamId = id;
    document.getElementById('show_nama').textContent = nama;
    document.getElementById('show_no_identitas').textContent = no_identitas;
    document.getElementById('show_kontak').textContent = kontak;
    document.getElementById('show_aktif').textContent = aktif;
    
    // Load peminjaman aktif (placeholder)
    document.getElementById('show_peminjaman_aktif').innerHTML = aktif > 0 ? 
        `<div class="text-sm text-gray-600">Memiliki ${aktif} peminjaman aktif</div>` :
        '<div class="text-sm text-gray-500">Tidak ada peminjaman aktif</div>';
    
    openModal('showModal');
}

function showRiwayat() {
    if (currentPeminjamId) {
        window.location.href = `/peminjam/${currentPeminjamId}/riwayat`;
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('bg-opacity-50')) {
        const modalId = e.target.id;
        closeModal(modalId);
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modals = ['createModal', 'editModal', 'showModal'];
        modals.forEach(modalId => {
            if (!document.getElementById(modalId).classList.contains('hidden')) {
                closeModal(modalId);
            }
        });
    }
});
</script>
@endpush
@endsection