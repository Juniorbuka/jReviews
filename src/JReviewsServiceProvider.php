<?php

namespace Jevo\JReviews;

use EvolutionCMS\ServiceProvider;
use Illuminate\Support\Facades\Event;

class JReviewsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $base = dirname(__DIR__);

        $this->mergeConfigFrom($base . '/config/jreviews.php', 'jevo.jreviews');
        $this->app->singleton(JReviewsService::class);

        $this->app->registerRoutingModule(
            $this->app->getLocale() === 'en' ? 'Reviews' : 'Відгуки',
            $base . '/routes/manager.php',
            'tabler-star'
        );
    }

    public function boot(): void
    {
        $base = dirname(__DIR__);

        $this->loadViewsFrom($base . '/resources/views', 'jReviews');
        $this->loadTranslationsFrom($base . '/lang', 'jReviews');
        $this->loadMigrationsFrom($base . '/migrations');

        $this->publishes([
            $base . '/config/jreviews.php' => EVO_CORE_PATH . 'custom/config/jevo/jreviews.php',
        ], 'jreviews-config');

        $this->publishes([
            $base . '/resources/js/jreviews.js' => public_path('assets/modules/jreviews/jreviews.js'),
            $base . '/resources/css/jreviews.css' => public_path('assets/modules/jreviews/jreviews.css'),
        ], 'jreviews-assets');

        // Clean up reviews and rating summaries when SiteContent resources are emptied from trash.
        Event::listen('evolution.OnEmptyTrash', function (array $params = []): void {
            $ids = $params['ids'] ?? [];
            if (is_array($ids) && $ids !== []) {
                $this->app->make(JReviewsService::class)->deleteByResourceIds($ids);
            }
        });

        require $base . '/routes/frontend.php';
    }
}
