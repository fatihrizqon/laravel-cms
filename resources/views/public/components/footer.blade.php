@php
    $footerText = app(\App\Services\SiteSettingService::class)->get('footer_text', '© ' . date('Y'));
@endphp

<footer class="border-t border-gray-200 dark:border-neutral-700 mt-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-gray-500 dark:text-neutral-400">
            <p>{!! $footerText !!}</p>
            <div class="flex gap-4">
                <a href="{{ route('sitemap') }}" class="hover:text-gray-800 dark:hover:text-neutral-200 transition-colors">Sitemap</a>
                <a href="{{ route('robots') }}" class="hover:text-gray-800 dark:hover:text-neutral-200 transition-colors">Robots.txt</a>
            </div>
        </div>
    </div>
</footer>
