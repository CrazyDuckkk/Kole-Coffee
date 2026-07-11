<?php

namespace App\Livewire\Public;

use App\Models\Blog;
use App\Models\Product;
use App\Models\Testimonial;
use App\Support\WhatsappHelper;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('KOLE Coffee Roastery — Premium Single Origin Coffee')]
class HomePage extends Component
{
    public function render()
    {
        $featuredProducts = Product::query()
            ->with([
                'productForm',
                'origin',
                'species',
                'images' => fn ($q) => $q->orderByDesc('is_primary')->orderBy('sort_order'),
            ])
            ->active()
            ->featured()
            ->latest()
            ->limit(3)
            ->get();

        $testimonials = Testimonial::query()
            ->active()
            ->featured()
            ->latest()
            ->limit(3)
            ->get();

        $latestBlogs = Blog::query()
            ->published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('livewire.public.home-page', [
            'featuredProducts' => $featuredProducts,
            'testimonials' => $testimonials,
            'latestBlogs' => $latestBlogs,
            'whatsappUrl' => WhatsappHelper::url(
                'Halo KOLE Coffee, saya ingin mengetahui lebih lanjut tentang produk coffee beans.'
            ),
        ]);
    }
}