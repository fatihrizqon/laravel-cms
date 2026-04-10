@php
$indexHref  = route('cms.media.index');
$uploadHref = route('cms.media.create');
$updateHref = fn ($model) => route('cms.media.edit', $model->id);
$deleteHref = fn ($model) => route('cms.media.destroy', $model->id);

$page_title    = 'Media Library';
$page_subtitle = 'Kelola semua gambar dan file yang diupload.';
@endphp

<x-dashboard-layout>
    <div class="grid grid-cols-1 gap-6">
        <div class="grid space-y-2">
            <h1 class="page-title">{{ $page_title }}</h1>
            <p class="page-subtitle">{{ $page_subtitle }}</p>
        </div>

        <div class="w-full grid gap-3">
            <x-alert-message />

            <div class="grid sm:flex items-center gap-2">
                <div class="flex gap-2">
                    @can('create_media')
                    <a href="{{ $uploadHref }}" onclick="modalFormAjax(this,event)" class="btn-sm btn-ghost focus:outline-hidden">
                        <i data-lucide="upload" class="w-4 h-4"></i> Upload File
                    </a>
                    @endcan
                </div>
                <div class="ms-auto flex gap-2">
                    <x-search-input :route="$indexHref" />
                </div>
            </div>

            <!-- Media Grid -->
            @if($models->count())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                @foreach($models as $model)
                <div class="group relative bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg overflow-hidden">
                    <!-- Thumbnail -->
                    <div class="aspect-square bg-gray-100 dark:bg-neutral-700 flex items-center justify-center overflow-hidden">
                        @if($model->isImage())
                        <img src="{{ $model->url }}" alt="{{ $model->alt_text }}"
                             class="w-full h-full object-cover">
                        @else
                        <i data-lucide="file" class="w-10 h-10 text-gray-400"></i>
                        @endif
                    </div>

                    <!-- Overlay on hover -->
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                        @can('update_media')
                        <a href="{{ $updateHref($model) }}" onclick="modalFormAjax(this,event)"
                           class="p-1.5 bg-white rounded text-gray-800 hover:bg-gray-100" title="Edit">
                            <i data-lucide="pencil" class="w-4 h-4"></i>
                        </a>
                        @endcan
                        <a href="{{ $model->url }}" target="_blank"
                           class="p-1.5 bg-white rounded text-gray-800 hover:bg-gray-100" title="Lihat">
                            <i data-lucide="external-link" class="w-4 h-4"></i>
                        </a>
                        @can('delete_media')
                        <a href="{{ $deleteHref($model) }}"
                           onclick="modalConfirm(this,event)"
                           data-title="Hapus File" data-content="File akan dihapus permanen dari server." data-method="DELETE"
                           class="p-1.5 bg-red-500 rounded text-white hover:bg-red-600" title="Hapus">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </a>
                        @endcan
                    </div>

                    <!-- Info -->
                    <div class="p-2">
                        <p class="text-xs font-medium text-gray-800 dark:text-neutral-200 truncate" title="{{ $model->name }}">
                            {{ $model->name }}
                        </p>
                        <p class="text-xs text-gray-400">{{ $model->human_size }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-16 text-gray-400">
                <i data-lucide="image" class="w-12 h-12 mx-auto mb-3 opacity-40"></i>
                <p class="text-sm">Belum ada media yang diupload.</p>
            </div>
            @endif

            <!-- Pagination -->
            <div class="flex justify-between items-center mt-2">
                <span class="text-sm font-normal">
                    @if ($models->count()) Menampilkan {{ $models->firstItem() }}–{{ $models->lastItem() }} dari {{ $models->total() }} file.
                    @else Tidak ada file. @endif
                </span>
                {{ $models->links() }}
            </div>
        </div>
    </div>
</x-dashboard-layout>
