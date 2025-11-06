<div class="widget widget-default">
    @if($title)
    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $title }}</h3>
    @endif
    
    @if($content)
    <div class="text-gray-600">
        {!! $content !!}
    </div>
    @endif
</div>