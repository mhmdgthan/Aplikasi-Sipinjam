@extends('layouts.app')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')
@section('breadcrumb', 'Data Barang')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-800">Daftar Barang</h2>
    <button onclick="openModal('createModal')" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition">
        <i class="fas fa-plus"></i>
        <span>Tambah Barang</span>
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    @if($barangs->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Barang</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah Total</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($barangs as $index => $barang)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $barang->nama_barang }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $barang->kategori }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $barang->jumlah_total }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $dipinjam = $barang->peminjaman()->where('status', 'Dipinjam')->count();
                                $tersedia = $barang->jumlah_total - $dipinjam;
                            @endphp
                            <div class="text-sm text-gray-600">
                                <div>Tersedia: <span class="font-semibold text-green-600">{{ $tersedia }}</span></div>
                                <div>Dipinjam: <span class="font-semibold text-yellow-600">{{ $dipinjam }}</span></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <button onclick="showBarang({{ $barang->id }}, '{{ $barang->nama_barang }}', '{{ $barang->kategori }}', {{ $barang->jumlah_total }}, {{ $tersedia }}, {{ $dipinjam }})" class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50 transition">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="editBarang({{ $barang->id }}, '{{ $barang->nama_barang }}', '{{ $barang->kategori }}', {{ $barang->jumlah_total }})" class="text-yellow-600 hover:text-yellow-900 p-2 rounded-lg hover:bg-yellow-50 transition">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="inline">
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
            <i class="fas fa-box-open text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada data barang</h3>
            <p class="text-gray-500 mb-4">Klik tombol "Tambah Barang" untuk menambah data</p>
            <button onclick="openModal('createModal')" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg inline-flex items-center space-x-2 transition">
                <i class="fas fa-plus"></i>
                <span>Tambah Barang</span>
            </button>
        </div>
    @endif
</div>

<!-- Create Modal -->
<div id="createModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0" id="createModalContent">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Tambah Barang</h3>
            </div>
            <form action="{{ route('barang.store') }}" method="POST">
                @csrf
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Barang</label>
                        <input type="text" name="nama_barang" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select name="kategori" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Kategori</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Alat_Tulis">Alat Tulis</option>
                            <option value="Olahraga">Olahraga</option>
                            <option value="Laboratorium">Laboratorium</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Total</label>
                        <input type="number" name="jumlah_total" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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
                <h3 class="text-lg font-medium text-gray-900">Edit Barang</h3>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Barang</label>
                        <input type="text" id="edit_nama_barang" name="nama_barang" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select id="edit_kategori" name="kategori" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Kategori</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Alat_Tulis">Alat Tulis</option>
                            <option value="Olahraga">Olahraga</option>
                            <option value="Laboratorium">Laboratorium</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Total</label>
                        <input type="number" id="edit_jumlah_total" name="jumlah_total" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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
                <h3 class="text-lg font-medium text-gray-900">Detail Barang</h3>
            </div>
            <div class="px-6 py-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-4">Informasi Barang</h4>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-700">Nama Barang:</span>
                                <p class="text-sm text-gray-900" id="show_nama_barang"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Kategori:</span>
                                <p class="text-sm text-gray-900" id="show_kategori"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Jumlah Total:</span>
                                <p class="text-sm text-gray-900" id="show_jumlah_total"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Jumlah Tersedia:</span>
                                <p class="text-sm text-gray-900" id="show_tersedia"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Jumlah Dipinjam:</span>
                                <p class="text-sm text-gray-900" id="show_dipinjam"></p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-4">Riwayat Peminjaman</h4>
                        <div class="space-y-2 max-h-48 overflow-y-auto" id="show_riwayat">
                            <!-- Riwayat akan dimuat di sini -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                <button type="button" onclick="closeModal('showModal')" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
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

function editBarang(id, nama, kategori, jumlah) {
    document.getElementById('edit_nama_barang').value = nama;
    document.getElementById('edit_kategori').value = kategori;
    document.getElementById('edit_jumlah_total').value = jumlah;
    document.getElementById('editForm').action = `/barang/${id}`;
    openModal('editModal');
}

function showBarang(id, nama, kategori, jumlah, tersedia, dipinjam) {
    document.getElementById('show_nama_barang').textContent = nama;
    document.getElementById('show_kategori').textContent = kategori;
    document.getElementById('show_jumlah_total').textContent = jumlah;
    document.getElementById('show_tersedia').textContent = tersedia;
    document.getElementById('show_dipinjam').textContent = dipinjam;
    
    // Load riwayat peminjaman
    fetch(`/barang/${id}/check-stock`)
        .then(response => response.json())
        .then(data => {
            // Update dengan data terbaru jika diperlukan
        })
        .catch(error => console.error('Error:', error));
    
    openModal('showModal');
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