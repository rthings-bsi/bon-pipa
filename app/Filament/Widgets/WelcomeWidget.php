<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class WelcomeWidget extends Widget
{
    protected static string $view = 'filament.widgets.welcome-widget';

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = auth()->user();

        // Check if the user exists and has the 'User WH' role
        // Using exact comparison and ensuring proper authorization check
        if ($user && ($user->role === 'User WH' || $user->hasRole('User WH'))) {
            return false;
        }

        // Additional check for any role that contains 'WH' if needed
        if ($user && (str_contains(strtolower($user->role ?? ''), 'User WH'))) {
            return false;
        }

        return true;
    }

}


