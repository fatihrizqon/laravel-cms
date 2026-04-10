<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    private string $disk = 'public';

    /**
     * Upload a file and create a Media record.
     */
    public function upload(UploadedFile $file, array $extra = []): Media
    {
        $originalName = $file->getClientOriginalName();
        $fileName     = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $folder       = 'uploads/' . now()->format('Y/m');
        $path         = $file->storeAs($folder, $fileName, $this->disk);

        $meta = [];
        if (str_starts_with($file->getMimeType(), 'image/')) {
            [$width, $height] = getimagesize($file->getRealPath()) ?: [null, null];
            $meta = ['width' => $width, 'height' => $height];
        }

        return Media::create([
            'uploaded_by' => auth()->id(),
            'name'        => pathinfo($originalName, PATHINFO_FILENAME),
            'file_name'   => $originalName,
            'mime_type'   => $file->getMimeType(),
            'path'        => $path,
            'disk'        => $this->disk,
            'size'        => $file->getSize(),
            'alt_text'    => $extra['alt_text'] ?? null,
            'caption'     => $extra['caption']  ?? null,
            'meta'        => $meta,
        ]);
    }

    /**
     * Delete a Media record and its file from storage.
     */
    public function delete(Media $media): bool
    {
        Storage::disk($media->disk)->delete($media->path);
        return $media->delete();
    }
}
