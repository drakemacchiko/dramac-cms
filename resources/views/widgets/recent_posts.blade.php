<div class="widget widget-recent-posts">
    @if($title)
    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $title }}</h3>
    @endif
    
    @php
        $limit = $settings['limit'] ?? 5;
        $recentPosts = \App\Models\Post::where('tenant_id', $widget->tenant_id)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->take($limit)
            ->get();
    @endphp
    
    @if($recentPosts->count() > 0)
    <div class="space-y-4">
        @foreach($recentPosts as $post)
        <article class="flex space-x-3">
            @if($post->featured_image_url)
            <div class="flex-shrink-0">
                <img src="{{ $post->featured_image_url }}" 
                     alt="{{ $post->title }}" 
                     class="w-16 h-16 object-cover rounded">
            </div>
            @endif
            
            <div class="flex-1 min-w-0">
                <h4 class="text-sm font-medium text-gray-900 hover:text-primary transition-colors duration-200">
                    <a href="{{ route('frontend.post', $post->slug) }}">{{ $post->title }}</a>
                </h4>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $post->published_at->format('M d, Y') }}
                </p>
            </div>
        </article>
        @endforeach
    </div>
    @else
    <p class="text-gray-500 text-sm">No posts available.</p>
    @endif
</div>