@extends('layouts.app')

@section('title', 'About SheCity')

@section('content')
    <div class="bg-white">
        <!-- 1. Hero: Big Type, Minimal -->
        <section class="max-w-screen-xl mx-auto px-6 py-12 md:py-16 border-b border-gray-100">
            <div class="max-w-4xl">
                <span
                    class="inline-block px-3 py-1 mb-6 text-xs font-bold tracking-widest text-primary-600 uppercase bg-primary-50 rounded-full">About
                    Us</span>
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-gray-900 tracking-tighter leading-[0.9] mb-10">
                    Cities should <br class="hidden md:block" />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-900 to-gray-500">feel like
                        home.</span>
                </h1>
                <div class="flex flex-col md:flex-row gap-8 md:items-start">
                    <div class="w-full md:w-2/3">
                        <p class="text-xl md:text-2xl text-gray-600 leading-relaxed font-light">
                            We are a movement demanding cities where women aren't told to be careful—they are free to
                            belong. Changing the narrative from safety to <span class="text-gray-900 font-medium">rightful
                                ownership</span>.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Founder: Split Modern -->
        <section class="max-w-screen-xl mx-auto px-6 py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-start">
                <!-- Sticky Image -->
                <div class="lg:sticky lg:top-10 order-2 lg:order-1">
                    <div class="aspect-[4/5] bg-gray-100 rounded-[2rem] overflow-hidden relative group">
                        <img src="{{ asset('images/ruchita-bansal.jpg') }}" alt="Ruchita Bansal"
                            class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
                        <div class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-sm px-6 py-4 rounded-xl">
                            <p class="font-bold text-gray-900 text-sm">Ruchita Bansal</p>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mt-1">Founder & Urban Planner</p>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="order-1 lg:order-2 lg:pt-10">
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8 leading-tight">
                        "Fear should not be the cost women pay to move through their cities."
                    </h2>
                    <div class="space-y-6 text-gray-600 text-lg leading-relaxed font-light">
                        <p>
                            <strong class="text-gray-900 font-medium">She’s putting women’s rights at the center of how
                                Indian cities grow.</strong>
                        </p>
                        <p>
                            Ruchita Bansal is an urban planner and strategic advisor with over 15 years of experience
                            shaping major transformation projects across India. Her work sits at the intersection of
                            mobility, public space, and governance—always pushing systems to recognise women’s realities.
                        </p>
                        <p>
                            She led the landmark redesign of <span class="text-gray-900 border-b border-gray-300">Ayodhya’s
                                heritage precincts</span> and public realm, delivering safer movement, connective
                            infrastructure, and accessible civic spaces. She has worked with city governments, public
                            agencies, and international development institutions including the World Bank, GIZ, and Smart
                            Cities Mission.
                        </p>
                        <p>
                            Through SheCity India, she is steering a national movement to centre women in how India
                            imagines, designs, and governs its cities.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Methodology: Cards -->
        <section class="bg-gray-50 py-24 border-y border-gray-100">
            <div class="max-w-screen-xl mx-auto px-6">
                <div class="mb-16 md:flex justify-between items-end">
                    <h2 class="text-4xl font-bold text-gray-900">Creating Change</h2>
                    <p class="text-gray-500 mt-4 md:mt-0 font-medium">Our 4-step framework</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Card 1 -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 group">
                        <div
                            class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-6 text-lg font-bold text-gray-400 group-hover:bg-black group-hover:text-white transition-colors">
                            01</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Tell Stories</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Documenting lived experiences through stories,
                            surveys, and digital mapping.</p>
                    </div>
                    <!-- Card 2 -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 group">
                        <div
                            class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-6 text-lg font-bold text-gray-400 group-hover:bg-black group-hover:text-white transition-colors">
                            02</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Shape Discourse</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Bringing communities and decision-makers together
                            through podcasts and events.</p>
                    </div>
                    <!-- Card 3 -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 group">
                        <div
                            class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-6 text-lg font-bold text-gray-400 group-hover:bg-black group-hover:text-white transition-colors">
                            03</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Influence Systems</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Using data tools like the Inclusive Public Space
                            Index to audit and guide policy.</p>
                    </div>
                    <!-- Card 4 -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 group">
                        <div
                            class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-6 text-lg font-bold text-gray-400 group-hover:bg-black group-hover:text-white transition-colors">
                            04</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Transform Spaces</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">Physically redesigning public realms into safer,
                            inclusive community hubs.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Values: Modern Grid -->
        <section class="py-24 max-w-screen-xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-gray-900 text-center mb-16">Our Core Values</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-y-12 gap-x-8">
                <!-- 1 -->
                <div class="flex gap-4">
                    <div class="text-3xl pt-1">⚖️</div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2">Equity First</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">We center lived experiences of those historically
                            left out of urban decision-making.</p>
                    </div>
                </div>
                <!-- 2 -->
                <div class="flex gap-4">
                    <div class="text-3xl pt-1">💧</div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2">Care is Infrastructure</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">Access to toilets, water, and rest spaces is as
                            critical as roads and bridges.</p>
                    </div>
                </div>
                <!-- 3 -->
                <div class="flex gap-4">
                    <div class="text-3xl pt-1">🤝</div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2">Participation</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">We value community knowledge. Those who live the
                            problem should be part of the solution.</p>
                    </div>
                </div>
                <!-- 4 -->
                <div class="flex gap-4 md:col-start-1 md:col-end-auto lg:col-start-auto">
                    <div class="text-3xl pt-1">📊</div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2">Data with Dignity</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">Revealing gaps, not flattening experiences. Simple,
                            contextual, and respectful tools.</p>
                    </div>
                </div>
                <!-- 5 -->
                <div class="flex gap-4">
                    <div class="text-3xl pt-1">✨</div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2">Imagination as Power</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">We dare to imagine how cities could be. More
                            colorful. More just. More caring.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection