{{--
    PARTIAL: _form.blade.php
    Dipakai oleh blog-create.blade.php dan blog-edit.blade.php
    Semua wire:model sudah terhubung ke component masing-masing.
--}}

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ── KOLOM UTAMA (2/3) ── --}}
    <div class="lg:col-span-2 flex flex-col gap-5">

        {{-- Judul --}}
        <div class="bg-white rounded-xl border border-stone-200 p-5">
            <div class="mb-4">
                <label class="form-label">Judul Artikel <span class="text-red-500">*</span></label>
                <input wire:model.live="title"
                       type="text"
                       placeholder="Masukkan judul artikel..."
                       class="form-input text-lg font-medium @error('title') is-error @enderror">
                @error('title')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Slug --}}
            <div>
                <label class="form-label">Slug (URL)</label>
                <div class="flex gap-2 items-center">
                    <span class="text-xs text-stone-400 shrink-0">/blog/</span>
                    <input wire:model="slug"
                           type="text"
                           placeholder="url-artikel-anda"
                           class="form-input font-mono text-sm @error('slug') is-error @enderror">
                </div>
                @error('slug')
                    <p class="form-error">{{ $message }}</p>
                @enderror
                <p class="form-hint">Otomatis dari judul. Bisa diedit manual.</p>
            </div>
        </div>

        {{-- Ringkasan (Excerpt) --}}
        <div class="bg-white rounded-xl border border-stone-200 p-5">
            <label class="form-label">Ringkasan / Excerpt</label>
            <textarea wire:model="excerpt"
                      rows="3"
                      placeholder="Ringkasan singkat artikel, ditampilkan di list blog dan SEO meta description..."
                      class="form-textarea @error('excerpt') is-error @enderror"></textarea>
            <div class="flex justify-between mt-1">
                @error('excerpt')
                    <p class="form-error">{{ $message }}</p>
                @else
                    <p class="form-hint">Maksimal 300 karakter.</p>
                @enderror
                <p class="form-hint text-right">{{ strlen($excerpt ?? '') }}/300</p>
            </div>
        </div>

        {{-- Konten --}}
        <div class="bg-white rounded-xl border border-stone-200 p-5">
            <label class="form-label">Konten Artikel</label>
            <textarea wire:model="content"
                      rows="18"
                      placeholder="Tulis konten artikel di sini. Mendukung HTML sederhana."
                      class="form-textarea font-mono text-sm @error('content') is-error @enderror"></textarea>
            <p class="form-hint mt-1">Mendukung tag HTML: &lt;h2&gt;, &lt;p&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;ul&gt;, &lt;ol&gt;, &lt;a&gt;, &lt;blockquote&gt;.</p>
            @error('content')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

    </div>

    {{-- ── SIDEBAR KANAN (1/3) ── --}}
    <div class="flex flex-col gap-5">

        {{-- Publish Settings --}}
        <div class="bg-white rounded-xl border border-stone-200 p-5">
            <h3 class="text-sm font-semibold text-stone-700 mb-4">Pengaturan Publish</h3>

            {{-- Status --}}
            <div class="flex items-center justify-between mb-4 pb-4 border-b border-stone-100">
                <div>
                    <p class="text-sm font-medium text-stone-700">Status</p>
                    <p class="text-xs text-stone-400 mt-0.5">
                        {{ $is_published ? 'Artikel akan tampil di public' : 'Tersimpan sebagai draft' }}
                    </p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input wire:model.live="is_published" type="checkbox" class="sr-only peer">
                    <div class="w-10 h-6 bg-stone-200 peer-focus:ring-2 peer-focus:ring-kole-400
                                rounded-full peer peer-checked:bg-kole-600
                                after:content-[''] after:absolute after:top-0.5 after:left-0.5
                                after:bg-white after:rounded-full after:h-5 after:w-5
                                after:transition-all peer-checked:after:translate-x-4"></div>
                </label>
            </div>

            {{-- Published At --}}
            <div class="mb-4">
                <label class="form-label">Tanggal Publish</label>
                <input wire:model="published_at"
                       type="datetime-local"
                       class="form-input text-sm">
                <p class="form-hint">Kosongkan untuk publish sekarang.</p>
            </div>

            {{-- Tombol Simpan --}}
            <div class="flex flex-col gap-2 pt-4 border-t border-stone-100">
                <button wire:click="save"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-70"
                        class="btn-primary w-full justify-center gap-2">
                    <span wire:loading.remove wire:target="save">
                        <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Artikel
                    </span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </button>
                <a href="{{ route('admin.blog.index') }}" wire:navigate
                   class="btn-secondary w-full justify-center text-sm">
                    Batal
                </a>
            </div>
        </div>

        {{-- Featured Image --}}
        <div class="bg-white rounded-xl border border-stone-200 p-5">
            <h3 class="text-sm font-semibold text-stone-700 mb-4">Gambar Featured</h3>

            {{-- Preview gambar yang sudah ada (edit mode) --}}
            @if(isset($existing_image) && $existing_image)
                <div class="mb-3 relative group">
                    <img src="{{ asset('storage/' . $existing_image) }}"
                         alt="Featured Image"
                         class="w-full aspect-video object-cover rounded-lg border border-stone-200">
                    <button wire:click="removeImage"
                            wire:confirm="Hapus gambar ini?"
                            class="absolute top-2 right-2 w-7 h-7 rounded-full bg-red-500 text-white
                                   flex items-center justify-center opacity-0 group-hover:opacity-100
                                   transition-opacity">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            {{-- Preview upload baru (real-time Livewire) --}}
            @if($featured_image)
                <div class="mb-3">
                    <img src="{{ $featured_image->temporaryUrl() }}"
                         alt="Preview"
                         class="w-full aspect-video object-cover rounded-lg border border-kole-200">
                    <p class="text-xs text-stone-400 mt-1 text-center">Preview gambar baru</p>
                </div>
            @endif

            {{-- Input file --}}
            <label class="flex flex-col items-center justify-center gap-2 w-full h-28
                          border-2 border-dashed border-stone-200 rounded-xl cursor-pointer
                          hover:border-kole-400 hover:bg-kole-50 transition-colors">
                <svg class="w-7 h-7 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-xs text-stone-500">
                    {{ (isset($existing_image) && $existing_image) || $featured_image ? 'Ganti gambar' : 'Upload gambar' }}
                </span>
                <span class="text-xs text-stone-400">JPG, PNG, WebP — maks. 2MB</span>
                <input wire:model="featured_image" type="file" accept="image/*" class="hidden">
            </label>

            @error('featured_image')
                <p class="form-error mt-2">{{ $message }}</p>
            @enderror

            {{-- Loading indicator saat upload --}}
            <div wire:loading wire:target="featured_image" class="mt-2 text-xs text-kole-600 flex items-center gap-1">
                <span class="loading-spinner w-3 h-3"></span>
                Mengupload gambar...
            </div>
        </div>

    </div>
</div>