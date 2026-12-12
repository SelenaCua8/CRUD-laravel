<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // la paginacion de Laravel viene con Tailwind, la paso a Bootstrap
        Paginator::useBootstrapFive();

        // Las categorias del navbar publico se cargan aca una sola vez,
        // asi no las tengo que mandar desde cada controlador
        View::composer('layouts.public', function ($view) {
            $view->with('categoriasMenu', Category::orderBy('nombre')->get());
        });
    }
}
