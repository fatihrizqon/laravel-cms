<?php

namespace App\Models;

use App\Enum\PostStatusEnum;
use App\Traits\ModelTrait;
use App\Traits\ValidatableTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;

class Post extends Model
{
    use HasFactory, SoftDeletes, Searchable, ModelTrait, ValidatableTrait;

    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'status',
        'type',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    // -------------------------------------------------------
    // ValidatableTrait implementation
    // -------------------------------------------------------

    public function labels(): array
    {
        return [
            'title'          => 'Judul',
            'slug'           => 'Slug',
            'content'        => 'Konten',
            'status'         => 'Status',
            'type'           => 'Tipe',
            'published_at'   => 'Tanggal Publikasi',
            'featured_image' => 'Gambar Utama',
        ];
    }

    public function rules($scenario = null): array
    {
        $scenarios = [
            null => [
                'title'          => ['required', 'string', 'max:255'],
                'slug'           => ['required', 'string', 'max:255', 'unique:posts,slug,' . ($this->id ?? 'NULL')],
                'content'        => ['required', 'string'],
                'status'         => ['required', 'string', 'in:draft,published,scheduled,archived'],
                'type'           => ['required', 'string', 'in:post,page'],
                'excerpt'        => ['nullable', 'string', 'max:500'],
                'featured_image' => ['nullable', 'string'],
                'published_at'   => ['nullable', 'date'],
            ],
            'update' => [],
        ];

        return array_merge_recursive($scenarios[null], $scenarios[$scenario] ?? []);
    }

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function seo()
    {
        return $this->morphOne(SeoSetting::class, 'seoable');
    }

    // -------------------------------------------------------
    // Scopes (used via filter() from ModelTrait)
    // -------------------------------------------------------

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
                     ->where('published_at', '<=', now());
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeFilter(Builder $query, ?array $filters): Builder
    {
        if (empty($filters)) return $query;

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['category_id'])) {
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $filters['category_id']));
        }

        if (! empty($filters['author_id'])) {
            $query->where('author_id', $filters['author_id']);
        }

        return $query;
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (empty($search)) return $query;

        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('excerpt', 'like', "%{$search}%");
        });
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    public function getUrlAttribute(): string
    {
        return $this->type === 'page'
            ? route('public.pages.show', $this->slug)
            : route('public.blog.show', $this->slug);
    }

    public static function generateSlug(string $title): string
    {
        return Str::slug($title);
    }

    // -------------------------------------------------------
    // Scout searchable
    // -------------------------------------------------------

    public function toSearchableArray(): array
    {
        return [
            'id'      => $this->id,
            'title'   => $this->title,
            'excerpt' => $this->excerpt,
            'content' => strip_tags($this->content),
        ];
    }
}
