<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class WelcomeWidget2 extends Widget
{
    protected static string $view = 'filament.widgets.welcome2-widget';

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = auth()->user();

        // Show ONLY to User WH, hide from everyone else
        if ($user && ($user->role === 'User WH' || $user->hasRole('User WH'))) {
            return true;
        }

        // Also check if role contains 'User WH'
        if ($user && (str_contains(strtolower($user->role ?? ''), 'User WH'))) {
            return true;
        }

        return false;
    }
}


