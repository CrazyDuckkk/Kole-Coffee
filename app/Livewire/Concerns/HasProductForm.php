<?php

namespace App\Livewire\Concerns;

use App\Models\Origin;
use App\Models\Process;
use App\Models\ProductForm;
use App\Models\RoastLevel;
use App\Models\Species;
use Illuminate\Support\Str;

trait HasProductForm
{
    // ── Semua field form produk ─────────────────────────────────
    public string  $name              = '';
    public string  $slug              = '';
    public string  $sku               = '';
    public int     $product_form_id   = 0;
    public int     $species_id        = 0;
    public int     $origin_id         = 0;
    public int     $process_id        = 0;
    public ?int    $roast_level_id    = null;
    public string  $price             = '';
    public int     $stock             = 0;
    public string  $short_description = '';
    public string  $description       = '';
    public bool    $is_active         = true;
    public bool    $is_featured       = false;
    public string  $published_at      = '';
    public bool    $isEditMode        = false;

    // ── Computed: apakah form yang dipilih adalah Roasted Beans ─
    // Dipakai untuk show/hide field roast_level di view
    public function getIsRoastedProperty(): bool
    {
        if (!$this->product_form_id) return false;
        $form = ProductForm::find($this->product_form_id);
        return $form?->slug === ProductForm::ROASTED;
    }

    // ── Saat product_form berubah: reset roast_level jika green ─
    public function updatedProductFormId(): void
    {
        $form = ProductForm::find($this->product_form_id);
        if ($form?->slug === ProductForm::GREEN) {
            $this->roast_level_id = null;
        }
    }

    // ── Auto-generate slug dari name (hanya saat create) ────────
    public function updatedName(string $value): void
    {
        // Property $isEditMode wajib ada di komponen (true/false)
        if (!$this->isEditMode) {
            $this->slug = Str::slug($value);
        }
    }

    // ── Ambil semua data dropdown (dipanggil di mount) ──────────
    public function getMasterData(): array
    {
        return [
            'productForms' => ProductForm::orderBy('name')->get(),
            'speciesList'  => Species::active()->orderBy('name')->get(),
            'origins'      => Origin::active()->orderBy('name')->get(),
            'processes'    => Process::active()->orderBy('name')->get(),
            'roastLevels'  => RoastLevel::withoutGlobalScope('ordered')
                                ->where('is_active', true)
                                ->orderBy('level_order')->get(),
        ];
    }

    // ── Rules validasi produk ────────────────────────────────────
    public function productRules(): array
    {
        return [
            'name'              => 'required|string|max:200',
            'slug'              => 'required|string|max:200|alpha_dash',
            'sku'               => 'nullable|string|max:100',
            'product_form_id'   => 'required|integer|exists:product_forms,id',
            'species_id'        => 'required|integer|exists:species,id',
            'origin_id'         => 'required|integer|exists:origins,id',
            'process_id'        => 'required|integer|exists:processes,id',
            'roast_level_id'    => $this->getIsRoastedProperty()
                                    ? 'required|integer|exists:roast_levels,id'
                                    : 'nullable|integer|exists:roast_levels,id',
            'price'             => 'required|integer|min:1000',
            'stock'             => 'required|integer|min:0',
            'short_description' => 'nullable|string|max:300',
            'description'       => 'nullable|string',
            'is_active'         => 'boolean',
            'is_featured'       => 'boolean',
            'published_at'      => 'nullable|date',
        ];
    }

    public function productMessages(): array
    {
        return [
            'name.required'            => 'Nama produk wajib diisi.',
            'slug.required'            => 'Slug wajib diisi.',
            'slug.alpha_dash'          => 'Slug hanya boleh huruf, angka, dan tanda hubung.',
            'product_form_id.required' => 'Bentuk produk wajib dipilih.',
            'species_id.required'      => 'Spesies wajib dipilih.',
            'origin_id.required'       => 'Asal kopi wajib dipilih.',
            'process_id.required'      => 'Proses wajib dipilih.',
            'roast_level_id.required'  => 'Roast level wajib diisi untuk Roasted Beans.',
            'price.required'           => 'Harga wajib diisi.',
            'price.min'                => 'Harga minimum Rp 1.000.',
            'stock.required'           => 'Stok wajib diisi.',
        ];
    }
}