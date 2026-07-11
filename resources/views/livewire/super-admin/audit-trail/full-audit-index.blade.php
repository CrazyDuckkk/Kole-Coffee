<div class="space-y-6">

    {{-- ══ HEADER ══════════════════════════════════════════════════ --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <p class="text-sm font-medium text-kole-700">
                Super Admin / Full Audit Trail
            </p>
            <h1 class="mt-1 text-2xl font-display font-bold text-stone-900">
                Full Audit Trail
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-stone-500">
                Super Admin dapat melihat seluruh aktivitas semua admin dan owner di sistem KOLE Coffee.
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

    {{-- ══ SUMMARY CARDS — khusus Super Admin ════════════════════ --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="stat-card">
            <p class="stat-card-label">Total Log</p>
            <p class="stat-card-value">{{ number_format($summary['total']) }}</p>
            <p class="stat-card-change">Semua aktivitas tercatat</p>
        </div>

        <div class="stat-card">
            <p class="stat-card-label">Aktivitas Hari Ini</p>
            <p class="stat-card-value">{{ number_format($summary['today']) }}</p>
            <p class="stat-card-change">{{ now()->translatedFormat('d M Y') }}</p>
        </div>

        <div class="stat-card">
            <p class="stat-card-label">Total Admin</p>
            <p class="stat-card-value">{{ number_format($summary['total_users']) }}</p>
            <p class="stat-card-change">Semua akun terdaftar</p>
        </div>

        <div class="stat-card">
            <p class="stat-card-label">Admin Aktif</p>
            <p class="stat-card-value">{{ number_format($summary['active_users']) }}</p>
            <p class="stat-card-change">Status is_active = true</p>
        </div>
    </div>

    {{-- ══ FILTER ══════════════════════════════════════════════════ --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="text-sm font-semibold text-stone-800">Filter Audit Trail</h2>
                <p class="mt-1 text-xs text-stone-500">
                    Saring log berdasarkan user, modul, aksi, tanggal, atau kata kunci.
                </p>
            </div>
        </div>

        <div class="card-body">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

                {{-- Search --}}
                <div>
                    <label class="form-label">Cari Aktivitas</label>
                    <input
                        type="text"
                        wire:model.live.debounce.400ms="search"
                        class="form-input"
                        placeholder="Deskripsi, IP, nama, atau email..."
                    >
                </div>

                {{-- Filter User --}}
                <div>
                    <label class="form-label">User</label>
                    <select wire:model.live="userFilter" class="form-select">
                        <option value="">Semua User</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }}
                                ({{ $user->getRoleNames()->first() ?? 'no role' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Module --}}
                <div>
                    <label class="form-label">Modul</label>
                    <select wire:model.live="moduleFilter" class="form-select">
                        <option value="">Semua Modul</option>
                        @foreach ($moduleOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Action --}}
                <div>
                    <label class="form-label">Aksi</label>
                    <select wire:model.live="actionFilter" class="form-select">
                        <option value="">Semua Aksi</option>
                        @foreach ($actionOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal Mulai --}}
                <div>
                    <label class="form-label">Tanggal Mulai</label>
                    <input
                        type="date"
                        wire:model.live="startDate"
                        class="form-input"
                    >
                </div>

                {{-- Tanggal Selesai --}}
                <div>
                    <label class="form-label">Tanggal Selesai</label>
                    <input
                        type="date"
                        wire:model.live="endDate"
                        class="form-input"
                    >
                </div>

            </div>

            {{-- Indikator filter aktif --}}
            @php
                $hasFilter = $search || $userFilter || $moduleFilter || $actionFilter || $startDate || $endDate;
            @endphp

            @if ($hasFilter)
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-medium text-stone-500">Filter aktif:</span>

                    @if ($search)
                        <span class="badge badge-info">Keyword: {{ $search }}</span>
                    @endif
                    @if ($userFilter)
                        <span class="badge badge-info">
                            User: {{ $users->firstWhere('id', $userFilter)?->name ?? $userFilter }}
                        </span>
                    @endif
                    @if ($moduleFilter)
                        <span class="badge badge-info">Modul: {{ $moduleOptions[$moduleFilter] ?? $moduleFilter }}</span>
                    @endif
                    @if ($actionFilter)
                        <span class="badge badge-info">Aksi: {{ $actionOptions[$actionFilter] ?? $actionFilter }}</span>
                    @endif
                    @if ($startDate)
                        <span class="badge badge-info">Dari: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}</span>
                    @endif
                    @if ($endDate)
                        <span class="badge badge-info">Sampai: {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- ══ TABEL LOG ═══════════════════════════════════════════════ --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="text-sm font-semibold text-stone-800">
                    Daftar Aktivitas
                    <span class="ml-1 font-normal text-stone-400">
                        ({{ number_format($audits->total()) }} log ditemukan)
                    </span>
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Data terbaru ditampilkan paling atas. Halaman {{ $audits->currentPage() }} dari {{ $audits->lastPage() }}.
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
                            <th>Role</th>
                            <th>Modul</th>
                            <th>Aksi</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                            <th>Detail Perubahan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($audits as $audit)
                            <tr>
                                {{-- Waktu --}}
                                <td class="whitespace-nowrap text-stone-500 text-xs">
                                    <span class="font-medium text-stone-700">
                                        {{ $audit->created_at?->format('d M Y') ?? '-' }}
                                    </span>
                                    <br>
                                    {{ $audit->created_at?->format('H:i:s') ?? '' }}
                                </td>

                                {{-- User --}}
                                <td>
                                    <div>
                                        <p class="font-medium text-stone-800 text-sm">
                                            {{ $audit->user?->name ?? 'System' }}
                                        </p>
                                        <p class="text-xs text-stone-400">
                                            {{ $audit->user?->email ?? '-' }}
                                        </p>
                                    </div>
                                </td>

                                {{-- Role badge --}}
                                <td>
                                    @if ($audit->user)
                                        @if ($audit->user->isSuperAdmin())
                                            <span class="badge badge-warning">Owner</span>
                                        @elseif ($audit->user->isAdmin())
                                            <span class="badge badge-info">Admin</span>
                                        @else
                                            <span class="badge badge-info">-</span>
                                        @endif
                                    @else
                                        <span class="text-xs text-stone-400">System</span>
                                    @endif
                                </td>

                                {{-- Module --}}
                                <td>
                                    <span class="badge badge-info">
                                        {{ $audit->module_label }}
                                    </span>
                                </td>

                                {{-- Action --}}
                                <td>
                                    <span class="{{ $audit->badge_class }}">
                                        {{ $audit->action_label }}
                                    </span>
                                </td>

                                {{-- Description --}}
                                <td class="max-w-xs text-sm text-stone-600">
                                    {{ $audit->description }}
                                </td>

                                {{-- IP --}}
                                <td class="whitespace-nowrap text-xs text-stone-500 font-mono">
                                    {{ $audit->ip_address ?: '-' }}
                                </td>

                                {{-- Detail perubahan --}}
                                <td class="min-w-72">
                                    @if ($audit->old_values || $audit->new_values)
                                        <details class="rounded-lg border border-stone-200 bg-stone-50 p-3">
                                            <summary class="cursor-pointer text-xs font-semibold text-stone-700 select-none">
                                                Lihat perubahan
                                            </summary>

                                            @if ($audit->old_values)
                                                <div class="mt-3">
                                                    <p class="text-xs font-semibold text-red-500">Sebelum</p>
                                                    <pre class="mt-1 max-h-40 overflow-auto rounded-md bg-white p-3 text-xs text-stone-600 border border-stone-200">{{ json_encode($audit->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                </div>
                                            @endif

                                            @if ($audit->new_values)
                                                <div class="mt-3">
                                                    <p class="text-xs font-semibold text-green-600">Sesudah</p>
                                                    <pre class="mt-1 max-h-40 overflow-auto rounded-md bg-white p-3 text-xs text-stone-600 border border-stone-200">{{ json_encode($audit->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                </div>
                                            @endif
                                        </details>
                                    @else
                                        <span class="text-xs text-stone-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <svg class="w-10 h-10 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                        <p class="text-sm font-medium text-stone-500">Belum ada log aktivitas</p>
                                        <p class="text-xs text-stone-400">
                                            @if ($search || $userFilter || $moduleFilter || $actionFilter || $startDate || $endDate)
                                                Tidak ada hasil sesuai filter yang dipilih.
                                            @else
                                                Aktivitas admin akan muncul di sini setelah ada yang login.
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($audits->hasPages())
                <div class="mt-4">
                    {{ $audits->links() }}
                </div>
            @endif
        </div>
    </div>

</div>