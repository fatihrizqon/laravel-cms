<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Media;
use App\Models\Post;
use App\Models\Tag;
use App\Policies\CategoryPolicy;
use App\Policies\MediaPolicy;
use App\Policies\PostPolicy;
use App\Policies\TagPolicy;
use App\Services\SiteSettingService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind SiteSettingService as a singleton so settings are cached per-request
        $this->app->singleton(SiteSettingService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Use Preline (Tailwind) pagination by default
        Paginator::defaultView('vendor.pagination.preline');
        Paginator::defaultSimpleView('vendor.pagination.simple-tailwind');

        // ── CMS Policies ──────────────────────────────────────
        Gate::policy(Post::class,     PostPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Tag::class,      TagPolicy::class);
        Gate::policy(Media::class,    MediaPolicy::class);

        // ── Blade Directives ──────────────────────────────────
        // @date($carbon) — format tanggal standar
        Blade::directive('date', function (string $expression) {
            return "<?php echo ($expression)?->translatedFormat('d M Y H:i') ?? '-'; ?>";
        });
    }
}
