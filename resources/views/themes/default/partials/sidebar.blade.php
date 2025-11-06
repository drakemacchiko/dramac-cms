{{-- Sidebar with widgets --}}
@if(isset($widgets['sidebar']) && $widgets['sidebar']->count() > 0)
<aside class="w-full lg:w-80 space-y-6">
    @foreach($widgets['sidebar'] as $widget)
    <div class="bg-white rounded-lg shadow-sm border p-6">
        {!! $widget->render() !!}
    </div>
    @endforeach
</aside>
@endif