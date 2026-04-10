<?php

namespace App\Services;

use App\Models\SeoSetting;
use Illuminate\Database\Eloquent\Model;

class SeoService
{
    /**
     * Save or update SEO settings for any Eloquent model.
     */
    public function save(Model $model, array $data): SeoSetting
    {
        return $model->seo()->updateOrCreate(
            [
                'seoable_type' => get_class($model),
                'seoable_id'   => $model->getKey(),
            ],
            array_filter($data, fn ($v) => ! is_null($v))
        );
    }

    /**
     * Build resolved SEO meta for a given model, falling back to site defaults.
     */
    public function resolve(Model $model, array $defaults = []): array
    {
        $seo = $model->seo;

        return [
            'meta_title'       => $seo?->meta_title       ?? $defaults['meta_title']       ?? null,
            'meta_description' => $seo?->meta_description ?? $defaults['meta_description'] ?? null,
            'meta_keywords'    => $seo?->meta_keywords     ?? $defaults['meta_keywords']    ?? null,
            'og_title'         => $seo?->og_title          ?? $defaults['og_title']          ?? null,
            'og_description'   => $seo?->og_description    ?? $defaults['og_description']   ?? null,
            'og_image'         => $seo?->og_image          ?? $defaults['og_image']          ?? null,
            'canonical_url'    => $seo?->canonical_url     ?? $defaults['canonical_url']     ?? null,
            'robots'           => $seo?->robots            ?? 'index,follow',
            'schema_markup'    => $seo?->schema_markup     ?? null,
        ];
    }

    /**
     * Generate Article JSON-LD schema for a Post.
     */
    public function articleSchema(\App\Models\Post $post): array
    {
        return [
            '@context'         => 'https://schema.org',
            '@type'            => 'Article',
            'headline'         => $post->title,
            'description'      => $post->excerpt,
            'datePublished'    => $post->published_at?->toIso8601String(),
            'dateModified'     => $post->updated_at->toIso8601String(),
            'author'           => [
                '@type' => 'Person',
                'name'  => $post->author->name,
            ],
            'image'            => $post->featured_image ? asset('storage/' . $post->featured_image) : null,
        ];
    }

    /**
     * Generate BreadcrumbList JSON-LD schema.
     */
    public function breadcrumbSchema(array $crumbs): array
    {
        $items = [];
        foreach ($crumbs as $position => $crumb) {
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $position + 1,
                'name'     => $crumb['name'],
                'item'     => $crumb['url'],
            ];
        }

        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }
}
