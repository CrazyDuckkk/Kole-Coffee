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

    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)"
             class="fixed top-5 right-5 z-50 min-w-72">
            <div class="alert-success flex items-center gap-3 px-4 py-3 rounded-xl border shadow-lg text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Manajemen Testimoni</h2>
            <p class="admin-page-subtitle">
                Kelola testimoni pelanggan, status aktif, dan testimoni unggulan homepage.
            </p>
        </div>

        <a href="{{ route('admin.testimonials.create') }}" wire:navigate class="btn-primary">
            Tambah Testimoni
        </a>
    </div>

    <div class="bg-white rounded-xl border border-stone-200 mb-4 px-4 py-3 flex items-center gap-3">
        <div class="form-input-group flex-1 max-w-sm">
            <svg class="form-input-group-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>

            <input
                wire:model.live.debounce.300ms="search"
                type="search"
                placeholder="Cari customer atau isi testimoni..."
                class="form-input pl-9"
            >
        </div>

        <p class="text-sm text-stone-400 ml-auto">
            {{ $testimonials->total() }} testimoni
        </p>
    </div>

    <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">
        <div class="table-wrapper">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-200 bg-stone-50">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">
                            Customer
                        </th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">
                            Testimoni
                        </th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">
                            Rating
                        </th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">
                    @forelse($testimonials as $testimonial)
                        <tr class="hover:bg-stone-50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-full bg-kole-100 overflow-hidden flex items-center justify-center shrink-0">
                                        @if($testimonial->avatar)
                                            <img
                                                src="{{ asset('storage/' . $testimonial->avatar) }}"
                                                alt="{{ $testimonial->customer_name }}"
                                                class="w-full h-full object-cover"
                                            >
                                        @else
                                            <span class="text-kole-700 font-bold text-sm">
                                                {{ strtoupper(substr($testimonial->customer_name, 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>

                                    <div>
                                        <p class="font-semibold text-stone-800">
                                            {{ $testimonial->customer_name }}
                                        </p>

                                        @if($testimonial->customer_title)
                                            <p class="text-xs text-stone-400">
                                                {{ $testimonial->customer_title }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-3 max-w-sm">
                                <p class="text-stone-600 line-clamp-2">
                                    {{ $testimonial->content }}
                                </p>
                            </td>

                            <td class="px-4 py-3">
                                @if($testimonial->rating)
                                    <div class="flex items-center gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $testimonial->rating ? 'text-kole-400' : 'text-stone-200' }}"
                                                 fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                @else
                                    <span class="text-xs text-stone-400">Tanpa rating</span>
                                @endif
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex flex-col gap-2 items-start">
                                    <button wire:click="toggleActive({{ $testimonial->id }})">
                                        @if($testimonial->is_active)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-danger">Tersembunyi</span>
                                        @endif
                                    </button>

                                    <button wire:click="toggleFeatured({{ $testimonial->id }})">
                                        @if($testimonial->is_featured)
                                            <span class="badge badge-kole">Unggulan</span>
                                        @else
                                            <span class="badge badge-warning">Biasa</span>
                                        @endif
                                    </button>
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a
                                        href="{{ route('admin.testimonials.edit', $testimonial->id) }}"
                                        wire:navigate
                                        class="btn-ghost text-xs"
                                    >
                                        Edit
                                    </a>

                                    <button
                                        wire:click="delete({{ $testimonial->id }})"
                                        wire:confirm="Yakin ingin menghapus testimoni ini?"
                                        class="btn-danger text-xs px-3 py-2"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-stone-400">
                                Belum ada testimoni.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($testimonials->hasPages())
            <div class="px-4 py-3 border-t border-stone-100">
                {{ $testimonials->links() }}
            </div>
        @endif
    </div>
</div>