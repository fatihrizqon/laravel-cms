<?php

namespace App\Models;

use App\Traits\ModelTrait;
use App\Traits\ValidatableTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory, ModelTrait, ValidatableTrait;

    protected $fillable = [
        'uploaded_by',
        'name',
        'file_name',
        'mime_type',
        'path',
        'disk',
        'size',
        'alt_text',
        'caption',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'size' => 'integer',
        ];
    }

    public function labels(): array
    {
        return [
            'name'     => 'Nama',
            'alt_text' => 'Alt Text',
            'caption'  => 'Keterangan',
        ];
    }

    public function rules($scenario = null): array
    {
        $scenarios = [
            null => [
                'file'     => ['required', 'file', 'max:10240', 'mimes:jpeg,png,gif,webp,svg,pdf,mp4,mp3,zip'],
                'alt_text' => ['nullable', 'string', 'max:255'],
                'caption'  => ['nullable', 'string', 'max:500'],
            ],
            'update' => [
                'file'     => ['sometimes'],
                'alt_text' => ['nullable', 'string', 'max:255'],
                'caption'  => ['nullable', 'string', 'max:500'],
            ],
        ];

        return array_merge_recursive($scenarios[null], $scenarios[$scenario] ?? []);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopeFilter(Builder $query, ?array $filters): Builder
    {
        if (empty($filters)) return $query;

        if (! empty($filters['mime_type'])) {
            $query->where('mime_type', 'like', $filters['mime_type'] . '%');
        }

        return $query;
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (empty($search)) return $query;

        return $query->where('name', 'like', "%{$search}%")
                     ->orWhere('file_name', 'like', "%{$search}%");
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    public function getHumanSizeAttribute(): string
    {
        $bytes = $this->size;
        if ($bytes < 1024) return "{$bytes} B";
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 1) . ' MB';
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }
}
