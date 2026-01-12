@extends('layouts.admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Resource Management</h1>
                <p class="text-gray-500 mt-1">Manage tools, guides, and educational content for the community.</p>
            </div>
            <a href="{{ route('admin.resources.create') }}"
                class="px-6 py-3 bg-gray-900 text-white font-bold rounded-2xl hover:bg-black transition-all shadow-lg shadow-gray-200">
                + New Resource
            </a>
        </div>

        @if(session('success'))
            <div
                class="bg-primary-50 border-1 border-primary-100 text-primary-700 px-6 py-4 rounded-2xl relative mb-8 flex items-center justify-between">
                <span class="font-medium">{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-primary-400 hover:text-primary-600">×</button>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-50">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-[0.2em]">
                                Resource Info</th>
                            <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-[0.2em]">
                                Excerpt</th>
                            <th class="px-8 py-5 text-right text-xs font-bold text-gray-400 uppercase tracking-[0.2em]">
                                Control</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($resources as $resource)
                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-6">
                                        <div class="w-20 h-20 rounded-xl overflow-hidden shadow-sm flex-shrink-0 bg-gray-100">
                                            @if($resource->image)
                                                <img src="{{ $resource->image }}"
                                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-2xl">📚</div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-base font-bold text-gray-900 mb-0.5">{{ $resource->title }}</div>
                                            <div class="text-xs text-primary-600 font-medium tracking-wide uppercase">
                                                @if($resource->link) <a href="{{ $resource->link }}" target="_blank"
                                                class="hover:underline">Visit Link ↗</a> @else Internal Resource @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-sm text-gray-500 line-clamp-2 max-w-sm leading-relaxed">
                                        {{ $resource->description }}
                                    </p>
                                </td>
                                <td class="px-8 py-6 text-right whitespace-nowrap">
                                    <div
                                        class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('admin.resources.edit', $resource->id) }}"
                                            class="p-2 text-gray-400 hover:text-gray-900 hover:bg-white rounded-lg shadow-sm border border-transparent hover:border-gray-100 transition-all"
                                            title="Edit Resource">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.resources.destroy', $resource->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Remove this resource?')"
                                                class="p-2 text-gray-400 hover:text-red-500 hover:bg-white rounded-lg shadow-sm border border-transparent hover:border-red-50 transition-all"
                                                title="Delete Resource">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-8 py-20 text-center">
                                    <div class="text-4xl mb-4">📚</div>
                                    <div class="text-xl font-bold text-gray-900">No resources found</div>
                                    <p class="text-gray-500">Add your first guide or toolkit to get started.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection