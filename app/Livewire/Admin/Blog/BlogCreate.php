<?php

namespace App\Livewire\Admin\Blog;

use App\Models\Blog;
use App\Support\AuditLogger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Tulis Artikel')]
class BlogCreate extends Component
{
    use WithFileUploads;

    public string $title        = '';
    public string $slug         = '';
    public string $excerpt      = '';
    public string $content      = '';
    public bool   $is_published = false;
    public string $published_at = '';
    public mixed  $featured_image = null;

    // Auto-generate slug saat title diketik
    public function updatedTitle(string $value): void
    {
        $this->slug = Str::slug($value);
    }

    public function save(): void
    {
        $this->validate([
            'title'          => 'required|string|max:200',
            'slug'           => ['required', 'string', 'max:200', 'alpha_dash',
                                 Rule::unique('blogs', 'slug')],
            'excerpt'        => 'nullable|string|max:300',
            'content'        => 'nullable|string',
            'is_published'   => 'boolean',
            'published_at'   => 'nullable|date',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'title.required'       => 'Judul artikel wajib diisi.',
            'slug.required'        => 'Slug wajib diisi.',
            'slug.unique'          => 'Slug sudah digunakan, gunakan yang lain.',
            'slug.alpha_dash'      => 'Slug hanya boleh huruf, angka, dan tanda hubung.',
            'excerpt.max'          => 'Ringkasan maksimal 300 karakter.',
            'featured_image.image' => 'File harus berupa gambar.',
            'featured_image.max'   => 'Ukuran gambar maksimal 2MB.',
        ]);

        $imagePath = null;
        if ($this->featured_image) {
            $imagePath = $this->featured_image->store('blogs', 'public');
        }

        $blog = Blog::create([
    'title'          => $this->title,
    'slug'           => $this->slug,
    'excerpt'        => $this->excerpt ?: null,
    'content'        => $this->content ?: null,
    'featured_image' => $imagePath,
    'is_published'   => $this->is_published,
    'published_at'   => $this->is_published && $this->published_at
                            ? $this->published_at
                            : ($this->is_published ? now() : null),
    'created_by'     => Auth::id(),
]);

AuditLogger::record(
    action: 'create',
    module: 'blog',
    description: 'Menambahkan artikel blog: ' . $blog->title,
    newValues: $blog->only([
        'id',
        'title',
        'slug',
        'excerpt',
        'featured_image',
        'is_published',
        'published_at',
        'created_by',
    ]),
);

        session()->flash('success', 'Artikel berhasil disimpan.');
        $this->redirect(route('admin.blog.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.blog.blog-create', [
            'title' => 'Tulis Artikel',
        ]);
    }
}