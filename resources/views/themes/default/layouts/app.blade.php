<!DOCTYPE html>
<html lang="en" class="h-full">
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
    @if($themeSettings->favicon_url)
    <link rel="icon" type="image/x-icon" href="{{ $themeSettings->favicon_url }}">
    @endif
    
    {{-- CSS --}}
    @vite(['resources/css/app.css'])
    
    {{-- Theme-specific styles --}}
    <style>
        :root {
            --primary-color: {{ $themeSettings->primary_color ?? '#3b82f6' }};
            --secondary-color: {{ $themeSettings->secondary_color ?? '#6b7280' }};
            --accent-color: {{ $themeSettings->accent_color ?? '#f59e0b' }};
            --font-family: {{ $themeSettings->font_family ?? 'Inter' }}, sans-serif;
        }
        
        body {
            font-family: var(--font-family);
        }
        
        .text-primary { color: var(--primary-color); }
        .bg-primary { background-color: var(--primary-color); }
        .border-primary { border-color: var(--primary-color); }
        
        .text-secondary { color: var(--secondary-color); }
        .bg-secondary { background-color: var(--secondary-color); }
        
        .text-accent { color: var(--accent-color); }
        .bg-accent { background-color: var(--accent-color); }
        
        @if($themeSettings->custom_css)
        {!! $themeSettings->custom_css !!}
        @endif
    </style>
    
    @stack('styles')
</head>
<body class="h-full bg-gray-50">
    <div class="min-h-full">
        {{-- Header --}}
        @include('themes.default.partials.header')
        
        {{-- Main Content --}}
        <main class="flex-1">
            @yield('content')
        </main>
        
        {{-- Footer --}}
        @include('themes.default.partials.footer')
    </div>
    
    {{-- JavaScript --}}
    @vite(['resources/js/app.js'])
    
    {{-- reCAPTCHA --}}
    @if(isset($form) && $form->hasRecaptcha())
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    
    @stack('scripts')
</body>
</html>