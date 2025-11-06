@extends('themes.default.layouts.app')

@section('title', $seo['title'] ?? $tenant->name)
@section('meta_description', $seo['description'] ?? '')
@if(isset($seo['keywords']))
@section('meta_keywords', $seo['keywords'])
@endif
@if(isset($seo['og_image']))
@section('og_image', $seo['og_image'])
@endif

@section('content')
<div class="bg-white">
    {{-- Hero Section --}}
    @if($featuredPosts->count() > 0)
    <section class="relative bg-gray-900 text-white">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Welcome to {{ $tenant->name }}
                </h1>
                @if($tenant->description)
                <p class="text-xl text-gray-300 mb-8 max-w-3xl mx-auto">
                    {{ $tenant->description }}
                </p>
                @endif
            </div>
        </div>
    </section>
    @endif
    
    {{-- Featured Posts --}}
    @if($featuredPosts->count() > 0)
    <section class="py-16 bg-gray-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Featured Articles</h2>
                <p class="text-lg text-gray-600">Discover our latest and most popular content</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredPosts as $post)
                <article class="bg-white rounded-lg shadow-sm border overflow-hidden hover:shadow-md transition-shadow duration-300">
                    @if($post->featured_image_url)
                    <div class="aspect-w-16 aspect-h-9">
                        <img src="{{ $post->featured_image_url }}" 
                             alt="{{ $post->title }}" 
                             class="w-full h-48 object-cover">
                    </div>
                    @endif
                    
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-2">
                            <time datetime="{{ $post->published_at->format('Y-m-d') }}">
                                {{ $post->published_at->format('M d, Y') }}
                            </time>
                            @if($post->categories->count() > 0)
                            <span class="mx-2">•</span>
                            <span class="text-primary">{{ $post->categories->first()->name }}</span>
                            @endif
                        </div>
                        
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">
                            <a href="{{ route('frontend.post', $post->slug) }}" class="hover:text-primary transition-colors duration-200">
                                {{ $post->title }}
                            </a>
                        </h3>
                        
                        @if($post->excerpt)
                        <p class="text-gray-600 mb-4">{{ Str::limit($post->excerpt, 120) }}</p>
                        @endif
                        
                        <a href="{{ route('frontend.post', $post->slug) }}" 
                           class="inline-flex items-center text-primary hover:text-accent font-medium transition-colors duration-200">
                            Read more
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    
    {{-- Recent Posts --}}
    @if($recentPosts->count() > 0)
    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Latest Articles</h2>
                    <p class="text-lg text-gray-600">Stay updated with our recent posts</p>
                </div>
                <a href="{{ route('frontend.blog') }}" 
                   class="inline-flex items-center bg-primary text-white px-6 py-3 rounded-lg hover:bg-opacity-90 transition-all duration-200">
                    View All Posts
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($recentPosts as $post)
                <article class="bg-white rounded-lg shadow-sm border overflow-hidden hover:shadow-md transition-shadow duration-300">
                    @if($post->featured_image_url)
                    <div class="aspect-w-16 aspect-h-9">
                        <img src="{{ $post->featured_image_url }}" 
                             alt="{{ $post->title }}" 
                             class="w-full h-48 object-cover">
                    </div>
                    @endif
                    
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-2">
                            <time datetime="{{ $post->published_at->format('Y-m-d') }}">
                                {{ $post->published_at->format('M d, Y') }}
                            </time>
                            @if($post->categories->count() > 0)
                            <span class="mx-2">•</span>
                            <span class="text-primary">{{ $post->categories->first()->name }}</span>
                            @endif
                        </div>
                        
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">
                            <a href="{{ route('frontend.post', $post->slug) }}" class="hover:text-primary transition-colors duration-200">
                                {{ $post->title }}
                            </a>
                        </h3>
                        
                        @if($post->excerpt)
                        <p class="text-gray-600 mb-4">{{ Str::limit($post->excerpt, 120) }}</p>
                        @endif
                        
                        <a href="{{ route('frontend.post', $post->slug) }}" 
                           class="inline-flex items-center text-primary hover:text-accent font-medium transition-colors duration-200">
                            Read more
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>
@endsection