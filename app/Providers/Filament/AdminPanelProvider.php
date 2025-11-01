<?php

namespace App\Providers\Filament;

use App\Filament\Auth\CustomLogin;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Navigation\NavigationGroup;
use Filament\Http\Middleware\Authenticate;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Http\Middleware\EnsureUserIsSuperAdmin;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Filament\Http\Middleware\AuthenticateSession;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(CustomLogin::class)
            ->colors([
                'primary' => [
                    50 => '#F0F5FF',
                    100 => '#E5EDFF',
                    200 => '#CDDBFE',
                    300 => '#B4C6FC',
                    400 => '#8DA9F8',
                    500 => '#6387F2',
                    600 => '#4B6FE8',
                    700 => '#3B56D9',
                    800 => '#2D42AE',
                    900 => '#233583',
                    950 => '#172153',
                ],
                'danger' => Color::Rose,
                'gray' => Color::Slate,
                'info' => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Orange,
            ])
            ->brandName('Reservasi System')
            ->brandLogo(asset('images/logo.png'))
            ->favicon(asset('images/favicon.ico'))
            ->brandLogoHeight('100px')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('300px')
            ->maxContentWidth('full')
            /* ->topNavigation() */
            ->darkMode(true)
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Management')
                    ->icon('heroicon-o-user-group')
                    ->collapsible(),
                NavigationGroup::make()
                    ->label('Settings')
                    ->icon('heroicon-o-cog')
                    ->collapsible(),
                NavigationGroup::make()
                    ->label('Reports')
                    ->icon('heroicon-o-document-chart-bar')
                    ->collapsible(),
            ])

            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\\Filament\\Resources'
            )
            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\\Filament\\Pages'
            )
            ->pages([
                Pages\Dashboard::class,
            ])
            /* ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\\Filament\\Widgets'
            ) */
            ->widgets([
                /* WelcomeWidget::class, */
                StatsOverviewWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsureUserIsSuperAdmin::class, // Tambahkan middleware super admin
            ])
            ->plugins([
                FilamentShieldPlugin::make()
                    ->gridColumns([
                        'default' => 1,
                        'sm' => 2,
                        'lg' => 3
                    ])
                    ->sectionColumnSpan(1)
                    ->checkboxListColumns([
                        'default' => 1,
                        'sm' => 2,
                        'lg' => 4,
                    ])
                    ->resourceCheckboxListColumns([
                        'default' => 1,
                        'sm' => 2,
                    ]),
            ]);
    }
}
