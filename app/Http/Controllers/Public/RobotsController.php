<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\SiteSettingService;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __construct(private SiteSettingService $settings) {}

    /**
     * GET /robots.txt
     */
    public function index(): Response
    {
        $content = view('public.robots', [
            'sitemapUrl'  => url('/sitemap.xml'),
            'disallowAll' => $this->settings->get('robots_disallow_all', false),
            'customRules' => $this->settings->get('robots_custom_rules', ''),
        ])->render();

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
