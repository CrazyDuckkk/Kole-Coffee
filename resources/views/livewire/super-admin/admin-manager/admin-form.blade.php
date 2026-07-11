<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <p class="text-sm font-medium text-kole-700">Super Admin / User</p>
            <h1 class="mt-1 text-2xl font-display font-bold text-stone-900">
                {{ $title }}
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-stone-500">
                {{ $description }}
            </p>
        </div>

        <a href="{{ route('superadmin.users.index') }}" wire:navigate class="btn-secondary">
            Kembali
        </a>
    </div>

    <form wire:submit="save" class="card">
        <div class="card-header">
            <div>
                <h2 class="text-sm font-semibold text-stone-800">
                    Data User
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Gunakan email aktif agar admin mudah dikenali di sistem.
                </p>
            </div>
        </div>

        <div class="card-body space-y-5">
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                {{-- Nama --}}
                <div>
                    <label class="form-label">
                        Nama Admin <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        wire:model.blur="name"
                        class="form-input"
                        placeholder="Contoh: Admin KOLE"
                    >
                    @error('name')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="form-label">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="email"
                        wire:model.blur="email"
                        class="form-input"
                        placeholder="admin@kolecoffee.com"
                    >
                    @error('email')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Role --}}
                <div>
                    <label class="form-label">
                        Role <span class="text-red-500">*</span>
                    </label>
                    <select wire:model.live="role" class="form-select">
                        <option value="admin">Admin Operasional</option>
                        <option value="super_admin">Super Admin / Owner</option>
                    </select>
                    @error('role')
                        <p class="form-error">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-stone-500">
                        Admin operasional mengelola konten dan produk.
                        Super admin bisa mengelola user dan fitur owner.
                    </p>
                </div>

                {{-- Status --}}
                <div>
                    <label class="form-label">
                        Status Akun
                    </label>

                    <label class="mt-2 flex items-center gap-3 rounded-xl border border-stone-200 bg-stone-50 px-4 py-3">
                        <input
                            type="checkbox"
                            wire:model.live="is_active"
                            class="rounded border-stone-300 text-kole-700 focus:ring-kole-700"
                        >
                        <span>
                            <span class="block text-sm font-semibold text-stone-800">
                                Akun Aktif
                            </span>
                            <span class="block text-xs text-stone-500">
                                Jika nonaktif, user tidak bisa login ke admin panel.
                            </span>
                        </span>
                    </label>

                    @error('is_active')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label class="form-label">
                        Password
                        @if(! $isEdit)
                            <span class="text-red-500">*</span>
                        @endif
                    </label>

                    <input
                        type="password"
                        wire:model.blur="password"
                        class="form-input"
                        placeholder="{{ $isEdit ? 'Isi jika ingin reset password' : 'Minimal 8 karakter' }}"
                    >

                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror

                    @if($isEdit)
                        <p class="mt-1 text-xs text-stone-500">
                            Kosongkan jika tidak ingin mengganti password.
                        </p>
                    @endif
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label class="form-label">
                        Konfirmasi Password
                        @if(! $isEdit)
                            <span class="text-red-500">*</span>
                        @endif
                    </label>

                    <input
                        type="password"
                        wire:model.blur="password_confirmation"
                        class="form-input"
                        placeholder="Ulangi password"
                    >
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-stone-200 px-6 py-4 sm:flex-row sm:justify-end">
            <a href="{{ route('superadmin.users.index') }}" wire:navigate class="btn-secondary">
                Batal
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="btn-primary"
            >
                <span wire:loading.remove wire:target="save">
                    {{ $submitLabel }}
                </span>
                <span wire:loading wire:target="save">
                    Menyimpan...
                </span>
            </button>
        </div>
    </form>
</div>