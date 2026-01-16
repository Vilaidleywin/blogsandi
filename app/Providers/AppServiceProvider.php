<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // penting buat kasus https via ngrok / reverse proxy
        if (app()->environment('local')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.blog', function ($view) {
            $view->with('navCategories', Category::orderBy('name')->get());
        });
    }
}
