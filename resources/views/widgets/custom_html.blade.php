<div class="widget widget-custom-html">
    @if($title)
    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $title }}</h3>
    @endif
    
    @if($content)
    <div class="custom-html-content">
        {!! $content !!}
    </div>
    @endif
</div>