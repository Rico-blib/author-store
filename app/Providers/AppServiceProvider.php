<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Author;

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
        // Share author data (for footer) with all views
        View::composer('*', function ($view) {
            $author = Author::first(); // assuming 1 main author
            $view->with('footerAuthor', $author);
        });
    }
}
