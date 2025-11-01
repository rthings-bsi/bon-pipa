<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Auth;
use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * Custom login response untuk memvalidasi role user setelah login berhasil
     */
    public function toResponse($request)
    {
        $user = Auth::user();

        // Jika user tidak memiliki role super_admin dan mencoba akses admin panel
        if ($request->is('admin/*') || $request->is('admin')) {
            if (!$user->hasRole('super_admin')) {
                // Logout user
                Auth::logout();

                // Invalidate session
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->with('error', 'Hanya Super Admin yang diizinkan mengakses panel admin.');
            }
        }

        // Redirect ke dashboard admin jika user adalah super admin
        if ($user->hasRole('super_admin')) {
            return redirect()->intended(route('filament.admin.pages.dashboard'));
        }

        // Default redirect untuk user biasa
        return redirect()->intended(route('dashboard'));
    }
}
