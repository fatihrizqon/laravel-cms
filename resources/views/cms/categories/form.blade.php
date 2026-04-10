@php
$action = empty($model->id) ? route('cms.categories.store') : route('cms.categories.update', $model->id);
@endphp

<form id="form-element" action="{{ $action }}" method="POST" enctype="multipart/form-data" class="modal-wrapper">
    @csrf
    @if(!empty($model->id)) @method('PUT') @endif

    <div class="modal-header">
        <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
            {{ empty($model->id) ? 'Tambah Kategori' : 'Edit Kategori' }}
        </h1>
    </div>

    <div class="modal-body space-y-4">
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label value="Nama *" /></div>
            <div class="col-span-2">
                <x-text-input id="name" name="name" type="text" class="block w-full" autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label value="Slug" /></div>
            <div class="col-span-2">
                <x-text-input id="slug" name="slug" type="text" class="block w-full" placeholder="otomatis dari nama" />
                <x-input-error :messages="$errors->get('slug')" class="mt-1" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label value="Kategori Induk" /></div>
            <div class="col-span-2">
                <select name="parent_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400">
                    <option value="">— Tidak ada (root) —</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label value="Deskripsi" /></div>
            <div class="col-span-2">
                <textarea id="description" name="description" rows="3"
                    class="block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-900 dark:text-neutral-200 text-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button"
            class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700"
            onclick="window.HSOverlay.close(document.getElementById('modal-form-ajax'))">
            Batal
        </button>
        <button type="submit"
            class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700">
            Simpan
        </button>
    </div>
</form>

<script>
    jsonScriptToFormFields('#form-element', @json($model));
    $('#form-element').formAjaxSubmit();

    // Auto slug from name
    const nameInput = document.querySelector('#form-element #name');
    const slugInput = document.querySelector('#form-element #slug');
    let slugEdited = {{ !empty($model->id) ? 'true' : 'false' }};

    nameInput?.addEventListener('input', function () {
        if (slugEdited) return;
        slugInput.value = this.value.toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-');
    });
    slugInput?.addEventListener('input', () => slugEdited = true);
</script>
