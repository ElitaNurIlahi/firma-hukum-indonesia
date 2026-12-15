<?php

namespace App\Providers\Filament;

use App\Http\Middleware\ApplySiteTexts;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Vite;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    /** Ink for actions, crimson for danger, brass for caution: the public site's colours. */
    private const PALETTE = [
        'primary' => [50 => '248, 247, 244', 100 => '239, 237, 232', 200 => '226, 224, 219', 300 => '203, 200, 192', 400 => '92, 89, 83', 500 => '45, 44, 46', 600 => '10, 10, 11', 700 => '10, 10, 11', 800 => '10, 10, 11', 900 => '10, 10, 11', 950 => '10, 10, 11'],
        'gray' => [50 => '248, 247, 244', 100 => '239, 237, 232', 200 => '226, 224, 219', 300 => '203, 200, 192', 400 => '138, 134, 124', 500 => '92, 89, 83', 600 => '76, 73, 68', 700 => '59, 57, 53', 800 => '38, 37, 35', 900 => '20, 20, 22', 950 => '10, 10, 11'],
        'danger' => [50 => '251, 243, 244', 100 => '246, 226, 229', 200 => '236, 198, 204', 300 => '220, 154, 165', 400 => '196, 92, 110', 500 => '176, 45, 69', 600 => '158, 27, 50', 700 => '125, 21, 39', 800 => '104, 20, 35', 900 => '85, 19, 31', 950 => '48, 8, 15'],
        'warning' => [50 => '251, 247, 238', 100 => '245, 236, 215', 200 => '234, 214, 173', 300 => '217, 191, 140', 400 => '197, 160, 89', 500 => '176, 125, 43', 600 => '138, 95, 28', 700 => '112, 76, 24', 800 => '91, 62, 23', 900 => '74, 51, 21', 950 => '42, 28, 10'],
        'success' => [50 => '244, 246, 243', 100 => '230, 235, 228', 200 => '207, 216, 204', 300 => '174, 187, 170', 400 => '131, 147, 127', 500 => '93, 107, 90', 600 => '72, 88, 69', 700 => '59, 72, 57', 800 => '48, 58, 46', 900 => '39, 47, 38', 950 => '20, 25, 19'],
    ];

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->font('Plus Jakarta Sans')
            ->brandName(fn (): string => __('portal.meta.brand'))
            ->brandLogo(fn (): View => view('filament.partials.brand'))
            ->brandLogoHeight('2.25rem')
            ->darkMode(false)
            ->sidebarWidth('16.5rem')
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn (): Htmlable => app(Vite::class)('resources/css/admin.css'))
            ->renderHook(PanelsRenderHook::SIMPLE_PAGE_START, fn (): View => view('filament.partials.login-aside'))
            ->renderHook(PanelsRenderHook::USER_MENU_BEFORE, fn (): string => '<a class="adm-site-link" href="'.e(url('/')).'" target="_blank" rel="noopener">Lihat situs</a>')
            ->navigationGroups(array_map(
                fn (string $group): NavigationGroup => NavigationGroup::make(fn (): string => __('cms.groups.'.$group)),
                ['Website content', 'Legal portal', 'Client operations', 'Careers', 'Site configuration', 'System'],
            ))
            ->colors([
                ...self::PALETTE,
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                ApplySiteTexts::class,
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
