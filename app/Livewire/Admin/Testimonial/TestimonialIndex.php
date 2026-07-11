<?php

namespace App\Livewire\Admin\Testimonial;

use App\Models\Testimonial;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Manajemen Testimoni')]
class TestimonialIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function toggleActive(int $id): void
    {
        $testimonial = Testimonial::findOrFail($id);

        $testimonial->update([
            'is_active' => ! $testimonial->is_active,
        ]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $testimonial->is_active
                ? 'Testimoni berhasil ditampilkan.'
                : 'Testimoni berhasil disembunyikan.',
        ]);
    }

    public function toggleFeatured(int $id): void
    {
        $testimonial = Testimonial::findOrFail($id);

        $testimonial->update([
            'is_featured' => ! $testimonial->is_featured,
        ]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $testimonial->is_featured
                ? 'Testimoni berhasil dijadikan unggulan.'
                : 'Testimoni berhasil dihapus dari unggulan.',
        ]);
    }

    public function delete(int $id): void
    {
        $testimonial = Testimonial::findOrFail($id);

        if ($testimonial->avatar) {
            Storage::disk('public')->delete($testimonial->avatar);
        }

        $testimonial->delete();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Testimoni berhasil dihapus.',
        ]);
    }

    public function render()
    {
        $testimonials = Testimonial::query()
            ->when($this->search !== '', function ($query) {
                $query->where('customer_name', 'like', '%' . $this->search . '%')
                    ->orWhere('customer_title', 'like', '%' . $this->search . '%')
                    ->orWhere('content', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.testimonial.testimonial-index', [
            'testimonials' => $testimonials,
            'title' => 'Manajemen Testimoni',
        ]);
    }
}