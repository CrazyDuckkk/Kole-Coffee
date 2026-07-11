<div>
    <section class="section-public section-cream">
        <div class="container-public">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="section-eyebrow mb-3">Testimoni</p>
                <h1 class="section-title mb-4">Cerita Pelanggan KOLE Coffee</h1>
                <p class="section-subtitle mx-auto">
                    Pendapat pelanggan yang sudah menikmati coffee beans dari KOLE Coffee Roastery.
                </p>
            </div>

            @if($testimonials->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($testimonials as $testimonial)
                        <x-public.testimonial-card :testimonial="$testimonial" />
                    @endforeach
                </div>

                @if($testimonials->hasPages())
                    <div class="mt-10">
                        {{ $testimonials->links() }}
                    </div>
                @endif
            @else
                <div class="bg-white rounded-2xl border border-stone-100 p-12 text-center">
                    <p class="text-stone-400">
                        Testimoni pelanggan akan segera hadir.
                    </p>
                </div>
            @endif
        </div>
    </section>
</div>