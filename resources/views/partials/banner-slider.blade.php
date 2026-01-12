<section id="hero-section" class="relative h-[350px] md:h-[450px] lg:h-[550px] overflow-hidden pt-16">
    <!-- Single Background Image -->
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80"
            alt="SheCity India" class="w-full h-full object-cover">
    </div>
    <!-- Darker overlay for better text contrast -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/50 to-black/80 z-10"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-primary-500/20 via-transparent to-primary-500/20 z-10"></div>

    <!-- Decorative Elements -->
    <div class="absolute inset-0 z-10 pointer-events-none">
        <div class="absolute top-20 left-10 w-72 h-72 bg-primary-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-primary-400/10 rounded-full blur-3xl"></div>
    </div>

    <!-- Content -->
    <div class="relative z-20 h-full flex items-center justify-center">
        <div class="container-custom px-4 md:px-6 lg:px-8">
            <div class="max-w-6xl mx-auto text-center">
                <!-- Title -->
                <h1
                    class="text-3xl md:text-5xl lg:text-6xl xl:text-7xl font-extrabold mb-3 md:mb-4 leading-tight tracking-tight animate-fade-in">
                    <span class="block text-white drop-shadow-xl">SHECITY INDIA</span>
                </h1>

                <!-- Animated Subtitle - WRITER · PRESENTER · CONTENT CREATOR -->
                <div class="flex flex-col md:flex-row items-center justify-center gap-1 md:gap-2 mb-4 animate-fade-in"
                    style="animation-delay: 0.3s; animation-fill-mode: both;">
                    <span class="text-[10px] md:text-xs tracking-[0.2em] font-medium text-white/90">WRITER</span>
                    <span class="hidden md:inline text-white/50">&middot;</span>
                    <span class="text-[10px] md:text-xs tracking-[0.2em] font-medium text-white/90">PRESENTER</span>
                    <span class="hidden md:inline text-white/50">&middot;</span>
                    <span class="text-[10px] md:text-xs tracking-[0.2em] font-medium text-white/90">CONTENT
                        CREATOR</span>
                </div>

                <!-- Description (Shortened significantly) -->
                <p class="text-base md:text-lg lg:text-xl text-white/80 mb-8 md:mb-14 leading-relaxed max-w-2xl mx-auto font-light animate-fade-in"
                    style="animation-delay: 0.5s; animation-fill-mode: both;">
                    Designing safer, inclusive cities for everyone.
                </p>

                <!-- 3 Buttons Only -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 md:gap-4 animate-slide-up"
                    style="animation-delay: 0.6s; animation-fill-mode: both;">
                    <a href="{{ route('contact') }}"
                        class="w-full sm:w-auto group relative inline-flex items-center justify-center gap-2 px-6 py-3 text-sm md:text-base font-bold rounded-full transition-all duration-300 overflow-hidden bg-primary-500 text-white hover:bg-primary-600 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                        <span class="relative z-10">Get Started</span>
                        <svg class="relative z-10 w-4 h-4 transition-transform duration-300 group-hover:translate-x-1"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    <a href="{{ route('resources.index') }}"
                        class="w-full sm:w-auto group relative inline-flex items-center justify-center gap-2 px-6 py-3 text-sm md:text-base font-bold rounded-full transition-all duration-300 overflow-hidden bg-white/10 backdrop-blur-md text-white border border-white/30 hover:bg-white/20 hover:border-white/50 hover:-translate-y-0.5">
                        <span class="relative z-10">Resources</span>
                    </a>
                    <a href="{{ route('about') }}"
                        class="w-full sm:w-auto group relative inline-flex items-center justify-center gap-2 px-6 py-3 text-sm md:text-base font-bold rounded-full transition-all duration-300 overflow-hidden bg-transparent text-white border border-white/50 hover:bg-white hover:text-primary-600 hover:-translate-y-0.5">
                        <span class="relative z-10">About Me</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>