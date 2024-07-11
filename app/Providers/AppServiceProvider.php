<?php

namespace App\Providers;

use App\Models\MainCategory;
use App\Observers\MainCategoryObserver;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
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
        FilamentAsset::register([
            Css::make('my_custom_style', __DIR__.'/../../resources/css/tiptap/extension.css'),
        ]);

        MainCategory::observe(MainCategoryObserver::class);
    }
}
