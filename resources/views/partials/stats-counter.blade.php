<section class="relative py-6 md:py-10 lg:py-12 overflow-hidden" aria-labelledby="stats-heading">
    <div class="absolute inset-0 bg-gradient-to-br from-gray-50 via-white to-primary-50/30"></div>

    <div class="absolute inset-0 opacity-[0.02]"
        style="background-image: linear-gradient(to right, #000 1px, transparent 1px), linear-gradient(to bottom, #000 1px, transparent 1px); background-size: 40px 40px;">
    </div>

    <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-200/20 rounded-full blur-3xl -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-primary-300/20 rounded-full blur-3xl translate-y-1/2"></div>

    <div class="container-custom relative z-10">
        <div class="mx-auto mb-4 md:mb-6 text-center">
            <h2 id="stats-heading"
                class="text-lg md:text-xl lg:text-2xl xl:text-3xl font-extrabold text-gray-900 mb-2 md:mb-3 leading-[1.1] tracking-tight">
                {{ $statsData['heading'] }}
            </h2>

            <div class="mx-auto mb-3 md:mb-4 w-16 h-1 bg-gradient-to-r from-transparent via-primary-500 to-transparent"
                aria-hidden="true"></div>

            <div class="mx-auto">
                <p class="text-xs md:text-sm lg:text-base text-gray-700 leading-relaxed max-w-4xl mx-auto">
                    {!! str_replace('SheCity India', '<strong class="relative font-bold text-gray-900 inline-block mx-1"><span class="relative z-10">SheCity India</span><span class="absolute bottom-0 left-0 right-0 h-1.5 bg-primary-200/40 -z-0" aria-hidden="true"></span></strong>', $statsData['description']) !!}
                </p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
                @foreach($statsData['stats'] as $index => $stat)
                    <div
                        class="group relative bg-white rounded-xl p-4 md:p-5 lg:p-6 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-500 ease-out h-full flex flex-col overflow-hidden">
                        <div class="relative z-10 flex flex-col items-center text-center h-full">
                            <div class="mb-2 md:mb-3 relative flex-shrink-0">
                                <div
                                    class="relative w-12 h-12 md:w-14 md:h-14 flex items-center justify-center bg-gradient-to-br from-primary-50 to-primary-100 rounded-lg group-hover:scale-110 transition-all duration-500">
                                    <div class="text-primary-600">
                                        {!! $stat['icon'] !!}
                                    </div>
                                </div>
                            </div>

                            <div class="mb-2 md:mb-3 relative flex-shrink-0">
                                <span
                                    class="text-2xl md:text-3xl lg:text-4xl font-bold bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 bg-clip-text text-transparent group-hover:from-primary-600 group-hover:via-primary-500 group-hover:to-primary-600 transition-all duration-700 block leading-none">
                                    {{ $stat['value'] }}
                                </span>
                            </div>

                            <p
                                class="text-xs md:text-sm text-gray-600 group-hover:text-gray-800 transition-all duration-500 leading-relaxed max-w-[200px] flex-grow flex items-center justify-center">
                                {{ $stat['description'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>