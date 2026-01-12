@php
    $navigation = [
        ['name' => 'Home', 'href' => route('home')],
        ['name' => 'About Us', 'href' => route('about')],
        ['name' => 'The Human City Podcast', 'href' => route('podcast')],
        ['name' => 'Resources', 'href' => route('resources.index')],
    ];

    $socialLinks = [
        [
            'name' => 'YouTube',
            'href' => '#',
            'icon' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" /></svg>',
        ],
        [
            'name' => 'Spotify',
            'href' => '#',
            'icon' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.84-.179-.84-.66 0-.419.34-.719.78-.84 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.24 1.021zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.24 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.42 1.56-.299.421-1.02.599-1.559.3z" /></svg>',
        ],
        [
            'name' => 'LinkedIn',
            'href' => '#',
            'icon' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" clip-rule="evenodd" /></svg>',
        ],
    ];
@endphp

<footer class="relative bg-gray-950 text-gray-300 overflow-hidden" aria-label="Footer">
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-950 to-black opacity-50"></div>

    <div class="container-custom relative z-10 py-4 md:py-6 lg:py-8">
        <div class="max-w-6xl mx-auto">
            <div class="mb-6 md:mb-8">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6 lg:gap-8">
                    <div class="flex-1 max-w-2xl">
                        <div class="mb-3">
                            <a href="{{ route('home') }}" aria-label="Home" class="inline-block group">
                                <img src="{{ asset('images/logo-white.webp') }}" alt="SheCity India Logo"
                                    class="h-8 md:h-10 w-auto object-contain group-hover:opacity-80 transition-opacity duration-300">
                            </a>
                        </div>
                        <p class="text-xs md:text-sm text-gray-400 leading-relaxed max-w-xl">
                            Designing safer, inclusive cities for everyone because a city that works for women works for
                            all.
                        </p>
                    </div>

                    <div class="flex-shrink-0">
                        <a href="{{ route('contact') }}"
                            class="inline-flex items-center gap-2 bg-primary-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-gray-950 transition-all duration-300 shadow-lg hover:shadow-xl group text-xs md:text-sm">
                            <span>Get In Touch</span>
                            <svg class="w-3 h-3 transform group-hover:translate-x-1 transition-transform duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="h-px bg-gradient-to-r from-transparent via-gray-800 to-transparent mb-6 md:mb-8"></div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10 mb-6 md:mb-8">
                <nav aria-label="Footer navigation">
                    <h3 class="text-xs font-semibold text-white uppercase tracking-wider mb-4">Navigation</h3>
                    <ul class="space-y-2 text-xs md:text-sm">
                        @foreach($navigation as $item)
                            <li>
                                <a href="{{ $item['href'] }}"
                                    class="text-gray-400 hover:text-white transition-colors duration-200 inline-block group">
                                    {{ $item['name'] }}
                                    <span
                                        class="block w-0 h-0.5 bg-primary-500 group-hover:w-full transition-all duration-300 mt-0.5"></span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div>
                    <h3 class="text-xs font-semibold text-white uppercase tracking-wider mb-4">Contact</h3>
                    <ul class="space-y-2 text-xs md:text-sm">
                        <li>
                            <a href="mailto:info@shecityindia.com"
                                class="text-gray-400 hover:text-white transition-colors duration-200 inline-block group">
                                info@shecityindia.com
                                <span
                                    class="block w-0 h-0.5 bg-primary-500 group-hover:w-full transition-all duration-300 mt-0.5"></span>
                            </a>
                        </li>
                        <li>
                            <a href="tel:+919876543210"
                                class="text-gray-400 hover:text-white transition-colors duration-200 inline-block group">
                                +91-9876543210
                                <span
                                    class="block w-0 h-0.5 bg-primary-500 group-hover:w-full transition-all duration-300 mt-0.5"></span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold text-white uppercase tracking-wider mb-4">Connect</h3>
                    <ul class="flex flex-col space-y-2 text-xs md:text-sm">
                        @foreach($socialLinks as $item)
                            <li>
                                <a href="{{ $item['href'] }}"
                                    class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors duration-200 group"
                                    aria-label="{{ $item['name'] }}">
                                    <span class="transform group-hover:scale-110 transition-transform duration-200">
                                        {!! $item['icon'] !!}
                                    </span>
                                    <span>{{ $item['name'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="h-px bg-gradient-to-r from-transparent via-gray-800 to-transparent mb-4 md:mb-6"></div>

            <div class="text-center md:flex justify-between items-center opacity-70">
                <p class="text-xs text-gray-400">
                    © {{ date('Y') }} SheCity India. All Rights Reserved.
                </p>
                <p class="text-xs text-gray-400 mt-2 md:mt-0">
                    Crafted with ❤️ by <a href="https://qublet.in/"
                        class="text-white hover:text-primary-400 transition-colors font-medium" target="_blank"
                        rel="noopener noreferrer">Qublet Technology LLP</a>
                </p>
            </div>
        </div>
    </div>
</footer>