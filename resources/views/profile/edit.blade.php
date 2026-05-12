@extends('layouts.app')
@section('title', 'Edit Profil')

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

    .form-input {
        transition: all 0.3s ease;
    }

    .form-input:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1), 0 0 0 1px rgba(59, 130, 246, 0.5);
    }
</style>

{{-- Header --}}
<div class="header-animated flex items-center gap-3 mb-6">
    <a href="{{ route('profile.index') }}"
       class="flex items-center gap-1 text-sm text-gray-500 hover:text-blue-700 transition hover:bg-gray-100 px-3 py-2 rounded-lg">
        <i data-lucide="chevron-left" class="w-4 h-4"></i> Kembali
    </a>
    <span class="text-gray-300">|</span>
    <div>
        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Edit Profil</h1>
        <p class="text-sm text-gray-500 mt-1">Perbarui informasi pribadi Anda</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 max-w-2xl content-animated">
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        {{-- Name --}}
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
                <i data-lucide="user" class="w-4 h-4 text-blue-600"></i>
                Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                   class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                   @error('name') border-red-400 @enderror">
            @error('name') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
        </div>

        {{-- Email --}}
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
                <i data-lucide="mail" class="w-4 h-4 text-green-600"></i>
                Email <span class="text-red-500">*</span>
            </label>
            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                   class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                   @error('email') border-red-400 @enderror">
            @error('email') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
        </div>

        {{-- Phone --}}
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
                <i data-lucide="phone" class="w-4 h-4 text-purple-600"></i>
                Nomor Telepon
            </label>
            <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}"
                   placeholder="Contoh: 08123456789"
                   class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            @error('phone') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
        </div>

        {{-- Info Box --}}
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 flex gap-3">
            <i data-lucide="info" class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5"></i>
            <p class="text-sm text-blue-800">
                Perubahan profil Anda akan disimpan secara otomatis. Pastikan semua informasi sudah benar sebelum menyimpan.
            </p>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-3 border-t border-gray-200 pt-6">
            <a href="{{ route('profile.index') }}"
               class="px-6 py-2.5 text-sm font-medium border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition flex items-center gap-2">
                <i data-lucide="x" class="w-4 h-4"></i>Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 text-sm font-medium bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition shadow-md hover:shadow-lg flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection
