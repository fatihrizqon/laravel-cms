<?php

namespace App\Models;

use App\Traits\ModelTrait;
use App\Traits\ValidatableTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, ModelTrait, ValidatableTrait;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'featured_image',
        'sort_order',
    ];

    public function labels(): array
    {
        return [
            'name'        => 'Nama Kategori',
            'slug'        => 'Slug',
            'description' => 'Deskripsi',
            'parent_id'   => 'Kategori Induk',
        ];
    }

    public function rules($scenario = null): array
    {
        $scenarios = [
            null => [
                'name'        => ['required', 'string', 'max:255'],
                'slug'        => ['required', 'string', 'max:255', 'unique:categories,slug,' . ($this->id ?? 'NULL')],
                'description' => ['nullable', 'string'],
                'parent_id'   => ['nullable', 'integer', 'exists:categories,id'],
            ],
            'update' => [],
        ];

        return array_merge_recursive($scenarios[null], $scenarios[$scenario] ?? []);
    }

    // Relationships

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }

    public function seo()
    {
        return $this->morphOne(SeoSetting::class, 'seoable');
    }

    // Scopes

    public function scopeFilter(Builder $query, ?array $filters): Builder
    {
        if (empty($filters)) return $query;

        if (isset($filters['parent_id'])) {
            $query->where('parent_id', $filters['parent_id'] ?: null);
        }

        return $query;
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (empty($search)) return $query;

        return $query->where('name', 'like', "%{$search}%");
    }

    // Helpers

    public function getUrlAttribute(): string
    {
        return route('public.category.show', $this->slug);
    }

    public static function generateSlug(string $name): string
    {
        return Str::slug($name);
    }
}
