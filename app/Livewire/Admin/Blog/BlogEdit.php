<?php

namespace App\Livewire\Admin\Blog;

use App\Models\Blog;
use App\Support\AuditLogger;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Edit Artikel')]
class BlogEdit extends Component
{
    use WithFileUploads;

    public int    $blogId       = 0;
    public string $title        = '';
    public string $slug         = '';
    public string $excerpt      = '';
    public string $content      = '';
    public bool   $is_published = false;
    public string $published_at = '';
    public mixed $featured_image = null;  // file baru (jika ganti)
    public ?string $existing_image = null; // path gambar lama

    public function mount(int $id): void
    {
        $blog = Blog::findOrFail($id);

        $this->blogId         = $blog->id;
        $this->title          = $blog->title;
        $this->slug           = $blog->slug;
        $this->excerpt        = $blog->excerpt        ?? '';
        $this->content        = $blog->content        ?? '';
        $this->is_published   = $blog->is_published;
        $this->published_at   = $blog->published_at
                                    ? $blog->published_at->format('Y-m-d\TH:i')
                                    : '';
        $this->existing_image = $blog->featured_image;
    }

    public function removeImage(): void
    {
        if ($this->existing_image) {
            Storage::disk('public')->delete($this->existing_image);
            Blog::findOrFail($this->blogId)->update(['featured_image' => null]);
            $this->existing_image = null;
        }
    }

    public function save(): void
    {
        $this->validate([
            'title'          => 'required|string|max:200',
            'slug'           => ['required', 'string', 'max:200', 'alpha_dash',
                                 Rule::unique('blogs', 'slug')->ignore($this->blogId)],
            'excerpt'        => 'nullable|string|max:300',
            'content'        => 'nullable|string',
            'is_published'   => 'boolean',
            'published_at'   => 'nullable|date',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'title.required'  => 'Judul artikel wajib diisi.',
            'slug.required'   => 'Slug wajib diisi.',
            'slug.unique'     => 'Slug sudah digunakan, gunakan yang lain.',
            'slug.alpha_dash' => 'Slug hanya boleh huruf, angka, dan tanda hubung.',
            'excerpt.max'     => 'Ringkasan maksimal 300 karakter.',
        ]);

        $blog = Blog::findOrFail($this->blogId);

        $oldValues = $blog->only([
            'id',
            'title',
            'slug',
            'excerpt',
            'featured_image',
            'is_published',
            'published_at',
        ]);

        $imagePath = $blog->featured_image; // default: gambar lama tidak berubah

        if ($this->featured_image) {
            // Hapus gambar lama dulu
            if ($blog->featured_image) {
                Storage::disk('public')->delete($blog->featured_image);
            }
            $imagePath = $this->featured_image->store('blogs', 'public');
        }

        $blog->update([
            'title'          => $this->title,
            'slug'           => $this->slug,
            'excerpt'        => $this->excerpt ?: null,
            'content'        => $this->content ?: null,
            'featured_image' => $imagePath,
            'is_published'   => $this->is_published,
            'published_at'   => $this->is_published && ! $blog->published_at
                                    ? now()
                                    : ($this->published_at ?: $blog->published_at),
        ]);

        $newValues = $blog->fresh()->only([
            'id',
            'title',
            'slug',
            'excerpt',
            'featured_image',
            'is_published',
            'published_at',
        ]);

        AuditLogger::record(
            action: 'update',
            module: 'blog',
            description: 'Memperbarui artikel blog: ' . $blog->title,
            oldValues: $oldValues,
            newValues: $newValues,
        );

        session()->flash('success', 'Artikel berhasil diperbarui.');
        $this->redirect(route('admin.blog.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.blog.blog-edit', [
            'title' => 'Edit Artikel',
        ]);
    }
}