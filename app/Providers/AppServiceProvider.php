<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        app()->bind(\App\Services\Payments\PaymentInterface::class, \App\Services\Payments\PayHappyService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::directive('cartcount', function(string $expression) {
            return "<?php if(count($expression)): ?>";
        });


        Blade::directive('endcartcount', function(string $expression) {
            return '<?php endif; ?>';
        });

    }
}
