@php
    $navigation = [
        ['name' => 'Home', 'href' => route('home')],
        ['name' => 'About', 'href' => route('about')],
        ['name' => 'The Human City Podcast', 'href' => route('podcast')],
        ['name' => 'Resources', 'href' => route('resources.index')],
        ['name' => 'Contact', 'href' => route('contact')],
    ];

    $socialLinks = [
        [
            'name' => 'YouTube',
            'href' => 'https://youtube.com',
            'icon' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M19.812 5.418c.861.23 1.538.907 1.768 1.768C21.998 8.746 22 12 22 12s0 3.255-.418 4.814a2.504 2.504 0 0 1-1.768 1.768c-1.56.419-7.814.419-7.814.419s-6.255 0-7.814-.419a2.505 2.505 0 0 1-1.768-1.768C2 15.255 2 12 2 12s0-3.255.417-4.814a2.507 2.507 0 0 1 1.768-1.768C5.744 5 11.998 5 11.998 5s6.255 0 7.814.418ZM15.194 12 10 15V9l5.194 3Z" clip-rule="evenodd" /></svg>',
        ],
        [
            'name' => 'Spotify',
            'href' => 'https://spotify.com',
            'icon' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.84-.179-.84-.66 0-.359.24-.66.54-.779 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.24 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.42 1.56-.299.421-1.02.599-1.56.3z" /></svg>',
        ],
        [
            'name' => 'LinkedIn',
            'href' => 'https://linkedin.com',
            'icon' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" clip-rule="evenodd" /></svg>',
        ],
    ];

    $contactInfo = [
        'email' => 'info@shecityindia.com',
        'phone' => '+91-9876543210',
    ];
@endphp

<header id="main-header"
    class="sticky top-0 left-0 right-0 z-50 transition-all duration-500 bg-white/95 backdrop-blur-md">
    <!-- Animated top accent line -->
    <div
        class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-transparent via-primary-500 to-transparent opacity-50">
    </div>

    <!-- Top Bar - Contact Info & Social Media -->
    <div class="hidden lg:block border-b border-gray-200/50 transition-all duration-500 bg-transparent">
        <div class="container-custom">
            <div class="flex items-center justify-between py-2.5">
                <!-- Contact Info -->
                <div class="flex items-center space-x-6">
                    <!-- Email -->
                    <a href="mailto:{{ $contactInfo['email'] }}"
                        class="flex items-center space-x-2 text-xs text-gray-600 hover:text-primary-600 transition-colors duration-300 group"
                        aria-label="Email us">
                        <svg class="w-4 h-4 group-hover:scale-110 transition-transform duration-300" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $contactInfo['email'] }}</span>
                    </a>

                    <!-- Phone -->
                    <a href="tel:{{ str_replace(' ', '', $contactInfo['phone']) }}"
                        class="flex items-center space-x-2 text-xs text-gray-600 hover:text-primary-600 transition-colors duration-300 group"
                        aria-label="Call us">
                        <svg class="w-4 h-4 group-hover:scale-110 transition-transform duration-300" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>{{ $contactInfo['phone'] }}</span>
                    </a>
                </div>

                <!-- Social Media Icons -->
                <div class="flex items-center space-x-3">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Follow Us:</span>
                    <div class="flex items-center space-x-2">
                        @foreach($socialLinks as $social)
                            <a href="{{ $social['href'] }}" target="_blank" rel="noopener noreferrer"
                                class="p-1.5 text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-md transition-all duration-300 group"
                                aria-label="{{ $social['name'] }}">
                                <div class="group-hover:scale-110 transition-transform duration-300">
                                    {!! $social['icon'] !!}
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav class="container-custom relative">
        <div class="flex items-center justify-between h-20 md:h-24">
            <!-- Logo -->
            <div class="relative z-10">
                <a href="{{ route('home') }}" aria-label="Home" class="inline-block">
                    <img src="{{ asset('images/new-logo.webp') }}" alt="SheCity India Logo"
                        class="h-12 md:h-14 w-auto object-contain">
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center space-x-4">
                @foreach($navigation as $item)
                    @php
                        $isActive = request()->url() === $item['href'];
                    @endphp
                    <a href="{{ $item['href'] }}"
                        class="relative px-3 py-2 text-sm font-medium transition-all duration-300 rounded-lg group {{ $isActive ? 'text-primary-600' : 'text-gray-700 hover:text-primary-600' }}">
                        <span class="relative z-10">{{ $item['name'] }}</span>

                        @if($isActive)
                            <div class="absolute inset-0 bg-primary-50 rounded-lg -z-0"></div>
                        @endif

                        <div
                            class="absolute inset-0 bg-primary-50/0 rounded-lg group-hover:bg-primary-50/50 transition-all duration-300 -z-0">
                        </div>

                        <div
                            class="absolute bottom-0 left-1/2 -translate-x-1/2 h-0.5 bg-primary-500 rounded-full transition-all duration-300 {{ $isActive ? 'w-6 opacity-100' : 'w-0 opacity-0 group-hover:w-6 group-hover:opacity-100' }}">
                        </div>
                    </a>
                @endforeach

                <!-- CTA Button -->
                <div class="ml-4 pl-4 border-l border-gray-200">
                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center px-4 py-2 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition-all duration-300 shadow-md hover:shadow-lg hover:scale-105 text-sm">
                        Get Started
                    </a>
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn"
                class="lg:hidden relative p-2.5 rounded-xl text-gray-700 hover:bg-primary-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-all duration-300"
                aria-label="Toggle menu">
                <div class="relative w-6 h-5">
                    <span class="absolute left-0 w-6 h-0.5 bg-gray-700 rounded-full transition-all duration-300 top-0"
                        id="menu-line-1"></span>
                    <span
                        class="absolute left-0 top-2 w-6 h-0.5 bg-gray-700 rounded-full transition-all duration-300 opacity-100"
                        id="menu-line-2"></span>
                    <span class="absolute left-0 w-6 h-0.5 bg-gray-700 rounded-full transition-all duration-300 top-4"
                        id="menu-line-3"></span>
                </div>
            </button>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="lg:hidden hidden overflow-hidden transition-all duration-500 ease-in-out">
            <div class="py-6 border-t border-gray-200 space-y-2">
                @foreach($navigation as $item)
                    @php
                        $isActive = request()->url() === $item['href'];
                    @endphp
                    <a href="{{ $item['href'] }}"
                        class="block px-4 py-3 rounded-lg font-medium transition-all duration-300 {{ $isActive ? 'bg-primary-50 text-primary-600 border-l-4 border-primary-500' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-600' }}">
                        {{ $item['name'] }}
                    </a>
                @endforeach

                <!-- Mobile Contact Info -->
                <div class="px-4 pt-4 pb-2 space-y-3 border-t border-gray-200 mt-4">
                    <a href="mailto:{{ $contactInfo['email'] }}"
                        class="flex items-center space-x-3 text-sm text-gray-600 hover:text-primary-600 transition-colors duration-300 group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform duration-300" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $contactInfo['email'] }}</span>
                    </a>

                    <a href="tel:{{ str_replace(' ', '', $contactInfo['phone']) }}"
                        class="flex items-center space-x-3 text-sm text-gray-600 hover:text-primary-600 transition-colors duration-300 group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform duration-300" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>{{ $contactInfo['phone'] }}</span>
                    </a>
                </div>

                <!-- Mobile Social Media -->
                <div class="px-4 pt-2 pb-4 border-t border-gray-200">
                    <div class="flex items-center space-x-4">
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Follow Us</span>
                        <div class="flex items-center space-x-3">
                            @foreach($socialLinks as $social)
                                <a href="{{ $social['href'] }}" target="_blank" rel="noopener noreferrer"
                                    class="p-2 text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-all duration-300 group"
                                    aria-label="{{ $social['name'] }}">
                                    <div class="group-hover:scale-110 transition-transform duration-300">
                                        {!! $social['icon'] !!}
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="pt-4 px-4">
                    <a href="{{ route('contact') }}"
                        class="block w-full text-center bg-primary-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-primary-700 transition-all duration-300 shadow-md text-sm">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>