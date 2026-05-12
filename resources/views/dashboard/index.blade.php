@extends('layouts.app')
@section('title', 'Dashboard')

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

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes pulse-glow {
        0%, 100% {
            box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7);
        }
        50% {
            box-shadow: 0 0 0 10px rgba(59, 130, 246, 0);
        }
    }

    .animate-slide-down {
        animation: slideInDown 0.6s ease-out;
    }

    .animate-slide-up {
        animation: slideInUp 0.6s ease-out;
    }

    .animate-fade-in {
        animation: fadeIn 0.8s ease-out;
    }

    .stat-card-hover {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .btn-add-glow:hover {
        animation: pulse-glow 2s infinite;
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

    .badge-animated {
        transition: all 0.2s ease;
    }

    .badge-animated:hover {
        transform: scale(1.05);
    }
</style>

{{-- ── Header + Tombol Tambah ── --}}
<div class="flex items-center justify-between mb-8 animate-slide-down">
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Dashboard</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola inventori barang Anda dengan mudah</p>
    </div>
    <a href="{{ route('barang.create') }}"
       class="btn-add-glow flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium px-6 py-3 rounded-xl transition shadow-lg hover:shadow-xl">
        <i data-lucide="plus" class="w-5 h-5"></i> Tambah Barang
    </a>
</div>

{{-- ── Stat Cards ── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8 animate-slide-up">
    <x-stat-card label="Total barang"   :value="$stats['total_barang']"   icon="package"      color="blue"   />
    <x-stat-card label="Total kategori" :value="$stats['total_kategori']" icon="tag"          color="green"  />
    <x-stat-card label="Stok menipis"   :value="$stats['stok_menipis']"   icon="alert-triangle" color="yellow" />
    <x-stat-card label="Stok habis"     :value="$stats['stok_habis']"     icon="package-x"    color="red"    />
</div>

{{-- ── Filter & Pencarian ── --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6 animate-fade-in">
    <form method="GET" action="{{ route('dashboard') }}"
          class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
            <input type="text" name="cari" value="{{ request('cari') }}"
                   placeholder="Cari nama barang..."
                   class="input-modern w-full pl-12 pr-4 py-3 text-sm border border-gray-200 rounded-xl focus:outline-none">
        </div>

        <select name="kategori_id"
                onchange="this.form.submit()"
                class="input-modern text-sm border border-gray-200 rounded-xl px-4 py-3 focus:outline-none bg-white cursor-pointer">
            <option value="">Semua kategori</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat->id }}"
                    {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                    {{ $kat->nama }}
                </option>
            @endforeach
        </select>

        <button type="submit"
                class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium px-6 py-3 rounded-xl transition shadow-md hover:shadow-lg">
            <i data-lucide="search" class="w-4 h-4 inline mr-2"></i>Cari
        </button>

        @if(request('cari') || request('kategori_id'))
        <a href="{{ route('dashboard') }}"
           class="border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium px-6 py-3 rounded-xl transition text-center">
            <i data-lucide="x" class="w-4 h-4 inline mr-2"></i>Reset
        </a>
        @endif
    </form>
</div>

{{-- ── Tabel Barang ── --}}
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden animate-fade-in">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Gambar</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Nama barang</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Kategori</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Rak</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Stok</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Satuan</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Harga jual</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($barangs as $barang)
                <tr class="table-row-hover">
                    {{-- Gambar --}}
                    <td class="px-6 py-4">
                        <div class="w-16 h-16 rounded-lg overflow-hidden shadow-md border border-gray-200 bg-gray-100 flex items-center justify-center">
                            @if($barang->foto)
                                <img src="{{ $barang->foto_url }}" 
                                     alt="{{ $barang->nama }}"
                                     class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="flex flex-col items-center justify-center w-full h-full bg-gradient-to-br from-gray-200 to-gray-300">
                                    <i data-lucide="image-off" class="w-6 h-6 text-gray-500"></i>
                                    <span class="text-xs text-gray-500 mt-1">No image</span>
                                </div>
                            @endif
                        </div>
                    </td>

                    {{-- Nama --}}
                    <td class="px-6 py-4 font-semibold text-gray-800">{{ $barang->nama }}</td>

                    {{-- Kategori badge --}}
                    <td class="px-6 py-4">
                        @if($barang->kategori)
                        <span class="badge-animated inline-block px-3 py-1 text-xs rounded-full font-semibold bg-gradient-to-r from-blue-100 to-blue-50 text-blue-700 border border-blue-200">
                            {{ $barang->kategori->nama }}
                        </span>
                        @else
                        <span class="text-gray-400 text-xs">—</span>
                        @endif
                    </td>

                    {{-- Rak (Lokasi Simpan) --}}
                    <td class="px-6 py-4">
                        <span class="inline-block px-3 py-1 text-xs font-bold rounded-lg bg-gradient-to-r from-orange-100 to-orange-50 text-orange-700 border border-orange-200">
                            <i data-lucide="map-pin" class="w-3 h-3 inline mr-1"></i>{{ $barang->lokasi_simpan ?? '—' }}
                        </span>
                    </td>

                    {{-- Stok dengan warna status dan badge --}}
                    <td class="px-6 py-4">
                        @if($barang->jumlah_stok === 0)
                            <span class="inline-block px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-700 border border-red-200">
                                {{ $barang->jumlah_stok }} <i data-lucide="alert-circle" class="w-3 h-3 inline ml-1"></i>
                            </span>
                        @elseif($barang->jumlah_stok < 20)
                            <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700 border border-amber-200">
                                {{ $barang->jumlah_stok }} <i data-lucide="alert-triangle" class="w-3 h-3 inline ml-1"></i>
                            </span>
                        @else
                            <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700 border border-green-200">
                                {{ $barang->jumlah_stok }} <i data-lucide="check-circle" class="w-3 h-3 inline ml-1"></i>
                            </span>
                        @endif
                    </td>

                    <td class="px-6 py-4 text-gray-600">{{ $barang->satuan }}</td>

                    {{-- Harga --}}
                    <td class="px-6 py-4 font-semibold text-gray-800">{{ $barang->harga_jual_format }}</td>

                    {{-- Aksi --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('barang.show', $barang) }}"
                               class="px-3 py-2 text-xs font-medium border border-gray-300 rounded-lg hover:bg-gray-100 hover:border-gray-400 transition text-gray-700 inline-flex items-center gap-1">
                                <i data-lucide="eye" class="w-3 h-3"></i> Detail
                            </a>
                            <a href="{{ route('barang.edit', $barang) }}"
                               class="px-3 py-2 text-xs font-medium border border-blue-300 rounded-lg hover:bg-blue-50 hover:border-blue-400 transition text-blue-700 inline-flex items-center gap-1">
                                <i data-lucide="edit" class="w-3 h-3"></i> Edit
                            </a>
                            <button type="button"
                                    onclick="openDeleteModal('{{ route('barang.destroy', $barang) }}', '{{ addslashes($barang->nama) }}')"
                                    class="px-3 py-2 text-xs font-medium border border-red-300 rounded-lg hover:bg-red-50 hover:border-red-400 transition text-red-700 inline-flex items-center gap-1">
                                <i data-lucide="trash-2" class="w-3 h-3"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <i data-lucide="package-x" class="w-12 h-12 text-gray-300 mb-3"></i>
                            <p class="text-gray-500 font-medium">Tidak ada barang ditemukan.</p>
                            <p class="text-gray-400 text-sm mt-1">Coba ubah filter atau tambahkan barang baru</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer tabel: info + pagination --}}
    <div class="flex flex-col sm:flex-row items-center justify-between px-6 py-4 border-t border-gray-100 bg-gray-50">
        <p class="text-sm text-gray-600 font-medium">
            <span class="text-blue-600 font-bold">{{ $barangs->firstItem() }}–{{ $barangs->lastItem() }}</span>
            dari <span class="text-blue-600 font-bold">{{ $barangs->total() }}</span> barang
        </p>
        <div class="text-sm mt-3 sm:mt-0">
            {{ $barangs->links() }}
        </div>
    </div>
</div>

@endsection
