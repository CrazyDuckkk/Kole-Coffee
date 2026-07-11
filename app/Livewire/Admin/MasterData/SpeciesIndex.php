<?php

namespace App\Livewire\Admin\MasterData;

use App\Livewire\Concerns\HasMasterDataCrud;
use App\Models\Species;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Master Data - Spesies Kopi')]
class SpeciesIndex extends Component
{
    use WithPagination, HasMasterDataCrud;

    public string $name        = '';
    public string $slug        = '';
    public string $description = '';
    public bool   $is_active   = true;

    public function resetForm(): void
    {
        $this->name        = '';
        $this->slug        = '';
        $this->description = '';
        $this->is_active   = true;
    }

    public function loadForEdit(int $id): void
    {
        $record            = Species::findOrFail($id);
        $this->name        = $record->name;
        $this->slug        = $record->slug;
        $this->description = $record->description ?? '';
        $this->is_active   = $record->is_active;
    }

    public function getModel() { return new Species(); }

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
                \Illuminate\Validation\Rule::unique('species', 'slug')->ignore($this->editingId),
            ],
            'description' => 'nullable|string|max:500',
            'is_active'   => 'boolean',
        ], [
            'name.required' => 'Nama spesies wajib diisi.',
            'slug.unique'   => 'Slug sudah digunakan.',
        ]);

        Species::updateOrCreate(['id' => $this->editingId], $data);

        $this->closeModal();
        $this->resetPage();
        $this->dispatch('notify', [
            'type'    => 'success',
            'message' => $this->editingId ? 'Spesies berhasil diperbarui.' : 'Spesies berhasil ditambahkan.',
        ]);
    }

    public function delete(): void
    {
        $record = Species::findOrFail($this->deletingId);

        if ($record->products()->exists()) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Tidak bisa dihapus. Spesies masih dipakai produk.']);
            $this->closeModal();
            return;
        }

        $record->delete();
        $this->closeModal();
        $this->resetPage();
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Spesies berhasil dihapus.']);
    }

    public function render()
    {
        return view('livewire.admin.master-data.species-index', [
            'records' => Species::query()
                ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
                ->latest()->paginate(10),
            'title' => 'Master Data - Spesies Kopi',
        ]);
    }
}