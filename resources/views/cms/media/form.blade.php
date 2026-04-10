@php
$isEdit = !empty($model->id);
$action = $isEdit ? route('cms.media.update', $model->id) : route('cms.media.store');
@endphp

<form id="form-element" action="{{ $action }}" method="POST" enctype="multipart/form-data" class="modal-wrapper">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="modal-header">
        <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
            {{ $isEdit ? 'Edit Media' : 'Upload File' }}
        </h1>
    </div>

    <div class="modal-body space-y-4">
        @if(!$isEdit)
        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label value="File *" /></div>
            <div class="col-span-2">
                <input type="file" name="file" id="media_file" accept="image/*,video/*,audio/*,.pdf,.zip,.doc,.docx"
                    class="block w-full text-sm border border-gray-300 rounded-lg bg-gray-50 dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-300 p-2"
                    required>
                <p class="text-xs text-gray-400 mt-1">Maks 10MB. Format: gambar, video, audio, PDF, ZIP, DOC.</p>
                <!-- Preview -->
                <div id="media-upload-preview" class="hidden mt-2">
                    <img id="media-preview-img" src="" alt="Preview" class="w-full max-h-40 object-contain rounded border border-gray-200 dark:border-neutral-700">
                </div>
            </div>
        </div>
        @else
        <!-- Show current file info -->
        <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-neutral-700 rounded-lg">
            @if($model->isImage())
            <img src="{{ $model->url }}" alt="{{ $model->alt_text }}" class="w-16 h-16 object-cover rounded">
            @else
            <i data-lucide="file" class="w-8 h-8 text-gray-400"></i>
            @endif
            <div>
                <p class="text-sm font-medium text-gray-800 dark:text-neutral-200">{{ $model->file_name }}</p>
                <p class="text-xs text-gray-400">{{ $model->human_size }} · {{ $model->mime_type }}</p>
                <a href="{{ $model->url }}" target="_blank" class="text-xs text-blue-500 hover:underline">Lihat file</a>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label value="Nama" /></div>
            <div class="col-span-2">
                <x-text-input id="media_name" name="name" type="text" class="block w-full" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label value="Alt Text" /></div>
            <div class="col-span-2">
                <x-text-input id="alt_text" name="alt_text" type="text" class="block w-full"
                    placeholder="Deskripsi gambar untuk aksesibilitas & SEO" />
            </div>
        </div>

        <div class="grid grid-cols-3 items-start gap-4">
            <div class="col-span-1 pt-2"><x-input-label value="Keterangan" /></div>
            <div class="col-span-2">
                <textarea name="caption" rows="2"
                    class="block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-900 dark:text-neutral-200 text-sm focus:border-blue-500"
                    placeholder="Caption opsional..."></textarea>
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
            {{ $isEdit ? 'Simpan' : 'Upload' }}
        </button>
    </div>
</form>

<script>
    @if($isEdit)
    jsonScriptToFormFields('#form-element', @json(['name' => $model->name, 'alt_text' => $model->alt_text, 'caption' => $model->caption]));
    @endif

    $('#form-element').formAjaxSubmit();

    // Image preview on file select
    document.getElementById('media_file')?.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('media-preview-img').src = e.target.result;
                document.getElementById('media-upload-preview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            document.getElementById('media-upload-preview').classList.add('hidden');
        }
    });
</script>
