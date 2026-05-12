@extends('layouts.app')
@section('title', 'Edit Kategori')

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

    .header-animated {
        animation: slideInDown 0.6s ease-out;
    }
</style>

{{-- Header --}}
<div class="header-animated flex items-center gap-3 mb-6">
    <a href="{{ route('kategori.index') }}"
       class="flex items-center gap-1 text-sm text-gray-500 hover:text-blue-700 transition hover:bg-gray-100 px-3 py-2 rounded-lg">
        <i data-lucide="chevron-left" class="w-4 h-4"></i> Kembali
    </a>
    <span class="text-gray-300">|</span>
    <div>
        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Edit Kategori</h1>
        <p class="text-sm text-gray-500 mt-1">Perbarui informasi kategori: {{ $kategori->nama }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 max-w-2xl">
    <form method="POST" action="{{ route('kategori.update', $kategori) }}">
        @csrf
        @method('PUT')
        @include('kategori._form')
    </form>
</div>

@endsection
