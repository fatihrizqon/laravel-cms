@php
$isEdit = ! empty($model->id);
$action = $isEdit ? route('cms.posts.update', $model->id) : route('cms.posts.store');
$page_title    = $isEdit ? 'Edit Post' : 'Buat Post Baru';
$page_subtitle = $isEdit ? 'Perbarui konten dan pengaturan post.' : 'Tulis konten baru untuk website.';
@endphp

<x-dashboard-layout>
    <div class="grid grid-cols-1 gap-6">
        <div class="flex items-center justify-between">
            <div class="grid space-y-1">
                <h1 class="page-title">{{ $page_title }}</h1>
                <p class="page-subtitle">{{ $page_subtitle }}</p>
            </div>
            <a href="{{ route('cms.posts.index') }}" class="btn-sm btn-ghost">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali
            </a>
        </div>

        <x-alert-message />

        <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Main Content (left 2/3) -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Title & Slug -->
                    <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg p-6 space-y-4">
                        <div>
                            <x-input-label for="title" value="Judul *" />
                            <x-text-input id="title" name="title" type="text" class="block w-full mt-1"
                                value="{{ old('title', $model->title) }}" autofocus
                                placeholder="Judul post..." />
                            <x-input-error :messages="$errors->get('title')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="slug" value="Slug *" />
                            <x-text-input id="slug" name="slug" type="text" class="block w-full mt-1"
                                value="{{ old('slug', $model->slug) }}"
                                placeholder="url-post-anda" />
                            <x-input-error :messages="$errors->get('slug')" class="mt-1" />
                            <p class="text-xs text-gray-400 mt-1">URL: {{ url('/blog') }}/<span id="slug-preview">{{ $model->slug ?? '...' }}</span></p>
                        </div>
                    </div>

                    <!-- Content Editor -->
                    <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg p-6">
                        <x-input-label for="content" value="Konten *" />
                        <textarea id="content" name="content" rows="20"
                            class="mt-1 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-900 dark:text-neutral-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Tulis konten di sini...">{{ old('content', $model->content) }}</textarea>
                        <x-input-error :messages="$errors->get('content')" class="mt-1" />
                        <p class="text-xs text-gray-400 mt-1">Mendukung HTML. Untuk rich editor, integrasikan TinyMCE/Quill pada field ini.</p>
                    </div>

                    <!-- Excerpt -->
                    <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg p-6">
                        <x-input-label for="excerpt" value="Ringkasan / Excerpt" />
                        <textarea id="excerpt" name="excerpt" rows="3"
                            class="mt-1 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-900 dark:text-neutral-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Ringkasan singkat untuk preview dan SEO...">{{ old('excerpt', $model->excerpt) }}</textarea>
                        <x-input-error :messages="$errors->get('excerpt')" class="mt-1" />
                    </div>

                    <!-- SEO Panel -->
                    <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg p-6 space-y-4">
                        <h3 class="text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                            <i data-lucide="search" class="w-4 h-4"></i> SEO Settings
                        </h3>
                        @php $seo = $model->seo; @endphp
                        <div>
                            <x-input-label for="seo_meta_title" value="Meta Title" />
                            <x-text-input id="seo_meta_title" name="seo[meta_title]" type="text" class="block w-full mt-1"
                                value="{{ old('seo.meta_title', $seo?->meta_title) }}" placeholder="Judul untuk mesin pencari (maks 70 karakter)" />
                            <p class="text-xs text-gray-400 mt-1">Kosongkan untuk menggunakan judul post.</p>
                        </div>
                        <div>
                            <x-input-label for="seo_meta_description" value="Meta Description" />
                            <textarea id="seo_meta_description" name="seo[meta_description]" rows="2"
                                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-900 dark:text-neutral-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                                placeholder="Deskripsi untuk mesin pencari (maks 160 karakter)...">{{ old('seo.meta_description', $seo?->meta_description) }}</textarea>
                        </div>
                        <div>
                            <x-input-label for="seo_og_image" value="OG Image URL" />
                            <x-text-input id="seo_og_image" name="seo[og_image]" type="text" class="block w-full mt-1"
                                value="{{ old('seo.og_image', $seo?->og_image) }}" placeholder="https://..." />
                        </div>
                        <div>
                            <x-input-label for="seo_robots" value="Robots" />
                            <select id="seo_robots" name="seo[robots]" class="mt-1 py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                                <option value="index,follow"   {{ old('seo.robots', $seo?->robots) === 'index,follow'   ? 'selected' : '' }}>index, follow</option>
                                <option value="noindex,follow" {{ old('seo.robots', $seo?->robots) === 'noindex,follow' ? 'selected' : '' }}>noindex, follow</option>
                                <option value="noindex,nofollow" {{ old('seo.robots', $seo?->robots) === 'noindex,nofollow' ? 'selected' : '' }}>noindex, nofollow</option>
                            </select>
                        </div>
                    </div>

                </div>

                <!-- Sidebar (right 1/3) -->
                <div class="space-y-6">

                    <!-- Publish Settings -->
                    <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg p-6 space-y-4">
                        <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Penerbitan</h3>

                        <div>
                            <x-input-label for="type" value="Tipe *" />
                            <select id="type" name="type" class="mt-1 py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                                @foreach($types as $val => $label)
                                    <option value="{{ $val }}" {{ old('type', $model->type ?? 'post') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="status" value="Status *" />
                            <select id="status" name="status" class="mt-1 py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                                @foreach($statuses as $val => $label)
                                    <option value="{{ $val }}" {{ old('status', $model->status ?? 'draft') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="published_at" value="Tanggal Publikasi" />
                            <x-text-input id="published_at" name="published_at" type="datetime-local" class="block w-full mt-1"
                                value="{{ old('published_at', $model->published_at?->format('Y-m-d\TH:i')) }}" />
                        </div>

                        <div class="flex gap-2 pt-2">
                            <button type="submit" class="flex-1 py-2 px-3 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                Simpan
                            </button>
                            @if($isEdit)
                            <a href="{{ $model->url }}" target="_blank"
                               class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 hover:bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            @endif
                        </div>
                    </div>

                    <!-- Featured Image -->
                    <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg p-6 space-y-3">
                        <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Gambar Utama</h3>
                        <div id="featured-image-preview" class="{{ $model->featured_image ? '' : 'hidden' }}">
                            <img src="{{ $model->featured_image ? asset('storage/' . $model->featured_image) : '' }}"
                                 alt="Featured" class="w-full rounded-lg object-cover aspect-video" id="featured-img-tag">
                        </div>
                        <x-text-input id="featured_image" name="featured_image" type="text" class="block w-full"
                            value="{{ old('featured_image', $model->featured_image) }}"
                            placeholder="Path gambar atau URL..." />
                        <p class="text-xs text-gray-400">Upload melalui Media Library dan tempel path-nya di sini.</p>
                    </div>

                    <!-- Categories -->
                    <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg p-6 space-y-3">
                        <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Kategori</h3>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            @foreach($categories as $category)
                            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-neutral-300 cursor-pointer">
                                <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                    {{ $model->categories->contains($category->id) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                {{ $category->name }}
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tags -->
                    <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg p-6 space-y-3">
                        <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Tag</h3>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            @foreach($tags as $tag)
                            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-neutral-300 cursor-pointer">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                    {{ $model->tags->contains($tag->id) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                {{ $tag->name }}
                            </label>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
</x-dashboard-layout>

@push('script')
<script>
    // Auto-generate slug from title
    const titleInput = document.getElementById('title');
    const slugInput  = document.getElementById('slug');
    const slugPreview = document.getElementById('slug-preview');
    let slugManuallyEdited = {{ $isEdit ? 'true' : 'false' }};

    titleInput?.addEventListener('input', function () {
        if (slugManuallyEdited) return;
        const slug = this.value.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim().replace(/\s+/g, '-');
        slugInput.value = slug;
        if (slugPreview) slugPreview.textContent = slug || '...';
    });

    slugInput?.addEventListener('input', function () {
        slugManuallyEdited = true;
        if (slugPreview) slugPreview.textContent = this.value || '...';
    });

    // Live preview featured image
    const featuredInput = document.getElementById('featured_image');
    const featuredPreview = document.getElementById('featured-image-preview');
    const featuredImgTag = document.getElementById('featured-img-tag');

    featuredInput?.addEventListener('input', function () {
        if (this.value) {
            featuredImgTag.src = this.value.startsWith('http') ? this.value : '/storage/' + this.value;
            featuredPreview.classList.remove('hidden');
        } else {
            featuredPreview.classList.add('hidden');
        }
    });
</script>
@endpush
