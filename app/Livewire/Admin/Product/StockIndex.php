<?php

namespace App\Livewire\Admin\Product;

use App\Models\Product;
use App\Models\StockMovement;
use App\Support\AuditLogger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Pengelolaan Stok')]
class StockIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $stockStatus = '';

    public ?int $selectedProductId = null;

    public string $movementType = StockMovement::TYPE_IN;
    public string $quantity = '';
    public string $targetStock = '';
    public string $note = '';

    public string $successMessage = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStockStatus(): void
    {
        $this->resetPage();
    }

    public function selectProduct(int $productId, string $type = StockMovement::TYPE_IN): void
    {
        $product = Product::findOrFail($productId);

        $this->selectedProductId = $product->id;
        $this->movementType = $type;
        $this->quantity = '';
        $this->targetStock = (string) $product->stock;
        $this->note = '';
        $this->successMessage = '';

        $this->resetValidation();
    }

    public function updatedMovementType(): void
    {
        $product = $this->selectedProduct();

        if ($product) {
            $this->targetStock = (string) $product->stock;
        }

        $this->quantity = '';
        $this->note = '';

        $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate($this->rules(), $this->messages());

        DB::transaction(function () {
            $product = Product::query()
                ->whereKey($this->selectedProductId)
                ->lockForUpdate()
                ->firstOrFail();

            $stockBefore = round((float) $product->stock, 2);
            $stockAfter = $stockBefore;
            $quantityForLog = 0.00;

            if ($this->movementType === StockMovement::TYPE_IN) {
                $quantityForLog = round((float) $this->quantity, 2);
                $stockAfter = round($stockBefore + $quantityForLog, 2);
            }

            if ($this->movementType === StockMovement::TYPE_OUT) {
                $quantityForLog = round((float) $this->quantity, 2);
                $stockAfter = round($stockBefore - $quantityForLog, 2);

                if ($stockAfter < 0) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok tidak cukup. Stok produk tidak boleh menjadi negatif.',
                    ]);
                }
            }

            if ($this->movementType === StockMovement::TYPE_ADJUSTMENT) {
                $stockAfter = round((float) $this->targetStock, 2);
                $quantityForLog = round($stockAfter - $stockBefore, 2);

                if ($stockAfter < 0) {
                    throw ValidationException::withMessages([
                        'targetStock' => 'Stok hasil adjustment tidak boleh negatif.',
                    ]);
                }
            }

            $product->update([
                'stock' => $stockAfter,
                'updated_by' => Auth::id(),
            ]);

            $movement = $product->stockMovements()->create([
    'user_id' => Auth::id(),
    'type' => $this->movementType,
    'quantity' => $quantityForLog,
    'stock_before' => $stockBefore,
    'stock_after' => $stockAfter,
    'note' => $this->note ?: null,
]);

AuditLogger::record(
    action: 'stock_update',
    module: 'stock',
    description: 'Update stok produk: ' . $product->name,
    oldValues: [
        'product_id' => $product->id,
        'product_name' => $product->name,
        'stock_before' => $stockBefore,
    ],
    newValues: [
        'product_id' => $product->id,
        'product_name' => $product->name,
        'movement_id' => $movement->id,
        'movement_type' => $this->movementType,
        'quantity' => $quantityForLog,
        'stock_after' => $stockAfter,
        'note' => $this->note ?: null,
    ],
);
        });

        $this->successMessage = 'Stok produk berhasil diperbarui.';

        $this->quantity = '';
        $this->note = '';

        $product = $this->selectedProduct();

        if ($product) {
            $this->targetStock = (string) $product->stock;
        }

        $this->resetPage();
    }

    protected function rules(): array
    {
        $rules = [
            'selectedProductId' => ['required', 'exists:products,id'],
            'movementType' => ['required', 'in:in,out,adjustment'],
            'note' => ['nullable', 'string', 'max:255'],
        ];

        if ($this->movementType === StockMovement::TYPE_ADJUSTMENT) {
            $rules['targetStock'] = ['required', 'numeric', 'min:0'];
        } else {
            $rules['quantity'] = ['required', 'numeric', 'min:0.01'];
        }

        return $rules;
    }

    protected function messages(): array
    {
        return [
            'selectedProductId.required' => 'Pilih produk terlebih dahulu.',
            'selectedProductId.exists' => 'Produk tidak ditemukan.',

            'movementType.required' => 'Pilih jenis perubahan stok.',
            'movementType.in' => 'Jenis perubahan stok tidak valid.',

            'quantity.required' => 'Jumlah stok wajib diisi.',
            'quantity.numeric' => 'Jumlah stok harus berupa angka.',
            'quantity.min' => 'Jumlah stok minimal 0.01 kg.',

            'targetStock.required' => 'Stok akhir wajib diisi.',
            'targetStock.numeric' => 'Stok akhir harus berupa angka.',
            'targetStock.min' => 'Stok akhir tidak boleh negatif.',

            'note.max' => 'Catatan maksimal 255 karakter.',
        ];
    }

    private function selectedProduct(): ?Product
    {
        if (! $this->selectedProductId) {
            return null;
        }

        return Product::query()->find($this->selectedProductId);
    }

    public function render()
    {
        $products = Product::query()
            ->with(['productForm', 'origin', 'species'])
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('sku', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->stockStatus === 'habis', fn ($query) => $query->where('stock', '<=', 0))
            ->when($this->stockStatus === 'terbatas', fn ($query) => $query->where('stock', '>', 0)->where('stock', '<', 10))
            ->when($this->stockStatus === 'tersedia', fn ($query) => $query->where('stock', '>=', 10))
            ->latest()
            ->paginate(10);

        $selectedProduct = $this->selectedProduct();

        $recentMovements = StockMovement::query()
            ->with(['product', 'user'])
            ->when($this->selectedProductId, fn ($query) => $query->where('product_id', $this->selectedProductId))
            ->latest()
            ->limit(10)
            ->get();

        return view('livewire.admin.product.stock-index', [
            'products' => $products,
            'selectedProduct' => $selectedProduct,
            'recentMovements' => $recentMovements,
        ]);
    }
}