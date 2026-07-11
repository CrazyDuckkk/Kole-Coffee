<?php

namespace App\Livewire\Admin\Testimonial;

use App\Models\Testimonial;
use App\Support\AuditLogger;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Form Testimoni')]
class TestimonialForm extends Component
{
    use WithFileUploads;

    public ?int $testimonialId = null;

    public string $customer_name = '';
    public string $customer_title = '';
    public string $content = '';
    public string $rating = '';
    public bool $is_featured = false;
    public bool $is_active = true;

    public mixed $avatar = null;
    public ?string $existingAvatar = null;

    public function mount(?int $testimonialId = null): void
    {
        if (! $testimonialId) {
            return;
        }

        $testimonial = Testimonial::findOrFail($testimonialId);

        $this->testimonialId = $testimonial->id;
        $this->customer_name = $testimonial->customer_name;
        $this->customer_title = $testimonial->customer_title ?? '';
        $this->content = $testimonial->content;
        $this->rating = $testimonial->rating ? (string) $testimonial->rating : '';
        $this->is_featured = $testimonial->is_featured;
        $this->is_active = $testimonial->is_active;
        $this->existingAvatar = $testimonial->avatar;
    }

    public function save()
    {
        $validated = $this->validate(
            [
                'customer_name' => ['required', 'string', 'max:150'],
                'customer_title' => ['nullable', 'string', 'max:150'],
                'content' => ['required', 'string', 'min:10'],
                'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
                'is_featured' => ['boolean'],
                'is_active' => ['boolean'],
                'avatar' => ['nullable', 'image', 'max:2048'],
            ],
            [
                'customer_name.required' => 'Nama customer wajib diisi.',
                'content.required' => 'Isi testimoni wajib diisi.',
                'content.min' => 'Isi testimoni minimal 10 karakter.',
                'rating.integer' => 'Rating harus berupa angka.',
                'rating.min' => 'Rating minimal 1.',
                'rating.max' => 'Rating maksimal 5.',
                'avatar.image' => 'File foto harus berupa gambar.',
                'avatar.max' => 'Ukuran foto maksimal 2MB.',
            ]
        );

        unset($validated['avatar']);

        $validated['rating'] = $this->rating === '' ? null : (int) $this->rating;

        if ($this->avatar) {
            if ($this->existingAvatar) {
                Storage::disk('public')->delete($this->existingAvatar);
            }

            $validated['avatar'] = $this->avatar->store('testimonials', 'public');
        }

        if ($this->testimonialId) {
            $testimonial = Testimonial::findOrFail($this->testimonialId);

            $oldValues = $testimonial->only([
                'id',
                'customer_name',
                'customer_title',
                'content',
                'rating',
                'is_featured',
                'is_active',
                'avatar',
            ]);

            $testimonial->update($validated);

            $newValues = $testimonial->fresh()->only([
                'id',
                'customer_name',
                'customer_title',
                'content',
                'rating',
                'is_featured',
                'is_active',
                'avatar',
            ]);

            AuditLogger::record(
                action: 'update',
                module: 'testimonial',
                description: 'Memperbarui testimoni: ' . $testimonial->customer_name,
                oldValues: $oldValues,
                newValues: $newValues,
            );

            return redirect()
                ->route('admin.testimonials.index')
                ->with('success', 'Testimoni berhasil diperbarui.');
        }

        $testimonial = Testimonial::create($validated);

        AuditLogger::record(
            action: 'create',
            module: 'testimonial',
            description: 'Menambahkan testimoni: ' . $testimonial->customer_name,
            newValues: $testimonial->only([
                'id',
                'customer_name',
                'customer_title',
                'content',
                'rating',
                'is_featured',
                'is_active',
                'avatar',
            ]),
        );

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function removeAvatar(): void
    {
        if (! $this->testimonialId || ! $this->existingAvatar) {
            return;
        }

        $testimonial = Testimonial::findOrFail($this->testimonialId);

        Storage::disk('public')->delete($this->existingAvatar);

        $testimonial->update([
            'avatar' => null,
        ]);

        $this->existingAvatar = null;

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Foto testimoni berhasil dihapus.',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.testimonial.testimonial-form', [
            'title' => $this->testimonialId ? 'Edit Testimoni' : 'Tambah Testimoni',
        ]);
    }
}