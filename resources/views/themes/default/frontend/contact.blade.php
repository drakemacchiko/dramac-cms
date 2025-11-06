@extends('themes.default.layouts.app')

@section('title', $seo['title'] ?? 'Contact Us')
@section('meta_description', $seo['description'] ?? '')

@section('content')
<div class="bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="max-w-2xl mx-auto">
            {{-- Page Header --}}
            <header class="mb-8 text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $form->title }}</h1>
                
                @if($form->description)
                <p class="text-xl text-gray-600">{{ $form->description }}</p>
                @endif
            </header>

            {{-- Success Message --}}
            @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
            @endif

            {{-- Contact Form --}}
            <form method="POST" action="{{ route('frontend.contact.submit', $form->slug) }}" class="space-y-6">
                @csrf
                
                @foreach($form->fields as $fieldName => $fieldConfig)
                <div>
                    <label for="{{ $fieldName }}" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $fieldConfig['label'] }}
                        @if($fieldConfig['required'] ?? false)
                        <span class="text-red-500">*</span>
                        @endif
                    </label>
                    
                    @switch($fieldConfig['type'])
                        @case('textarea')
                            @php
                                $borderClass = $errors->has($fieldName) ? 'border-red-300' : 'border-gray-300';
                            @endphp
                            <textarea 
                                id="{{ $fieldName }}" 
                                name="{{ $fieldName }}" 
                                rows="4"
                                placeholder="{{ $fieldConfig['placeholder'] ?? '' }}"
                                @if($fieldConfig['required'] ?? false) required @endif
                                class="block w-full rounded-md {{ $borderClass }} shadow-sm focus:border-primary focus:ring-primary sm:text-sm">{{ old($fieldName) }}</textarea>
                            @break
                            
                        @case('select')
                            @php
                                $borderClass = $errors->has($fieldName) ? 'border-red-300' : 'border-gray-300';
                            @endphp
                            <select 
                                id="{{ $fieldName }}" 
                                name="{{ $fieldName }}" 
                                @if($fieldConfig['required'] ?? false) required @endif
                                class="block w-full rounded-md {{ $borderClass }} shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
                                <option value="">Select an option</option>
                                @if(isset($fieldConfig['options']))
                                    @foreach(explode("\n", $fieldConfig['options']) as $option)
                                    <option value="{{ trim($option) }}" @if(old($fieldName) === trim($option)) selected @endif>
                                        {{ trim($option) }}
                                    </option>
                                    @endforeach
                                @endif
                            </select>
                            @break
                            
                        @case('checkbox')
                            <div class="space-y-2">
                                @if(isset($fieldConfig['options']))
                                    @foreach(explode("\n", $fieldConfig['options']) as $option)
                                    <label class="flex items-center">
                                        <input 
                                            type="checkbox" 
                                            name="{{ $fieldName }}[]" 
                                            value="{{ trim($option) }}"
                                            @if(is_array(old($fieldName)) && in_array(trim($option), old($fieldName))) checked @endif
                                            class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                                        <span class="ml-2 text-sm text-gray-900">{{ trim($option) }}</span>
                                    </label>
                                    @endforeach
                                @endif
                            </div>
                            @break
                            
                        @case('radio')
                            <div class="space-y-2">
                                @if(isset($fieldConfig['options']))
                                    @foreach(explode("\n", $fieldConfig['options']) as $option)
                                    <label class="flex items-center">
                                        <input 
                                            type="radio" 
                                            name="{{ $fieldName }}" 
                                            value="{{ trim($option) }}"
                                            @if(old($fieldName) === trim($option)) checked @endif
                                            @if($fieldConfig['required'] ?? false) required @endif
                                            class="h-4 w-4 text-primary focus:ring-primary border-gray-300">
                                        <span class="ml-2 text-sm text-gray-900">{{ trim($option) }}</span>
                                    </label>
                                    @endforeach
                                @endif
                            </div>
                            @break
                            
                        @default
                            @php
                                $borderClass = $errors->has($fieldName) ? 'border-red-300' : 'border-gray-300';
                            @endphp
                            <input 
                                type="{{ $fieldConfig['type'] }}" 
                                id="{{ $fieldName }}" 
                                name="{{ $fieldName }}" 
                                placeholder="{{ $fieldConfig['placeholder'] ?? '' }}"
                                value="{{ old($fieldName) }}"
                                @if($fieldConfig['required'] ?? false) required @endif
                                class="block w-full rounded-md {{ $borderClass }} shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
                    @endswitch
                    
                    @error($fieldName)
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                @endforeach

                {{-- reCAPTCHA --}}
                @if($form->hasRecaptcha())
                <div class="g-recaptcha" data-sitekey="{{ $form->settings['recaptcha_site_key'] }}"></div>
                @error('recaptcha')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @endif

                {{-- Submit Button --}}
                <div>
                    <button 
                        type="submit" 
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors duration-200">
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection