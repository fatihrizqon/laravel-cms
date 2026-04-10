<?php

namespace App\Models;

use App\Traits\ModelTrait;
use App\Traits\ValidatableTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tag extends Model
{
    use HasFactory, ModelTrait, ValidatableTrait;

    protected $fillable = ['name', 'slug', 'description'];

    public function labels(): array
    {
        return [
            'name'        => 'Nama Tag',
            'slug'        => 'Slug',
            'description' => 'Deskripsi',
        ];
    }

    public function rules($scenario = null): array
    {
        $scenarios = [
            null => [
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', 'unique:tags,slug,' . ($this->id ?? 'NULL')],
                'description' => ['nullable', 'string'],
            ],
            'update' => [],
        ];

        return array_merge_recursive($scenarios[null], $scenarios[$scenario] ?? []);
    }

    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }

    public function seo()
    {
        return $this->morphOne(SeoSetting::class, 'seoable');
    }

    public function scopeFilter(Builder $query, ?array $filters): Builder
    {
        return $query;
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (empty($search)) return $query;

        return $query->where('name', 'like', "%{$search}%");
    }

    public function getUrlAttribute(): string
    {
        return route('public.tag.show', $this->slug);
    }

    public static function generateSlug(string $name): string
    {
        return Str::slug($name);
    }
}
