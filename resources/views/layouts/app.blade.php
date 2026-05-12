<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Frozeria Stok — @yield('title', 'Dashboard')</title>

    {{-- Tailwind CSS CDN (untuk kemudahan, ganti ke Vite jika sudah setup) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#1e40af', light: '#3b82f6', dark: '#1e3a8a' },
                        danger:  '#dc2626',
                    }
                }
            }
        }
    </script>

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .badge-ayam     { background:#fef9c3; color:#713f12; }
        .badge-seafood  { background:#e0f2fe; color:#0c4a6e; }
        .badge-sapi     { background:#fce7f3; color:#831843; }
        .badge-sayuran  { background:#dcfce7; color:#14532d; }
        .badge-siapsaji { background:#ede9fe; color:#4c1d95; }

        /* Navbar Animations */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
            }
            50% {
                box-shadow: 0 0 30px rgba(59, 130, 246, 0.5);
            }
        }

        .navbar-animated {
            animation: slideDown 0.6s ease-out;
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after {
            width: 80%;
        }

        .nav-link.active {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.85));
            color: #1e40af;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .brand-glow {
            animation: glow 3s ease-in-out infinite;
        }

        .flash-message-enter {
            animation: slideDown 0.4s ease-out;
        }

        /* Profile Dropdown */
        .profile-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            z-index: 50;
            min-width: 280px;
            margin-top: 0.5rem;
            animation: slideDown 0.3s ease-out;
        }

        .profile-dropdown.active {
            display: block;
        }

        .profile-menu-item {
            transition: all 0.2s ease;
        }

        .profile-menu-item:hover {
            background-color: #f3f4f6;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 16px;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen font-sans">

{{-- ── Navbar ── --}}
<nav class="navbar-animated bg-gradient-to-r from-blue-700 via-blue-800 to-blue-900 text-white shadow-2xl border-b-4 border-blue-500 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            {{-- Brand --}}
            <a href="{{ route('dashboard') }}"
               class="brand-glow flex items-center gap-2 font-bold text-2xl tracking-wider hover:scale-105 transition-transform duration-300">
                <div class="bg-white rounded-lg p-2 shadow-lg">
                    <i data-lucide="snowflake" class="w-6 h-6 text-blue-700"></i>
                </div>
                <span class="bg-gradient-to-r from-white to-blue-100 bg-clip-text text-transparent">Frozeria</span>
            </a>

            {{-- Nav links + Profile (Right Side) --}}
            <div class="hidden md:flex items-center gap-1 ml-auto">
                <a href="{{ route('dashboard') }}"
                   class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active' : 'hover:bg-blue-600' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 inline mr-2"></i>Dashboard
                </a>

                <a href="{{ route('kategori.index') }}"
                   class="nav-link text-white {{ request()->routeIs('kategori.*') ? 'active' : 'hover:bg-blue-600' }}">
                    <i data-lucide="tag" class="w-4 h-4 inline mr-2"></i>Kategori
                </a>

                <a href="{{ route('bantuan') }}"
                   class="nav-link text-white {{ request()->routeIs('bantuan') ? 'active' : 'hover:bg-blue-600' }}">
                    <i data-lucide="help-circle" class="w-4 h-4 inline mr-2"></i>Bantuan
                </a>

                {{-- Divider --}}
                <div class="w-px h-6 bg-blue-500 mx-2"></div>

                {{-- Profile Button --}}
                <div class="relative">
                    <button onclick="document.getElementById('profile-dropdown').classList.toggle('active')"
                            class="flex items-center gap-2 hover:bg-blue-600 px-3 py-2 rounded-lg transition">
                        <div class="profile-avatar">
                            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                        </div>
                        <div class="text-left hidden sm:block">
                            <p class="text-sm font-semibold text-white">{{ auth()->user()->name ?? 'User' }}</p>
                            <p class="text-xs text-blue-100">Admin</p>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-white"></i>
                    </button>

                    {{-- Profile Dropdown Menu --}}
                    <div id="profile-dropdown" class="profile-dropdown">
                        {{-- User Info Header --}}
                        <div class="px-4 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-blue-100">
                            <div class="flex items-center gap-3">
                                <div class="profile-avatar" style="width: 48px; height: 48px; font-size: 20px;">
                                    {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ auth()->user()->name ?? 'User' }}</p>
                                    <p class="text-xs text-gray-600">{{ auth()->user()->email ?? 'user@example.com' }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Menu Items --}}
                        <div class="py-2">
                            <a href="{{ route('profile.index') }}" class="profile-menu-item flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:text-blue-600">
                                <i data-lucide="user" class="w-4 h-4"></i>
                                <span class="text-sm font-medium">Profil Saya</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="profile-menu-item flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:text-blue-600">
                                <i data-lucide="settings" class="w-4 h-4"></i>
                                <span class="text-sm font-medium">Pengaturan</span>
                            </a>
                            <a href="{{ route('profile.password') }}" class="profile-menu-item flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:text-blue-600">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                                <span class="text-sm font-medium">Ubah Password</span>
                            </a>
                        </div>

                        {{-- Divider --}}
                        <div class="border-t border-gray-100"></div>

                        {{-- Logout --}}
                        <div class="py-2">
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="profile-menu-item w-full flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    <span class="text-sm font-medium">Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mobile menu button --}}
            <button class="md:hidden text-white hover:bg-blue-600 p-2 rounded-lg transition"
                    onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="hidden md:hidden pb-4 border-t border-blue-600">
            <a href="{{ route('dashboard') }}"
               class="nav-link block text-white {{ request()->routeIs('dashboard') ? 'active' : 'hover:bg-blue-600' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4 inline mr-2"></i>Dashboard
            </a>
            <a href="{{ route('kategori.index') }}"
               class="nav-link block text-white {{ request()->routeIs('kategori.*') ? 'active' : 'hover:bg-blue-600' }}">
                <i data-lucide="tag" class="w-4 h-4 inline mr-2"></i>Kategori
            </a>
            <a href="{{ route('bantuan') }}"
               class="nav-link block text-white {{ request()->routeIs('bantuan') ? 'active' : 'hover:bg-blue-600' }}">
                <i data-lucide="help-circle" class="w-4 h-4 inline mr-2"></i>Bantuan
            </a>

            {{-- Mobile Profile Section --}}
            <div class="border-t border-blue-600 mt-4 pt-4">
                <div class="px-4 py-3 bg-blue-600 rounded-lg mb-3">
                    <div class="flex items-center gap-3">
                        <div class="profile-avatar">
                            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">{{ auth()->user()->name ?? 'User' }}</p>
                            <p class="text-xs text-blue-100">{{ auth()->user()->email ?? 'user@example.com' }}</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('profile.index') }}" class="flex items-center gap-2 text-white hover:bg-blue-600 px-3 py-2 rounded-lg transition text-sm">
                    <i data-lucide="user" class="w-4 h-4"></i>Profil Saya
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 text-white hover:bg-blue-600 px-3 py-2 rounded-lg transition text-sm">
                    <i data-lucide="settings" class="w-4 h-4"></i>Pengaturan
                </a>
                <a href="{{ route('profile.password') }}" class="flex items-center gap-2 text-white hover:bg-blue-600 px-3 py-2 rounded-lg transition text-sm">
                    <i data-lucide="lock" class="w-4 h-4"></i>Ubah Password
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 text-red-300 hover:bg-red-600 hover:text-white px-3 py-2 rounded-lg transition text-sm font-medium">
                        <i data-lucide="log-out" class="w-4 h-4"></i>Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

{{-- ── Flash Messages ── --}}
@if(session('success'))
<div class="max-w-7xl mx-auto px-4 mt-6">
    <div class="flash-message-enter flex items-center gap-3 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-800 text-sm px-5 py-4 rounded-lg shadow-lg relative"
         id="flash-msg">
        <div class="flex-shrink-0">
            <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
        </div>
        <div class="flex-1">
            <p class="font-semibold">Berhasil!</p>
            <p class="text-green-700 text-xs mt-0.5">{{ session('success') }}</p>
        </div>
        <button onclick="document.getElementById('flash-msg').remove()"
                class="text-green-600 hover:text-green-900 transition">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>
</div>
@endif

@if(session('error'))
<div class="max-w-7xl mx-auto px-4 mt-6">
    <div class="flash-message-enter flex items-center gap-3 bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 text-red-800 text-sm px-5 py-4 rounded-lg shadow-lg relative">
        <div class="flex-shrink-0">
            <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
        </div>
        <div class="flex-1">
            <p class="font-semibold">Terjadi Kesalahan!</p>
            <p class="text-red-700 text-xs mt-0.5">{{ session('error') }}</p>
        </div>
        <button onclick="this.parentElement.remove()"
                class="text-red-600 hover:text-red-900 transition">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>
</div>
@endif

{{-- ── Content ── --}}
<main class="max-w-7xl mx-auto px-4 py-6">
    @yield('content')
</main>

{{-- ── Modal Hapus Global ── --}}
@include('components.modal-hapus')

{{-- Init Lucide --}}
<script>lucide.createIcons();</script>

{{-- Profile Dropdown Close on Outside Click --}}
<script>
    document.addEventListener('click', function(event) {
        const profileDropdown = document.getElementById('profile-dropdown');
        const profileButton = event.target.closest('button[onclick*="profile-dropdown"]');
        
        if (!profileButton && profileDropdown && profileDropdown.classList.contains('active')) {
            profileDropdown.classList.remove('active');
        }
    });
</script>

@stack('scripts')
</body>
</html>
