<div>
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Pengaturan Website</h2>
            <p class="admin-page-subtitle">
                Ubah konten company profile dan kontak KOLE Coffee yang tampil di halaman public.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-6">

        <div class="bg-white rounded-xl border border-stone-200 p-6">
            <h3 class="font-display text-xl font-bold text-stone-900 mb-1">
                Company Profile
            </h3>
            <p class="text-sm text-stone-500 mb-6">
                Konten ini tampil di halaman Tentang KOLE.
            </p>

            <div class="space-y-5">
                <div>
                    <label class="form-label">Tentang KOLE <span class="text-red-500">*</span></label>
                    <textarea wire:model.blur="about" rows="5"
                              class="form-textarea @error('about') is-error @enderror"></textarea>
                    @error('about') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Visi <span class="text-red-500">*</span></label>
                    <textarea wire:model.blur="vision" rows="3"
                              class="form-textarea @error('vision') is-error @enderror"></textarea>
                    @error('vision') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Misi <span class="text-red-500">*</span></label>
                    <textarea wire:model.blur="mission" rows="5"
                              class="form-textarea @error('mission') is-error @enderror"
                              placeholder="Tulis satu misi per baris"></textarea>
                    <p class="form-hint">Gunakan satu baris untuk satu poin misi.</p>
                    @error('mission') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Nilai Brand <span class="text-red-500">*</span></label>
                    <textarea wire:model.blur="brand_values" rows="4"
                              class="form-textarea @error('brand_values') is-error @enderror"
                              placeholder="Quality&#10;Consistency&#10;Craftsmanship"></textarea>
                    <p class="form-hint">Gunakan satu baris untuk satu nilai brand.</p>
                    @error('brand_values') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Cerita Roastery <span class="text-red-500">*</span></label>
                    <textarea wire:model.blur="roastery_story" rows="5"
                              class="form-textarea @error('roastery_story') is-error @enderror"></textarea>
                    @error('roastery_story') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Keunggulan Bisnis <span class="text-red-500">*</span></label>
                    <textarea wire:model.blur="business_strengths" rows="5"
                              class="form-textarea @error('business_strengths') is-error @enderror"
                              placeholder="Fresh roast&#10;Kualitas konsisten&#10;Respons cepat"></textarea>
                    <p class="form-hint">Gunakan satu baris untuk satu keunggulan.</p>
                    @error('business_strengths') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-stone-200 p-6">
            <h3 class="font-display text-xl font-bold text-stone-900 mb-1">
                Kontak
            </h3>
            <p class="text-sm text-stone-500 mb-6">
                Konten ini tampil di halaman Kontak.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="form-label">Alamat <span class="text-red-500">*</span></label>
                    <textarea wire:model.blur="address" rows="3"
                              class="form-textarea @error('address') is-error @enderror"></textarea>
                    @error('address') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Nomor WhatsApp <span class="text-red-500">*</span></label>
                    <input type="text" wire:model.blur="whatsapp_number"
                           class="form-input @error('whatsapp_number') is-error @enderror"
                           placeholder="6281234567890">
                    <p class="form-hint">Disarankan format 62, contoh: 6281234567890.</p>
                    @error('whatsapp_number') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Email <span class="text-red-500">*</span></label>
                    <input type="email" wire:model.blur="email"
                           class="form-input @error('email') is-error @enderror"
                           placeholder="hello@kolecoffee.com">
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">Jam Operasional <span class="text-red-500">*</span></label>
                    <textarea wire:model.blur="operational_hours" rows="4"
                              class="form-textarea @error('operational_hours') is-error @enderror"
                              placeholder="Senin - Jumat: 09.00 - 17.00"></textarea>
                    <p class="form-hint">Gunakan baris baru jika ada lebih dari satu jadwal.</p>
                    @error('operational_hours') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Instagram URL</label>
                    <input type="url" wire:model.blur="instagram_url"
                           class="form-input @error('instagram_url') is-error @enderror"
                           placeholder="https://instagram.com/kolecoffee">
                    @error('instagram_url') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Facebook URL</label>
                    <input type="url" wire:model.blur="facebook_url"
                           class="form-input @error('facebook_url') is-error @enderror">
                    @error('facebook_url') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">TikTok URL</label>
                    <input type="url" wire:model.blur="tiktok_url"
                           class="form-input @error('tiktok_url') is-error @enderror">
                    @error('tiktok_url') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Google Maps URL</label>
                    <input type="url" wire:model.blur="maps_url"
                           class="form-input @error('maps_url') is-error @enderror">
                    @error('maps_url') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <button type="submit" class="btn-primary" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">Simpan Pengaturan</span>
                <span wire:loading wire:target="save">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>