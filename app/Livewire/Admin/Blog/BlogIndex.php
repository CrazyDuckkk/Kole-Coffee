<?php

namespace App\Livewire\Admin\Blog;

use App\Models\Blog;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Manajemen Blog')]
class BlogIndex extends Component
{
    use WithPagination;

    public string $search = '';

    // Reset halaman saat search berubah
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function togglePublish(int $id): void
    {
        $blog = Blog::findOrFail($id);
        $blog->is_published = ! $blog->is_published;

        // Set published_at saat pertama kali dipublish
        if ($blog->is_published && ! $blog->published_at) {
            $blog->published_at = now();
        }

        $blog->save();

        $this->dispatch('notify', [
            'type'    => 'success',
            'message' => $blog->is_published
                ? 'Artikel berhasil dipublish.'
                : 'Artikel berhasil di-unpublish.',
        ]);
    }

    public function delete(int $id): void
    {
        $blog = Blog::findOrFail($id);

        // Hapus gambar dari storage jika ada
        if ($blog->featured_image) {
            Storage::disk('public')->delete($blog->featured_image);
        }

        $blog->delete();

        $this->dispatch('notify', [
            'type'    => 'success',
            'message' => 'Artikel berhasil dihapus.',
        ]);
    }

    public function render()
    {
        $blogs = Blog::query()
            ->with('author')
            ->when($this->search !== '', function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.blog.blog-index', [
            'blogs' => $blogs,
            'title' => 'Manajemen Blog',
        ]);
    }
}