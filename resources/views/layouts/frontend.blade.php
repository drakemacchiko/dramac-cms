<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $tenant->name ?? 'Website')</title>
    
    {{-- Meta Tags --}}
    <meta name="description" content="@yield('meta_description', $tenant->description ?? '')">
    @hasSection('meta_keywords')
    <meta name="keywords" content="@yield('meta_keywords')">
    @endif
    
    {{-- Open Graph Tags --}}
    <meta property="og:title" content="@yield('title', $tenant->name ?? 'Website')">
    <meta property="og:description" content="@yield('meta_description', $tenant->description ?? '')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    @hasSection('og_image')
    <meta property="og:image" content="@yield('og_image')">
    @endif
    
    {{-- Twitter Card Tags --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $tenant->name ?? 'Website')">
    <meta name="twitter:description" content="@yield('meta_description', $tenant->description ?? '')">
    @hasSection('og_image')
    <meta name="twitter:image" content="@yield('og_image')">
    @endif
    
    {{-- Favicon --}}
    @if(isset($tenant) && $tenant->favicon)
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $tenant->favicon) }}">
    @else
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Styles --}}
    @vite(['resources/css/app.css'])
    
    {{-- Additional Styles --}}
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    {{-- Header --}}
    <header class="bg-white shadow-sm border-b">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                {{-- Logo --}}
                <div class="flex items-center">
                    <a href="{{ route('frontend.home', ['tenant' => $tenant->slug ?? 'demo']) }}" class="flex items-center">
                        @if(isset($tenant) && $tenant->logo)
                        <img src="{{ asset('storage/' . $tenant->logo) }}" 
                             alt="{{ $tenant->name }}" 
                             class="h-8 w-auto">
                        @else
                        <span class="text-xl font-bold text-gray-900">{{ $tenant->name ?? 'Website' }}</span>
                        @endif
                    </a>
                </div>

                {{-- Navigation --}}
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('frontend.home', ['tenant' => $tenant->slug ?? 'demo']) }}" 
                       class="text-gray-700 hover:text-blue-600 transition-colors">
                        Home
                    </a>
                    <a href="{{ route('frontend.blog', ['tenant' => $tenant->slug ?? 'demo']) }}" 
                       class="text-gray-700 hover:text-blue-600 transition-colors">
                        Blog
                    </a>
                    <a href="{{ route('frontend.contact', ['tenant' => $tenant->slug ?? 'demo']) }}" 
                       class="text-gray-700 hover:text-blue-600 transition-colors">
                        Contact
                    </a>
                </div>

                {{-- Mobile Menu Button --}}
                <div class="md:hidden">
                    <button type="button" class="text-gray-700 hover:text-blue-600" id="mobile-menu-button">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Menu --}}
            <div class="md:hidden mt-4 hidden" id="mobile-menu">
                <div class="flex flex-col space-y-4">
                    <a href="{{ route('frontend.home', ['tenant' => $tenant->slug ?? 'demo']) }}" 
                       class="text-gray-700 hover:text-blue-600 transition-colors">
                        Home
                    </a>
                    <a href="{{ route('frontend.blog', ['tenant' => $tenant->slug ?? 'demo']) }}" 
                       class="text-gray-700 hover:text-blue-600 transition-colors">
                        Blog
                    </a>
                    <a href="{{ route('frontend.contact', ['tenant' => $tenant->slug ?? 'demo']) }}" 
                       class="text-gray-700 hover:text-blue-600 transition-colors">
                        Contact
                    </a>
                </div>
            </div>
        </nav>
    </header>

    {{-- Main Content --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-white">
        <div class="container mx-auto px-4 py-12">
            <div class="grid md:grid-cols-4 gap-8">
                {{-- Company Info --}}
                <div class="md:col-span-2">
                    <div class="flex items-center mb-4">
                        @if(isset($tenant) && $tenant->logo)
                        <img src="{{ asset('storage/' . $tenant->logo) }}" 
                             alt="{{ $tenant->name }}" 
                             class="h-8 w-auto filter invert">
                        @else
                        <span class="text-xl font-bold">{{ $tenant->name ?? 'Website' }}</span>
                        @endif
                    </div>
                    @if(isset($tenant) && $tenant->description)
                    <p class="text-gray-300 mb-4">{{ $tenant->description }}</p>
                    @endif
                </div>

                {{-- Quick Links --}}
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('frontend.home', ['tenant' => $tenant->slug ?? 'demo']) }}" class="text-gray-300 hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{ route('frontend.blog', ['tenant' => $tenant->slug ?? 'demo']) }}" class="text-gray-300 hover:text-white transition-colors">Blog</a></li>
                        <li><a href="{{ route('frontend.contact', ['tenant' => $tenant->slug ?? 'demo']) }}" class="text-gray-300 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>

                {{-- Contact Info --}}
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact</h3>
                    <div class="space-y-2 text-gray-300">
                        @if(isset($tenant) && $tenant->email)
                        <p>{{ $tenant->email }}</p>
                        @endif
                        @if(isset($tenant) && $tenant->phone)
                        <p>{{ $tenant->phone }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; {{ date('Y') }} {{ $tenant->name ?? 'Website' }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    {{-- Scripts --}}
    @vite(['resources/js/app.js'])
    
    {{-- Mobile Menu Script --}}
    <script>
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
    
    {{-- Additional Scripts --}}
    @stack('scripts')
</body>
</html>