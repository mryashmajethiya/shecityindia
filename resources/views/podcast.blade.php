@extends('layouts.app')

@section('title', 'The Human City Podcast')
@section('description', 'Deep-dive conversations exploring how cities can be redesigned to work for everyone.')

@section('content')
    <!-- Hero Section -->
    <section class="max-w-screen-xl mx-auto px-6 py-12 md:py-16 border-b border-gray-100">
        <div class="max-w-5xl">
            <span
                class="inline-block px-3 py-1 mb-6 text-xs font-bold tracking-widest text-primary-600 uppercase bg-primary-50 rounded-full">Podcast
                Series</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-gray-900 tracking-tighter leading-[0.9] mb-10">
                Conversations About <br class="hidden md:block" />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-900 to-gray-500">Cities &
                    Systems.</span>
            </h1>
            <div class="flex flex-col md:flex-row gap-8 md:items-start">
                <div class="w-full md:w-2/3">
                    <p class="text-xl md:text-2xl text-gray-600 leading-relaxed font-light">
                        The Human City: Deep-dive conversations exploring how cities can be redesigned to work for everyone.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- Content Section -->
    <section class="py-24 bg-white">
        <div class="container-custom">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 md:gap-8">
                @forelse($podcasts as $podcast)
                    <article
                        class="group relative cursor-pointer bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-2 transition-all duration-500 h-full flex flex-col"
                        onclick="openVideoModal('{{ $podcast->video_id }}', '{{ addslashes($podcast->title) }}', '{{ addslashes($podcast->description) }}', '{{ $podcast->spotify_url }}')">

                        <div class="relative overflow-hidden h-52 md:h-60 bg-gray-900">
                            <img src="{{ $podcast->thumbnail }}" alt="{{ $podcast->title }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>

                            <!-- Play Icon Overlay -->
                            <div
                                class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                                <div
                                    class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-2xl transform scale-75 group-hover:scale-100 transition-transform duration-500">
                                    <svg class="w-8 h-8 text-primary-600 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Labels -->
                            <div class="absolute top-4 left-4 flex gap-2">
                                <span
                                    class="text-[10px] font-bold text-white bg-primary-600 px-3 py-1 rounded-full uppercase tracking-wider">
                                    {{ $podcast->episode }}
                                </span>
                            </div>
                            <div class="absolute bottom-4 left-4">
                                <span class="text-[10px] font-bold text-white uppercase tracking-widest opacity-80">
                                    {{ $podcast->topic }}
                                </span>
                            </div>
                            <div class="absolute bottom-4 right-4">
                                <span class="text-[10px] font-medium text-white bg-black/40 backdrop-blur-md px-2 py-1 rounded">
                                    {{ $podcast->duration }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 flex flex-col flex-grow">
                            <h2
                                class="text-gray-900 font-bold mb-3 leading-tight line-clamp-2 text-lg group-hover:text-primary-600 transition-colors duration-300">
                                {{ $podcast->title }}
                            </h2>

                            <p class="text-sm text-gray-500 leading-relaxed mb-6 flex-grow line-clamp-3 font-light">
                                {{ $podcast->description }}
                            </p>

                            <div class="flex items-center justify-between border-t border-gray-50 pt-4 mt-auto">
                                <div
                                    class="flex items-center gap-2 text-primary-600 font-bold text-xs uppercase tracking-widest">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                    Watch Video
                                </div>
                                @if($podcast->spotify_url)
                                    <div class="text-green-500 group/spotify transform hover:scale-110 transition-transform"
                                        onclick="event.stopPropagation(); window.open('{{ $podcast->spotify_url }}', '_blank')">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.84-.179-.84-.66 0-.419.34-.719.78-.84 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.24 1.021zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.24 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.42 1.56-.299.421-1.02.599-1.559.3z">
                                            </path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div
                            class="absolute bottom-0 left-0 right-0 h-1 bg-primary-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left">
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-32 bg-white rounded-3xl border border-dashed border-gray-200">
                        <div class="text-4xl mb-4">🎙️</div>
                        <p class="text-gray-400 font-medium">Episodes coming soon...</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Video Modal -->
    <div id="video-modal"
        class="fixed inset-0 z-[100] hidden items-center justify-center p-4 md:p-8 bg-black/95 backdrop-blur-md">
        <div class="relative w-full max-w-6xl bg-black rounded-3xl overflow-hidden shadow-2xl">
            <button onclick="closeVideoModal()"
                class="absolute top-6 right-6 z-10 w-12 h-12 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white transition-all scale-100 hover:scale-110 active:scale-95">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div class="relative w-full" style="padding-bottom: 56.25%;">
                <iframe id="video-iframe" class="absolute inset-0 w-full h-full" src="" title=""
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
            <div class="p-8 md:p-12 bg-gray-950 flex flex-col md:flex-row gap-8 justify-between items-start">
                <div class="flex-1">
                    <h3 id="video-title" class="text-2xl md:text-3xl font-bold text-white mb-4"></h3>
                    <p id="video-description" class="text-gray-400 leading-relaxed font-light text-lg"></p>
                </div>
                <div id="spotify-container" class="hidden shrink-0">
                    <a id="spotify-link" href="" target="_blank"
                        class="inline-flex items-center gap-4 px-8 py-4 bg-[#1DB954] text-white rounded-2xl font-black text-sm hover:bg-[#1ed760] transition-all shadow-xl shadow-[#1DB954]/20">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.84-.179-.84-.66 0-.419.34-.719.78-.84 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.24 1.021zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.24 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.42 1.56-.299.421-1.02.599-1.559.3z">
                            </path>
                        </svg>
                        Listen on Spotify
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openVideoModal(videoId, title, description, spotifyUrl) {
            const modal = document.getElementById('video-modal');
            const iframe = document.getElementById('video-iframe');
            const titleEl = document.getElementById('video-title');
            const descEl = document.getElementById('video-description');
            const spotifyContainer = document.getElementById('spotify-container');
            const spotifyLink = document.getElementById('spotify-link');

            iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
            titleEl.textContent = title;
            descEl.textContent = description;

            if (spotifyUrl && spotifyUrl !== 'null' && spotifyUrl !== '') {
                spotifyLink.href = spotifyUrl;
                spotifyContainer.classList.remove('hidden');
            } else {
                spotifyContainer.classList.add('hidden');
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeVideoModal() {
            const modal = document.getElementById('video-modal');
            const iframe = document.getElementById('video-iframe');

            iframe.src = '';
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'unset';
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeVideoModal();
        });

        document.getElementById('video-modal')?.addEventListener('click', function (e) {
            if (e.target === this) closeVideoModal();
        });
    </script>
@endsection