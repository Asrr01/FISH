<?php

namespace App\Providers\Filament;

use App\Http\Middleware\TrackLastSeen;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()

            // ---- Brand (Figma: "F.I.S.H. Fault and Inventory System Hub") -------------------
            ->brandName('F.I.S.H.')
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.75rem')
            ->favicon(asset('images/fish-logo.png'))

            // ---- Look & feel -----------------------------------------------------------------
            ->darkMode(false)                       // Figma is light-only
            ->font('Inter')                         // body text; Lexend is loaded below for headings
            ->colors([
                // Replace with the exact hex values from Figma Dev Mode if they differ.
                'primary' => [
                    50  => '#EEF6F9',
                    100 => '#D9EBF2',
                    200 => '#B5D6E4',
                    300 => '#86BAD0',
                    400 => '#5A9AB5',
                    500 => '#437F97',
                    600 => '#2E6A84',   // buttons, links, active states
                    700 => '#265670',
                    800 => '#1F455A',
                    900 => '#193746',
                    950 => '#0F222C',
],
                // Cool blue-grey neutrals so page background, borders and text match the design.
                'gray' => [
                    50  => '#EAF3F9',   // page background
                    100 => '#DCEAF3',
                    200 => '#C8DDEA',
                    300 => '#A9C6D8',
                    400 => '#7F9DB2',
                    500 => '#5C7689',
                    600 => '#465E70',
                    700 => '#33495A',
                    800 => '#1F3547',
                    900 => '#12283B',   // headings / ink
                    950 => '#0B1B2A',
                ],
                // danger / warning / success / info keep Filament's red / amber / green / blue
                // which is what the Urgent / High / Resolved / Normal chips use.
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->sidebarWidth('15rem')                 // Figma sidebar is 240px
            ->maxContentWidth(Width::Full)

            // Flat sidebar (no navigation groups) - order is set per resource with $navigationSort.

            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([])                           // Account / Filament info cards removed

            // ---- Render hooks ----------------------------------------------------------------
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => new HtmlString(
                    '<link rel="preconnect" href="https://fonts.bunny.net">'
                    . '<link rel="stylesheet" href="https://fonts.bunny.net/css?family=lexend:500,600,700&display=swap">'
                ),
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn () => view('filament.user-label'),   // "John Doe, Technician"
            )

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
                TrackLastSeen::class,               // feeds "Online technicians"
            ], isPersistent: true);
    }
}