<?php

namespace App\Livewire\Public\Blog;

use App\Models\Blog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Detail Artikel — KOLE Coffee Roastery')]
class BlogDetail extends Component
{
    public int $blogId = 0;

    public function mount(string $slug): void
    {
        $blog = Blog::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $this->blogId = $blog->id;
    }

    public function render()
    {
        $blog = Blog::with('author')->findOrFail($this->blogId);

        $relatedBlogs = Blog::published()
            ->where('id', '!=', $this->blogId)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('livewire.public.blog.blog-detail', [
            'blog'         => $blog,
            'relatedBlogs' => $relatedBlogs,
            'title'        => $blog->title . ' — KOLE Coffee Roastery',
        ]);
    }
}