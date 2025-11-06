@extends('layouts.frontend')

@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description)
@if($page->meta_keywords)
@section('meta_keywords', implode(',', json_decode($page->meta_keywords)))
@endif
@if($page->featured_image)
@section('og_image', asset('storage/' . $page->featured_image))
@endif

@section('content')
<div class="container mx-auto px-4 py-8">
    {{-- Breadcrumbs --}}
    @if(count($breadcrumbs) > 1)
    <nav class="mb-6" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm text-gray-600">
            @foreach($breadcrumbs as $index => $crumb)
                @if($loop->last)
                    <li class="text-gray-900 font-medium">{{ $crumb['title'] }}</li>
                @else
                    <li>
                        <a href="{{ $crumb['url'] }}" class="hover:text-blue-600 transition-colors">
                            {{ $crumb['title'] }}
                        </a>
                        <span class="mx-2">/</span>
                    </li>
                @endif
            @endforeach
        </ol>
    </nav>
    @endif

    {{-- Page Content --}}
    <article class="prose prose-lg max-w-none">
        {{-- Featured Image --}}
        @if($page->featured_image)
        <div class="mb-8">
            <img src="{{ asset('storage/' . $page->featured_image) }}" 
                 alt="{{ $page->title }}" 
                 class="w-full h-64 object-cover rounded-lg shadow-md">
        </div>
        @endif

        {{-- Page Title --}}
        <header class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $page->title }}</h1>
            
            @if($page->excerpt)
            <div class="text-xl text-gray-600 leading-relaxed">
                {{ $page->excerpt }}
            </div>
            @endif
        </header>

        {{-- Page Content --}}
        <div class="content">
            {!! $page->content !!}
        </div>

        {{-- Child Pages --}}
        @if($page->children->count() > 0)
        <div class="mt-12 border-t pt-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Pages</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($page->children as $child)
                <div class="bg-white border rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="text-lg font-semibold mb-2">
                        <a href="{{ $child->url }}" class="text-blue-600 hover:text-blue-800">
                            {{ $child->title }}
                        </a>
                    </h3>
                    @if($child->excerpt)
                    <p class="text-gray-600 text-sm">{{ Str::limit($child->excerpt, 120) }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </article>

    {{-- Schema Markup --}}
    @push('scripts')
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "name": "{{ $page->title }}",
        "description": "{{ $page->meta_description ?: $page->excerpt }}",
        "url": "{{ $page->url }}",
        "datePublished": "{{ $page->created_at->toISOString() }}",
        "dateModified": "{{ $page->updated_at->toISOString() }}",
        @if($page->featured_image)
        "image": "{{ asset('storage/' . $page->featured_image) }}",
        @endif
        "publisher": {
            "@type": "Organization",
            "name": "{{ $tenant->name }}",
            "url": "{{ url('/') }}"
        }
    }
    </script>
    @endpush
</div>
@endsection