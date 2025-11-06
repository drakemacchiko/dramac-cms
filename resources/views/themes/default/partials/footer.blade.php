<footer class="bg-gray-900 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                {{-- About Section --}}
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center mb-4">
                        @if($themeSettings->logo_url)
                            <img class="h-8 w-auto" src="{{ $themeSettings->logo_url }}" alt="{{ $tenant->name }}">
                        @else
                            <span class="text-xl font-bold">{{ $tenant->name }}</span>
                        @endif
                    </div>
                    @if($tenant->description)
                    <p class="text-gray-300 mb-4">{{ $tenant->description }}</p>
                    @endif
                </div>
                
                {{-- Footer Widgets --}}
                @if(isset($widgets['footer']) && $widgets['footer']->count() > 0)
                    @foreach($widgets['footer'] as $widget)
                    <div class="col-span-1">
                        {!! $widget->render() !!}
                    </div>
                    @endforeach
                @endif
            </div>
            
            {{-- Footer Navigation --}}
            @if(isset($navigation['footer']) && $navigation['footer']->items->count() > 0)
            <div class="mt-8 pt-8 border-t border-gray-800">
                <nav class="flex flex-wrap justify-center space-x-6">
                    @foreach($navigation['footer']->items as $item)
                    <a href="{{ $item->url }}" 
                       class="text-gray-300 hover:text-white text-sm {{ $item->css_class ?? '' }}">
                        {{ $item->title }}
                    </a>
                    @endforeach
                </nav>
            </div>
            @endif
        </div>
        
        {{-- Copyright --}}
        <div class="border-t border-gray-800 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">
                    &copy; {{ date('Y') }} {{ $tenant->name }}. All rights reserved.
                </p>
                <p class="text-gray-400 text-sm mt-2 md:mt-0">
                    Powered by <a href="#" class="text-primary hover:text-accent">Dramac CMS</a>
                </p>
            </div>
        </div>
    </div>
</footer>