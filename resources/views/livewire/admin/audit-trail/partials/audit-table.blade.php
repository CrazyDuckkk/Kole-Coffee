<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <p class="text-sm font-medium text-kole-700">Admin / Audit Trail</p>

            <h1 class="mt-1 text-2xl font-display font-bold text-stone-900">
                {{ $pageTitle }}
            </h1>

            <p class="mt-2 max-w-2xl text-sm text-stone-500">
                {{ $pageDescription }}
            </p>
        </div>

        <button
            type="button"
            wire:click="resetFilters"
            class="btn-secondary w-full lg:w-auto"
        >
            Reset Filter
        </button>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="text-sm font-semibold text-stone-800">
                    Filter Audit Trail
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Gunakan filter untuk mencari aktivitas berdasarkan user, modul, aksi, dan tanggal.
                </p>
            </div>
        </div>

        <div class="card-body">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                <div>
                    <label class="form-label">Cari Aktivitas</label>
                    <input
                        type="text"
                        wire:model.live.debounce.400ms="search"
                        class="form-input"
                        placeholder="Cari deskripsi atau IP..."
                    >
                </div>

                <div>
                    <label class="form-label">User</label>
                    <select
                        wire:model.live="userFilter"
                        class="form-select"
                        @disabled(! $canFilterUser)
                    >
                        @if($canFilterUser)
                            <option value="">Semua User</option>
                        @endif

                        @foreach($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }} - {{ $user->email }}
                            </option>
                        @endforeach
                    </select>

                    @if(! $canFilterUser)
                        <p class="mt-1 text-xs text-stone-400">
                            Admin hanya dapat melihat log akun sendiri.
                        </p>
                    @endif
                </div>

                <div>
                    <label class="form-label">Module</label>
                    <select wire:model.live="moduleFilter" class="form-select">
                        <option value="">Semua Module</option>

                        @foreach($moduleOptions as $value => $label)
                            <option value="{{ $value }}">
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Action</label>
                    <select wire:model.live="actionFilter" class="form-select">
                        <option value="">Semua Action</option>

                        @foreach($actionOptions as $value => $label)
                            <option value="{{ $value }}">
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Tanggal Mulai</label>
                    <input
                        type="date"
                        wire:model.live="startDate"
                        class="form-input"
                    >
                </div>

                <div>
                    <label class="form-label">Tanggal Selesai</label>
                    <input
                        type="date"
                        wire:model.live="endDate"
                        class="form-input"
                    >
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="text-sm font-semibold text-stone-800">
                    Daftar Aktivitas
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Data terbaru ditampilkan paling atas.
                </p>
            </div>
        </div>

        <div class="card-body">
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Module</th>
                            <th>Action</th>
                            <th>Deskripsi</th>
                            <th>IP</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($audits as $audit)
                            <tr>
                                <td class="whitespace-nowrap text-stone-500">
                                    {{ $audit->created_at?->format('d M Y H:i') ?? '-' }}
                                </td>

                                <td>
                                    <div>
                                        <p class="font-medium text-stone-800">
                                            {{ $audit->user?->name ?? 'System' }}
                                        </p>
                                        <p class="text-xs text-stone-400">
                                            {{ $audit->user?->email ?? '-' }}
                                        </p>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge badge-info">
                                        {{ $audit->module_label }}
                                    </span>
                                </td>

                                <td>
                                    <span class="{{ $audit->badge_class }}">
                                        {{ $audit->action_label }}
                                    </span>
                                </td>

                                <td class="max-w-sm text-stone-600">
                                    {{ $audit->description }}
                                </td>

                                <td class="whitespace-nowrap text-stone-500">
                                    {{ $audit->ip_address ?: '-' }}
                                </td>

                                <td class="min-w-72">
                                    @if($audit->old_values || $audit->new_values)
                                        <details class="rounded-lg border border-stone-200 bg-stone-50 p-3">
                                            <summary class="cursor-pointer text-xs font-semibold text-stone-700">
                                                Lihat perubahan
                                            </summary>

                                            @if($audit->old_values)
                                                <div class="mt-3">
                                                    <p class="text-xs font-semibold text-stone-500">
                                                        Old Values
                                                    </p>
                                                    <pre class="mt-1 max-h-40 overflow-auto rounded-md bg-white p-3 text-xs text-stone-600">{{ json_encode($audit->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                </div>
                                            @endif

                                            @if($audit->new_values)
                                                <div class="mt-3">
                                                    <p class="text-xs font-semibold text-stone-500">
                                                        New Values
                                                    </p>
                                                    <pre class="mt-1 max-h-40 overflow-auto rounded-md bg-white p-3 text-xs text-stone-600">{{ json_encode($audit->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                </div>
                                            @endif
                                        </details>
                                    @else
                                        <span class="text-xs text-stone-400">
                                            Tidak ada detail.
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-stone-400">
                                    Belum ada audit trail sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($audits->hasPages())
                <div class="mt-4">
                    {{ $audits->links() }}
                </div>
            @endif
        </div>
    </div>
</div>