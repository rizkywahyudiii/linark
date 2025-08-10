<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Analitik Sentimen') - LinARK</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="font-sans bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white border-b border-gray-200 shadow-sm">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-blue-600">LinARK</h1>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="lg:hidden">
                    <button type="button" id="mobile-menu-button" class="text-gray-500 hover:text-gray-700">
                        <i class="text-xl fas fa-bars"></i>
                    </button>
                </div>

                <!-- User menu -->
                <div class="items-center hidden space-x-4 lg:flex">
                    <div class="relative">
                        <button type="button" class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <img class="w-8 h-8 rounded-full" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="User avatar">
                            <span class="ml-2 text-gray-700">Admin</span>
                            <i class="ml-1 text-gray-400 fas fa-chevron-down"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="flex min-h-screen bg-gray-50">
        <!-- Sidebar -->
        <aside id="sidebar" class="hidden lg:flex lg:flex-shrink-0">
            <div class="flex flex-col w-64 bg-white shadow-lg">
                <div class="flex flex-col flex-1 pt-5 pb-4 overflow-y-auto">
                    <nav class="flex-1 px-2 mt-5 space-y-1">
                        <!-- Dashboard -->
                        <a href="{{ route('dashboard') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <i class="mr-3 text-gray-400 fas fa-tachometer-alt group-hover:text-gray-500"></i>
                            Dashboard
                        </a>

                        <!-- Statistik -->
                        <a href="{{ route('statistik') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('statistik') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <i class="mr-3 text-gray-400 fas fa-chart-bar group-hover:text-gray-500"></i>
                            Statistik
                        </a>

                        <!-- Word Cloud -->
                        <a href="{{ route('wordcloud') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('wordcloud') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <i class="mr-3 text-gray-400 fas fa-cloud group-hover:text-gray-500"></i>
                            Word Cloud
                        </a>

                        <!-- Manajemen Dropdown -->
                        <div class="space-y-1">
                            <button type="button" class="flex items-center w-full px-2 py-2 text-sm font-medium text-gray-600 rounded-md group hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500" id="management-dropdown">
                                <i class="mr-3 text-gray-400 fas fa-cogs group-hover:text-gray-500"></i>
                                Manajemen
                                <i class="ml-auto text-gray-400 fas fa-chevron-down group-hover:text-gray-500"></i>
                            </button>
                            <div class="hidden space-y-1" id="management-submenu">
                                <a href="{{ route('manajemen-perusahaan') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group pl-11 hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('manajemen-perusahaan') ? 'bg-blue-100 text-blue-900' : '' }}">
                                    Perusahaan
                                </a>
                                <a href="{{ route('manajemen-lowongan') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group pl-11 hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('manajemen-lowongan') ? 'bg-blue-100 text-blue-900' : '' }}">
                                    Lowongan
                                </a>
                                <a href="{{ route('data-pelamar') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group pl-11 hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('data-pelamar') ? 'bg-blue-100 text-blue-900' : '' }}">
                                    Data Pelamar
                                </a>
                            </div>
                        </div>

                        <!-- Pengaturan Dropdown -->
                        <div class="space-y-1">
                            <button type="button" class="flex items-center w-full px-2 py-2 text-sm font-medium text-gray-600 rounded-md group hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500" id="settings-dropdown">
                                <i class="mr-3 text-gray-400 fas fa-cog group-hover:text-gray-500"></i>
                                Pengaturan
                                <i class="ml-auto text-gray-400 fas fa-chevron-down group-hover:text-gray-500"></i>
                            </button>
                            <div class="hidden space-y-1" id="settings-submenu">
                                <a href="{{ route('pengaturan-akun') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group pl-11 hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('pengaturan-akun') ? 'bg-blue-100 text-blue-900' : '' }}">
                                    Akun Admin
                                </a>
                                <a href="{{ route('pengaturan-email') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group pl-11 hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('pengaturan-email') ? 'bg-blue-100 text-blue-900' : '' }}">
                                    Template Email
                                </a>
                                <a href="{{ route('pengaturan-qr') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group pl-11 hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('pengaturan-qr') ? 'bg-blue-900' : '' }}">
                                    QR Generator
                                </a>
                            </div>
                        </div>

                        <!-- Pendaftaran Pelamar -->
                        <a href="{{ route('pendaftaran-pelamar') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('pendaftaran-pelamar') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <i class="mr-3 text-gray-400 fas fa-user-plus group-hover:text-gray-500"></i>
                            Pendaftaran Pelamar
                        </a>

                        <!-- Rekomendasi Pekerjaan -->
                        <a href="{{ route('rekomendasi-pekerjaan') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('rekomendasi-pekerjaan') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <i class="mr-3 text-gray-400 fas fa-briefcase group-hover:text-gray-500"></i>
                            Rekomendasi Pekerjaan
                        </a>

                        <!-- Tentang -->
                        <a href="{{ route('tentang') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('tentang') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <i class="mr-3 text-gray-400 fas fa-info-circle group-hover:text-gray-500"></i>
                            Tentang
                        </a>
                    </nav>
                </div>
            </div>
        </aside>

        <!-- Mobile sidebar overlay -->
        <div id="mobile-sidebar-overlay" class="fixed inset-0 z-40 hidden lg:hidden">
            <div class="fixed inset-0 bg-gray-600 bg-opacity-75"></div>
        </div>

        <!-- Mobile sidebar -->
        <div id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 transition-transform duration-300 ease-in-out transform -translate-x-full bg-white shadow-lg lg:hidden">
            <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200">
                <h1 class="text-xl font-bold text-blue-600">LinARK</h1>
                <button type="button" id="close-mobile-sidebar" class="text-gray-500 hover:text-gray-700">
                    <i class="text-xl fas fa-times"></i>
                </button>
            </div>
            <div class="flex flex-col flex-1 pt-5 pb-4 overflow-y-auto">
                <nav class="flex-1 px-2 mt-5 space-y-1">
                    <!-- Mobile menu items (same as desktop) -->
                    <a href="{{ route('dashboard') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="mr-3 text-gray-400 fas fa-tachometer-alt group-hover:text-gray-500"></i>
                        Dashboard
                    </a>

                    <a href="{{ route('statistik') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('statistik') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="mr-3 text-gray-400 fas fa-chart-bar group-hover:text-gray-500"></i>
                        Statistik
                    </a>

                    <a href="{{ route('wordcloud') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('wordcloud') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="mr-3 text-gray-400 fas fa-cloud group-hover:text-gray-500"></i>
                        Word Cloud
                    </a>

                    <a href="{{ route('pendaftaran-pelamar') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('pendaftaran-pelamar') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="mr-3 text-gray-400 fas fa-user-plus group-hover:text-gray-500"></i>
                        Pendaftaran Pelamar
                    </a>

                    <a href="{{ route('rekomendasi-pekerjaan') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('rekomendasi-pekerjaan') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="mr-3 text-gray-400 fas fa-briefcase group-hover:text-gray-500"></i>
                        Rekomendasi Pekerjaan
                    </a>

                    <a href="{{ route('tentang') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('tentang') ? 'bg-blue-100 text-blue-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="mr-3 text-gray-400 fas fa-info-circle group-hover:text-gray-500"></i>
                        Tentang
                    </a>

                    <!-- Mobile Manajemen Menu -->
                    <div class="space-y-1">
                        <div class="px-2 py-2 text-sm font-medium text-gray-600">
                            <i class="mr-3 text-gray-400 fas fa-cogs"></i>
                            Manajemen
                        </div>
                        <div class="pl-4 space-y-1">
                            <a href="{{ route('manajemen-perusahaan') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('manajemen-perusahaan') ? 'bg-blue-100 text-blue-900' : '' }}">
                                Perusahaan
                            </a>
                            <a href="{{ route('manajemen-lowongan') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('manajemen-lowongan') ? 'bg-blue-100 text-blue-900' : '' }}">
                                Lowongan
                            </a>
                            <a href="{{ route('data-pelamar') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('data-pelamar') ? 'bg-blue-100 text-blue-900' : '' }}">
                                Data Pelamar
                            </a>
                        </div>
                    </div>

                    <!-- Mobile Pengaturan Menu -->
                    <div class="space-y-1">
                        <div class="px-2 py-2 text-sm font-medium text-gray-600">
                            <i class="mr-3 text-gray-400 fas fa-cog"></i>
                            Pengaturan
                        </div>
                        <div class="pl-4 space-y-1">
                            <a href="{{ route('pengaturan-akun') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('pengaturan-akun') ? 'bg-blue-100 text-blue-900' : '' }}">
                                Akun Admin
                            </a>
                            <a href="{{ route('pengaturan-email') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('pengaturan-email') ? 'bg-blue-100 text-blue-900' : '' }}">
                                Template Email
                            </a>
                            <a href="{{ route('pengaturan-qr') }}" class="flex items-center py-2 pr-2 text-sm font-medium text-gray-600 rounded-md group hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('pengaturan-qr') ? 'bg-blue-100 text-blue-900' : '' }}">
                                QR Generator
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-h-screen">
            <main class="flex-1">
                <!-- Page header -->
                <div class="bg-white border-b border-gray-200 shadow-sm">
                    <div class="px-4 py-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
                        <h1 class="text-2xl font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                        <p class="mt-1 text-sm text-gray-500">@yield('page-description', 'Selamat datang di dashboard LinARK')</p>
                    </div>
                </div>

                <!-- Page content -->
                <div class="flex-1 px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 mt-auto">
                <div class="px-4 py-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div class="text-sm text-center text-gray-500">
                        <p>&copy; {{ date('Y') }} LinARK. Semua hak cipta dilindungi.</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="{{ asset('js/app.js') }}"></script>

    <!-- Sidebar functionality -->
    <script>
        // Toggle mobile sidebar
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-sidebar').classList.remove('-translate-x-full');
            document.getElementById('mobile-sidebar-overlay').classList.remove('hidden');
        });

        document.getElementById('close-mobile-sidebar').addEventListener('click', function() {
            document.getElementById('mobile-sidebar').classList.add('-translate-x-full');
            document.getElementById('mobile-sidebar-overlay').classList.add('hidden');
        });

        document.getElementById('mobile-sidebar-overlay').addEventListener('click', function() {
            document.getElementById('mobile-sidebar').classList.add('-translate-x-full');
            document.getElementById('mobile-sidebar-overlay').classList.add('hidden');
        });

        // Toggle management dropdown
        document.getElementById('management-dropdown').addEventListener('click', function() {
            const submenu = document.getElementById('management-submenu');
            submenu.classList.toggle('hidden');
        });

        // Toggle settings dropdown
        document.getElementById('settings-dropdown').addEventListener('click', function() {
            const submenu = document.getElementById('settings-submenu');
            submenu.classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>
