@extends('layouts.app')

@section('title', 'Contact')
@section('description', 'Get in touch with us. We\'d love to hear from you and discuss how we can help.')

@section('content')
    <section class="py-12 md:py-16 bg-gray-50 min-h-[80vh] flex items-center">
        <div class="container-custom">
            <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-5">

                    <!-- Left Side: Info -->
                    <div class="md:col-span-2 bg-primary-600 p-8 md:p-10 text-white flex flex-col justify-between">
                        <div>
                            <h1 class="text-2xl md:text-3xl font-bold mb-4">Contact Us</h1>
                            <p class="text-primary-100 text-sm md:text-base mb-8 leading-relaxed">
                                Have a question or want to collaborate? We'd love to hear from you.
                            </p>

                            <div class="space-y-6">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-5 h-5 mt-1 text-primary-200" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <div>
                                        <span
                                            class="block text-xs text-primary-200 uppercase tracking-wider font-semibold">Email</span>
                                        <a href="mailto:info@shecityindia.com"
                                            class="hover:text-white transition">info@shecityindia.com</a>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-3">
                                    <svg class="w-5 h-5 mt-1 text-primary-200" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <div>
                                        <span
                                            class="block text-xs text-primary-200 uppercase tracking-wider font-semibold">Location</span>
                                        <span>India</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 md:mt-0">
                            <div class="flex space-x-4">
                                <!-- Social Icons could go here -->
                            </div>
                        </div>
                    </div>

                    <!-- Right Side: Form -->
                    <div class="md:col-span-3 p-8 md:p-10">
                        <form action="{{ route('contact') }}" method="POST" class="space-y-5">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="name"
                                        class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Name</label>
                                    <input type="text" id="name" name="name" required
                                        class="w-full px-4 py-2 border-b border-gray-300 focus:border-primary-600 focus:outline-none transition-colors bg-gray-50/50 rounded-t-md"
                                        placeholder="Your Name">
                                </div>
                                <div>
                                    <label for="email"
                                        class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Email</label>
                                    <input type="email" id="email" name="email" required
                                        class="w-full px-4 py-2 border-b border-gray-300 focus:border-primary-600 focus:outline-none transition-colors bg-gray-50/50 rounded-t-md"
                                        placeholder="email@example.com">
                                </div>
                            </div>

                            <div>
                                <label for="message"
                                    class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Message</label>
                                <textarea id="message" name="message" required rows="4"
                                    class="w-full px-4 py-2 border-b border-gray-300 focus:border-primary-600 focus:outline-none transition-colors bg-gray-50/50 rounded-t-md resize-none"
                                    placeholder="How can we help?"></textarea>
                            </div>

                            @if(session('success'))
                                <div class="text-green-600 text-sm font-medium">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <button type="submit"
                                class="inline-flex justify-center items-center px-6 py-3 bg-gray-900 text-white font-medium text-sm rounded-lg hover:bg-gray-800 transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                Send Message
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection