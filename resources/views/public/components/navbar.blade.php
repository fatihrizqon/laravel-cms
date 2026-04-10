@php
    $siteName = app(\App\Services\SiteSettingService::class)->get('site_name', config('app.name'));
    $siteLogo = app(\App\Services\SiteSettingService::class)->get('site_logo');
@endphp

<header class="sticky top-0 z-50 bg-white/90 dark:bg-neutral-900/90 backdrop-blur-sm border-b border-gray-200 dark:border-neutral-700">
    <nav class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo / Site Name --}}
            <a href="{{ route('public.home') }}" class="flex items-center gap-2 font-semibold text-gray-900 dark:text-white hover:opacity-80 transition-opacity">
                @if($siteLogo)
                    <img src="{{ $siteLogo }}" alt="{{ $siteName }}" class="h-8 w-auto">
                @else
                    <span class="text-lg">{{ $siteName }}</span>
                @endif
            </a>

            {{-- Right side --}}
            <div class="flex items-center gap-4">
                @auth
                <a href="{{ route('dashboard') }}"
                   class="text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-neutral-300 dark:hover:text-white transition-colors">
                    Dashboard
                </a>
                @else
                <a href="{{ route('login') }}"
                   class="text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-neutral-300 dark:hover:text-white transition-colors">
                    Login
                </a>
                @endauth
            </div>
        </div>
    </nav>
</header>
