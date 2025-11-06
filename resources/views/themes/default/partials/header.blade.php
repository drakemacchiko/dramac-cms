<header class="bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between items-center">
            {{-- Logo --}}
            <div class="flex items-center">
                <a href="{{ route('frontend.home') }}" class="flex items-center">
                    @if($themeSettings->logo_url)
                        <img class="h-8 w-auto" src="{{ $themeSettings->logo_url }}" alt="{{ $tenant->name }}">
                    @else
                        <span class="text-xl font-bold text-primary">{{ $tenant->name }}</span>
                    @endif
                </a>
            </div>
            
            {{-- Desktop Navigation --}}
            @if(isset($navigation['header']) && $navigation['header']->items->count() > 0)
            <nav class="hidden md:flex space-x-8">
                @foreach($navigation['header']->items as $item)
                    <div class="relative group">
                        <a href="{{ $item->url }}" 
                           class="text-gray-900 hover:text-primary px-3 py-2 text-sm font-medium transition-colors duration-200 {{ $item->css_class ?? '' }}">
                            {{ $item->title }}
                        </a>
                        
                        {{-- Dropdown for children --}}
                        @if($item->children->count() > 0)
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="py-1">
                                @foreach($item->children as $child)
                                <a href="{{ $child->url }}" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-primary {{ $child->css_class ?? '' }}">
                                    {{ $child->title }}
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                @endforeach
            </nav>
            @endif
            
            {{-- Mobile menu button --}}
            <div class="md:hidden">
                <button type="button" class="mobile-menu-button text-gray-400 hover:text-gray-500 focus:outline-none focus:text-gray-500" aria-label="Toggle menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    {{-- Mobile Navigation --}}
    @if(isset($navigation['header']) && $navigation['header']->items->count() > 0)
    <div class="md:hidden mobile-menu hidden">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white border-t">
            @foreach($navigation['header']->items as $item)
                <a href="{{ $item->url }}" 
                   class="block px-3 py-2 text-base font-medium text-gray-900 hover:text-primary hover:bg-gray-50 {{ $item->css_class ?? '' }}">
                    {{ $item->title }}
                </a>
                
                {{-- Mobile children --}}
                @if($item->children->count() > 0)
                    @foreach($item->children as $child)
                    <a href="{{ $child->url }}" 
                       class="block px-6 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50 {{ $child->css_class ?? '' }}">
                        {{ $child->title }}
                    </a>
                    @endforeach
                @endif
            @endforeach
        </div>
    </div>
    @endif
</header>

@push('scripts')
<script>
    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.querySelector('.mobile-menu-button');
        const mobileMenu = document.querySelector('.mobile-menu');
        
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });
        }
    });
</script>
@endpush