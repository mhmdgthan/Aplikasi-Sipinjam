<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Peminjaman Barang')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Mobile Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"></div>
        
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 flex-shrink-0 overflow-y-auto transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-box text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-800">SiPinjam</h1>
                        </div>
                    </div>
                    <button id="close-sidebar" class="lg:hidden text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-6 space-y-3">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 px-4 py-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-home w-5 text-center"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('barang.index') }}" class="flex items-center space-x-4 px-4 py-3 rounded-lg transition {{ request()->routeIs('barang.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-boxes w-5 text-center"></i>
                    <span class="font-medium">Data Barang</span>
                </a>

                <a href="{{ route('peminjam.index') }}" class="flex items-center space-x-4 px-4 py-3 rounded-lg transition {{ request()->routeIs('peminjam.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-users w-5 text-center"></i>
                    <span class="font-medium">Data Peminjam</span>
                </a>

                <a href="{{ route('peminjaman.index') }}" class="flex items-center space-x-4 px-4 py-3 rounded-lg transition {{ request()->routeIs('peminjaman.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-handshake w-5 text-center"></i>
                    <span class="font-medium">Peminjaman</span>
                </a>

                <a href="{{ route('peminjaman.laporan') }}" class="flex items-center space-x-4 px-4 py-3 rounded-lg transition {{ request()->routeIs('peminjaman.laporan') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-chart-line w-5 text-center"></i>
                    <span class="font-medium">Laporan</span>
                </a>
            </nav>

            <div class="p-6 border-t border-gray-200 mt-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center space-x-4 px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-50 transition w-full text-left">
                        <i class="fas fa-sign-out-alt w-5 text-center"></i>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden lg:ml-0">
            <!-- Header -->
            <header class="bg-white border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <!-- Breadcrumb & Search -->
                    <div class="flex items-center space-x-4 flex-1">
                        <button id="menu-toggle" class="lg:hidden text-gray-600 hover:text-gray-800">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        
                        <!-- Search Bar -->
                        <div class="relative max-w-md w-full">
                            <input type="text" 
                                   id="global-search"
                                   placeholder="Cari barang, peminjam, atau peminjaman..." 
                                   class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400 text-sm"></i>
                        </div>
                    </div>

                    <!-- User Profile -->
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-2">
                            <img src="https://ui-avatars.com/api/?name=Admin&background=3b82f6&color=fff" 
                                 alt="Admin" 
                                 class="w-8 h-8 rounded-full">
                            <span class="text-sm font-medium text-gray-700">Admin</span>
                        </div>
                    </div>
                </div>

                <!-- Page Title -->
                <div class="px-6 pb-4">
                    <nav class="text-sm text-gray-500 mb-2">
                        <span>Home</span>
                        <i class="fas fa-chevron-right mx-2 text-xs"></i>
                        <span>Dashboard</span>
                        <i class="fas fa-chevron-right mx-2 text-xs"></i>
                        <span class="text-gray-800 font-medium">@yield('breadcrumb', 'Home')</span>
                    </nav>
                    <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
                <!-- Toast Notifications -->
                <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

                <!-- Alert Messages -->
                @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-400 text-green-800 p-4 rounded-lg flex items-center space-x-3 shadow-sm alert-dismissible">
                    <i class="fas fa-check-circle text-xl text-green-500"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-green-600 hover:text-green-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-400 text-red-800 p-4 rounded-lg flex items-center space-x-3 shadow-sm alert-dismissible">
                    <i class="fas fa-exclamation-circle text-xl text-red-500"></i>
                    <span class="font-medium">{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-red-600 hover:text-red-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                @if(session('warning'))
                <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 p-4 rounded-lg flex items-center space-x-3 shadow-sm alert-dismissible">
                    <i class="fas fa-exclamation-triangle text-xl text-yellow-500"></i>
                    <span class="font-medium">{{ session('warning') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-yellow-600 hover:text-yellow-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                @if(session('info'))
                <div class="mb-6 bg-blue-50 border-l-4 border-blue-400 text-blue-800 p-4 rounded-lg flex items-center space-x-3 shadow-sm alert-dismissible">
                    <i class="fas fa-info-circle text-xl text-blue-500"></i>
                    <span class="font-medium">{{ session('info') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-blue-600 hover:text-blue-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endifan class="font-medium">{{ session('info') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-blue-600 hover:text-blue-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                <!-- Page Content -->
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Enhanced notification system
        function showToast(message, type = 'success') {
            const toastContainer = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            const colors = {
                success: 'bg-green-500 text-white',
                error: 'bg-red-500 text-white',
                warning: 'bg-yellow-500 text-white',
                info: 'bg-blue-500 text-white'
            };
            
            const icons = {
                success: 'fas fa-check-circle',
                error: 'fas fa-exclamation-circle',
                warning: 'fas fa-exclamation-triangle',
                info: 'fas fa-info-circle'
            };
            
            toast.className = `${colors[type]} p-4 rounded-lg shadow-lg flex items-center space-x-3 transform translate-x-full transition-transform duration-300 min-w-80`;
            toast.innerHTML = `
                <i class="${icons[type]} text-xl"></i>
                <span class="font-medium flex-1">${message}</span>
                <button onclick="removeToast(this.parentElement)" class="text-white hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            toastContainer.appendChild(toast);
            
            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-x-full');
            }, 100);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                removeToast(toast);
            }, 5000);
        }
        
        function removeToast(toast) {
            toast.classList.add('translate-x-full');
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.parentElement.removeChild(toast);
                }
            }, 300);
        }

        // Auto hide alerts with animation (safer)
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert-dismissible');
                alerts.forEach(alert => {
                    if (alert && alert.parentElement) {
                        alert.style.transition = 'opacity 0.5s, transform 0.5s';
                        alert.style.opacity = '0';
                        alert.style.transform = 'translateY(-10px)';
                        setTimeout(() => {
                            if (alert && alert.parentElement) {
                                alert.remove();
                            }
                        }, 500);
                    }
                });
            }, 5000);
        });

        // Show toast for session messages (only once)
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                showToast('{{ session('success') }}', 'success');
            @endif
            
            @if(session('error'))
                showToast('{{ session('error') }}', 'error');
            @endif
            
            @if(session('warning'))
                showToast('{{ session('warning') }}', 'warning');
            @endif
            
            @if(session('info'))
                showToast('{{ session('info') }}', 'info');
            @endif
        });

        // Mobile sidebar toggle
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const closeSidebar = document.getElementById('close-sidebar');
        const globalSearch = document.getElementById('global-search');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
        }

        function closeSidebarFn() {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        }

        menuToggle?.addEventListener('click', openSidebar);
        closeSidebar?.addEventListener('click', closeSidebarFn);
        sidebarOverlay?.addEventListener('click', closeSidebarFn);

        // Close sidebar on window resize to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                closeSidebarFn();
            }
        });

        // Global search functionality (simplified)
        globalSearch?.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase();
            const searchableElements = document.querySelectorAll('tbody tr, .searchable-item');
            
            searchableElements.forEach(element => {
                const text = element.textContent.toLowerCase();
                if (query === '' || text.includes(query)) {
                    element.style.display = '';
                } else {
                    element.style.display = 'none';
                }
            });
        });
    </script>
    </script>

    @stack('scripts')
</body>
</html>