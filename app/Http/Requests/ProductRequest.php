<?php

namespace App\Http\Requests;

use App\Models\ProductForm;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Otorisasi dikontrol oleh middleware admin
    }

    public function rules(): array
    {
        return [
            'name'              => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description'       => ['nullable', 'string'],
            'product_form_id'   => ['required', 'exists:product_forms,id'],
            'species_id'        => ['required', 'exists:species,id'],
            'origin_id'         => ['required', 'exists:origins,id'],
            'process_id'        => ['required', 'exists:processes,id'],

            // ── VALIDASI BISNIS UTAMA ────────────────────────────
            // roast_level_id wajib jika product_form yang dipilih adalah Roasted Beans
            // Cek menggunakan rule 'required_if' dengan nilai product_form_id
            'roast_level_id' => [
                function ($attribute, $value, $fail) {
                    $formId   = $this->input('product_form_id');
                    $form     = ProductForm::find($formId);

                    if ($form && $form->isRoasted() && empty($value)) {
                        $fail('Roast level wajib diisi untuk produk Roasted Beans.');
                    }
                },
                'nullable',
                'exists:roast_levels,id',
            ],

            'price'            => ['required', 'integer', 'min:1000'],
            'stock'            => ['required', 'integer', 'min:0'],
            'weight_per_unit'  => ['nullable', 'string', 'max:50'],
            'flavor_notes'     => ['nullable', 'string', 'max:255'],
            'is_active'        => ['boolean'],
            'is_featured'      => ['boolean'],
            'meta_title'       => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:160'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'            => 'Nama produk wajib diisi.',
            'product_form_id.required' => 'Bentuk produk (Green/Roasted Beans) wajib dipilih.',
            'species_id.required'      => 'Species kopi wajib dipilih.',
            'origin_id.required'       => 'Asal biji kopi wajib dipilih.',
            'process_id.required'      => 'Proses pengolahan wajib dipilih.',
            'price.required'           => 'Harga produk wajib diisi.',
            'price.min'                => 'Harga minimal Rp 1.000.',
            'stock.required'           => 'Stok wajib diisi (boleh 0 jika kosong).',
        ];
    }
}