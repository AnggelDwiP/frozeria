@extends('layouts.app')
@section('title', 'Detail Barang')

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

    .info-card {
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
    }
</style>

{{-- ── Header ── --}}
<div class="header-animated flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-1 text-sm text-gray-500 hover:text-blue-700 transition hover:bg-gray-100 px-3 py-2 rounded-lg">
            <i data-lucide="chevron-left" class="w-4 h-4"></i> Kembali
        </a>
        <span class="text-gray-300">|</span>
        <div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Detail Barang</h1>
            <p class="text-sm text-gray-500 mt-1">Informasi lengkap tentang {{ $barang->nama }}</p>
        </div>
    </div>

    <div class="flex gap-2">
        <a href="{{ route('barang.edit', $barang) }}"
           class="flex items-center gap-2 text-sm font-medium border border-blue-300 text-blue-700 px-4 py-2.5 rounded-xl hover:bg-blue-50 transition shadow-sm">
            <i data-lucide="pencil" class="w-4 h-4"></i> Edit
        </a>
        <button type="button"
                onclick="openDeleteModal('{{ route('barang.destroy', $barang) }}', '{{ addslashes($barang->nama) }}')"
                class="flex items-center gap-2 text-sm font-medium border border-red-300 text-red-700 px-4 py-2.5 rounded-xl hover:bg-red-50 transition shadow-sm">
            <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
        </button>
    </div>
</div>

{{-- ── Card Detail ── --}}
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 content-animated">

    {{-- Foto + Nama + Kategori --}}
    <div class="flex flex-col sm:flex-row items-start gap-6 mb-8 pb-8 border-b border-gray-200">
        {{-- Foto --}}
        <div class="flex-shrink-0 w-40 h-40 border-2 border-dashed border-gray-300 rounded-2xl overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center shadow-md">
            @if($barang->foto)
                <img src="{{ $barang->foto_url }}" alt="{{ $barang->nama }}"
                     class="w-full h-full object-cover">
            @else
                <i data-lucide="image" class="w-12 h-12 text-gray-300"></i>
            @endif
        </div>

        {{-- Nama & Kategori --}}
        <div class="flex-1">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">{{ $barang->nama }}</h2>
            
            <div class="flex flex-wrap gap-2 mb-4">
                @if($barang->kategori)
                <span class="inline-block px-4 py-2 text-sm rounded-full font-semibold bg-gradient-to-r from-blue-100 to-blue-50 text-blue-700 border border-blue-200">
                    <i data-lucide="folder" class="w-3 h-3 inline mr-1"></i>{{ $barang->kategori->nama }}
                </span>
                @endif

                {{-- Status stok --}}
                @if($barang->status_stok === 'habis')
                    <span class="inline-flex items-center gap-2 px-4 py-2 text-sm rounded-full bg-gradient-to-r from-red-100 to-red-50 text-red-700 font-semibold border border-red-200">
                        <i data-lucide="x-circle" class="w-4 h-4"></i> Stok Habis
                    </span>
                @elseif($barang->status_stok === 'menipis')
                    <span class="inline-flex items-center gap-2 px-4 py-2 text-sm rounded-full bg-gradient-to-r from-amber-100 to-amber-50 text-amber-700 font-semibold border border-amber-200">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i> Stok Menipis
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 px-4 py-2 text-sm rounded-full bg-gradient-to-r from-green-100 to-green-50 text-green-700 font-semibold border border-green-200">
                        <i data-lucide="check-circle" class="w-4 h-4"></i> Stok Aman
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Grid Info ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">

        @php
        $fields = [
            ['label' => 'Jumlah stok',   'value' => $barang->jumlah_stok . ' ' . $barang->satuan, 'icon' => 'package', 'color' => 'blue'],
            ['label' => 'Stok minimum',  'value' => $barang->stok_minimum . ' ' . $barang->satuan, 'icon' => 'alert-triangle', 'color' => 'red'],
            ['label' => 'Harga jual',    'value' => $barang->harga_jual_format, 'icon' => 'dollar-sign', 'color' => 'green'],
            ['label' => 'Harga beli',    'value' => $barang->harga_beli_format, 'icon' => 'credit-card', 'color' => 'blue'],
            ['label' => 'Berat / ukuran','value' => $barang->berat_ukuran ?: '—', 'icon' => 'weight', 'color' => 'cyan'],
            ['label' => 'Lokasi simpan', 'value' => $barang->lokasi_simpan ?: '—', 'icon' => 'map-pin', 'color' => 'pink'],
        ];
        @endphp

        @foreach($fields as $field)
        <div class="info-card border border-gray-200 rounded-xl p-4 bg-gradient-to-br from-gray-50 to-white hover:shadow-md">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-8 h-8 rounded-lg bg-{{ $field['color'] }}-100 flex items-center justify-center">
                    <i data-lucide="{{ $field['icon'] }}" class="w-4 h-4 text-{{ $field['color'] }}-600"></i>
                </div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">{{ $field['label'] }}</p>
            </div>
            <p class="text-lg font-bold text-gray-800 ml-10">{{ $field['value'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Deskripsi --}}
    @if($barang->deskripsi)
    <div class="border border-gray-200 rounded-xl p-5 bg-gradient-to-br from-indigo-50 to-white">
        <div class="flex items-center gap-2 mb-3">
            <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center">
                <i data-lucide="file-text" class="w-4 h-4 text-indigo-600"></i>
            </div>
            <p class="text-sm font-bold text-gray-700 uppercase tracking-wide">Deskripsi</p>
        </div>
        <p class="text-gray-700 leading-relaxed ml-10">{{ $barang->deskripsi }}</p>
    </div>
    @endif
</div>

@endsection
