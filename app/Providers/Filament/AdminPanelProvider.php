<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Dashboard;
use App\Http\Middleware\TrackLastSeen;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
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
            ->login(Login::class)

            // ---- Brand (Figma: "F.I.S.H. Fault and Inventory System Hub") -------------------
            ->brandName('F.I.S.H.')
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.75rem')
            ->favicon(asset('fish-logo.png'))

            // ---- Look & feel -----------------------------------------------------------------
            ->darkMode(true)                       // Figma is light-only
            ->font('Inter')                         // body text; Lexend is loaded below for headings
            ->colors([
                // Figma: default #437F97, hover #2C5A6C, active nav #639BB6
                'primary' => [
                    50 => '#EAF4F9',
                    100 => '#D5E8F0',
                    200 => '#B3D3E2',
                    300 => '#8DBBD1',
                    400 => '#639BB6',   // Figma active nav item
                    500 => '#538DA6',
                    600 => '#437F97',   // Figma default: sidebar, buttons
                    700 => '#2C5A6C',   // Figma hover
                    800 => '#234858',
                    900 => '#1B3946',
                    950 => '#10222B',
                ],
                // Cool blue-grey neutrals: 50 = Figma page background
                'gray' => [
                    50 => '#EAF4F9', // Figma page background
                    100 => '#DDEBF3', // Figma card background
                    200 => '#D7EBF4', // Figma card background hover
                    300 => '#A9C6D8', // Figma card border
                    400 => '#7F9DB2', // Figma card border hover
                    500 => '#5B6B78', // Figma card text
                    600 => '#465E70', // Figma card text hover
                    700 => '#33495A', // Figma sidebar text
                    800 => '#1F3547', // Figma sidebar text hover
                    900 => '#12263A', // headings / ink
                    950 => '#0B1B2A', // headings / ink hover
                ],
                // danger / warning / success / info keep Filament's red / amber / green / blue
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->databaseNotifications()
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
                    .'<link rel="stylesheet" href="https://fonts.bunny.net/css?family=lexend:500,600,700&display=swap">'
                ),
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn () => view('filament.user-label'),   // "John Doe, Technician"
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => view('filament.reverb-listener'),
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
