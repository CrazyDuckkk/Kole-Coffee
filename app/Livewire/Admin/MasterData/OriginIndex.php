<?php

namespace App\Livewire\Admin\MasterData;

use App\Livewire\Concerns\HasMasterDataCrud;
use App\Models\Origin;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Master Data - Asal Kopi')]
class OriginIndex extends Component
{
    use WithPagination, HasMasterDataCrud;

    public string $name        = '';
    public string $slug        = '';
    public string $region      = '';
    public string $altitude    = '';
    public string $description = '';
    public bool   $is_active   = true;

    public function resetForm(): void
    {
        $this->name        = '';
        $this->slug        = '';
        $this->region      = '';
        $this->altitude    = '';
        $this->description = '';
        $this->is_active   = true;
    }

    public function loadForEdit(int $id): void
    {
        $record            = Origin::findOrFail($id);
        $this->name        = $record->name;
        $this->slug        = $record->slug;
        $this->region      = $record->region      ?? '';
        $this->altitude    = $record->altitude    ?? '';
        $this->description = $record->description ?? '';
        $this->is_active   = $record->is_active;
    }

    public function getModel() { return new Origin(); }

    public function updatedName(string $value): void
    {
        if (!$this->editingId) {
            $this->slug = $this->generateSlug($value);
        }
    }

    public function save(): void
    {
        $data = $this->validate([
            'name'        => 'required|string|max:150',
            'slug'        => [
                'required', 'string', 'max:150', 'alpha_dash',
                \Illuminate\Validation\Rule::unique('origins', 'slug')->ignore($this->editingId),
            ],
            'region'      => 'nullable|string|max:100',
            'altitude'    => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
            'is_active'   => 'boolean',
        ], [
            'name.required' => 'Nama asal kopi wajib diisi.',
            'slug.unique'   => 'Slug sudah digunakan.',
        ]);

        Origin::updateOrCreate(['id' => $this->editingId], $data);

        $this->closeModal();
        $this->resetPage();
        $this->dispatch('notify', [
            'type'    => 'success',
            'message' => $this->editingId ? 'Asal kopi berhasil diperbarui.' : 'Asal kopi berhasil ditambahkan.',
        ]);
    }

    public function delete(): void
    {
        $record = Origin::findOrFail($this->deletingId);

        if ($record->products()->exists()) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Tidak bisa dihapus. Asal kopi masih dipakai produk.']);
            $this->closeModal();
            return;
        }

        $record->delete();
        $this->closeModal();
        $this->resetPage();
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Asal kopi berhasil dihapus.']);
    }

    public function render()
    {
        return view('livewire.admin.master-data.origin-index', [
            'records' => Origin::query()
                ->when($this->search, fn($q) => $q
                    ->where('name', 'like', "%{$this->search}%")
                    ->orWhere('region', 'like', "%{$this->search}%"))
                ->latest()->paginate(10),
            'title' => 'Master Data - Asal Kopi',
        ]);
    }
}