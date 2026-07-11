<div>
    <div
        x-data="{ show: false, message: '', type: 'success' }"
        x-on:notify.window="message = $event.detail[0].message; type = $event.detail[0].type; show = true; setTimeout(() => show = false, 3500)"
        x-show="show"
        class="fixed top-5 right-5 z-50 min-w-72"
        style="display:none"
    >
        <div class="alert-success flex items-center gap-3 px-4 py-3 rounded-xl border shadow-lg text-sm font-medium">
            <span x-text="message"></span>
        </div>
    </div>

    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">
                {{ $testimonialId ? 'Edit Testimoni' : 'Tambah Testimoni' }}
            </h2>
            <p class="admin-page-subtitle">
                Kelola testimoni pelanggan KOLE Coffee untuk halaman publik dan homepage.
            </p>
        </div>

        <a href="{{ route('admin.testimonials.index') }}" wire:navigate class="btn-secondary">
            Kembali
        </a>
    </div>

    <form wire:submit.prevent="save" class="bg-white rounded-xl border border-stone-200 p-6 space-y-6 max-w-4xl">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Nama Customer <span class="text-red-500">*</span></label>
                <input
                    type="text"
                    wire:model.blur="customer_name"
                    class="form-input @error('customer_name') is-error @enderror"
                    placeholder="Contoh: Andi Pratama"
                >
                @error('customer_name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="form-label">Posisi / Perusahaan</label>
                <input
                    type="text"
                    wire:model.blur="customer_title"
                    class="form-input @error('customer_title') is-error @enderror"
                    placeholder="Contoh: Owner Kedai Kopi / Home Brewer"
                >
                @error('customer_title')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label class="form-label">Isi Testimoni <span class="text-red-500">*</span></label>
            <textarea
                wire:model.blur="content"
                rows="5"
                class="form-input @error('content') is-error @enderror"
                placeholder="Tulis pengalaman customer setelah mencoba produk KOLE Coffee..."
            ></textarea>
            @error('content')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="form-label">Rating</label>
                <select wire:model="rating" class="form-input @error('rating') is-error @enderror">
                    <option value="">Tanpa rating</option>
                    <option value="1">1 Bintang</option>
                    <option value="2">2 Bintang</option>
                    <option value="3">3 Bintang</option>
                    <option value="4">4 Bintang</option>
                    <option value="5">5 Bintang</option>
                </select>
                @error('rating')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-6">
                <input
                    id="is_featured"
                    type="checkbox"
                    wire:model="is_featured"
                    class="rounded border-stone-300 text-kole-700 focus:ring-kole-600"
                >
                <label for="is_featured" class="text-sm font-medium text-stone-700">
                    Tampilkan di homepage
                </label>
            </div>

            <div class="flex items-center gap-3 pt-6">
                <input
                    id="is_active"
                    type="checkbox"
                    wire:model="is_active"
                    class="rounded border-stone-300 text-kole-700 focus:ring-kole-600"
                >
                <label for="is_active" class="text-sm font-medium text-stone-700">
                    Testimoni aktif
                </label>
            </div>
        </div>

        <div>
            <label class="form-label">Foto Customer</label>

            <div class="grid grid-cols-1 md:grid-cols-[160px_1fr] gap-5 items-start">
                <div class="w-32 h-32 rounded-2xl bg-stone-100 border border-stone-200 overflow-hidden flex items-center justify-center">
                    @if($avatar)
                        <img src="{{ $avatar->temporaryUrl() }}" class="w-full h-full object-cover" alt="Preview foto">
                    @elseif($existingAvatar)
                        <img src="{{ asset('storage/' . $existingAvatar) }}" class="w-full h-full object-cover" alt="Foto testimoni">
                    @else
                        <span class="text-stone-400 text-sm">No Photo</span>
                    @endif
                </div>

                <div>
                    <label class="flex flex-col items-center justify-center gap-2 w-full h-32 border-2 border-dashed border-stone-200 rounded-xl cursor-pointer hover:border-kole-400 hover:bg-kole-50 transition-colors">
                        <span class="text-sm font-medium text-stone-600">Upload Foto</span>
                        <span class="text-xs text-stone-400">JPG, PNG, WebP — maksimal 2MB</span>
                        <input wire:model="avatar" type="file" accept="image/*" class="hidden">
                    </label>

                    @error('avatar')
                        <p class="form-error mt-2">{{ $message }}</p>
                    @enderror

                    <div wire:loading wire:target="avatar" class="mt-2 text-xs text-kole-600">
                        Mengupload foto...
                    </div>

                    @if($existingAvatar)
                        <button
                            type="button"
                            wire:click="removeAvatar"
                            wire:confirm="Yakin ingin menghapus foto ini?"
                            class="mt-3 text-sm text-red-600 hover:text-red-700 font-medium"
                        >
                            Hapus foto
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-stone-100">
            <a href="{{ route('admin.testimonials.index') }}" wire:navigate class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-primary" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">
                    Simpan Testimoni
                </span>
                <span wire:loading wire:target="save">
                    Menyimpan...
                </span>
            </button>
        </div>
    </form>
</div>