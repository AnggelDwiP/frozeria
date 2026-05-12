@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')

<style>
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .header-animated {
        animation: slideInDown 0.6s ease-out;
    }

    .content-animated {
        animation: slideInUp 0.6s ease-out;
    }

    .profile-card {
        transition: all 0.3s ease;
    }

    .profile-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    }

    .avatar-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #60a5fa);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 48px;
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
    }

    .info-field {
        transition: all 0.3s ease;
    }

    .info-field:hover {
        background-color: #f9fafb;
    }
</style>

{{-- Header --}}
<div class="header-animated flex items-center gap-3 mb-8">
    <a href="{{ route('dashboard') }}"
       class="flex items-center gap-1 text-sm text-gray-500 hover:text-blue-700 transition hover:bg-gray-100 px-3 py-2 rounded-lg">
        <i data-lucide="chevron-left" class="w-4 h-4"></i> Kembali
    </a>
    <span class="text-gray-300">|</span>
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Profil Saya</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola informasi akun Anda</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Profile Card --}}
    <div class="lg:col-span-1 content-animated">
        <div class="profile-card bg-white rounded-2xl shadow-lg border border-gray-100 p-8 text-center">
            {{-- Avatar --}}
            <div class="flex justify-center mb-6">
                <div class="avatar-large">
                    {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                </div>
            </div>

            {{-- User Info --}}
            <h2 class="text-2xl font-bold text-gray-900 mb-1">{{ auth()->user()->name ?? 'User' }}</h2>
            <p class="text-gray-600 text-sm mb-4">{{ auth()->user()->email ?? 'user@example.com' }}</p>

            {{-- Status Badge --}}
            <div class="inline-block px-4 py-2 bg-gradient-to-r from-green-100 to-green-50 text-green-700 text-xs font-semibold rounded-full border border-green-200 mb-6">
                <i data-lucide="check-circle" class="w-3 h-3 inline mr-1"></i>Akun Aktif
            </div>

            {{-- Action Buttons --}}
            <div class="space-y-2">
                <a href="{{ route('profile.edit') }}"
                   class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium px-4 py-3 rounded-xl transition shadow-md hover:shadow-lg">
                    <i data-lucide="edit" class="w-4 h-4"></i>Edit Profil
                </a>
                <a href="{{ route('profile.password') }}"
                   class="w-full flex items-center justify-center gap-2 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium px-4 py-3 rounded-xl transition">
                    <i data-lucide="lock" class="w-4 h-4"></i>Ubah Password
                </a>
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 border border-red-300 text-red-700 hover:bg-red-50 font-medium px-4 py-3 rounded-xl transition">
                        <i data-lucide="log-out" class="w-4 h-4"></i>Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Profile Details --}}
    <div class="lg:col-span-2 content-animated">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                <i data-lucide="user" class="w-5 h-5 text-blue-600"></i>
                Informasi Pribadi
            </h3>

            <div class="space-y-4">
                {{-- Name --}}
                <div class="info-field border border-gray-200 rounded-xl p-4 hover:border-blue-300">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Nama Lengkap</p>
                    <p class="text-lg font-semibold text-gray-800">{{ auth()->user()->name ?? 'Belum diisi' }}</p>
                </div>

                {{-- Email --}}
                <div class="info-field border border-gray-200 rounded-xl p-4 hover:border-blue-300">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Email</p>
                    <p class="text-lg font-semibold text-gray-800">{{ auth()->user()->email ?? 'Belum diisi' }}</p>
                </div>

                {{-- Phone (if available) --}}
                <div class="info-field border border-gray-200 rounded-xl p-4 hover:border-blue-300">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Nomor Telepon</p>
                    <p class="text-lg font-semibold text-gray-800">{{ auth()->user()->phone ?? 'Belum diisi' }}</p>
                </div>

                {{-- Account Created --}}
                <div class="info-field border border-gray-200 rounded-xl p-4 hover:border-blue-300">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Akun Dibuat</p>
                    <p class="text-lg font-semibold text-gray-800">
                        <i data-lucide="calendar" class="w-4 h-4 inline mr-2 text-blue-600"></i>
                        {{ auth()->user()->created_at ? auth()->user()->created_at->format('d M Y') : 'Tidak diketahui' }}
                    </p>
                </div>

                {{-- Last Updated --}}
                <div class="info-field border border-gray-200 rounded-xl p-4 hover:border-blue-300">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Terakhir Diperbarui</p>
                    <p class="text-lg font-semibold text-gray-800">
                        <i data-lucide="clock" class="w-4 h-4 inline mr-2 text-blue-600"></i>
                        {{ auth()->user()->updated_at ? auth()->user()->updated_at->format('d M Y H:i') : 'Tidak diketahui' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
