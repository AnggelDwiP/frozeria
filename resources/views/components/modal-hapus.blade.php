{{--
    Modal Konfirmasi Hapus — Reusable
    Trigger: panggil openDeleteModal(url, namaBarang) dari JS
--}}
<div id="modal-hapus"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm mx-4 p-6">
        {{-- Header --}}
        <div class="flex items-start gap-3 mb-4">
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center">
                <i data-lucide="triangle-alert" class="w-5 h-5 text-amber-600"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900 text-base">Hapus barang?</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Data <span id="modal-nama" class="font-medium text-gray-800"></span>
                    akan dihapus secara permanen dari sistem. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end gap-2 mt-6">
            <button type="button" onclick="closeDeleteModal()"
                    class="px-4 py-2 text-sm border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                Batal
            </button>
            <form id="modal-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-4 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openDeleteModal(url, nama) {
    document.getElementById('modal-form').action = url;
    document.getElementById('modal-nama').textContent = nama;
    const m = document.getElementById('modal-hapus');
    m.classList.remove('hidden');
    m.classList.add('flex');
    lucide.createIcons();
}
function closeDeleteModal() {
    const m = document.getElementById('modal-hapus');
    m.classList.add('hidden');
    m.classList.remove('flex');
}
// Tutup modal bila klik overlay
document.getElementById('modal-hapus').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});
</script>
@endpush
