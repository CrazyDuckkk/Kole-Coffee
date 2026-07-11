@props(['blog'])

<a href="{{ route('blog.show', $blog->slug) }}"
   wire:navigate
   class="group flex flex-col bg-white rounded-2xl border border-stone-100
          overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1
          transition-all duration-200">

    {{-- Gambar --}}
    <div class="aspect-video overflow-hidden bg-cream-100">
        @if($blog->featured_image)
            <img src="{{ asset('storage/' . $blog->featured_image) }}"
                 alt="{{ $blog->title }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center bg-kole-50">
                <svg class="w-10 h-10 text-kole-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
            </div>
        @endif
    </div>

    {{-- Body --}}
    <div class="p-5 flex flex-col gap-2 flex-1">
        <div class="flex items-center gap-2 text-xs text-stone-400">
            <span>{{ $blog->formatted_date }}</span>
            <span>·</span>
            <span>{{ $blog->reading_time }}</span>
        </div>

        <h3 class="font-display font-bold text-stone-900 text-base leading-snug
                   group-hover:text-kole-700 transition-colors line-clamp-2">
            {{ $blog->title }}
        </h3>

        @if($blog->excerpt)
            <p class="text-stone-500 text-sm leading-relaxed line-clamp-2 flex-1">
                {{ $blog->excerpt }}
            </p>
        @endif

        <p class="text-kole-600 text-sm font-semibold mt-2">
            Baca selengkapnya →
        </p>
    </div>

</a>