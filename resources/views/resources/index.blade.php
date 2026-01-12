@extends('layouts.app')

@section('title', 'Resources')
@section('description', 'Explore our toolkits, research papers, and guides on inclusive city design.')

@section('content')
    <!-- Hero Section -->
    <section class="max-w-screen-xl mx-auto px-6 py-12 md:py-16 border-b border-gray-100">
        <div class="max-w-5xl">
            <span
                class="inline-block px-3 py-1 mb-6 text-xs font-bold tracking-widest text-primary-600 uppercase bg-primary-50 rounded-full">Knowledge
                Hub</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-gray-900 tracking-tighter leading-[0.9] mb-10">
                Knowledge <br class="hidden md:block" />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-900 to-gray-500">for Action.</span>
            </h1>
            <div class="flex flex-col md:flex-row gap-8 md:items-start">
                <div class="w-full md:w-2/3">
                    <p class="text-xl md:text-2xl text-gray-600 leading-relaxed font-light">
                        A collection of tools, data, and guides created to help citizens and planners build more equitable
                        urban environments.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Resources Grid -->
    <section class="py-24 bg-white">
        <div class="container-custom">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 md:gap-x-16 md:gap-y-24">
                @forelse($resources as $resource)
                    <div
                        class="group flex flex-col items-start translate-y-0 hover:-translate-y-2 transition-transform duration-500">
                        <div class="w-full aspect-[4/3] rounded-[2rem] overflow-hidden mb-8 shadow-xl shadow-gray-200">
                            @if($resource->image)
                                <img src="{{ $resource->image }}" alt="{{ $resource->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full bg-gray-100 flex items-center justify-center text-4xl">📚</div>
                            @endif
                        </div>

                        <h3 class="text-2xl font-bold text-gray-900 mb-4 px-2 group-hover:text-primary-600 transition-colors">
                            {{ $resource->title }}
                        </h3>

                        <p class="text-gray-500 font-light leading-relaxed mb-8 px-2">
                            {{ $resource->description }}
                        </p>

                        <div class="px-2 mt-auto">
                            @if($resource->link)
                                <a href="{{ $resource->link }}" target="_blank"
                                    class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-widest text-gray-900 group/link border-b-2 border-gray-100 pb-1 hover:border-primary-500 transition-all">
                                    Access Resource
                                    <svg class="w-4 h-4 transform group-hover/link:translate-x-1 transition-transform" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </a>
                            @else
                                <span class="text-xs font-bold text-gray-300 uppercase tracking-widest">Coming Soon</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20">
                        <p class="text-gray-400">Knowledge assets are being prepared. Check back soon.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection