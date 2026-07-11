<?php

namespace App\Livewire\Admin\MasterData;

use App\Livewire\Concerns\HasMasterDataCrud;
use App\Models\RoastLevel;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Master Data - Roast Level')]
class RoastLevelIndex extends Component
{
    use WithPagination, HasMasterDataCrud;

    public string $name        = '';
    public string $slug        = '';
    public int    $level_order = 1;
    public string $description = '';
    public bool   $is_active   = true;

    public function resetForm(): void
    {
        $this->name        = '';
        $this->slug        = '';
        $this->level_order = 1;
        $this->description = '';
        $this->is_active   = true;
    }

    public function loadForEdit(int $id): void
    {
        // withoutGlobalScope agar bisa load tanpa terfilter urutan
        $record            = RoastLevel::withoutGlobalScope('ordered')->findOrFail($id);
        $this->name        = $record->name;
        $this->slug        = $record->slug;
        $this->level_order = $record->level_order;
        $this->description = $record->description ?? '';
        $this->is_active   = $record->is_active;
    }

    public function getModel() { return new RoastLevel(); }

    public function updatedName(string $value): void
    {
        if (!$this->editingId) {
            $this->slug = $this->generateSlug($value);
        }
    }

    public function save(): void
    {
        $data = $this->validate([
            'name'        => 'required|string|max:100',
            'slug'        => [
                'required', 'string', 'max:100', 'alpha_dash',
                \Illuminate\Validation\Rule::unique('roast_levels', 'slug')->ignore($this->editingId),
            ],
            'level_order' => 'required|integer|min:1|max:99',
            'description' => 'nullable|string|max:500',
            'is_active'   => 'boolean',
        ], [
            'name.required'        => 'Nama roast level wajib diisi.',
            'slug.unique'          => 'Slug sudah digunakan.',
            'level_order.required' => 'Urutan level wajib diisi.',
        ]);

        RoastLevel::updateOrCreate(['id' => $this->editingId], $data);

        $this->closeModal();
        $this->resetPage();
        $this->dispatch('notify', [
            'type'    => 'success',
            'message' => $this->editingId ? 'Roast level berhasil diperbarui.' : 'Roast level berhasil ditambahkan.',
        ]);
    }

    public function delete(): void
    {
        $record = RoastLevel::withoutGlobalScope('ordered')->findOrFail($this->deletingId);

        if ($record->products()->exists()) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Tidak bisa dihapus. Roast level masih dipakai produk.']);
            $this->closeModal();
            return;
        }

        $record->delete();
        $this->closeModal();
        $this->resetPage();
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Roast level berhasil dihapus.']);
    }

    public function render()
    {
        return view('livewire.admin.master-data.roast-level-index', [
            // withoutGlobalScope agar bisa kita sort manual di tabel
            'records' => RoastLevel::withoutGlobalScope('ordered')
                ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
                ->orderBy('level_order')->paginate(10),
            'title' => 'Master Data - Roast Level',
        ]);
    }
}