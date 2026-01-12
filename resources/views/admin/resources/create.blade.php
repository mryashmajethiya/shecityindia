@extends('layouts.admin')

@section('content')
    <div class="max-w-4xl mx-auto px-4">
        <div class="flex items-center justify-between mb-12">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.resources.index') }}"
                    class="group flex items-center justify-center w-10 h-10 rounded-full bg-white shadow-sm border border-gray-100 hover:bg-gray-50 transition-all">
                    <svg class="w-5 h-5 text-gray-500 group-hover:text-gray-900" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Create Resource</h1>
                    <p class="text-sm text-gray-500">Share a new tool, guide, or story with the community.</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('admin.resources.store') }}" method="POST" class="p-8 md:p-12">
                @csrf
                <div class="space-y-8">
                    <!-- Title -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Resource
                            Title</label>
                        <input type="text" name="title" placeholder="What is this resource called?" required
                            class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-primary-500/20 focus:bg-white transition-all text-gray-900 placeholder:text-gray-400 font-medium">
                    </div>

                    <!-- Description -->
                    <div>
                        <label
                            class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Description</label>
                        <textarea name="description" rows="5" placeholder="Tell us more about this resource..." required
                            class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-primary-500/20 focus:bg-white transition-all text-gray-900 placeholder:text-gray-400 font-medium"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Image -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Cover Image
                                URL</label>
                            <input type="text" name="image" placeholder="Paste image link..."
                                class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-primary-500/20 focus:bg-white transition-all text-gray-900 placeholder:text-gray-400 font-medium">
                        </div>

                        <!-- Link -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">External
                                Link URL</label>
                            <input type="text" name="link" placeholder="Where does this lead?"
                                class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-primary-500/20 focus:bg-white transition-all text-gray-900 placeholder:text-gray-400 font-medium">
                        </div>
                    </div>
                </div>

                <div class="mt-12 flex justify-end">
                    <button type="submit"
                        class="px-10 py-4 bg-gray-900 text-white rounded-2xl font-bold hover:bg-black transition-all shadow-lg shadow-gray-200">
                        Save Resource
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection