@extends('layouts.frontend')

@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: $post->excerpt)
@if($post->meta_keywords)
@section('meta_keywords', implode(',', json_decode($post->meta_keywords)))
@endif
@if($post->featured_image)
@section('og_image', asset('storage/' . $post->featured_image))
@endif

@section('content')
<div class="container mx-auto px-4 py-8">
    <article class="max-w-4xl mx-auto">
        {{-- Featured Image --}}
        @if($post->featured_image)
        <div class="mb-8">
            <img src="{{ asset('storage/' . $post->featured_image) }}" 
                 alt="{{ $post->title }}" 
                 class="w-full h-80 object-cover rounded-lg shadow-lg">
        </div>
        @endif

        {{-- Post Header --}}
        <header class="mb-8">
            {{-- Categories --}}
            @if($post->categories->count() > 0)
            <div class="mb-4">
                @foreach($post->categories as $category)
                <a href="{{ route('frontend.blog', ['tenant' => $tenant->slug, 'category' => $category->slug]) }}" 
                   class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full mr-2 hover:bg-blue-200 transition-colors">
                    {{ $category->name }}
                </a>
                @endforeach
            </div>
            @endif

            {{-- Title --}}
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>

            {{-- Meta Information --}}
            <div class="flex items-center text-gray-600 text-sm space-x-4 mb-6">
                <div class="flex items-center">
                    @if($post->user->avatar)
                    <img src="{{ asset('storage/' . $post->user->avatar) }}" 
                         alt="{{ $post->user->name }}" 
                         class="w-8 h-8 rounded-full mr-2">
                    @endif
                    <span>By {{ $post->user->name }}</span>
                </div>
                <span>•</span>
                <time datetime="{{ $post->published_at->toISOString() }}">
                    {{ $post->published_at->format('F j, Y') }}
                </time>
                @if($post->reading_time)
                <span>•</span>
                <span>{{ $post->reading_time }} min read</span>
                @endif
            </div>

            {{-- Excerpt --}}
            @if($post->excerpt)
            <div class="text-xl text-gray-700 leading-relaxed italic border-l-4 border-gray-300 pl-4">
                {{ $post->excerpt }}
            </div>
            @endif
        </header>

        {{-- Post Content --}}
        <div class="prose prose-lg max-w-none mb-12">
            {!! $post->content !!}
        </div>

        {{-- Tags --}}
        @if($post->tags->count() > 0)
        <div class="mb-8 pb-8 border-b">
            <h3 class="text-lg font-semibold mb-3">Tags</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($post->tags as $tag)
                <a href="{{ route('frontend.blog', ['tenant' => $tenant->slug, 'tag' => $tag->slug]) }}" 
                   class="inline-block bg-gray-100 text-gray-700 text-sm px-3 py-1 rounded hover:bg-gray-200 transition-colors">
                    #{{ $tag->name }}
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Share Buttons --}}
        <div class="mb-8 pb-8 border-b">
            <h3 class="text-lg font-semibold mb-3">Share this post</h3>
            <div class="flex space-x-4">
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($post->title) }}" 
                   target="_blank" 
                   class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition-colors">
                    Twitter
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" 
                   target="_blank" 
                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition-colors">
                    Facebook
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}" 
                   target="_blank" 
                   class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800 transition-colors">
                    LinkedIn
                </a>
            </div>
        </div>

        {{-- Related Posts --}}
        @if($relatedPosts->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Posts</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedPosts as $relatedPost)
                <article class="bg-white border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                    @if($relatedPost->featured_image)
                    <img src="{{ asset('storage/' . $relatedPost->featured_image) }}" 
                         alt="{{ $relatedPost->title }}" 
                         class="w-full h-48 object-cover">
                    @endif
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">
                            <a href="{{ route('frontend.post', ['tenant' => $tenant->slug, 'slug' => $relatedPost->slug]) }}" 
                               class="text-gray-900 hover:text-blue-600 transition-colors">
                                {{ $relatedPost->title }}
                            </a>
                        </h3>
                        @if($relatedPost->excerpt)
                        <p class="text-gray-600 text-sm mb-3">{{ Str::limit($relatedPost->excerpt, 120) }}</p>
                        @endif
                        <div class="text-xs text-gray-500">
                            {{ $relatedPost->published_at->format('M j, Y') }}
                        </div>
                    </div>
                </article>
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
        "@type": "BlogPosting",
        "headline": "{{ $post->title }}",
        "description": "{{ $post->meta_description ?: $post->excerpt }}",
        "url": "{{ route('frontend.post', ['tenant' => $tenant->slug, 'slug' => $post->slug]) }}",
        "datePublished": "{{ $post->published_at->toISOString() }}",
        "dateModified": "{{ $post->updated_at->toISOString() }}",
        @if($post->featured_image)
        "image": "{{ asset('storage/' . $post->featured_image) }}",
        @endif
        "author": {
            "@type": "Person",
            "name": "{{ $post->user->name }}"
        },
        "publisher": {
            "@type": "Organization",
            "name": "{{ $tenant->name }}",
            "url": "{{ url('/') }}"
        },
        @if($post->categories->count() > 0)
        "keywords": "{{ $post->categories->pluck('name')->implode(', ') }}",
        @endif
        "wordCount": {{ str_word_count(strip_tags($post->content)) }}
    }
    </script>
    @endpush
</div>
@endsection