@php
$action = empty($model->id) ? route('cms.tags.store') : route('cms.tags.update', $model->id);
@endphp

<form id="form-element" action="{{ $action }}" method="POST" class="modal-wrapper">
    @csrf
    @if(!empty($model->id)) @method('PUT') @endif

    <div class="modal-header">
        <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
            {{ empty($model->id) ? 'Tambah Tag' : 'Edit Tag' }}
        </h1>
    </div>

    <div class="modal-body space-y-4">
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label value="Nama *" /></div>
            <div class="col-span-2">
                <x-text-input id="tag_name" name="name" type="text" class="block w-full" autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label value="Slug" /></div>
            <div class="col-span-2">
                <x-text-input id="tag_slug" name="slug" type="text" class="block w-full" placeholder="otomatis dari nama" />
                <x-input-error :messages="$errors->get('slug')" class="mt-1" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label value="Deskripsi" /></div>
            <div class="col-span-2">
                <textarea name="description" rows="2"
                    class="block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-900 dark:text-neutral-200 text-sm focus:border-blue-500"></textarea>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button"
            class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 hover:bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-700"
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

    const nameEl = document.querySelector('#form-element #tag_name');
    const slugEl = document.querySelector('#form-element #tag_slug');
    let slugEdited = {{ !empty($model->id) ? 'true' : 'false' }};
    nameEl?.addEventListener('input', () => {
        if (slugEdited) return;
        slugEl.value = nameEl.value.toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-');
    });
    slugEl?.addEventListener('input', () => slugEdited = true);
</script>
