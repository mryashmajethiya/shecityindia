@extends('layouts.app')

@section('title', 'Home')
@section('description', 'SheCity India - Designing safer, inclusive cities for everyone because a city that works for women works for all.')

@section('content')
    @include('partials.banner-slider')

    @php
        $statsData = [
            'heading' => 'When women are unseen in cities, they are unsafe in cities.',
            'description' => 'SheCity India is a citizen-led platform committed to reshaping how cities are designed, understood, and experienced. Grounded in lived urban realities, we challenge the norms that shape everyday infrastructure - from public toilets and footpaths to transport systems and public spaces.',
            'stats' => [
                [
                    'id' => 1,
                    'icon' => '<svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>',
                    'value' => '84%',
                    'description' => 'Of women in India feel unsafe in public spaces',
                ],
                [
                    'id' => 2,
                    'icon' => '<svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>',
                    'value' => '8%',
                    'description' => 'of urban designers are women',
                ],
                [
                    'id' => 3,
                    'icon' => '<svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" /></svg>',
                    'value' => '70%+',
                    'description' => "of women's care trips are invisible in planning",
                ],
                [
                    'id' => 4,
                    'icon' => '<svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>',
                    'value' => '93%',
                    'description' => 'restrict mobility after dark',
                ],
            ],
        ];
    @endphp

    @include('partials.stats-counter', ['statsData' => $statsData])
    @include('partials.how-we-build-section')
    @include('partials.partnership-section')
    @include('partials.podcast-video-section')
    @include('partials.side-by-side-contact-section')
@endsection