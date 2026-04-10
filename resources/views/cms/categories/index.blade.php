@php
$indexHref  = route('cms.categories.index');
$createHref = route('cms.categories.create');
$updateHref = fn ($model) => route('cms.categories.edit', $model->id);
$deleteHref = fn ($model) => route('cms.categories.destroy', $model->id);

$page_title    = 'Manajemen Kategori';
$page_subtitle = 'Kelola kategori untuk mengorganisir konten.';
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

                    <div class="grid sm:flex items-center gap-2">
                        <div class="flex gap-2">
                            @can('create_category')
                            <a href="{{ $createHref }}" onclick="modalFormAjax(this,event)" class="btn-sm btn-ghost focus:outline-hidden">
                                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Kategori
                            </a>
                            @endcan
                        </div>
                        <div class="ms-auto flex gap-2">
                            <x-search-input :route="$indexHref" />
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg shadow-xs overflow-x-auto dark:border-neutral-700">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                            <thead class="bg-gray-50 dark:bg-neutral-700">
                                <tr>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400" width="20">#</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400" width="80">Aksi</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Nama</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Slug</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Induk</th>
                                    <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                                @forelse($models as $model)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-center text-gray-800 dark:text-neutral-200">{{ $models->firstItem() + $loop->index }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-neutral-200">
                                        <div class="flex gap-1 justify-center">
                                            @can('update_category')
                                            <a href="{{ $updateHref($model) }}" onclick="modalFormAjax(this,event)"
                                               class="p-2 inline-flex items-center dark:text-blue-500 dark:hover:text-blue-400">
                                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                            </a>
                                            @endcan
                                            @can('delete_category')
                                            <a href="{{ $deleteHref($model) }}"
                                               onclick="modalConfirm(this,event)"
                                               data-title="Hapus Kategori"
                                               data-content="Yakin ingin menghapus kategori ini?"
                                               data-method="DELETE"
                                               class="p-2 inline-flex items-center dark:text-red-500 dark:hover:text-red-400">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </a>
                                            @endcan
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200">{{ $model->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400">/category/{{ $model->slug }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-neutral-200">{{ $model->parent?->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500 dark:text-neutral-400 max-w-xs truncate">{{ $model->description ?? '-' }}</td>
                                @empty
                                    <tr>
                                        <td colspan="999" class="text-center text-sm py-6 text-gray-400">Belum ada kategori.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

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
