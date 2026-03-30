@extends('layouts.app')

@section('title', 'Dashboard - Sistem Peminjaman Barang')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- Total Barang -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Barang</p>
                <h3 class="text-3xl font-bold text-gray-800">5</h3>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-boxes text-blue-500 text-xl"></i>
            </div>
        </div>
        <div class="flex items-center">
            <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded">
                <i class="fas fa-arrow-up"></i> 100%
            </span>
            <span class="text-xs text-gray-500 ml-2">Tersedia</span>
        </div>
    </div>

    <!-- Total Peminjam -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Peminjam</p>
                <h3 class="text-3xl font-bold text-gray-800">3</h3>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-users text-green-500 text-xl"></i>
            </div>
        </div>
        <div class="flex items-center">
            <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded">
                <i class="fas fa-arrow-up"></i> Aktif
            </span>
            <span class="text-xs text-gray-500 ml-2">Terdaftar</span>
        </div>
    </div>

    <!-- Sedang Dipinjam -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">Sedang Dipinjam</p>
                <h3 class="text-3xl font-bold text-gray-800">2</h3>
            </div>
            <div class="w-12 h-12 bg-yellow-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-handshake text-yellow-500 text-xl"></i>
            </div>
        </div>
        <div class="flex items-center">
            <span class="text-xs font-semibold text-yellow-600 bg-yellow-50 px-2 py-1 rounded">
                <i class="fas fa-clock"></i> Aktif
            </span>
            <span class="text-xs text-gray-500 ml-2">Peminjaman</span>
        </div>
    </div>

    <!-- Terlambat -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">Terlambat</p>
                <h3 class="text-3xl font-bold text-gray-800">1</h3>
            </div>
            <div class="w-12 h-12 bg-red-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
            </div>
        </div>
        <div class="flex items-center">
            <span class="text-xs font-semibold text-red-600 bg-red-50 px-2 py-1 rounded">
                <i class="fas fa-exclamation-triangle"></i> Perlu Tindakan
            </span>
            <span class="text-xs text-gray-500 ml-2">Segera</span>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Unique Visitor Chart -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Statistik Peminjaman</h3>
            <div class="flex gap-2">
                <button id="monthBtn" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded-lg transition">
                    Month
                </button>
                <button id="weekBtn" class="px-4 py-2 text-sm text-white bg-blue-500 rounded-lg">
                    Week
                </button>
            </div>
        </div>

        <!-- Chart Placeholder -->
        <div class="relative h-80 bg-gradient-to-br from-blue-50 to-cyan-50 rounded-lg flex items-center justify-center">
            <canvas id="visitorChart" class="w-full h-full"></canvas>
        </div>

        <div class="flex items-center justify-center gap-6 mt-4">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-blue-400 rounded-full"></span>
                <span class="text-sm text-gray-600">Peminjaman</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-cyan-400 rounded-full"></span>
                <span class="text-sm text-gray-600">Pengembalian</span>
            </div>
        </div>
    </div>

    <!-- Income Overview -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Ringkasan Minggu Ini</h3>
        
        <div class="mb-6">
            <p class="text-sm text-gray-500 mb-2">Total Peminjaman</p>
            <h4 class="text-3xl font-bold text-gray-800">5</h4>
        </div>

        <!-- Bar Chart Placeholder -->
        <div class="h-64">
            <canvas id="incomeChart"></canvas>
        </div>

        <div class="grid grid-cols-7 gap-1 text-center text-xs text-gray-500 mt-2">
            <div>Mo</div>
            <div>Tu</div>
            <div>We</div>
            <div>Th</div>
            <div>Fr</div>
            <div>Sa</div>
            <div>Su</div>
        </div>
    </div>
</div>

<!-- Recent Activity & Top Items -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    <!-- Recent Transactions -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Aktivitas Terbaru</h3>
            <a href="{{ route('peminjaman.index') }}" class="text-sm text-blue-600 hover:text-blue-700">
                Lihat Semua
            </a>
        </div>

        <div class="space-y-4">
            <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-laptop text-blue-600"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-800">Laptop Asus dipinjam</p>
                    <p class="text-xs text-gray-500">oleh Andi Wijaya • 2 jam lalu</p>
                </div>
                <span class="text-xs font-semibold text-yellow-600 bg-yellow-50 px-2 py-1 rounded">Dipinjam</span>
            </div>

            <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-video text-green-600"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-800">Proyektor dikembalikan</p>
                    <p class="text-xs text-gray-500">oleh Siti Rahma • 3 jam lalu</p>
                </div>
                <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded">Selesai</span>
            </div>

            <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-microscope text-red-600"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-800">Mikroskop terlambat</p>
                    <p class="text-xs text-gray-500">oleh Budi Santoso • 5 jam lalu</p>
                </div>
                <span class="text-xs font-semibold text-red-600 bg-red-50 px-2 py-1 rounded">Terlambat</span>
            </div>

            <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition">
                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-futbol text-purple-600"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-800">Bola Futsal dipinjam</p>
                    <p class="text-xs text-gray-500">oleh Ahmad Rizki • 1 hari lalu</p>
                </div>
                <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded">Selesai</span>
            </div>
        </div>
    </div>

    <!-- Top Borrowed Items -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Barang Terpopuler</h3>
            <a href="{{ route('barang.index') }}" class="text-sm text-blue-600 hover:text-blue-700">
                Lihat Semua
            </a>
        </div>

        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center text-white font-bold">
                        1
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Laptop Asus</p>
                        <p class="text-xs text-gray-500">2 kali dipinjam</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500" style="width: 95%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">95%</p>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-lg flex items-center justify-center text-white font-bold">
                        2
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Proyektor Epson</p>
                        <p class="text-xs text-gray-500">1 kali dipinjam</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500" style="width: 85%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">85%</p>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-lg flex items-center justify-center text-white font-bold">
                        3
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Bola Futsal</p>
                        <p class="text-xs text-gray-500">1 kali dipinjam</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-yellow-500" style="width: 70%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">70%</p>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-purple-600 rounded-lg flex items-center justify-center text-white font-bold">
                        4
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Mikroskop</p>
                        <p class="text-xs text-gray-500">1 kali dipinjam</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-purple-500" style="width: 55%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">55%</p>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-400 to-red-600 rounded-lg flex items-center justify-center text-white font-bold">
                        5
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Whiteboard Marker</p>
                        <p class="text-xs text-gray-500">0 kali dipinjam</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-red-500" style="width: 0%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">0%</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
    let visitorChart;
    
    // Chart data for different periods
    const chartData = {
        week: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            peminjaman: [1, 2, 1, 0, 1, 0, 0],
            pengembalian: [0, 1, 1, 1, 0, 1, 0]
        },
        month: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            peminjaman: [5, 3, 2, 4],
            pengembalian: [4, 4, 1, 3]
        }
    };
    
    // Initialize chart
    function initChart(period = 'week') {
        const visitorCtx = document.getElementById('visitorChart');
        if (visitorCtx) {
            if (visitorChart) {
                visitorChart.destroy();
            }
            
            const data = chartData[period];
            
            visitorChart = new Chart(visitorCtx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Peminjaman',
                        data: data.peminjaman,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4
                    }, {
                        label: 'Pengembalian',
                        data: data.pengembalian,
                        borderColor: 'rgb(34, 211, 238)',
                        backgroundColor: 'rgba(34, 211, 238, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: true
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    }
    
    // Button click handlers
    document.addEventListener('DOMContentLoaded', function() {
        const monthBtn = document.getElementById('monthBtn');
        const weekBtn = document.getElementById('weekBtn');
        
        // Initialize with week view
        initChart('week');
        
        monthBtn.addEventListener('click', function() {
            // Update button styles
            monthBtn.className = 'px-4 py-2 text-sm text-white bg-blue-500 rounded-lg';
            weekBtn.className = 'px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded-lg transition';
            
            // Update chart
            initChart('month');
        });
        
        weekBtn.addEventListener('click', function() {
            // Update button styles
            weekBtn.className = 'px-4 py-2 text-sm text-white bg-blue-500 rounded-lg';
            monthBtn.className = 'px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded-lg transition';
            
            // Update chart
            initChart('week');
        });
    });

    // Income Chart
    const incomeCtx = document.getElementById('incomeChart');
    if (incomeCtx) {
        new Chart(incomeCtx, {
            type: 'bar',
            data: {
                labels: ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'],
                datasets: [{
                    data: [1, 2, 1, 0, 1, 0, 0],
                    backgroundColor: 'rgb(34, 211, 238)',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        display: false
                    },
                    x: {
                        display: false
                    }
                }
            }
        });
    }
</script>
@endpush
@endsection