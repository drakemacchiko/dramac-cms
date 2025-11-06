@extends('themes.default.layouts.app')

@section('title', $seo['title'] ?? $page->title)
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
        <div class="max-w-4xl mx-auto">
            {{-- Page Header --}}
            <header class="mb-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $page->title }}</h1>
                
                @if($page->excerpt)
                <p class="text-xl text-gray-600">{{ $page->excerpt }}</p>
                @endif
                
                <div class="flex items-center text-sm text-gray-500 mt-4">
                    <span>Last updated: {{ $page->updated_at->format('M d, Y') }}</span>
                </div>
            </header>
            
            {{-- Featured Image --}}
            @if($page->featured_image_url)
            <div class="mb-8">
                <img src="{{ $page->featured_image_url }}" 
                     alt="{{ $page->title }}" 
                     class="w-full h-96 object-cover rounded-lg shadow-sm">
            </div>
            @endif
            
            {{-- Page Content --}}
            <div class="prose prose-lg max-w-none">
                {!! $page->content !!}
            </div>
            
            {{-- Child Pages --}}
            @if($page->children->count() > 0)
            <div class="mt-12 pt-8 border-t border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Pages</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($page->children as $child)
                    <div class="bg-gray-50 rounded-lg p-6 hover:bg-gray-100 transition-colors duration-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            <a href="{{ route('frontend.page', $child->slug) }}" class="hover:text-primary">
                                {{ $child->title }}
                            </a>
                        </h3>
                        @if($child->excerpt)
                        <p class="text-gray-600">{{ Str::limit($child->excerpt, 100) }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection