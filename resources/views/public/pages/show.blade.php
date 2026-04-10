<x-public-layout :seoMeta="$seoMeta">

    <article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <header class="mb-10">
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight">
                {{ $page->title }}
            </h1>
            @if($page->excerpt)
            <p class="mt-4 text-lg text-gray-500 dark:text-neutral-400 leading-relaxed">{{ $page->excerpt }}</p>
            @endif
        </header>

        @if($page->featured_image)
        <div class="mb-10 rounded-2xl overflow-hidden">
            <img src="{{ asset('storage/' . $page->featured_image) }}"
                 alt="{{ $page->title }}"
                 class="w-full object-cover">
        </div>
        @endif

        <div class="prose prose-lg dark:prose-invert max-w-none
                    prose-headings:font-semibold prose-a:text-blue-600 dark:prose-a:text-blue-400
                    prose-img:rounded-xl">
            {!! $page->content !!}
        </div>

        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-neutral-700 text-sm text-gray-400">
            Terakhir diperbarui: {{ $page->updated_at->translatedFormat('d F Y') }}
        </div>

    </article>

</x-public-layout>
