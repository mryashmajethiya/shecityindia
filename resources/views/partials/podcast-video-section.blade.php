@php
    $videos = [
        [
            'id' => '1',
            'title' => 'Rethinking Urban Mobility Through a Gender Lens',
            'description' => 'A deep conversation about how cities can be redesigned to prioritize safety and accessibility for all.',
            'thumbnail' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
            'videoId' => 'dQw4w9WgXcQ',
            'duration' => '45:32',
            'episode' => 'Episode 01',
            'topic' => 'Mobility & Safety',
        ],
        [
            'id' => '2',
            'title' => 'The Invisible Infrastructure of Care',
            'description' => 'Exploring how care work shapes urban spaces and why it matters for city planning.',
            'thumbnail' => 'https://images.unsplash.com/photo-1449824913935-9a10a0e1a47b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
            'videoId' => 'dQw4w9WgXcQ',
            'duration' => '38:15',
            'episode' => 'Episode 02',
            'topic' => 'Care Infrastructure',
        ],
        [
            'id' => '3',
            'title' => 'Women in Urban Planning',
            'description' => 'Why having women at the decision-making table transforms how cities are built.',
            'thumbnail' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
            'videoId' => 'dQw4w9WgXcQ',
            'duration' => '42:08',
            'episode' => 'Episode 03',
            'topic' => 'Representation',
        ],
        [
            'id' => '4',
            'title' => 'Safety in Number',
            'description' => 'How community engagement creates safer public spaces for everyone.',
            'thumbnail' => 'https://images.unsplash.com/photo-1573164713988-8665fc963095?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
            'videoId' => 'dQw4w9WgXcQ',
            'duration' => '35:20',
            'episode' => 'Episode 04',
            'topic' => 'Community',
        ],
    ];
@endphp

<section class="relative py-6 md:py-10 lg:py-12 bg-gray-50 overflow-hidden" aria-labelledby="podcast-heading">
    <div class="absolute inset-0 bg-gradient-to-br from-white via-gray-50 to-primary-50/20"></div>

    <div class="container-custom relative z-10">
        <div class="text-center mb-6 md:mb-8 lg:mb-12">
            <div class="mb-2">
                <span class="text-[10px] md:text-xs font-semibold text-primary-600 uppercase tracking-[0.15em]">
                    The Human City Podcast
                </span>
            </div>
            <h2 id="podcast-heading"
                class="text-lg md:text-xl lg:text-2xl xl:text-3xl font-extrabold text-gray-900 mb-2 leading-[1.1] tracking-tight">
                Conversations About Cities, Mobility & Systems
            </h2>
            <p class="text-sm md:text-base text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Deep-dive conversations exploring how cities can be redesigned to work for everyone.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            @foreach($videos as $index => $video)
                <article
                    class="group relative cursor-pointer bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 h-full flex flex-col"
                    onclick="openVideoModal('{{ $video['videoId'] }}', '{{ addslashes($video['title']) }}', '{{ addslashes($video['description']) }}')">
                    <div class="relative overflow-hidden h-40 md:h-48 bg-gray-900">
                        <img src="{{ $video['thumbnail'] }}" alt="{{ $video['title'] }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent"></div>
                        <div
                            class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                            <div
                                class="w-10 h-10 md:w-12 md:h-12 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center shadow-lg transform group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-primary-600 ml-0.5" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </div>
                        </div>
                        @if(isset($video['episode']))
                            <div class="absolute top-3 left-3">
                                <span
                                    class="text-[10px] font-semibold text-white bg-primary-500/90 backdrop-blur-sm px-2 py-1 rounded-full">
                                    {{ $video['episode'] }}
                                </span>
                            </div>
                        @endif
                        @if(isset($video['duration']))
                            <div class="absolute top-3 right-3">
                                <span class="text-[10px] font-medium text-white bg-black/50 backdrop-blur-sm px-2 py-1 rounded">
                                    {{ $video['duration'] }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="p-4 flex flex-col flex-grow">
                        @if(isset($video['topic']))
                            <div class="mb-2">
                                <span class="text-[10px] font-medium text-primary-600 uppercase tracking-wide">
                                    {{ $video['topic'] }}
                                </span>
                            </div>
                        @endif

                        <h3 class="text-gray-900 font-bold mb-2 leading-tight line-clamp-2 text-sm md:text-base group-hover:text-primary-600 transition-colors duration-300">
                            {{ $video['title'] }}
                        </h3>

                        @if(isset($video['description']))
                            <p class="text-xs text-gray-600 leading-relaxed mb-3 flex-grow line-clamp-2">
                                {{ $video['description'] }}
                            </p>
                        @endif

                        <div class="flex items-center gap-1.5 text-primary-600 group-hover:text-primary-700 transition-colors duration-300 mt-auto">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                            <span class="text-xs font-semibold">Watch</span>
                        </div>
                    </div>

                    <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-primary-500 to-primary-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </article>
            @endforeach
        </div>

        <div class="text-center mt-8 md:mt-10">
            <a href="{{ route('podcast') }}"
                class="inline-flex items-center gap-2 px-6 py-2.5 border border-primary-600 text-primary-600 font-semibold rounded-full hover:bg-primary-600 hover:text-white transition-all duration-300 text-xs md:text-sm">
                View All Episodes
            </a>
        </div>
    </div>
</section>

<!-- Video Modal -->
<div id="video-modal"
    class="fixed inset-0 z-[100] hidden items-center justify-center p-4 md:p-8 bg-black/90 backdrop-blur-sm">
    <div class="relative w-full max-w-6xl bg-black rounded-xl overflow-hidden shadow-2xl">
        <button onclick="closeVideoModal()"
            class="absolute top-4 right-4 z-10 w-10 h-10 bg-white/10 hover:bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-white/50"
            aria-label="Close video">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <div class="relative w-full" style="padding-bottom: 56.25%;">
            <iframe id="video-iframe" class="absolute inset-0 w-full h-full" src="" title=""
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen></iframe>
        </div>
        <div class="p-6 md:p-8 bg-gray-900">
            <h3 id="video-title" class="text-xl md:text-2xl font-bold text-white mb-2"></h3>
            <p id="video-description" class="text-base text-gray-300 leading-relaxed"></p>
        </div>
    </div>
</div>

<script>
    function openVideoModal(videoId, title, description) {
        const modal = document.getElementById('video-modal');
        const iframe = document.getElementById('video-iframe');
        const titleEl = document.getElementById('video-title');
        const descEl = document.getElementById('video-description');

        iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
        titleEl.textContent = title;
        descEl.textContent = description;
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

    // Close on escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeVideoModal();
        }
    });

    // Close on backdrop click
    document.getElementById('video-modal')?.addEventListener('click', function (e) {
        if (e.target === this) {
            closeVideoModal();
        }
    });
</script>