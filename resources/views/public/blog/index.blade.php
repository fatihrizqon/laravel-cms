<x-public-layout :seoMeta="$seoMeta">

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Page Header --}}
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Blog</h1>
            <p class="mt-2 text-gray-500 dark:text-neutral-400">Artikel dan tulisan terbaru.</p>
        </div>

        @if($posts->count())

        {{-- Post Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <article class="group flex flex-col">

                {{-- Featured Image --}}
                @if($post->featured_image)
                <a href="{{ $post->url }}" class="block overflow-hidden rounded-xl aspect-video mb-4">
                    <img src="{{ asset('storage/' . $post->featured_image) }}"
                         alt="{{ $post->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </a>
                @endif

                {{-- Category --}}
                @if($post->categories->isNotEmpty())
                <div class="flex gap-2 mb-2">
                    @foreach($post->categories->take(2) as $category)
                    <a href="{{ $category->url }}"
                       class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                        {{ $category->name }}
                    </a>
                    @endforeach
                </div>
                @endif

                {{-- Title --}}
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 leading-snug">
                    <a href="{{ $post->url }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                        {{ $post->title }}
                    </a>
                </h2>

                {{-- Excerpt --}}
                @if($post->excerpt)
                <p class="text-sm text-gray-500 dark:text-neutral-400 line-clamp-3 mb-4 flex-1">
                    {{ $post->excerpt }}
                </p>
                @endif

                {{-- Meta --}}
                <div class="flex items-center gap-3 text-xs text-gray-400 dark:text-neutral-500 mt-auto">
                    <span>{{ $post->author->name }}</span>
                    <span>·</span>
                    <time datetime="{{ $post->published_at->toIso8601String() }}">
                        {{ $post->published_at->translatedFormat('d M Y') }}
                    </time>
                </div>

            </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            {{ $posts->links() }}
        </div>

        @else
        <div class="text-center py-20 text-gray-400">
            <p class="text-lg">Belum ada artikel yang diterbitkan.</p>
        </div>
        @endif

    </div>

</x-public-layout>
