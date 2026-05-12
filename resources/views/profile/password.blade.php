@extends('layouts.app')
@section('title', 'Ubah Password')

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

    .password-strength {
        height: 4px;
        border-radius: 2px;
        transition: all 0.3s ease;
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
        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Ubah Password</h1>
        <p class="text-sm text-gray-500 mt-1">Perbarui password akun Anda untuk keamanan lebih baik</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 max-w-2xl content-animated">
    <form method="POST" action="{{ route('profile.password.update') }}">
        @csrf
        @method('PUT')

        {{-- Current Password --}}
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
                <i data-lucide="lock" class="w-4 h-4 text-blue-600"></i>
                Password Saat Ini <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <input type="password" name="current_password" id="current_password"
                       class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                       @error('current_password') border-red-400 @enderror">
                <button type="button" onclick="togglePassword('current_password')"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
            @error('current_password') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
        </div>

        {{-- New Password --}}
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
                <i data-lucide="key" class="w-4 h-4 text-green-600"></i>
                Password Baru <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <input type="password" name="password" id="password"
                       class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                       @error('password') border-red-400 @enderror">
                <button type="button" onclick="togglePassword('password')"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
            @error('password') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4 text-purple-600"></i>
                Konfirmasi Password Baru <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <button type="button" onclick="togglePassword('password_confirmation')"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        {{-- Info Box --}}
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 flex gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"></i>
            <p class="text-sm text-amber-800">
                Pastikan password baru Anda kuat dan mudah diingat. Anda akan diminta untuk login kembali setelah mengubah password.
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
                <i data-lucide="save" class="w-4 h-4"></i>Ubah Password
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        field.type = field.type === 'password' ? 'text' : 'password';
    }

    lucide.createIcons();
</script>
@endpush

@endsection
