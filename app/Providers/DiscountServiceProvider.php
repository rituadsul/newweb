<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\DiscountService;


class DiscountServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(DiscountService::class,function($app){
            return new DiscountService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
