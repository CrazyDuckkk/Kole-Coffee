<?php

namespace App\Livewire\Admin\MasterData;

use App\Livewire\Concerns\HasMasterDataCrud;
use App\Models\ProductForm;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Master Data - Bentuk Produk')]
class ProductFormIndex extends Component
{
    use WithPagination, HasMasterDataCrud;

    // ── Field form ──────────────────────────────────────────────
    public string $name = '';
    public string $slug = '';

    // ── Reset semua field form ──────────────────────────────────
    public function resetForm(): void
    {
        $this->name = '';
        $this->slug = '';
    }

    // ── Load data untuk edit ────────────────────────────────────
    public function loadForEdit(int $id): void
    {
        $record     = ProductForm::findOrFail($id);
        $this->name = $record->name;
        $this->slug = $record->slug;
    }

    // ── Dipakai trait untuk toggleActive ───────────────────────
    public function getModel()
    {
        return new ProductForm();
    }

    // ── Auto-generate slug saat name diketik ────────────────────
    public function updatedName(string $value): void
    {
        if (!$this->editingId) {
            $this->slug = $this->generateSlug($value);
        }
    }

    // ── Simpan (create atau update) ─────────────────────────────
    public function save(): void
    {
        $data = $this->validate([
            'name' => 'required|string|max:100',
            'slug' => [
                'required', 'string', 'max:100', 'alpha_dash',
                \Illuminate\Validation\Rule::unique('product_forms', 'slug')
                    ->ignore($this->editingId),
            ],
        ], [
            'name.required' => 'Nama bentuk produk wajib diisi.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique'   => 'Slug sudah digunakan.',
            'slug.alpha_dash' => 'Slug hanya boleh huruf, angka, dan tanda hubung.',
        ]);

        ProductForm::updateOrCreate(['id' => $this->editingId], $data);

        $this->closeModal();
        $this->resetPage();

        $this->dispatch('notify', [
            'type'    => 'success',
            'message' => $this->editingId ? 'Bentuk produk berhasil diperbarui.' : 'Bentuk produk berhasil ditambahkan.',
        ]);
    }

    // ── Hapus data ──────────────────────────────────────────────
    public function delete(): void
    {
        $record = ProductForm::findOrFail($this->deletingId);

        if ($record->products()->exists()) {
            $this->dispatch('notify', [
                'type'    => 'error',
                'message' => 'Tidak bisa dihapus. Bentuk produk ini masih dipakai oleh produk.',
            ]);
            $this->closeModal();
            return;
        }

        $record->delete();
        $this->closeModal();
        $this->resetPage();

        $this->dispatch('notify', [
            'type'    => 'success',
            'message' => 'Bentuk produk berhasil dihapus.',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.master-data.product-form-index', [
            'records' => ProductForm::query()
                ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
                ->latest()
                ->paginate(10),
            'title' => 'Master Data - Bentuk Produk',
        ]);
    }
}