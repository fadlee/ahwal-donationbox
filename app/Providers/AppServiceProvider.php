<?php

namespace App\Providers;

use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\URL;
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
        if($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        FilamentAsset::register([
            Js::make('qrcode-scanner', resource_path('js/qrcode-scanner.js'))
                ->loadedOnRequest(),
        ]);

        FilamentView::registerRenderHook(
            PanelsRenderHook::PAGE_END,
            fn () => view('forms.components.qr-code-input-modal')
        );
    }
}
