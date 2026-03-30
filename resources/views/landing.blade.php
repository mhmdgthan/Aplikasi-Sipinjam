<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiPinjam - Sistem Peminjaman Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-box text-white text-xl"></i>
                    </div>
                    <h1 class="text-xl font-bold text-gray-800">SiPinjam</h1>
                </div>
                <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-50 to-indigo-100 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="w-24 h-24 bg-blue-500 rounded-2xl flex items-center justify-center mx-auto mb-8">
                    <i class="fas fa-handshake text-white text-4xl"></i>
                </div>
                <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-6">
                    Sistem Peminjaman Barang
                </h1>
                <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                    Kelola peminjaman barang dengan mudah dan efisien. Pantau status peminjaman, data barang, dan laporan secara real-time.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold transition duration-200">
                        <i class="fas fa-rocket mr-2"></i>Mulai Sekarang
                    </a>
                    <a href="#features" class="border border-gray-300 hover:bg-gray-50 text-gray-700 px-8 py-3 rounded-lg font-semibold transition duration-200">
                        <i class="fas fa-info-circle mr-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Fitur Unggulan</h2>
                <p class="text-xl text-gray-600">Semua yang Anda butuhkan untuk mengelola peminjaman barang</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-boxes text-blue-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Manajemen Barang</h3>
                    <p class="text-gray-600">Kelola data barang dengan mudah, termasuk kategori, jumlah, dan status ketersediaan.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-users text-green-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Data Peminjam</h3>
                    <p class="text-gray-600">Simpan dan kelola informasi peminjam dengan sistem yang terorganisir dan aman.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-handshake text-yellow-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Tracking Peminjaman</h3>
                    <p class="text-gray-600">Pantau status peminjaman secara real-time, dari dipinjam hingga dikembalikan.</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-chart-line text-purple-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Laporan & Statistik</h3>
                    <p class="text-gray-600">Dapatkan insight mendalam dengan laporan dan statistik peminjaman yang komprehensif.</p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-bell text-red-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Notifikasi</h3>
                    <p class="text-gray-600">Dapatkan notifikasi otomatis untuk peminjaman terlambat dan pengingat penting.</p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-indigo-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-indigo-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Pencarian Cepat</h3>
                    <p class="text-gray-600">Temukan barang, peminjam, atau data peminjaman dengan fitur pencarian yang canggih.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-blue-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Dipercaya Oleh Banyak Institusi</h2>
                <p class="text-xl text-blue-100">Sistem yang telah terbukti efektif dan efisien</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl font-bold text-white mb-2">500+</div>
                    <div class="text-blue-100">Barang Dikelola</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-white mb-2">1000+</div>
                    <div class="text-blue-100">Peminjaman Berhasil</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-white mb-2">50+</div>
                    <div class="text-blue-100">Institusi Pengguna</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-white mb-2">99%</div>
                    <div class="text-blue-100">Tingkat Kepuasan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                Siap Untuk Memulai?
            </h2>
            <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                Bergabunglah dengan ribuan institusi yang telah mempercayai SiPinjam untuk mengelola sistem peminjaman mereka.
            </p>
            <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-lg font-semibold text-lg transition duration-200 inline-block">
                <i class="fas fa-arrow-right mr-2"></i>Mulai Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center space-x-3 mb-4 md:mb-0">
                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-box text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">SiPinjam</h3>
                        <p class="text-sm text-gray-600">Sistem Peminjaman Barang</p>
                    </div>
                </div>
                <div class="text-center md:text-right">
                    <p class="text-gray-600 mb-2">© 2024 SiPinjam. All rights reserved.</p>
                    <p class="text-sm text-gray-500">Dibuat dengan ❤️ untuk kemudahan pengelolaan barang</p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>