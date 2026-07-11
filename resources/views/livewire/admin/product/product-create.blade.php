<div>
    {{-- Page Header --}}
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Tambah Produk</h2>
            <p class="admin-page-subtitle">Isi semua informasi produk kopi baru.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" wire:navigate class="btn-secondary gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    {{-- Form --}}
    @include('livewire.admin.product._form')

    {{-- Tombol Simpan --}}
    <div class="flex justify-end gap-3 mt-6">
        <a href="{{ route('admin.products.index') }}" wire:navigate class="btn-secondary">Batal</a>
        <button wire:click="save" wire:loading.attr="disabled" wire:target="save" class="btn-primary gap-2">
            <svg wire:loading wire:target="save" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
            </svg>
            Simpan Produk
        </button>
    </div>
</div>