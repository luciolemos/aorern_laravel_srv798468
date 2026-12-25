<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Support\InitialsAvatarProvider;
use App\Filament\Widgets\BirthdaysWidget;
use App\Filament\Widgets\OverviewStats;
use Filament\Actions\Action;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * Painel administrativo em /painel (Filament).
 *
 * - Entram admin, gerente e operador (User::canAccessPanel). Associados usam a área do site.
 * - Verificação em duas etapas obrigatória: no primeiro login o painel pede o app autenticador.
 */
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('painel')
            ->brandName('AORE/RN')
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.75rem')
            // Fontes servidas pelo próprio tema (resources/css/filament/admin/theme.css), sem CDN.
            ->font('Saira Variable', provider: LocalFontProvider::class)
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->favicon(asset('favicon.svg').'?v=2')
            ->sidebarCollapsibleOnDesktop()
            // Sininho na barra superior (avisos em App\Support\PanelNotifier), atualizado a cada 30 s.
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->defaultAvatarProvider(InitialsAvatarProvider::class)
            ->login()
            ->passwordReset()
            ->profile(EditProfile::class, isSimple: false)
            ->multiFactorAuthentication(
                AppAuthentication::make()->recoverable(),
                isRequired: true,
            )
            ->colors([
                // Mesma escala verde-oliva do site (resources/css/app.css); o gerador do Filament saía verde-limão.
                'primary' => [
                    50 => '#f3f4ec', 100 => '#e3e7d2', 200 => '#c8d0aa', 300 => '#a6b27a', 400 => '#85934f',
                    500 => '#6a7a3b', 600 => '#556b2f', 700 => '#435325', 800 => '#343f1e', 900 => '#262e17', 950 => '#14180c',
                ],
                'gray' => Color::Stone,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->widgets([
                OverviewStats::class,
                BirthdaysWidget::class,
            ])
            ->pages([
                Dashboard::class,
            ])
            ->navigationGroups([
                NavigationGroup::make('Associados'),
                NavigationGroup::make('Relatórios'),
                NavigationGroup::make('Diretoria'),
                NavigationGroup::make('Notícias'),
                NavigationGroup::make('Memória'),
                NavigationGroup::make('Site e contato'),
                NavigationGroup::make('Administração')->collapsed(),
            ])
            ->navigationItems([
                NavigationItem::make('Ver o site')
                    ->url(fn (): string => url('/'), shouldOpenInNewTab: true)
                    ->icon(Heroicon::OutlinedGlobeAlt)
                    ->group('Administração')
                    ->sort(99),
            ])
            ->renderHook(PanelsRenderHook::USER_MENU_PROFILE_BEFORE, fn (): string => view('filament.partials.user-menu-header')->render())
            ->userMenuItems([
                'profile' => fn (Action $action) => $action
                    ->label('Meu perfil e segurança')
                    ->icon(Heroicon::OutlinedUserCircle),
                Action::make('site')
                    ->label('Ver o site')
                    ->icon(Heroicon::OutlinedGlobeAlt)
                    ->url(fn (): string => url('/'), shouldOpenInNewTab: true)
                    ->sort(-1),
                'logout' => fn (Action $action) => $action
                    ->label('Sair')
                    ->color('danger'),
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
