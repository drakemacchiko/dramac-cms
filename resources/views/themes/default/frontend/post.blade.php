@extends('themes.default.layouts.app')

@section('title', $seo['title'] ?? $post->title)
@section('meta_description', $seo['description'] ?? '')
@if(isset($seo['keywords']))
@section('meta_keywords', $seo['keywords'])
@endif
@if(isset($seo['og_image']))
@section('og_image', $seo['og_image'])
@endif

@section('content')
<div class="bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="lg:flex lg:gap-12">
            {{-- Main Content --}}
            <div class="flex-1">
                <article class="max-w-4xl">
                    {{-- Post Header --}}
                    <header class="mb-8">
                        {{-- Categories --}}
                        @if($post->categories->count() > 0)
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($post->categories as $category)
                            <a href="{{ route('frontend.category', $category->slug) }}" 
                               class="inline-block bg-primary text-white px-3 py-1 rounded-full text-sm hover:bg-opacity-90 transition-colors duration-200">
                                {{ $category->name }}
                            </a>
                            @endforeach
                        </div>
                        @endif
                        
                        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>
                        
                        {{-- Post Meta --}}
                        <div class="flex items-center text-sm text-gray-500 mb-6">
                            <time datetime="{{ $post->published_at->format('Y-m-d') }}">
                                {{ $post->published_at->format('M d, Y') }}
                            </time>
                            @if($post->reading_time)
                            <span class="mx-2">•</span>
                            <span>{{ $post->reading_time }} min read</span>
                            @endif
                        </div>
                        
                        @if($post->excerpt)
                        <p class="text-xl text-gray-600 leading-relaxed">{{ $post->excerpt }}</p>
                        @endif
                    </header>
                    
                    {{-- Featured Image --}}
                    @if($post->featured_image_url)
                    <div class="mb-8">
                        <img src="{{ $post->featured_image_url }}" 
                             alt="{{ $post->title }}" 
                             class="w-full h-96 object-cover rounded-lg shadow-sm">
                    </div>
                    @endif
                    
                    {{-- Post Content --}}
                    <div class="prose prose-lg max-w-none mb-8">
                        {!! $post->content !!}
                    </div>
                    
                    {{-- Tags --}}
                    @if($post->tags->count() > 0)
                    <div class="mb-8 pt-6 border-t border-gray-200">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">Tags:</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($post->tags as $tag)
                            <a href="{{ route('frontend.tag', $tag->slug) }}" 
                               class="inline-block bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-gray-200 transition-colors duration-200">
                                #{{ $tag->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    {{-- Share Buttons --}}
                    <div class="mb-8 pt-6 border-t border-gray-200">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">Share this article:</h3>
                        <div class="flex space-x-4">
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}" 
                               target="_blank" 
                               class="flex items-center bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors duration-200">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M6.29 18.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0020 3.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.073 4.073 0 01.8 7.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 010 16.407a11.616 11.616 0 006.29 1.84"/>
                                </svg>
                                Twitter
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                               target="_blank" 
                               class="flex items-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M20 10C20 4.477 15.523 0 10 0S0 4.477 0 10c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V10h2.54V7.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V10h2.773l-.443 2.89h-2.33v6.988C16.343 19.128 20 14.991 20 10z" clip-rule="evenodd"/>
                                </svg>
                                Facebook
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" 
                               target="_blank" 
                               class="flex items-center bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 transition-colors duration-200">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H2.328C1.595 1 1 1.581 1 2.298v15.403C1 18.418 1.595 19 2.328 19h15.34c.734 0 1.332-.582 1.332-1.299V2.298C19 1.581 18.402 1 17.668 1z" clip-rule="evenodd"/>
                                </svg>
                                LinkedIn
                            </a>
                        </div>
                    </div>
                </article>
                
                {{-- Related Posts --}}
                @if($relatedPosts->count() > 0)
                <section class="mt-12 pt-8 border-t border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Articles</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($relatedPosts as $related)
                        <article class="bg-white rounded-lg shadow-sm border overflow-hidden hover:shadow-md transition-shadow duration-300">
                            @if($related->featured_image_url)
                            <div class="aspect-w-16 aspect-h-9">
                                <img src="{{ $related->featured_image_url }}" 
                                     alt="{{ $related->title }}" 
                                     class="w-full h-32 object-cover">
                            </div>
                            @endif
                            
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                    <a href="{{ route('frontend.post', $related->slug) }}" class="hover:text-primary transition-colors duration-200">
                                        {{ $related->title }}
                                    </a>
                                </h3>
                                
                                <p class="text-sm text-gray-500">
                                    {{ $related->published_at->format('M d, Y') }}
                                </p>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </section>
                @endif
            </div>
            
            {{-- Sidebar --}}
            @include('themes.default.partials.sidebar')
        </div>
    </div>
</div>
@endsection