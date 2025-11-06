<?php

namespace App\Providers\Filament;

use DutchCodingCompany\FilamentSocialite\FilamentSocialitePlugin;
use DutchCodingCompany\FilamentSocialite\Provider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class LobbyPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('lobby')
            ->path('lobby')
            ->registration()
            ->login()
            ->homeUrl('/')
            ->brandName('ATM Lobby')
            ->colors([
                'primary' =>'#7F174B',
            ])
            ->plugin(
                FilamentSocialitePlugin::make()
                    // (required) Add providers corresponding with providers in `config/services.php`.
                    ->providers([
                        // Create a provider 'gitlab' corresponding to the Socialite driver with the same name.
                        Provider::make('keycloak')
                            ->label('Keycloak')
                            ->icon('myicon-l-keycloak')
                            ->color(Color::Gray)
                            ->outlined(false)
                            ->stateless(true),
                        Provider::make('workos')
                            ->label('WorkOS')
                            ->icon('myicon-l-workos')
                            ->color(Color::Gray)
                            ->outlined(false)
                            ->stateless(false)
                            ->scopes(['...'])
                            ->with(['...']),
                        Provider::make('microsoft')
                            ->label('Microsoft AD')
                            ->icon('myicon-l-microsoft')
                            ->color(Color::Gray)
                            ->outlined(false)
                            ->stateless(false)
                            ->scopes(['...'])
                            ->with(['...']),
                        Provider::make('azure')
                            ->label('Azure AD')
                            ->icon('myicon-l-azure')
                            ->color(Color::Gray)
                            ->outlined(false)
                            ->stateless(false)
                            ->scopes(['...'])
                            ->with(['...']),
                    ])->registration(true)
            )
            ->discoverResources(in: app_path('Filament/Lobby/Resources'), for: 'App\Filament\Lobby\Resources')
            ->discoverPages(in: app_path('Filament/Lobby/Pages'), for: 'App\Filament\Lobby\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Lobby/Widgets'), for: 'App\Filament\Lobby\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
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
            ]);
    }
}
