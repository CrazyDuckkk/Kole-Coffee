{{--
    Partial tabel master data yang reusable.
    Variabel yang dibutuhkan dari parent:
    - $records   : hasil paginate
    - $columns   : array header kolom, contoh: ['Nama', 'Slug', 'Status']
    - $editingId : dari Livewire component (untuk highlight row yg sedang diedit)
--}}

<div class="table-wrapper">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-stone-200 bg-stone-50">
                <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider w-8">#</th>
                @foreach($columns as $col)
                    <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">
                        {{ $col }}
                    </th>
                @endforeach
                <th class="text-right px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            {{ $rows }}
        </tbody>
    </table>
</div>