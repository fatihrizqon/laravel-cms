<x-public-layout :seoMeta="$seoMeta">

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                Artikel bertag: <span class="text-blue-600 dark:text-blue-400">#{{ $tag->name }}</span>
            </h1>
            @if($tag->description)
            <p class="mt-2 text-gray-500 dark:text-neutral-400">{{ $tag->description }}</p>
            @endif
            <p class="mt-1 text-sm text-gray-400">{{ $posts->total() }} artikel</p>
        </div>

        @if($posts->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <article class="group flex flex-col">
                @if($post->featured_image)
                <a href="{{ $post->url }}" class="block overflow-hidden rounded-xl aspect-video mb-4">
                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </a>
                @endif
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 leading-snug">
                    <a href="{{ $post->url }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                        {{ $post->title }}
                    </a>
                </h2>
                @if($post->excerpt)
                <p class="text-sm text-gray-500 dark:text-neutral-400 line-clamp-3 mb-4 flex-1">{{ $post->excerpt }}</p>
                @endif
                <div class="flex items-center gap-3 text-xs text-gray-400 mt-auto">
                    <span>{{ $post->author->name }}</span>
                    <span>·</span>
                    <time datetime="{{ $post->published_at->toIso8601String() }}">
                        {{ $post->published_at->translatedFormat('d M Y') }}
                    </time>
                </div>
            </article>
            @endforeach
        </div>
        <div class="mt-12">{{ $posts->links() }}</div>
        @else
        <div class="text-center py-20 text-gray-400">
            <p>Belum ada artikel dengan tag ini.</p>
        </div>
        @endif

    </div>

</x-public-layout>
