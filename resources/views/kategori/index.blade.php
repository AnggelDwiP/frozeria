@extends('layouts.app')
@section('title', 'Daftar Kategori')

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

    .table-row-hover {
        transition: all 0.2s ease;
    }

    .table-row-hover:hover {
        background-color: rgba(59, 130, 246, 0.05);
        transform: scale(1.01);
    }

    .input-modern {
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
    }

    .input-modern:focus {
        background: linear-gradient(135deg, #ffffff 0%, #f3f4f6 100%);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1), 0 0 0 1px rgba(59, 130, 246, 0.5);
    }
</style>

{{-- Header --}}
<div class="header-animated flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Daftar Kategori</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola semua kategori produk Anda</p>
    </div>
    <a href="{{ route('kategori.create') }}"
       class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium px-6 py-3 rounded-xl transition shadow-lg hover:shadow-xl">
        <i data-lucide="plus" class="w-5 h-5"></i> Tambah Kategori
    </a>
</div>

{{-- Pencarian --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6 content-animated">
    <form method="GET" action="{{ route('kategori.index') }}" class="flex gap-3">
        <div class="relative flex-1 max-w-sm">
            <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
            <input type="text" name="cari" value="{{ request('cari') }}"
                   placeholder="Cari kategori..."
                   class="input-modern w-full pl-12 pr-4 py-3 text-sm border border-gray-200 rounded-xl focus:outline-none">
        </div>
        <button type="submit"
                class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium px-6 py-3 rounded-xl transition shadow-md hover:shadow-lg">
            <i data-lucide="search" class="w-4 h-4 inline mr-2"></i>Cari
        </button>
    </form>
</div>

{{-- Tabel --}}
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden content-animated">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Nama kategori</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Kode</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Lokasi Rak</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Jumlah barang</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Dibuat</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($kategoris as $kat)
                <tr class="table-row-hover">
                    <td class="px-6 py-4 font-semibold text-gray-800">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center">
                                <i data-lucide="folder" class="w-4 h-4 text-blue-600"></i>
                            </div>
                            {{ $kat->nama }}
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-block px-3 py-1 text-xs font-bold rounded-lg bg-gradient-to-r from-purple-100 to-purple-50 text-purple-700 border border-purple-200">
                            {{ $kat->kode ?? '—' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-gradient-to-r from-orange-100 to-orange-50 text-orange-700 border border-orange-200">
                            <i data-lucide="map-pin" class="w-3 h-3 inline mr-1"></i>{{ $kat->lokasi_rak }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-gradient-to-r from-green-100 to-green-50 text-green-700 border border-green-200">
                            <i data-lucide="package" class="w-3 h-3 inline mr-1"></i>{{ $kat->barangs_count }} barang
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600 text-xs">
                        <div class="flex items-center gap-1">
                            <i data-lucide="calendar" class="w-3 h-3 text-gray-400"></i>
                            {{ $kat->created_at ? $kat->created_at->format('j M Y') : '—' }}
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('kategori.edit', $kat) }}"
                               class="px-3 py-2 text-xs font-medium border border-blue-300 rounded-lg hover:bg-blue-50 hover:border-blue-400 transition text-blue-700 inline-flex items-center gap-1">
                                <i data-lucide="edit" class="w-3 h-3"></i> Edit
                            </a>
                            <button type="button"
                                    onclick="openDeleteModal('{{ route('kategori.destroy', $kat) }}', '{{ addslashes($kat->nama) }}')"
                                    class="px-3 py-2 text-xs font-medium border border-red-300 rounded-lg hover:bg-red-50 hover:border-red-400 transition text-red-700 inline-flex items-center gap-1">
                                <i data-lucide="trash-2" class="w-3 h-3"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <i data-lucide="folder-open" class="w-12 h-12 text-gray-300 mb-3"></i>
                            <p class="text-gray-500 font-medium">Belum ada kategori.</p>
                            <p class="text-gray-400 text-sm mt-1">Mulai dengan membuat kategori baru</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 text-sm font-medium text-gray-700 flex items-center gap-2">
        <i data-lucide="info" class="w-4 h-4 text-blue-600"></i>
        {{ $kategoris->count() }} kategori terdaftar
    </div>
</div>

@endsection
