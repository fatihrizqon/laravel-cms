@php
$indexHref  = route('cms.posts.index');
$createHref = route('cms.posts.create');
$updateHref = fn ($model) => route('cms.posts.edit', $model->id);
$deleteHref = fn ($model) => route('cms.posts.destroy', $model->id);

$page_title    = 'Manajemen Post';
$page_subtitle = 'Kelola artikel, halaman, dan konten website.';
@endphp

<x-dashboard-layout>
    <div class="grid grid-cols-1 gap-6">
        <div class="grid space-y-2">
            <h1 class="page-title">{{ $page_title }}</h1>
            <p class="page-subtitle">{{ $page_subtitle }}</p>
        </div>

        <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
                <div class="w-full grid gap-3 align-middle">

                    <x-alert-message />

                    <!-- Table Actions -->
                    <div class="grid sm:flex items-center gap-2">
                        <div class="flex gap-2">
                            @can('create_post')
                            <a href="{{ $createHref }}" class="btn-sm btn-ghost focus:outline-hidden">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                Buat Post
                            </a>
                            @endcan
                        </div>
                        <div class="ms-auto flex gap-2">
                            <button type="button" class="btn-sm btn-ghost focus:outline-hidden"
                                aria-haspopup="dialog" aria-expanded="false"
                                aria-controls="hs-filter-modal" data-hs-overlay="#hs-filter-modal">
                                <i data-lucide="filter" class="w-4 h-4"></i>
                                Filter
                            </button>
                            <x-search-input :route="$indexHref" />
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="border border-gray-200 rounded-lg shadow-xs overflow-x-auto dark:border-neutral-700">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                            <thead class="bg-gray-50 dark:bg-neutral-700">
                                <tr>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400" width="20">#</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400" width="80">Aksi</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Judul</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Tipe</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Kategori</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Status</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Penulis</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                                @forelse($models as $model)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200 text-center">
                                        {{ $models->firstItem() + $loop->index }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                                        @can('update_post')
                                        <div class="flex gap-1 justify-center">
                                            <a href="{{ $updateHref($model) }}"
                                               class="p-2 inline-flex items-center gap-x-2 text-xs font-normal focus:outline-hidden dark:text-blue-500 dark:hover:text-blue-400">
                                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                            </a>
                                            <a href="{{ $model->url }}" target="_blank"
                                               class="p-2 inline-flex items-center gap-x-2 text-xs font-normal focus:outline-hidden dark:text-green-500 dark:hover:text-green-400">
                                                <i data-lucide="external-link" class="w-4 h-4"></i>
                                            </a>
                                            @can('delete_post')
                                            <a href="{{ $deleteHref($model) }}"
                                               onclick="modalConfirm(this,event)"
                                               data-title="Hapus Post"
                                               data-content="Yakin ingin menghapus post ini?"
                                               data-method="DELETE"
                                               class="p-2 inline-flex items-center gap-x-2 text-xs font-normal focus:outline-hidden dark:text-red-500 dark:hover:text-red-400">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </a>
                                            @endcan
                                        </div>
                                        @endcan
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-neutral-200 max-w-xs">
                                        <div class="font-medium truncate">{{ $model->title }}</div>
                                        <div class="text-xs text-gray-400 truncate">/{{ $model->slug }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                                        <span class="inline-flex items-center py-1 px-2 rounded text-xs font-medium
                                            {{ $model->type === 'page' ? 'bg-purple-100 text-purple-800 dark:bg-purple-800/30 dark:text-purple-400' : 'bg-blue-100 text-blue-800 dark:bg-blue-800/30 dark:text-blue-400' }}">
                                            {{ $model->type === 'page' ? 'Halaman' : 'Post' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                                        {{ $model->categories->pluck('name')->join(', ') ?: '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @php
                                            $statusColors = [
                                                'draft'     => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                                'published' => 'bg-green-100 text-green-800 dark:bg-green-800/30 dark:text-green-500',
                                                'scheduled' => 'bg-blue-100 text-blue-800 dark:bg-blue-800/30 dark:text-blue-400',
                                                'archived'  => 'bg-red-100 text-red-800 dark:bg-red-800/30 dark:text-red-400',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center py-1 px-2 rounded text-xs font-medium {{ $statusColors[$model->status] ?? '' }}">
                                            {{ ucfirst($model->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                                        {{ $model->author->name ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                                        {{ $model->published_at?->format('d M Y') ?? '-' }}
                                    </td>
                                @empty
                                    <tr>
                                        <td colspan="999" class="text-center text-sm py-6 text-gray-400">Belum ada post.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-normal">
                            @if ($models->count())
                                Menampilkan {{ $models->firstItem() }}–{{ $models->lastItem() }} dari {{ $models->total() }} data.
                            @else
                                Tidak ada data.
                            @endif
                        </span>
                        {{ $models->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>

<!-- Filter Modal -->
<x-modal-filter :route="$indexHref">
    <div class="grid grid-cols-3 items-start gap-4">
        <div class="col-span-1 pt-2"><x-input-label value="Status" /></div>
        <div class="col-span-2">
            <select name="filters[status]" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                <option value="">Semua</option>
                @foreach($statuses as $val => $label)
                    <option value="{{ $val }}" {{ request('filters.status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="grid grid-cols-3 items-start gap-4 mt-4">
        <div class="col-span-1 pt-2"><x-input-label value="Tipe" /></div>
        <div class="col-span-2">
            <select name="filters[type]" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                <option value="">Semua</option>
                @foreach($types as $val => $label)
                    <option value="{{ $val }}" {{ request('filters.type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="grid grid-cols-3 items-start gap-4 mt-4">
        <div class="col-span-1 pt-2"><x-input-label value="Kategori" /></div>
        <div class="col-span-2">
            <select name="filters[category_id]" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                <option value="">Semua</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('filters.category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</x-modal-filter>
