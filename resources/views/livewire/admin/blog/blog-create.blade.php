<div>
    {{-- Breadcrumb --}}
    <nav class="breadcrumb mb-5">
        <a href="{{ route('admin.blog.index') }}" wire:navigate class="breadcrumb-item">Blog</a>
        <svg class="w-4 h-4 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="breadcrumb-active">Tulis Artikel</span>
    </nav>

    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Tulis Artikel Baru</h2>
            <p class="admin-page-subtitle">Buat konten edukasi dan SEO untuk KOLE Coffee.</p>
        </div>
    </div>

    @include('livewire.admin.blog._form')
</div>