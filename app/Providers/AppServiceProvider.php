<?php

namespace App\Providers;

use App\Models\Body;
use App\Models\Chapter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::share('countBody',Body::count());
        View::share('bodies',Body::select('octophin_body','body_slug')->get());
        View::share('chapterCount',Chapter::count());
        View::share('chapters',Chapter::select('chapter_name','chapter_slug')->get());

        Schema::defaultStringLength(191);
    }
}
