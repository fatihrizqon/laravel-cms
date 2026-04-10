<x-public-layout :seoMeta="$seoMeta" :schema="$schema ?? null">

    <article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-400 dark:text-neutral-500 mb-8" aria-label="Breadcrumb">
            <a href="{{ route('public.home') }}" class="hover:text-gray-700 dark:hover:text-neutral-300">Home</a>
            @foreach($post->categories->take(1) as $cat)
            <span>/</span>
            <a href="{{ $cat->url }}" class="hover:text-gray-700 dark:hover:text-neutral-300">{{ $cat->name }}</a>
            @endforeach
            <span>/</span>
            <span class="text-gray-600 dark:text-neutral-400 truncate max-w-xs">{{ $post->title }}</span>
        </nav>

        {{-- Header --}}
        <header class="mb-8">
            {{-- Categories --}}
            @if($post->categories->isNotEmpty())
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach($post->categories as $category)
                <a href="{{ $category->url }}"
                   class="text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wide hover:underline">
                    {{ $category->name }}
                </a>
                @endforeach
            </div>
            @endif

            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight mb-4">
                {{ $post->title }}
            </h1>

            @if($post->excerpt)
            <p class="text-lg text-gray-500 dark:text-neutral-400 leading-relaxed">{{ $post->excerpt }}</p>
            @endif

            <div class="flex items-center gap-4 mt-6 pt-6 border-t border-gray-200 dark:border-neutral-700 text-sm text-gray-500 dark:text-neutral-400">
                <span class="font-medium text-gray-800 dark:text-neutral-200">{{ $post->author->name }}</span>
                <span>·</span>
                <time datetime="{{ $post->published_at->toIso8601String() }}">
                    {{ $post->published_at->translatedFormat('d F Y') }}
                </time>
            </div>
        </header>

        {{-- Featured Image --}}
        @if($post->featured_image)
        <div class="mb-10 rounded-2xl overflow-hidden">
            <img src="{{ asset('storage/' . $post->featured_image) }}"
                 alt="{{ $post->seo?->og_image ? '' : $post->title }}"
                 class="w-full object-cover">
        </div>
        @endif

        {{-- Content --}}
        <div class="prose prose-lg dark:prose-invert max-w-none mb-12
                    prose-headings:font-semibold prose-a:text-blue-600 dark:prose-a:text-blue-400
                    prose-img:rounded-xl prose-pre:bg-neutral-900 prose-code:text-pink-500">
            {!! $post->content !!}
        </div>

        {{-- Tags --}}
        @if($post->tags->isNotEmpty())
        <div class="flex flex-wrap gap-2 pt-8 border-t border-gray-200 dark:border-neutral-700">
            <span class="text-sm text-gray-500 dark:text-neutral-400 mr-1">Tag:</span>
            @foreach($post->tags as $tag)
            <a href="{{ $tag->url }}"
               class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-600 transition-colors">
                #{{ $tag->name }}
            </a>
            @endforeach
        </div>
        @endif

    </article>

    {{-- Related Posts --}}
    @if($related->isNotEmpty())
    <section class="border-t border-gray-200 dark:border-neutral-700 mt-4">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Artikel Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($related as $relPost)
                <article class="group">
                    @if($relPost->featured_image)
                    <a href="{{ $relPost->url }}" class="block overflow-hidden rounded-lg aspect-video mb-3">
                        <img src="{{ asset('storage/' . $relPost->featured_image) }}"
                             alt="{{ $relPost->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </a>
                    @endif
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white leading-snug">
                        <a href="{{ $relPost->url }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            {{ $relPost->title }}
                        </a>
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">{{ $relPost->published_at?->translatedFormat('d M Y') }}</p>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

</x-public-layout>
