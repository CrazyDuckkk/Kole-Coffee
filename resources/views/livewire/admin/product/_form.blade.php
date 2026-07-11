{{--
    Partial form produk — di-include oleh product-create dan product-edit.
    Semua variabel ($productForms, $speciesList, $origins, $processes, $roastLevels)
    dioper dari komponen Livewire via render().
--}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ══ KOLOM KIRI (2/3) — Field utama ══════════════════════ --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Card: Informasi Dasar --}}
        <div class="bg-white rounded-xl border border-stone-200 p-5">
            <h3 class="font-display font-semibold text-stone-800 mb-4">Informasi Dasar</h3>

            {{-- Nama --}}
            <div class="mb-4">
                <label class="form-label">Nama Produk <span class="text-red-500">*</span></label>
                <input wire:model.live="name" type="text"
                       placeholder="cth: Gayo Natural Arabica 250g"
                       class="form-input @error('name') is-error @enderror">
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            {{-- Slug & SKU --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="form-label">Slug</label>
                    <input wire:model="slug" type="text"
                           placeholder="gayo-natural-arabica-250g"
                           class="form-input font-mono @error('slug') is-error @enderror">
                    <p class="form-hint">Otomatis dari nama. Jangan ubah jika tidak perlu.</p>
                    @error('slug') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">SKU</label>
                    <input wire:model="sku" type="text"
                           placeholder="cth: KLC-GAY-NAT-250"
                           class="form-input font-mono @error('sku') is-error @enderror">
                    <p class="form-hint">Opsional. Kode unik produk internal.</p>
                    @error('sku') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Short Description --}}
            <div class="mb-4">
                <label class="form-label">Deskripsi Singkat</label>
                <textarea wire:model="short_description" rows="2"
                          placeholder="Ringkasan produk untuk kartu di halaman katalog (maks. 300 karakter)..."
                          class="form-textarea @error('short_description') is-error @enderror"></textarea>
                <p class="form-hint">{{ strlen($short_description) }}/300 karakter</p>
                @error('short_description') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="form-label">Deskripsi Lengkap</label>
                <textarea wire:model="description" rows="5"
                          placeholder="Deskripsi lengkap produk: karakteristik rasa, aroma, cara seduh, dll..."
                          class="form-textarea @error('description') is-error @enderror"></textarea>
                @error('description') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Card: Detail Kopi --}}
        <div class="bg-white rounded-xl border border-stone-200 p-5">
            <h3 class="font-display font-semibold text-stone-800 mb-4">Detail Kopi</h3>

            {{-- Bentuk Produk --}}
            <div class="mb-4">
                <label class="form-label">Bentuk Produk <span class="text-red-500">*</span></label>
                <select wire:model.live="product_form_id"
                        class="form-select @error('product_form_id') is-error @enderror">
                    <option value="0">— Pilih bentuk produk —</option>
                    @foreach($productForms as $form)
                        <option value="{{ $form->id }}">{{ $form->name }}</option>
                    @endforeach
                </select>
                @error('product_form_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            {{-- Spesies & Asal (2 kolom) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="form-label">Spesies <span class="text-red-500">*</span></label>
                    <select wire:model="species_id"
                            class="form-select @error('species_id') is-error @enderror">
                        <option value="0">— Pilih spesies —</option>
                        @foreach($speciesList as $species)
                            <option value="{{ $species->id }}">{{ $species->name }}</option>
                        @endforeach
                    </select>
                    @error('species_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Asal Kopi <span class="text-red-500">*</span></label>
                    <select wire:model="origin_id"
                            class="form-select @error('origin_id') is-error @enderror">
                        <option value="0">— Pilih asal —</option>
                        @foreach($origins as $origin)
                            <option value="{{ $origin->id }}">{{ $origin->name }}</option>
                        @endforeach
                    </select>
                    @error('origin_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Proses & Roast Level (2 kolom) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Proses <span class="text-red-500">*</span></label>
                    <select wire:model="process_id"
                            class="form-select @error('process_id') is-error @enderror">
                        <option value="0">— Pilih proses —</option>
                        @foreach($processes as $process)
                            <option value="{{ $process->id }}">{{ $process->name }}</option>
                        @endforeach
                    </select>
                    @error('process_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">
                        Roast Level
                        @if($this->getIsRoastedProperty())
                            <span class="text-red-500">*</span>
                        @else
                            <span class="text-stone-400 font-normal text-xs">(Green Beans = kosong)</span>
                        @endif
                    </label>
                    <select wire:model="roast_level_id"
                            @disabled(!$this->getIsRoastedProperty())
                            class="form-select @error('roast_level_id') is-error @enderror
                                   {{ !$this->getIsRoastedProperty() ? 'opacity-50 cursor-not-allowed' : '' }}">
                        <option value="">— Pilih roast level —</option>
                        @foreach($roastLevels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }}</option>
                        @endforeach
                    </select>
                    @if(!$this->getIsRoastedProperty())
                        <p class="form-hint">Pilih "Roasted Beans" untuk mengaktifkan field ini.</p>
                    @endif
                    @error('roast_level_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Card: Harga & Stok --}}
        <div class="bg-white rounded-xl border border-stone-200 p-5">
            <h3 class="font-display font-semibold text-stone-800 mb-4">Harga & Stok</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Harga (Rp) <span class="text-red-500">*</span></label>
                    <div class="form-input-group">
                        <span class="form-input-group-icon text-xs font-semibold text-stone-500">Rp</span>
                        <input wire:model="price" type="number" min="0" step="1000"
                               placeholder="150000"
                               class="form-input pl-9 @error('price') is-error @enderror">
                    </div>
                    @error('price') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Stok (gram) <span class="text-red-500">*</span></label>
                    <div class="form-input-group">
                        <span class="form-input-group-icon text-xs font-semibold text-stone-500">g</span>
                        <input wire:model="stock" type="number" min="0"
                               placeholder="1000"
                               class="form-input pl-9 @error('stock') is-error @enderror">
                    </div>
                    <p class="form-hint">Contoh: 1000 = 1 kg stok tersedia</p>
                    @error('stock') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

    </div>

    {{-- ══ KOLOM KANAN (1/3) — Pengaturan ═══════════════════════ --}}
    <div class="space-y-5">

        {{-- Card: Status & Publikasi --}}
        <div class="bg-white rounded-xl border border-stone-200 p-5">
            <h3 class="font-display font-semibold text-stone-800 mb-4">Status & Publikasi</h3>

            {{-- Toggle Aktif --}}
            <div class="flex items-center justify-between py-3 border-b border-stone-100">
                <div>
                    <p class="text-sm font-medium text-stone-700">Tampil di Website</p>
                    <p class="text-xs text-stone-400 mt-0.5">Produk akan tampil di halaman publik</p>
                </div>
                <button
                    type="button"
                    wire:click="$toggle('is_active')"
                    :class="$wire.is_active ? 'bg-kole-600' : 'bg-stone-300'"
                    class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full transition-colors duration-200"
                >
                    <span
                        :class="$wire.is_active ? 'translate-x-4' : 'translate-x-0.5'"
                        class="inline-block h-4 w-4 mt-0.5 transform rounded-full bg-white shadow transition duration-200"
                    ></span>
                </button>
            </div>

            {{-- Toggle Featured --}}
            <div class="flex items-center justify-between py-3 border-b border-stone-100">
                <div>
                    <p class="text-sm font-medium text-stone-700">Produk Unggulan</p>
                    <p class="text-xs text-stone-400 mt-0.5">Tampil di section featured homepage</p>
                </div>
                <button
                    type="button"
                    wire:click="$toggle('is_featured')"
                    :class="$wire.is_featured ? 'bg-kole-600' : 'bg-stone-300'"
                    class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full transition-colors duration-200"
                >
                    <span
                        :class="$wire.is_featured ? 'translate-x-4' : 'translate-x-0.5'"
                        class="inline-block h-4 w-4 mt-0.5 transform rounded-full bg-white shadow transition duration-200"
                    ></span>
                </button>
            </div>

            {{-- Published At --}}
            <div class="pt-3">
                <label class="form-label">Tanggal Publikasi</label>
                <input wire:model="published_at" type="datetime-local"
                       class="form-input @error('published_at') is-error @enderror">
                <p class="form-hint">Kosongkan untuk langsung publish.</p>
                @error('published_at') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Card: Ringkasan --}}
        <div class="bg-stone-50 rounded-xl border border-stone-200 p-5 text-xs text-stone-500 space-y-2">
            <p class="font-semibold text-stone-600 text-sm mb-3">Ringkasan</p>
            <div class="flex justify-between">
                <span>Bentuk</span>
                <span class="font-medium text-stone-700">
                    {{ $productForms->firstWhere('id', $product_form_id)?->name ?? '—' }}
                </span>
            </div>
            <div class="flex justify-between">
                <span>Harga</span>
                <span class="font-medium text-stone-700">
                    {{ $price ? 'Rp ' . number_format((int)$price, 0, ',', '.') : '—' }}
                </span>
            </div>
            <div class="flex justify-between">
                <span>Stok</span>
                <span class="font-medium text-stone-700">
                    {{ $stock ? number_format($stock) . ' g' : '—' }}
                </span>
            </div>
            <div class="flex justify-between">
                <span>Status</span>
                <span class="{{ $is_active ? 'text-green-600' : 'text-red-500' }} font-medium">
                    {{ $is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
        </div>

    </div>
</div>