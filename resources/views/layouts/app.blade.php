<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/bara.png') }}">
    <title>{{ $title ?? 'GKM Booking - Fakultas Ilmu Komputer Universitas Brawijaya' }}</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        filkom: {
                            blue: '#1d4f9f',
                            dark: '#0f2e63',
                            orange: '#f47b20',
                            bg: '#f3f6fc'
                        }
                    }
                }
            }
        }
    </script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @yield('styles')
</head>
<body class="bg-[#f3f6fc] font-sans min-h-screen flex flex-col justify-between">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Left: Bara image + GKM Booking -->
                <div class="flex items-center space-x-3">
                    <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center space-x-2.5 group">
                        <img src="{{ asset('images/bara.png') }}" alt="Bara FILKOM UB" style="height: 44px; width: auto; background: transparent !important;" class="bara-img">
                        <div class="flex flex-col">
                            <span class="text-lg font-black tracking-tight leading-tight">
                                <span class="text-[#1d4f9f]">GKM</span> <span class="text-[#f47b20]">Booking</span>
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">
                                @if(auth()->check() && auth()->user()->role === 'admin') Admin Portal @else FILKOM UB @endif
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Center/Right Navigation links -->
                <div class="hidden md:flex items-center space-x-1 lg:space-x-3">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#1d4f9f] text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fa-solid fa-chart-pie mr-1.5"></i> Dashboard
                            </a>
                            <a href="{{ route('admin.approvals') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.approvals*') ? 'bg-[#1d4f9f] text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fa-solid fa-clipboard-check mr-1.5"></i> Persetujuan
                            </a>
                            <a href="{{ route('admin.rooms') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.rooms*') ? 'bg-[#1d4f9f] text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fa-solid fa-door-open mr-1.5"></i> Kelola Ruangan
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-[#1d4f9f] text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fa-solid fa-house mr-1.5"></i> Dashboard
                            </a>
                            <a href="{{ route('student.rooms') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('student.rooms*') ? 'bg-[#1d4f9f] text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fa-solid fa-door-open mr-1.5"></i> Daftar Ruangan
                            </a>
                            <a href="{{ route('student.history') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('student.history*') ? 'bg-[#1d4f9f] text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fa-solid fa-clock-rotate-left mr-1.5"></i> Riwayat & Status
                            </a>
                            <a href="{{ route('student.profile') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('student.profile*') ? 'bg-[#1d4f9f] text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fa-solid fa-user mr-1.5"></i> Profil
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- User / Logout -->
                <div class="flex items-center space-x-3">
                    @auth
                        <div class="hidden sm:flex flex-col text-right">
                            <span class="text-sm font-bold text-gray-800">{{ auth()->user()->name }}</span>
                            <span class="text-xs text-gray-500">
                                @if(auth()->user()->role === 'admin') Administrator @else NIM: {{ auth()->user()->nim }} @endif
                            </span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 px-3.5 py-2 rounded-xl text-sm font-semibold transition flex items-center">
                                <i class="fa-solid fa-right-from-bracket mr-1.5"></i> Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-[#1d4f9f] text-white hover:bg-[#163d7d] px-4 py-2 rounded-xl text-sm font-semibold transition">Masuk</a>
                    @endauth
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" class="md:hidden p-2 rounded-xl text-gray-600 hover:bg-gray-100 focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-gray-200 px-4 pt-2 pb-4 space-y-1">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-xl text-base font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-[#1d4f9f] text-white' : 'text-gray-700 hover:bg-gray-100' }}">Dashboard</a>
                    <a href="{{ route('admin.approvals') }}" class="block px-3 py-2 rounded-xl text-base font-semibold {{ request()->routeIs('admin.approvals*') ? 'bg-[#1d4f9f] text-white' : 'text-gray-700 hover:bg-gray-100' }}">Persetujuan</a>
                    <a href="{{ route('admin.rooms') }}" class="block px-3 py-2 rounded-xl text-base font-semibold {{ request()->routeIs('admin.rooms*') ? 'bg-[#1d4f9f] text-white' : 'text-gray-700 hover:bg-gray-100' }}">Kelola Ruangan</a>
                @else
                    <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-xl text-base font-semibold {{ request()->routeIs('dashboard') ? 'bg-[#1d4f9f] text-white' : 'text-gray-700 hover:bg-gray-100' }}">Dashboard</a>
                    <a href="{{ route('student.rooms') }}" class="block px-3 py-2 rounded-xl text-base font-semibold {{ request()->routeIs('student.rooms*') ? 'bg-[#1d4f9f] text-white' : 'text-gray-700 hover:bg-gray-100' }}">Daftar Ruangan</a>
                    <a href="{{ route('student.history') }}" class="block px-3 py-2 rounded-xl text-base font-semibold {{ request()->routeIs('student.history*') ? 'bg-[#1d4f9f] text-white' : 'text-gray-700 hover:bg-gray-100' }}">Riwayat & Status</a>
                    <a href="{{ route('student.profile') }}" class="block px-3 py-2 rounded-xl text-base font-semibold {{ request()->routeIs('student.profile*') ? 'bg-[#1d4f9f] text-white' : 'text-gray-700 hover:bg-gray-100' }}">Profil</a>
                @endif
            @endauth
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div id="toast-success" class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-xl shadow-sm flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xl mr-3"></i>
                    <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
                </div>
                <button onclick="document.getElementById('toast-success').remove()" class="text-emerald-500 hover:text-emerald-700"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        @if($errors->any())
            <div id="toast-error" class="mb-6 bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-xl shadow-sm">
                <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center">
                        <i class="fa-solid fa-triangle-exclamation text-rose-500 text-xl mr-3"></i>
                        <p class="text-sm font-bold text-rose-800">Terjadi kesalahan pada input Anda:</p>
                    </div>
                    <button onclick="document.getElementById('toast-error').remove()" class="text-rose-500 hover:text-rose-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <ul class="list-disc list-inside text-sm text-rose-700 pl-7">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12 py-6 text-center text-sm text-gray-500">
        <div class="max-w-7xl mx-auto px-4">
            <p>&copy; {{ date('Y') }} <strong>GKM FILKOM UB</strong> (Gugus Keamanan Maklumat / Fasilitas Fakultas Ilmu Komputer Universitas Brawijaya). All rights reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts')
</body>
</html>
