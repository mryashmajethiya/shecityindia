<section class="relative py-6 md:py-8 lg:py-10 bg-gradient-to-br from-gray-50 via-white to-gray-50 overflow-hidden"
    aria-labelledby="contact-heading">
    <div class="absolute inset-0 opacity-[0.02]">
        <div class="w-full h-full"
            style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23000000\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
        </div>
    </div>

    <div class="container-custom relative z-10 px-4 md:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-6 md:mb-8 lg:mb-10">
                <h2 id="contact-heading"
                    class="text-lg md:text-xl lg:text-2xl xl:text-3xl font-extrabold text-gray-900 mb-3 leading-[1.1] tracking-tight">
                    Your city, your voice, your future.
                </h2>
                <p class="text-sm md:text-base text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    We believe every great city begins with listening. Share your thoughts, challenges, or questions
                    with us. No concern is too small, and every idea is valued.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 lg:gap-12">
                <div class="flex flex-col justify-center">
                    <div class="space-y-6 md:space-y-8">
                        <div>
                            <h3 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">
                                Share Your Voice
                            </h3>
                            <p class="text-base md:text-lg text-gray-600 leading-relaxed mb-6">
                                If you have a concern, an idea, or even a small suggestion about how our urban spaces
                                can work better for you, we are here to hear it.
                            </p>
                        </div>

                        <div class="space-y-4 text-sm md:text-base text-gray-600 leading-relaxed">
                            <p>
                                Reach out if you'd like to collaborate, raise an issue, or begin a conversation.
                                Together, we can build a city that is more livable, inclusive, and responsive to the
                                needs of all.
                            </p>
                            <p>
                                Fill out the form or send us a message — we will get back to you as soon as possible.
                            </p>
                        </div>

                        <div class="pt-6 border-t border-gray-200">
                            <div class="flex items-center gap-3 text-sm text-gray-500">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span>Every message matters.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 md:p-8 lg:p-10">
                    <form action="{{ route('contact') }}" method="POST" class="space-y-5 md:space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5">
                            <div>
                                <label for="name" class="block text-xs md:text-sm font-semibold text-gray-900 mb-2">
                                    Your Name
                                </label>
                                <input type="text" id="name" name="name" required
                                    class="w-full px-4 py-3 text-sm md:text-base border-2 border-gray-200 rounded-lg focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all duration-200 text-gray-900 placeholder-gray-400 bg-white"
                                    placeholder="Enter your name">
                            </div>

                            <div>
                                <label for="email" class="block text-xs md:text-sm font-semibold text-gray-900 mb-2">
                                    Email Address
                                </label>
                                <input type="email" id="email" name="email" required
                                    class="w-full px-4 py-3 text-sm md:text-base border-2 border-gray-200 rounded-lg focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all duration-200 text-gray-900 placeholder-gray-400 bg-white"
                                    placeholder="your.email@example.com">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5">
                            <div>
                                <label for="phone" class="block text-xs md:text-sm font-semibold text-gray-900 mb-2">
                                    Phone Number
                                    <span class="text-gray-400 font-normal ml-1">(Optional)</span>
                                </label>
                                <input type="tel" id="phone" name="phone"
                                    class="w-full px-4 py-3 text-sm md:text-base border-2 border-gray-200 rounded-lg focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all duration-200 text-gray-900 placeholder-gray-400 bg-white"
                                    placeholder="+1 (555) 000-0000">
                            </div>

                            <div>
                                <label for="subject" class="block text-xs md:text-sm font-semibold text-gray-900 mb-2">
                                    Subject
                                </label>
                                <input type="text" id="subject" name="subject" required
                                    class="w-full px-4 py-3 text-sm md:text-base border-2 border-gray-200 rounded-lg focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all duration-200 text-gray-900 placeholder-gray-400 bg-white"
                                    placeholder="What is this regarding?">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-xs md:text-sm font-semibold text-gray-900 mb-2">
                                Message
                            </label>
                            <textarea id="message" name="message" required rows="5"
                                class="w-full px-4 py-3 text-sm md:text-base border-2 border-gray-200 rounded-lg focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all duration-200 text-gray-900 placeholder-gray-400 resize-none bg-white"
                                placeholder="Share your thoughts, concerns, or ideas..."></textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="w-full bg-primary-600 text-white font-semibold py-3.5 md:py-4 px-6 rounded-lg hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-all duration-300 text-sm md:text-base shadow-md hover:shadow-lg relative group">
                                <span class="relative z-10">Submit Request</span>
                                <span
                                    class="absolute bottom-0 left-0 right-0 h-0.5 bg-primary-400 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>