@extends('layouts.admin')

@section('content')
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Dashboard Overview</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <a href="{{ route('admin.podcasts.index') }}"
                class="p-8 bg-white shadow rounded-xl hover:shadow-lg transition-all border border-gray-100 flex flex-col items-center text-center group">
                <span class="text-4xl mb-4">🎙️</span>
                <h2 class="text-xl font-bold group-hover:text-primary-600">Manage Podcasts</h2>
                <p class="text-gray-500 mt-2">Add, edit, or remove podcast episodes.</p>
            </a>

            <a href="{{ route('admin.resources.index') }}"
                class="p-8 bg-white shadow rounded-xl hover:shadow-lg transition-all border border-gray-100 flex flex-col items-center text-center group">
                <span class="text-4xl mb-4">📚</span>
                <h2 class="text-xl font-bold group-hover:text-primary-600">Manage Resources</h2>
                <p class="text-gray-500 mt-2">Add, edit, or remove resources/blog posts.</p>
            </a>
        </div>
    </div>
@endsection