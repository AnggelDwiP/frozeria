@extends('layouts.app')
@section('title', 'Bantuan')

@section('content')

<style>
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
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

    .guide-card {
        animation: slideInUp 0.6s ease-out;
        transition: all 0.3s ease;
    }

    .guide-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    }

    .step-number {
        transition: all 0.3s ease;
    }

    .guide-card:hover .step-number {
        transform: scale(1.1);
    }

    .header-title {
        animation: slideInLeft 0.6s ease-out;
    }
</style>

{{-- Header --}}
<div class="header-title mb-8">
    <div class="flex items-center gap-3 mb-2">
        <div class="w-1 h-8 bg-gradient-to-b from-blue-600 to-blue-400 rounded-full"></div>
        <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Panduan Penggunaan</h1>
    </div>
    <p class="text-gray-600 ml-4">Pelajari cara menggunakan sistem manajemen inventori Frozeria dengan mudah</p>
</div>

{{-- Panduan --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

    {{-- Cara tambah barang --}}
    <div class="guide-card bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center">
                <i data-lucide="package-plus" class="w-6 h-6 text-blue-600"></i>
            </div>
            <h2 class="font-bold text-gray-800 text-lg">Tambah Barang Baru</h2>
        </div>
        <ol class="space-y-3">
            <li class="flex gap-4 text-sm text-gray-700">
                <span class="step-number flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white text-xs flex items-center justify-center font-bold shadow-md">1</span>
                <span>Buka halaman <strong>Dashboard</strong>, klik tombol <strong>+ Tambah Barang</strong> di kanan atas.</span>
            </li>
            <li class="flex gap-4 text-sm text-gray-700">
                <span class="step-number flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white text-xs flex items-center justify-center font-bold shadow-md">2</span>
                <span>Unggah foto barang (opsional), lalu isi formulir: nama, kategori, satuan, jumlah stok, harga, dan lainnya.</span>
            </li>
            <li class="flex gap-4 text-sm text-gray-700">
                <span class="step-number flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white text-xs flex items-center justify-center font-bold shadow-md">3</span>
                <span>Klik <strong>Simpan Barang</strong>. Barang akan muncul di daftar dashboard.</span>
            </li>
        </ol>
    </div>

    {{-- Cara update stok --}}
    <div class="guide-card bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-100 to-green-50 flex items-center justify-center">
                <i data-lucide="refresh-cw" class="w-6 h-6 text-green-600"></i>
            </div>
            <h2 class="font-bold text-gray-800 text-lg">Update Stok Barang</h2>
        </div>
        <ol class="space-y-3">
            <li class="flex gap-4 text-sm text-gray-700">
                <span class="step-number flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-green-500 to-green-600 text-white text-xs flex items-center justify-center font-bold shadow-md">1</span>
                <span>Temukan barang di dashboard menggunakan kolom pencarian atau filter kategori.</span>
            </li>
            <li class="flex gap-4 text-sm text-gray-700">
                <span class="step-number flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-green-500 to-green-600 text-white text-xs flex items-center justify-center font-bold shadow-md">2</span>
                <span>Klik tombol <strong>Edit</strong> pada baris barang tersebut.</span>
            </li>
            <li class="flex gap-4 text-sm text-gray-700">
                <span class="step-number flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-green-500 to-green-600 text-white text-xs flex items-center justify-center font-bold shadow-md">3</span>
                <span>Ubah nilai <strong>Jumlah stok</strong> sesuai kondisi saat ini, lalu klik <strong>Simpan Barang</strong>.</span>
            </li>
        </ol>
    </div>

    {{-- Cara kelola kategori --}}
    <div class="guide-card bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-100 to-purple-50 flex items-center justify-center">
                <i data-lucide="tag" class="w-6 h-6 text-purple-600"></i>
            </div>
            <h2 class="font-bold text-gray-800 text-lg">Kelola Kategori</h2>
        </div>
        <ol class="space-y-3">
            <li class="flex gap-4 text-sm text-gray-700">
                <span class="step-number flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-purple-600 text-white text-xs flex items-center justify-center font-bold shadow-md">1</span>
                <span>Buka halaman <strong>Kategori</strong> dari navigasi atas.</span>
            </li>
            <li class="flex gap-4 text-sm text-gray-700">
                <span class="step-number flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-purple-600 text-white text-xs flex items-center justify-center font-bold shadow-md">2</span>
                <span>Tambah, edit, atau hapus kategori sesuai kebutuhan toko.</span>
            </li>
            <li class="flex gap-4 text-sm text-gray-700">
                <span class="step-number flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-purple-600 text-white text-xs flex items-center justify-center font-bold shadow-md">3</span>
                <span>Menghapus kategori <strong>tidak akan menghapus barang</strong> — barang akan menjadi tidak berkategori.</span>
            </li>
        </ol>
    </div>

    {{-- Info tambahan --}}
    <div class="guide-card bg-gradient-to-br from-amber-50 to-orange-50 border-2 border-amber-200 rounded-2xl p-6 flex flex-col justify-center">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
                <i data-lucide="lightbulb" class="w-6 h-6 text-amber-600"></i>
            </div>
            <div>
                <h3 class="font-bold text-amber-900 mb-2">Tips Satuan Barang</h3>
                <p class="text-sm text-amber-800">
                    Satuan barang diisi bebas sesuai kebutuhan — misalnya: <strong>pcs</strong>, <strong>pack</strong>,
                    <strong>box</strong>, <strong>kg</strong>, <strong>liter</strong>, dan lain-lain.
                </p>
            </div>
        </div>
    </div>

</div>

{{-- ── Informasi Developer ── --}}
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
    <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-gray-100">
        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center">
            <i data-lucide="user-circle" class="w-6 h-6 text-blue-600"></i>
        </div>
        <h2 class="font-bold text-gray-800 text-xl">Informasi Developer</h2>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="p-4 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 hover:shadow-md transition">
            <p class="text-blue-600 text-xs font-semibold uppercase tracking-wide mb-2">Nama</p>
            <p class="text-gray-800 font-bold text-lg">Anggel Dwi Pramita</p>
        </div>
        
        <div class="p-4 rounded-xl bg-gradient-to-br from-green-50 to-green-100 border border-green-200 hover:shadow-md transition">
            <p class="text-green-600 text-xs font-semibold uppercase tracking-wide mb-2">NIM</p>
            <p class="text-gray-800 font-bold text-lg">2241760019</p>
        </div>
        
        <div class="p-4 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 hover:shadow-md transition">
            <p class="text-purple-600 text-xs font-semibold uppercase tracking-wide mb-2">Kelas</p>
            <p class="text-gray-800 font-bold text-lg">SIB 4E</p>
        </div>
        
        <div class="p-4 rounded-xl bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200 hover:shadow-md transition">
            <p class="text-orange-600 text-xs font-semibold uppercase tracking-wide mb-2">Email</p>
            <p class="text-gray-800 font-bold text-lg">pramitaanggel@gmail.com</p>
        </div>
        
        <div class="p-4 rounded-xl bg-gradient-to-br from-pink-50 to-pink-100 border border-pink-200 hover:shadow-md transition">
            <p class="text-pink-600 text-xs font-semibold uppercase tracking-wide mb-2">Nomor Telepon</p>
            <p class="text-gray-800 font-bold text-lg">089518422668</p>
        </div>
        
        <div class="p-4 rounded-xl bg-gradient-to-br from-cyan-50 to-cyan-100 border border-cyan-200 hover:shadow-md transition">
            <p class="text-cyan-600 text-xs font-semibold uppercase tracking-wide mb-2">Alamat</p>
            <p class="text-gray-800 font-bold text-lg">Dkh. Buyanan, Ds. Sidorejo, Kec. Sukorejo, Kab. Ponorogo</p>
        </div>
    </div>
</div>

@endsection
