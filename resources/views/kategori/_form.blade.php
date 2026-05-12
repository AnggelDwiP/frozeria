{{-- Partial: _form-kategori.blade.php --}}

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

    .form-input {
        transition: all 0.3s ease;
    }

    .form-input:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1), 0 0 0 1px rgba(59, 130, 246, 0.5);
    }
</style>

<div class="mb-6 form-section">
    <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
        <i data-lucide="folder" class="w-4 h-4 text-blue-600"></i>
        Nama kategori <span class="text-red-500">*</span>
    </label>
    <input type="text" name="nama"
           value="{{ old('nama', $kategori->nama ?? '') }}"
           placeholder="Contoh: Ayam"
           class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
           @error('nama') border-red-400 @enderror">
    @error('nama') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
</div>

<div class="mb-6 form-section">
    <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
        <i data-lucide="tag" class="w-4 h-4 text-green-600"></i>
        Kode kategori <span class="text-red-500">*</span>
    </label>
    <div class="relative">
        <input type="text" name="kode"
               value="{{ old('kode', $kategori->kode ?? '') }}"
               placeholder="Contoh: AYM (untuk Ayam)"
               maxlength="10"
               class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 uppercase
               @error('kode') border-red-400 @enderror">
        <p class="text-gray-500 text-xs mt-2">
            <i data-lucide="info" class="w-3 h-3 inline"></i>
            Kode digunakan untuk penentuan lokasi rak otomatis. Contoh: AYM-A-1
        </p>
    </div>
    @error('kode') <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p> @enderror
</div>

<div class="mb-6 form-section">
    <label class="block text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
        <i data-lucide="file-text" class="w-4 h-4 text-indigo-600"></i>
        Deskripsi <span class="text-gray-400 text-xs font-normal">(opsional)</span>
    </label>
    <textarea name="deskripsi" rows="4"
              placeholder="Produk berbahan dasar ayam beku..."
              class="form-input w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
</div>

<div class="flex justify-end gap-3 border-t border-gray-200 pt-6 form-section">
    <a href="{{ route('kategori.index') }}"
       class="px-6 py-2.5 text-sm font-medium border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition flex items-center gap-2">
        <i data-lucide="x" class="w-4 h-4"></i>Batal
    </a>
    <button type="submit"
            class="px-6 py-2.5 text-sm font-medium bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition shadow-md hover:shadow-lg flex items-center gap-2">
        <i data-lucide="save" class="w-4 h-4"></i>Simpan Kategori
    </button>
</div>
