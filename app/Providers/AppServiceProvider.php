<?php

namespace App\Providers;

use App\Models\Car;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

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
        View::composer('layouts.rentacar', function (BladeView $view): void {
            if (Route::currentRouteName() === 'cars.highlight') {
                return;
            }

            $view->with('highlightCar', Car::inRandomOrder()->first());
        });
    }
}
