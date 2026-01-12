@extends('layouts.app')

@section('title', 'Resource: ' . $slug)
@section('description', 'Resource details')

@section('content')
<section class="pt-32 pb-16 bg-gray-50">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                {{ ucfirst(str_replace('-', ' ', $slug)) }}
            </h1>
            <p class="text-xl text-gray-700 leading-relaxed">
                Resource content coming soon...
            </p>
        </div>
    </div>
</section>
@endsection

