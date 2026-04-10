<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // General
            ['key' => 'site_name',        'value' => config('app.name', 'My Website'),  'group' => 'general'],
            ['key' => 'site_description', 'value' => 'Powered by Laravel CMS',          'group' => 'general'],
            ['key' => 'site_logo',        'value' => null,                               'group' => 'general'],
            ['key' => 'posts_per_page',   'value' => '10',                               'group' => 'general'],
            ['key' => 'footer_text',      'value' => '© ' . date('Y') . ' My Website.', 'group' => 'general'],

            // SEO
            ['key' => 'default_meta_title',       'value' => config('app.name', 'My Website'), 'group' => 'seo'],
            ['key' => 'default_meta_description', 'value' => 'Powered by Laravel CMS',         'group' => 'seo'],
            ['key' => 'google_analytics_id',      'value' => null,                              'group' => 'seo'],
            ['key' => 'google_search_console',    'value' => null,                              'group' => 'seo'],
            ['key' => 'robots_disallow_all',      'value' => '0',                               'group' => 'seo'],
            ['key' => 'robots_custom_rules',      'value' => null,                              'group' => 'seo'],

            // Appearance
            ['key' => 'primary_color', 'value' => '#2563eb', 'group' => 'appearance'],
        ];

        foreach ($defaults as $setting) {
            SiteSetting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
