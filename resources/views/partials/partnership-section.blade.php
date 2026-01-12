@php
    $partnerships = [
        [
            'id' => 1,
            'title' => 'Schools + Colleges',
            'description' => 'Training youth to challenge everyday harassment and transform campus environments.',
            'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        ],
        [
            'id' => 2,
            'title' => 'Local Authorities',
            'description' => 'Training youth to challenge everyday harassment and transform campus environments.',
            'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        ],
        [
            'id' => 3,
            'title' => 'Organisations',
            'description' => 'Workplace safety, mobility initiatives, and inclusion strategies.',
            'image' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        ],
    ];
@endphp

<section class="relative py-6 md:py-10 lg:py-12 bg-gray-50 overflow-hidden" aria-labelledby="partnership-heading">
    <div class="absolute inset-0 opacity-[0.02]">
        <div class="w-full h-full"
            style="background-image: repeating-linear-gradient(0deg, #000 0px, #000 1px, transparent 1px, transparent 100px);">
        </div>
    </div>

    <div class="container-custom relative z-10">
        <div class="text-center mb-6 md:mb-8 lg:mb-12">
            <h2 id="partnership-heading"
                class="text-lg md:text-xl lg:text-2xl xl:text-3xl font-extrabold text-gray-900 mb-3 leading-[1.1] tracking-tight">
                Collaborations & Networks
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 lg:gap-10">
            @foreach($partnerships as $index => $partnership)
                <article
                    class="group relative bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 transition-all duration-700 ease-out hover:shadow-xl hover:-translate-y-2 hover:scale-[1.02]">
                    <div
                        class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-primary-500 to-primary-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                    </div>

                    <div class="relative h-[200px] md:h-[240px] lg:h-[280px] rounded-t-xl overflow-hidden">
                        <img src="{{ $partnership['image'] }}" alt="{{ $partnership['title'] }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent"></div>

                        <div
                            class="absolute top-3 left-3 w-10 h-10 bg-primary-500/90 backdrop-blur-sm rounded-full flex items-center justify-center group-hover:scale-110 group-hover:rotate-12 transition-all duration-500 shadow-lg">
                            <span
                                class="text-white font-bold text-sm">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>

                    <div class="relative p-4 md:p-5">
                        <h3
                            class="text-base md:text-lg lg:text-xl font-bold text-gray-900 mb-2 group-hover:text-primary-600 transition-all duration-500 leading-tight">
                            {{ $partnership['title'] }}
                        </h3>

                        <div class="mb-2 relative">
                            <div class="w-8 h-0.5 bg-primary-500 group-hover:w-12 transition-all duration-500 rounded-full">
                            </div>
                        </div>

                        <p
                            class="text-xs md:text-sm text-gray-700 leading-relaxed group-hover:text-gray-900 transition-colors duration-500">
                            {{ $partnership['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>