@php
    $features = [
        [
            'id' => 1,
            'title' => 'Mobility',
            'description' => "Movement shouldn't require fear management",
            'bgGradient' => 'from-blue-500 via-blue-600 to-blue-700',
        ],
        [
            'id' => 2,
            'title' => 'Care Infrastructure',
            'description' => "If care is invisible, women's needs disappear.",
            'bgGradient' => 'from-purple-500 via-purple-600 to-purple-700',
        ],
        [
            'id' => 3,
            'title' => 'Representation',
            'description' => 'Decisions shape cities. Women deserve a seat at the table.',
            'bgGradient' => 'from-pink-500 via-pink-600 to-pink-700',
        ],
        [
            'id' => 4,
            'title' => 'Data',
            'description' => "What isn't counted doesn't change. We bring women into the metrics",
            'bgGradient' => 'from-orange-500 via-orange-600 to-orange-700',
        ],
    ];
@endphp

<section class="relative py-6 md:py-10 lg:py-12 overflow-hidden" aria-labelledby="how-we-build-heading">
    <div class="absolute inset-0 bg-gradient-to-b from-gray-50/50 via-white to-gray-50/30"></div>

    <div class="container-custom relative z-10">
        <div class="text-center mb-4">
            <span class="text-[10px] md:text-xs font-semibold text-primary-600 uppercase tracking-[0.15em]">
                My Approach
            </span>
        </div>

        <h2 id="how-we-build-heading"
            class="text-lg md:text-xl lg:text-2xl xl:text-3xl font-extrabold text-gray-900 mb-6 md:mb-8 text-center leading-[1.1] tracking-tight max-w-4xl mx-auto">
            Cities that Work for Everyone
        </h2>

        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                @foreach($features as $index => $feature)
                    <div
                        class="group relative bg-white rounded-2xl p-6 md:p-8 border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 h-full flex flex-col overflow-hidden">
                        <div
                            class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r {{ $feature['bgGradient'] }} opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>

                        <div class="mb-6 relative">
                            <div
                                class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $feature['bgGradient'] }} flex items-center justify-center shadow-lg text-white font-bold text-xl transform group-hover:rotate-6 transition-transform duration-300">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>
                        </div>

                        <h3
                            class="text-lg font-bold text-gray-900 mb-2 group-hover:text-primary-600 transition-colors duration-300">
                            {{ $feature['title'] }}
                        </h3>

                        <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                            {{ $feature['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="text-center mt-8 md:mt-10">
            <a href="{{ route('resources.index') }}"
                class="inline-flex items-center gap-2 px-6 py-3 border border-gray-200 text-gray-600 font-medium rounded-full hover:bg-gray-50 hover:text-primary-600 hover:border-primary-200 transition-all duration-300 text-sm">
                <span>Explore Our Work</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</section>