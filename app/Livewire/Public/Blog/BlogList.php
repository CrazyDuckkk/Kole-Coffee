<?php

namespace App\Livewire\Public\Blog;

use App\Models\Blog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.public')]
#[Title('Blog — KOLE Coffee Roastery')]
class BlogList extends Component
{
    use WithPagination;

    public string $search = '';

    protected array $queryString = [
        'search' => ['except' => ''],
    ];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $blogs = Blog::query()
            ->published()
            ->when($this->search !== '', function ($q) {
                $q->where('title',   'like', '%' . $this->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $this->search . '%');
            })
            ->latest('published_at')
            ->paginate(9);

        return view('livewire.public.blog.blog-list', [
            'blogs' => $blogs,
        ]);
    }
}