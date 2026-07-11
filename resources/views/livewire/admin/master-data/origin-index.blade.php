<div>
    {{-- ── Notifikasi toast (di-trigger via dispatch 'notify') ── --}}
    <div
        x-data="{ show: false, message: '', type: 'success' }"
        x-on:notify.window="
            message = $event.detail[0].message;
            type    = $event.detail[0].type;
            show    = true;
            setTimeout(() => show = false, 3500)
        "
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed top-5 right-5 z-50 min-w-72 max-w-sm"
        style="display:none"
    >
        <div
            :class="{
                'alert-success': type === 'success',
                'alert-danger':  type === 'error',
                'alert-warning': type === 'warning'
            }"
            class="flex items-start gap-3 px-4 py-3 rounded-xl border shadow-lg text-sm font-medium"
        >
            <svg x-show="type === 'success'" class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <svg x-show="type === 'error'" class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <svg x-show="type === 'warning'" class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span x-text="message"></span>
        </div>
    </div>

    {{-- ── Page Header ── --}}
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Asal Kopi</h2>
            <p class="admin-page-subtitle">Kelola daftar daerah asal kopi (origins).</p>
        </div>
        <button wire:click="openCreate" class="btn-primary gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Asal Kopi
        </button>
    </div>

    {{-- ── Tabel ── --}}
    <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">

        {{-- Search bar --}}
        <div class="px-4 py-3 border-b border-stone-100">
            <div class="form-input-group max-w-xs">
                <svg class="form-input-group-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="Cari nama atau region..."
                    class="form-input pl-9"
                >
            </div>
        </div>

        <div class="table-wrapper">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-200 bg-stone-50">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider w-8">#</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Nama</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Region</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Ketinggian</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Status</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($records as $record)
                        <tr class="hover:bg-stone-50 transition-colors">
                            <td class="px-4 py-3 text-stone-400 text-xs">{{ $records->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-stone-800">{{ $record->name }}</p>
                                <p class="text-xs text-stone-400 font-mono mt-0.5">{{ $record->slug }}</p>
                            </td>
                            <td class="px-4 py-3 text-stone-600">{{ $record->region ?: '—' }}</td>
                            <td class="px-4 py-3 text-stone-600 text-xs">{{ $record->altitude ?: '—' }}</td>
                            <td class="px-4 py-3">
                                <button
                                    wire:click="toggleActive({{ $record->id }})"
                                    wire:loading.attr="disabled"
                                    class="cursor-pointer"
                                    title="Klik untuk {{ $record->is_active ? 'nonaktifkan' : 'aktifkan' }}"
                                >
                                    @if($record->is_active)
                                        <span class="badge badge-success">● Aktif</span>
                                    @else
                                        <span class="badge badge-danger">○ Nonaktif</span>
                                    @endif
                                </button>
                            </td>
                            <td class="px-4 py-3">
                                <div class="table-actions justify-end">
                                    <button wire:click="openEdit({{ $record->id }})" class="table-btn-edit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </button>
                                    <button wire:click="confirmDelete({{ $record->id }})" class="table-btn-delete">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-stone-400">
                                <svg class="w-10 h-10 mx-auto mb-3 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-sm font-medium">Belum ada data</p>
                                <p class="text-xs mt-1">Klik "Tambah Asal Kopi" untuk menambahkan data pertama.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($records->hasPages())
            <div class="px-4 py-3 border-t border-stone-100">
                {{ $records->links() }}
            </div>
        @endif
    </div>

    {{-- ══ MODAL FORM TAMBAH / EDIT ══════════════════════════════ --}}
    @if($showModal)
    <div
        x-data x-show="true"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
    >
        <div
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="bg-white rounded-2xl shadow-xl w-full max-w-lg"
            @click.outside="$wire.closeModal()"
        >
            {{-- Header modal --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-stone-100">
                <h3 class="font-display font-semibold text-stone-800">
                    {{ $editingId ? 'Edit Asal Kopi' : 'Tambah Asal Kopi' }}
                </h3>
                <button wire:click="closeModal" class="text-stone-400 hover:text-stone-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body modal --}}
            <div class="px-6 py-5 space-y-4">

                {{-- Nama --}}
                <div>
                    <label class="form-label">Nama Asal <span class="text-red-500">*</span></label>
                    <input wire:model.live="name" type="text" placeholder="cth: Gayo, Aceh" class="form-input @error('name') is-error @enderror">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Slug --}}
                <div>
                    <label class="form-label">Slug</label>
                    <input wire:model="slug" type="text" placeholder="gayo-aceh" class="form-input font-mono @error('slug') is-error @enderror">
                    <p class="form-hint">Otomatis terisi. Ubah hanya jika diperlukan.</p>
                    @error('slug') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Region & Altitude (2 kolom) --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Region / Pulau</label>
                        <input wire:model="region" type="text" placeholder="cth: Sumatera" class="form-input @error('region') is-error @enderror">
                        @error('region') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Ketinggian</label>
                        <input wire:model="altitude" type="text" placeholder="cth: 1.200 - 1.600 mdpl" class="form-input @error('altitude') is-error @enderror">
                        @error('altitude') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="form-label">Deskripsi</label>
                    <textarea wire:model="description" rows="3" placeholder="Deskripsi singkat karakteristik kopi dari daerah ini..." class="form-textarea @error('description') is-error @enderror"></textarea>
                    @error('description') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Status aktif --}}
                <div class="flex items-center gap-3">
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
                    <label class="text-sm font-medium text-stone-700 cursor-pointer" wire:click="$toggle('is_active')">
                        {{ $is_active ? 'Aktif' : 'Nonaktif' }}
                    </label>
                </div>
            </div>

            {{-- Footer modal --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-stone-100 bg-stone-50 rounded-b-2xl">
                <button wire:click="closeModal" class="btn-secondary">Batal</button>
                <button wire:click="save" wire:loading.attr="disabled" wire:target="save" class="btn-primary gap-2">
                    <svg wire:loading wire:target="save" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    {{ $editingId ? 'Simpan Perubahan' : 'Tambahkan' }}
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- ══ MODAL KONFIRMASI HAPUS ════════════════════════════════ --}}
    @if($showDelete)
    <div
        x-data x-show="true"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
    >
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
            <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="font-display font-semibold text-stone-800 mb-2">Hapus Data?</h3>
            <p class="text-sm text-stone-500 mb-6">Data yang dihapus tidak dapat dikembalikan. Pastikan data ini tidak sedang digunakan oleh produk.</p>
            <div class="flex gap-3">
                <button wire:click="closeModal" class="btn-secondary flex-1">Batal</button>
                <button wire:click="delete" wire:loading.attr="disabled" wire:target="delete" class="btn-danger flex-1">
                    <svg wire:loading wire:target="delete" class="w-4 h-4 animate-spin mr-1" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
    @endif

</div>

{{--
    Catatan:
    - Komponen ini menggunakan layout 'layouts.admin' yang sudah include sidebar dan topbar.
    - Pastikan Livewire component ini mengirim variabel $title untuk judul halaman di topbar.
    - Fitur pencarian menggunakan debounce 300ms untuk performa lebih baik.
    - Tabel menampilkan data dengan pagination, dan setiap aksi (edit/hapus) memunculkan modal konfirmasi.
    - Notifikasi toast muncul saat ada event 'notify' yang di-dispatch dari Livewire (contoh: $this->dispatch('notify', ['message' => 'Data berhasil disimpan!', 'type' => 'success'])).