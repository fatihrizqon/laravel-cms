<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\SiteSettingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function __construct(private SiteSettingService $settings) {}

    public function index(): View
    {
        $general    = $this->settings->group('general');
        $seo        = $this->settings->group('seo');
        $appearance = $this->settings->group('appearance');

        return view('cms.settings.index', compact('general', 'seo', 'appearance'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'general.site_name'        => ['required', 'string', 'max:255'],
            'general.site_description' => ['nullable', 'string', 'max:500'],
            'general.site_logo'        => ['nullable', 'string'],
            'general.posts_per_page'   => ['nullable', 'integer', 'min:1', 'max:100'],
            'seo.default_meta_title'       => ['nullable', 'string', 'max:70'],
            'seo.default_meta_description' => ['nullable', 'string', 'max:300'],
            'seo.google_analytics_id'      => ['nullable', 'string'],
            'seo.google_search_console'    => ['nullable', 'string'],
            'appearance.primary_color' => ['nullable', 'string'],
        ]);

        foreach (['general', 'seo', 'appearance'] as $group) {
            if ($request->has($group)) {
                $this->settings->setMany($request->input($group), $group);
            }
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
