<div>
    {{-- Toast Notification --}}
    <div
        x-data="{ show: false, message: '', type: 'success' }"
        x-on:notify.window="message = $event.detail[0].message; type = $event.detail[0].type; show = true; setTimeout(() => show = false, 3500)"
        x-show="show"
        x-transition
        class="fixed top-5 right-5 z-50 min-w-72 max-w-sm"
        style="display:none"
    >
        <div
            :class="{ 'alert-success': type==='success', 'alert-danger': type==='error', 'alert-warning': type==='warning' }"
            class="flex items-center gap-3 px-4 py-3 rounded-xl border shadow-lg text-sm font-medium"
        >
            <span x-text="message"></span>
        </div>
    </div>

    {{-- Header --}}
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Gambar Produk</h2>
            <p class="admin-page-subtitle">
                Kelola galeri gambar untuk produk: <span class="font-semibold text-stone-700">{{ $product->name }}</span>
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.products.edit', $product->id) }}" wire:navigate class="btn-secondary">
                Edit Produk
            </a>

            <a href="{{ route('admin.products.index') }}" wire:navigate class="btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    {{-- Upload Form --}}
    <div class="bg-white rounded-xl border border-stone-200 p-5 mb-6">
        <h3 class="font-display font-semibold text-stone-800 mb-4">Upload Gambar Baru</h3>

        <div class="space-y-4">
            <div>
                <label class="form-label">Pilih Gambar Produk</label>

                <input
                    type="file"
                    wire:model="uploads"
                    multiple
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full text-sm text-stone-600
                           file:mr-4 file:rounded-lg file:border-0
                           file:bg-kole-700 file:px-4 file:py-2
                           file:text-sm file:font-semibold file:text-white
                           hover:file:bg-kole-800"
                >

                <p class="form-hint mt-2">
                    Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB per gambar. Maksimal 10 gambar sekali upload.
                </p>

                @error('uploads') <p class="form-error">{{ $message }}</p> @enderror
                @error('uploads.*') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            {{-- Preview sementara sebelum upload --}}
            @if($uploads)
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3">
                    @foreach($uploads as $upload)
                        <div class="aspect-square rounded-xl overflow-hidden border border-stone-200 bg-stone-50">
                            <img src="{{ $upload->temporaryUrl() }}"
                                 alt="Preview gambar produk"
                                 class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="flex justify-end">
                <button
                    wire:click="uploadImages"
                    wire:loading.attr="disabled"
                    wire:target="uploads,uploadImages"
                    class="btn-primary"
                >
                    <span wire:loading.remove wire:target="uploadImages">Upload Gambar</span>
                    <span wire:loading wire:target="uploadImages">Mengupload...</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Gallery --}}
    <div class="bg-white rounded-xl border border-stone-200 p-5">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="font-display font-semibold text-stone-800">Galeri Produk</h3>
                <p class="text-sm text-stone-500">Gambar utama akan dipakai sebagai cover produk.</p>
            </div>

            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-stone-100 text-stone-600">
                {{ $images->count() }} gambar
            </span>
        </div>

        @if($images->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($images as $image)
                    <div class="rounded-xl border border-stone-200 overflow-hidden bg-stone-50">
                        <div class="relative aspect-4/3 bg-stone-100">
                            <img src="{{ $image->url }}"
                                 alt="{{ $image->alt }}"
                                 class="w-full h-full object-cover">

                            @if($image->is_primary)
                                <span class="absolute top-3 left-3 badge badge-success shadow-sm">
                                    Gambar Utama
                                </span>
                            @endif
                        </div>

                        <div class="p-4 space-y-4">
                            <div>
                                <label class="form-label">Alt Text</label>
                                <input
                                    type="text"
                                    wire:model="altTexts.{{ $image->id }}"
                                    class="form-input"
                                    placeholder="Contoh: Kopi Gayo Natural 250g"
                                >
                            </div>

                            <div>
                                <label class="form-label">Urutan</label>
                                <input
                                    type="number"
                                    min="0"
                                    max="255"
                                    wire:model="sortOrders.{{ $image->id }}"
                                    class="form-input"
                                >
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <button
                                    wire:click="updateImageMeta({{ $image->id }})"
                                    class="btn-secondary px-3 py-2 text-xs"
                                >
                                    Simpan
                                </button>

                                <button
                                    wire:click="moveUp({{ $image->id }})"
                                    class="btn-secondary px-3 py-2 text-xs"
                                >
                                    Naik
                                </button>

                                <button
                                    wire:click="moveDown({{ $image->id }})"
                                    class="btn-secondary px-3 py-2 text-xs"
                                >
                                    Turun
                                </button>

                                @if(! $image->is_primary)
                                    <button
                                        wire:click="setPrimary({{ $image->id }})"
                                        class="btn-secondary px-3 py-2 text-xs"
                                    >
                                        Jadikan Utama
                                    </button>
                                @endif

                                <button
                                    wire:click="deleteImage({{ $image->id }})"
                                    wire:confirm="Yakin ingin menghapus gambar ini?"
                                    class="inline-flex items-center justify-center px-3 py-2 rounded-lg text-xs font-semibold bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 transition"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-14 border border-dashed border-stone-300 rounded-xl bg-stone-50">
                <p class="text-sm font-medium text-stone-600">Belum ada gambar produk.</p>
                <p class="text-xs text-stone-400 mt-1">Upload gambar agar produk terlihat lebih menarik di katalog.</p>
            </div>
        @endif
    </div>
</div>