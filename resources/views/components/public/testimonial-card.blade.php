@props(['testimonial'])

<div class="bg-white rounded-2xl p-6 border border-stone-100 shadow-sm flex flex-col gap-4 h-full">
    @if($testimonial->rating)
        <div class="flex gap-0.5">
            @for($i = 1; $i <= 5; $i++)
                <svg class="w-4 h-4 {{ $i <= $testimonial->rating ? 'text-kole-400' : 'text-stone-200' }}"
                     fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            @endfor
        </div>
    @endif

    <p class="text-stone-600 text-sm leading-relaxed flex-1 italic">
        “{{ $testimonial->content }}”
    </p>

    <div class="flex items-center gap-3 pt-4 border-t border-stone-100">
        <div class="w-11 h-11 rounded-full bg-kole-100 flex items-center justify-center shrink-0 overflow-hidden">
            @if($testimonial->avatar)
                <img
                    src="{{ asset('storage/' . $testimonial->avatar) }}"
                    alt="{{ $testimonial->customer_name }}"
                    class="w-full h-full object-cover"
                >
            @else
                <span class="text-kole-700 font-bold text-sm">
                    {{ strtoupper(substr($testimonial->customer_name, 0, 1)) }}
                </span>
            @endif
        </div>

        <div>
            <p class="font-semibold text-stone-800 text-sm">
                {{ $testimonial->customer_name }}
            </p>

            @if($testimonial->customer_title)
                <p class="text-stone-400 text-xs">
                    {{ $testimonial->customer_title }}
                </p>
            @endif
        </div>
    </div>
</div>