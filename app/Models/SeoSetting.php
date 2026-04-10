<?php

namespace App\Models;

use App\Traits\ModelTrait;
use App\Traits\ValidatableTrait;
use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    use ModelTrait, ValidatableTrait;

    protected $fillable = [
        'seoable_type',
        'seoable_id',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'canonical_url',
        'robots',
        'schema_markup',
    ];

    protected function casts(): array
    {
        return [
            'schema_markup' => 'array',
        ];
    }

    public function labels(): array
    {
        return [
            'meta_title'       => 'Meta Title',
            'meta_description' => 'Meta Description',
            'meta_keywords'    => 'Meta Keywords',
            'og_title'         => 'OG Title',
            'og_description'   => 'OG Description',
            'og_image'         => 'OG Image',
            'canonical_url'    => 'Canonical URL',
            'robots'           => 'Robots',
        ];
    }

    public function rules($scenario = null): array
    {
        return [
            'meta_title'       => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'meta_keywords'    => ['nullable', 'string', 'max:255'],
            'og_title'         => ['nullable', 'string', 'max:95'],
            'og_description'   => ['nullable', 'string', 'max:300'],
            'og_image'         => ['nullable', 'string'],
            'canonical_url'    => ['nullable', 'url'],
            'robots'           => ['nullable', 'string'],
        ];
    }

    public function seoable()
    {
        return $this->morphTo();
    }
}
