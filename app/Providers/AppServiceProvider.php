<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\BonPipa;
use App\Observers\BonPipaObserver;
use App\Http\Responses\LoginResponse;
use Filament\Facades\Filament;
use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Auto-register semua *PanelProvider
        $this->registerPanelProviders();

        // Daftarkan custom LoginResponse untuk validasi role setelah login
        $this->app->bind(LoginResponseContract::class, LoginResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Daftarkan observer
        BonPipa::observe(BonPipaObserver::class);

        // Tambahkan custom style hanya untuk panel 'user'
        Filament::registerRenderHook(
            'head.end',
            function (): string {
                if (Filament::getCurrentPanel()?->getId() === 'user') {
                    return '<link rel="stylesheet" href="' . asset('css/filament-user.css') . '">';
                }

                return '';
            }
        );
    }

    /**
     * Mendaftarkan semua PanelProvider dari folder Providers.
     */
    protected function registerPanelProviders(): void
    {
        foreach (glob(app_path('Providers/*PanelProvider.php')) as $file) {
            $class = 'App\\Providers\\' . basename($file, '.php');
            if (class_exists($class)) {
                $this->app->register($class);
            }
        }
    }
}
