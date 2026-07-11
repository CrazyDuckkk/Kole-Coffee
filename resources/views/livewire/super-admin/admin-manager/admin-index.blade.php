<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <p class="text-sm font-medium text-kole-700">Super Admin / User</p>
            <h1 class="mt-1 text-2xl font-display font-bold text-stone-900">
                Manajemen User Admin
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-stone-500">
                Kelola akun admin operasional dan super admin KOLE Coffee.
            </p>
        </div>

        <a href="{{ route('superadmin.users.create') }}" wire:navigate class="btn-primary">
            Tambah Admin
        </a>
    </div>

    {{-- Filter --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="text-sm font-semibold text-stone-800">
                    Filter User
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Cari berdasarkan nama, email, role, dan status akun.
                </p>
            </div>
        </div>

        <div class="card-body">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <label class="form-label">Cari User</label>
                    <input
                        type="text"
                        wire:model.live.debounce.400ms="search"
                        class="form-input"
                        placeholder="Nama atau email..."
                    >
                </div>

                <div>
                    <label class="form-label">Role</label>
                    <select wire:model.live="roleFilter" class="form-select">
                        <option value="">Semua Role</option>
                        <option value="admin">Admin Operasional</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Status</label>
                    <select wire:model.live="statusFilter" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="button" wire:click="resetFilters" class="btn-secondary">
                    Reset Filter
                </button>
            </div>
        </div>
    </div>

    {{-- Tabel User --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="text-sm font-semibold text-stone-800">
                    Daftar Admin
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Hanya user dengan role admin dan super admin yang ditampilkan.
                </p>
            </div>
        </div>

        <div class="card-body">
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Login Terakhir</th>
                            <th>Dibuat</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <div>
                                        <p class="font-semibold text-stone-800">
                                            {{ $user->name }}
                                        </p>
                                        <p class="text-xs text-stone-400">
                                            {{ $user->email }}
                                        </p>
                                    </div>
                                </td>

                                <td>
                                    @php
                                        $roleName = $user->roles->first()?->name;
                                    @endphp

                                    @if($roleName === 'super_admin')
                                        <span class="badge badge-warning">Super Admin</span>
                                    @else
                                        <span class="badge badge-info">Admin</span>
                                    @endif
                                </td>

                                <td>
                                    @if($user->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Nonaktif</span>
                                    @endif
                                </td>

                                <td class="text-stone-500">
                                    {{ $user->last_login_at?->format('d M Y H:i') ?? 'Belum pernah login' }}
                                </td>

                                <td class="text-stone-500">
                                    {{ $user->created_at?->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <a
                                            href="{{ route('superadmin.users.edit', $user->id) }}"
                                            wire:navigate
                                            class="btn-secondary px-3 py-2 text-xs"
                                        >
                                            Edit
                                        </a>

                                        <button
                                            type="button"
                                            wire:click="toggleActive({{ $user->id }})"
                                            wire:confirm="Yakin ingin mengubah status user ini?"
                                            class="{{ $user->is_active ? 'btn-danger' : 'btn-primary' }} px-3 py-2 text-xs"
                                        >
                                            {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-stone-400">
                                    Belum ada user admin sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</div>