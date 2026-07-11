<?php

namespace App\Livewire\Public;

use App\Models\Testimonial;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.public')]
#[Title('Testimoni — KOLE Coffee Roastery')]
class TestimonialsPage extends Component
{
    use WithPagination;

    public function render()
    {
        $testimonials = Testimonial::query()
            ->active()
            ->latest()
            ->paginate(9);

        return view('livewire.public.testimonials-page', [
            'testimonials' => $testimonials,
            'title' => 'Testimoni — KOLE Coffee Roastery',
        ]);
    }
}