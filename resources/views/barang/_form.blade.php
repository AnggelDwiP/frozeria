{{--
    Partial: _form-barang.blade.php
    Dipakai oleh create.blade.php dan edit.blade.php
    Variable yang dibutuhkan: $barang (null untuk create), $kategoris
--}}

<style>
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

    .form-section {
        animation: slideInUp 0.6s ease-out;
    }

    .drop-zone-active {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(59, 130, 246, 0.05));
        border-color: #3b82f6;
    }

    .form-input {
        transition: all 0.3s ease;
    }

    .form-input:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1), 0 0 0 1px rgba(59, 130, 246, 0.5);
    }
</style>

{{-- Upload Foto --}}
<div class="mb-6 form-section">
    <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
        <i data-lucide="image" class="w-4 h-4 text-blue-600"></i>
        Foto barang
    </label>
    <div id="drop-zone"
         class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center cursor-pointer hover:border-blue-400 transition bg-gradient-to-br from-gray-50 to-gray-100"
         onclick="document.getElementById('foto-input').click()">

        <div id="foto-preview-wrap">
            @if(isset($barang) && $barang->foto)
                <img id="foto-preview" src="{{ $barang->foto_url }}" alt="Foto"
                     class="mx-auto max-h-48 rounded-xl mb-3 object-contain shadow-md">
            @else
                <i data-lucide="image" class="w-16 h-16 text-gray-300 mx-auto mb-3" id="foto-icon"></i>
                <img id="foto-preview" src="" alt="" class="hidden mx-auto max-h-48 rounded-xl mb-3 object-contain shadow-md">
            @endif
        </div>

        <p class="text-sm font-medium text-gray-700 mb-1">Klik untuk memilih foto, atau seret file ke sini</p>
        <p class="text-xs text-gray-500 mb-4">Format: JPG, PNG — Maks. 2 MB</p>
        <button type="button"
                class="px-5 py-2 text-sm font-medium border border-blue-300 rounded-lg text-blue-700 hover:bg-blue-50 transition">
            <i data-lucide="upload" class="w-4 h-4 inline mr-2"></i>Pilih Foto
        </button>

        <input type="file" id="foto-input" name="foto" accept="image/jpeg,image/png"
               class="hidden" onchange="previewFoto(this)">
    </div>
    @error('foto')
        <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p>
    @enderror
</div>

{{-- Nama Barang --}}
<div class="mb-6 form-section">
    <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
        <i data-lucide="tag" class="w-4 h-4 text-blue-600"></i>
        Nama barang <span class="text-red-500">*</span>
    </label>
    <input type="text" name="nama" value="{{ old('nama', $barang->nama ?? '') }}"
           class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
           @error('nama') border-red-400 @enderror">
    @error('nama') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
</div>

{{-- Kategori + Satuan --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6 form-section">
    <div>
        <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
            <i data-lucide="folder" class="w-4 h-4 text-green-600"></i>
            Kategori <span class="text-red-500">*</span>
        </label>
        <select name="kategori_id"
                class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">Pilih kategori</option>
            @foreach($kategoris as $kat)
            <option value="{{ $kat->id }}"
                {{ old('kategori_id', $barang->kategori_id ?? '') == $kat->id ? 'selected' : '' }}>
                {{ $kat->nama }}
            </option>
            @endforeach
        </select>
        @error('kategori_id') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
            <i data-lucide="box" class="w-4 h-4 text-purple-600"></i>
            Satuan <span class="text-red-500">*</span>
        </label>
        <input type="text" name="satuan" value="{{ old('satuan', $barang->satuan ?? 'pcs') }}"
               placeholder="pcs / pack / box / kg"
               class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        @error('satuan') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
    </div>
</div>

{{-- Jumlah Stok + Stok Minimum --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6 form-section">
    <div>
        <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
            <i data-lucide="package" class="w-4 h-4 text-orange-600"></i>
            Jumlah stok <span class="text-red-500">*</span>
        </label>
        <input type="number" name="jumlah_stok" min="0"
               value="{{ old('jumlah_stok', $barang->jumlah_stok ?? 0) }}"
               class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        @error('jumlah_stok') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
            <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
            Stok minimum
        </label>
        <input type="number" name="stok_minimum" min="0"
               value="{{ old('stok_minimum', $barang->stok_minimum ?? 20) }}"
               class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
    </div>
</div>

{{-- Harga Jual + Harga Beli --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6 form-section">
    <div>
        <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
            <i data-lucide="dollar-sign" class="w-4 h-4 text-green-600"></i>
            Harga jual (Rp) <span class="text-red-500">*</span>
        </label>
        <input type="number" name="harga_jual" min="0"
               value="{{ old('harga_jual', $barang->harga_jual ?? '') }}"
               class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        @error('harga_jual') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
            <i data-lucide="credit-card" class="w-4 h-4 text-blue-600"></i>
            Harga beli (Rp)
        </label>
        <input type="number" name="harga_beli" min="0"
               value="{{ old('harga_beli', $barang->harga_beli ?? '') }}"
               class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
    </div>
</div>

{{-- Berat/Ukuran + Lokasi Simpan --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6 form-section">
    <div>
        <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
            <i data-lucide="weight" class="w-4 h-4 text-cyan-600"></i>
            Berat / ukuran
        </label>
        <input type="text" name="berat_ukuran"
               value="{{ old('berat_ukuran', $barang->berat_ukuran ?? '') }}"
               placeholder="Contoh: 500 gram"
               class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
            <i data-lucide="map-pin" class="w-4 h-4 text-pink-600"></i>
            Lokasi simpan
        </label>
        <input type="text" name="lokasi_simpan"
               value="{{ old('lokasi_simpan', $barang->lokasi_simpan ?? '') }}"
               placeholder="Contoh: Rak A-3"
               class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
    </div>
</div>

{{-- Deskripsi --}}
<div class="mb-6 form-section">
    <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
        <i data-lucide="file-text" class="w-4 h-4 text-indigo-600"></i>
        Deskripsi
    </label>
    <textarea name="deskripsi" rows="4"
              class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none"
              placeholder="Tambahkan deskripsi produk...">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
</div>

{{-- Tombol --}}
<div class="flex justify-end gap-3 border-t border-gray-200 pt-6 form-section">
    <a href="{{ route('dashboard') }}"
       class="px-6 py-2.5 text-sm font-medium border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition flex items-center gap-2">
        <i data-lucide="x" class="w-4 h-4"></i>Batal
    </a>
    <button type="submit"
            class="px-6 py-2.5 text-sm font-medium bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition shadow-md hover:shadow-lg flex items-center gap-2">
        <i data-lucide="save" class="w-4 h-4"></i>Simpan Barang
    </button>
</div>

@push('scripts')
<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('foto-preview');
            const icon    = document.getElementById('foto-icon');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (icon) icon.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Drag & drop
const dropZone = document.getElementById('drop-zone');
dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('border-blue-500'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('border-blue-500'));
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('border-blue-500');
    const input = document.getElementById('foto-input');
    input.files = e.dataTransfer.files;
    previewFoto(input);
});
</script>
@endpush
