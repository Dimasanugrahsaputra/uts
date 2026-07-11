<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Resources\ContactResource;
use App\Filament\Admin\Resources\ProfileResource;
use App\Filament\Admin\Resources\ProjectProgressResource;
use App\Filament\Admin\Resources\ProjectResource;
use App\Filament\Admin\Resources\SkillResource;
use App\Filament\Admin\Resources\UserResource;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('uts')
            ->login()
            ->colors([
                'primary' => Color::Blue,
            ])

            ->resources([
                ProfileResource::class,
                ProjectResource::class,
                ProjectProgressResource::class,
                SkillResource::class,
                ContactResource::class,
                UserResource::class,
            ])

            ->pages([
                Pages\Dashboard::class,
            ])

            ->widgets([
                Widgets\AccountWidget::class,
            ])

            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Portfolio')
                    ->collapsed(false),

                NavigationGroup::make()
                    ->label('Administration')
                    ->collapsed(false),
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