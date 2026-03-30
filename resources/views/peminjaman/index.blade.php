@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman')
@section('breadcrumb', 'Data Peminjaman')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-800">Daftar Peminjaman</h2>
    <button onclick="openModal('createModal')" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition">
        <i class="fas fa-plus"></i>
        <span>Tambah Peminjaman</span>
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
    <div class="p-6">
        <form method="GET" action="{{ route('peminjaman.index') }}">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Filter Status</label>
                    <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Status</option>
                        <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="Dikembalikan" {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="Terlambat" {{ request('status') == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                <div>
                    <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-700 mb-2">Filter Tanggal</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="{{ request('tanggal_pinjam') }}">
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition">
                        <i class="fas fa-search"></i>
                        <span>Filter</span>
                    </button>
                    <a href="{{ route('peminjaman.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition">
                        <i class="fas fa-refresh"></i>
                        <span>Reset</span>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    @if($peminjamans->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Peminjam</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Barang</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Kembali</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($peminjamans as $index => $peminjaman)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-green-600"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $peminjaman->peminjam->nama }}</div>
                                    <div class="text-sm text-gray-500">{{ $peminjaman->peminjam->no_identitas }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $peminjaman->barang->nama_barang }}</div>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $peminjaman->barang->kategori }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('d/m/Y') : '-' }}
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
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <button onclick="showPeminjaman('{{ $peminjaman->peminjam->nama }}', '{{ $peminjaman->peminjam->no_identitas }}', '{{ $peminjaman->peminjam->kontak }}', '{{ $peminjaman->barang->nama_barang }}', '{{ $peminjaman->barang->kategori }}', {{ $peminjaman->barang->jumlah_total }}, '{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}', '{{ $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('d/m/Y') : '' }}', '{{ $peminjaman->status }}')" class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50 transition">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($peminjaman->status == 'Dipinjam')
                                    <form action="{{ route('peminjaman.kembalikan', $peminjaman) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50 transition" onclick="return confirm('Kembalikan barang ini?')">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                @endif
                                <button onclick="editPeminjaman({{ $peminjaman->id }}, {{ $peminjaman->peminjam_id }}, {{ $peminjaman->barang_id }}, '{{ $peminjaman->tanggal_pinjam->format('Y-m-d') }}', '{{ $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('Y-m-d') : '' }}', '{{ $peminjaman->status }}')" class="text-yellow-600 hover:text-yellow-900 p-2 rounded-lg hover:bg-yellow-50 transition">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('peminjaman.destroy', $peminjaman) }}" method="POST" class="inline">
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
            <i class="fas fa-handshake text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada data peminjaman</h3>
            <p class="text-gray-500 mb-4">Klik tombol "Tambah Peminjaman" untuk menambah data</p>
            <button onclick="openModal('createModal')" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg inline-flex items-center space-x-2 transition">
                <i class="fas fa-plus"></i>
                <span>Tambah Peminjaman</span>
            </button>
        </div>
    @endif
</div>

<!-- Create Modal -->
<div id="createModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0" id="createModalContent">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Tambah Peminjaman</h3>
            </div>
            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Peminjam</label>
                        <select name="peminjam_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Peminjam</option>
                            @foreach(\App\Models\Peminjam::all() as $peminjam)
                                <option value="{{ $peminjam->id }}">{{ $peminjam->nama }} - {{ $peminjam->no_identitas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Barang</label>
                        <select name="barang_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Barang</option>
                            @foreach(\App\Models\Barang::all() as $barang)
                                @php
                                    $dipinjam = $barang->peminjaman()->where('status', 'Dipinjam')->count();
                                    $tersedia = $barang->jumlah_total - $dipinjam;
                                @endphp
                                <option value="{{ $barang->id }}" {{ $tersedia <= 0 ? 'disabled' : '' }}>
                                    {{ $barang->nama_barang }} - {{ $barang->kategori }} (Tersedia: {{ $tersedia }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Rencana Kembali (Opsional)</label>
                        <input type="date" name="tanggal_kembali" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="Dipinjam" selected>Dipinjam</option>
                            <option value="Dikembalikan">Dikembalikan</option>
                            <option value="Terlambat">Terlambat</option>
                        </select>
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
                <h3 class="text-lg font-medium text-gray-900">Edit Peminjaman</h3>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Peminjam</label>
                        <select id="edit_peminjam_id" name="peminjam_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Peminjam</option>
                            @foreach(\App\Models\Peminjam::all() as $peminjam)
                                <option value="{{ $peminjam->id }}">{{ $peminjam->nama }} - {{ $peminjam->no_identitas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Barang</label>
                        <select id="edit_barang_id" name="barang_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Barang</option>
                            @foreach(\App\Models\Barang::all() as $barang)
                                <option value="{{ $barang->id }}">{{ $barang->nama_barang }} - {{ $barang->kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pinjam</label>
                        <input type="date" id="edit_tanggal_pinjam" name="tanggal_pinjam" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kembali</label>
                        <input type="date" id="edit_tanggal_kembali" name="tanggal_kembali" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="edit_status" name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="Dipinjam">Dipinjam</option>
                            <option value="Dikembalikan">Dikembalikan</option>
                            <option value="Terlambat">Terlambat</option>
                        </select>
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
        <div class="bg-white rounded-lg shadow-xl max-w-3xl w-full transform transition-all duration-300 scale-95 opacity-0" id="showModalContent">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Detail Peminjaman</h3>
            </div>
            <div class="px-6 py-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-4">Informasi Peminjam</h4>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-700">Nama:</span>
                                <p class="text-sm text-gray-900" id="show_peminjam_nama"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">No Identitas:</span>
                                <p class="text-sm text-gray-900" id="show_peminjam_identitas"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Kontak:</span>
                                <p class="text-sm text-gray-900" id="show_peminjam_kontak"></p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-4">Informasi Barang</h4>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-700">Nama Barang:</span>
                                <p class="text-sm text-gray-900" id="show_barang_nama"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Kategori:</span>
                                <p class="text-sm text-gray-900" id="show_barang_kategori"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Jumlah Total:</span>
                                <p class="text-sm text-gray-900" id="show_barang_total"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h4 class="text-sm font-medium text-gray-500 mb-4">Informasi Peminjaman</h4>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Tanggal Pinjam:</span>
                            <p class="text-sm text-gray-900" id="show_tanggal_pinjam"></p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-700">Tanggal Kembali:</span>
                            <p class="text-sm text-gray-900" id="show_tanggal_kembali"></p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-700">Status:</span>
                            <p class="text-sm" id="show_status"></p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-700">Durasi:</span>
                            <p class="text-sm text-gray-900" id="show_durasi"></p>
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

function editPeminjaman(id, peminjam_id, barang_id, tanggal_pinjam, tanggal_kembali, status) {
    document.getElementById('edit_peminjam_id').value = peminjam_id;
    document.getElementById('edit_barang_id').value = barang_id;
    document.getElementById('edit_tanggal_pinjam').value = tanggal_pinjam;
    document.getElementById('edit_tanggal_kembali').value = tanggal_kembali;
    document.getElementById('edit_status').value = status;
    document.getElementById('editForm').action = `/peminjaman/${id}`;
    openModal('editModal');
}

function showPeminjaman(peminjamNama, peminjamIdentitas, peminjamKontak, barangNama, barangKategori, barangTotal, tanggalPinjam, tanggalKembali, status) {
    document.getElementById('show_peminjam_nama').textContent = peminjamNama;
    document.getElementById('show_peminjam_identitas').textContent = peminjamIdentitas;
    document.getElementById('show_peminjam_kontak').textContent = peminjamKontak;
    document.getElementById('show_barang_nama').textContent = barangNama;
    document.getElementById('show_barang_kategori').textContent = barangKategori;
    document.getElementById('show_barang_total').textContent = barangTotal;
    document.getElementById('show_tanggal_pinjam').textContent = tanggalPinjam;
    document.getElementById('show_tanggal_kembali').textContent = tanggalKembali || 'Belum dikembalikan';
    
    // Set status with color
    const statusElement = document.getElementById('show_status');
    statusElement.textContent = status;
    statusElement.className = 'text-sm inline-flex px-2 py-1 text-xs font-semibold rounded-full ';
    
    if (status === 'Dipinjam') {
        statusElement.className += 'bg-yellow-100 text-yellow-800';
    } else if (status === 'Dikembalikan') {
        statusElement.className += 'bg-green-100 text-green-800';
    } else {
        statusElement.className += 'bg-red-100 text-red-800';
    }
    
    // Calculate duration
    const pinjamDate = new Date(tanggalPinjam.split('/').reverse().join('-'));
    const kembaliDate = tanggalKembali ? new Date(tanggalKembali.split('/').reverse().join('-')) : new Date();
    const diffTime = Math.abs(kembaliDate - pinjamDate);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    document.getElementById('show_durasi').textContent = diffDays + ' hari' + (tanggalKembali ? '' : ' (berjalan)');
    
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