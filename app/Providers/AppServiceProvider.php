<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Notification;
use App\Services\CustomEmailService;
use App\Models\Answer;
use App\Observers\AnswerObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register Answer observer to update question status
        Answer::observe(AnswerObserver::class);

        // Add a custom Blade directive for safe output
        Blade::directive('sanitize', function ($expression) {
            return "<?php echo htmlspecialchars(strip_tags($expression), ENT_QUOTES, 'UTF-8'); ?>";
        });

        Notification::extend('custom', function ($app) {
            return new class {
                public function send($notifiable, $notification)
                {
                    return $notification->toCustom($notifiable);
                }
            };
        });

        // View composer to supply wishlistCount and headerCategories to header on all pages
        view()->composer(['newgeneration.partials.header', 'newgeneration.home', 'newgeneration.shop'], function ($view) {
            $view->with('wishlistCount', \App\Services\WishlistService::getWishlistCount());
            $view->with('headerCategories', \App\Models\Category::orderBy('name', 'asc')->get());
        });
    }
}
