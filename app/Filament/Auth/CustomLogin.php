<?php

namespace App\Filament\Auth;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\Checkbox;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Spatie\Permission\Traits\HasRoles;

class CustomLogin extends \Filament\Pages\Auth\Login
{
    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        $this->getLoginFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getRememberFormComponent(),
                    ])
                    ->statePath('data'),
            ),
        ];
    }

    protected function getLoginFormComponent(): Component
    {
        return TextInput::make('login')
            ->label('Username atau Email')
            ->placeholder('Masukkan username atau email Anda')
            ->required()
            ->autocomplete('username')
            ->autofocus()
            ->prefixIcon('heroicon-o-user')
            ->extraInputAttributes([
                'tabindex' => 1,
                'aria-label' => 'Kolom Username atau Email',
            ]);
    }

    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()
            ->label('Kata Sandi')
            ->prefixIcon('heroicon-o-lock-closed')
            ->placeholder('Masukkan kata sandi Anda')
            ->extraInputAttributes([
                'aria-label' => 'Kolom Kata Sandi',
            ]);
    }

    protected function getRememberFormComponent(): Component
    {
        return Checkbox::make('remember')
            ->label('Ingat saya')
            ->extraAttributes([
                'class' => 'mt-2',
            ]);
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        $login_type = filter_var($data['login'], FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        return [
            $login_type => $data['login'],
            'password' => $data['password'],
        ];
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.login' => 'Data login tidak valid. Periksa kembali username/email dan kata sandi Anda',
        ]);
    }

    public function authenticate(): ?LoginResponse
    {
        try {
            // Coba autentikasi
            $credentials = $this->getCredentialsFromFormData($this->form->getState());

            if (!Auth::attempt($credentials, $this->form->getState()['remember'] ?? false)) {
                $this->throwFailureValidationException();
            }

            // Verifikasi role super_admin setelah login berhasil
            if (!auth()->user()->hasRole('super_admin')) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'data.login' => 'Hanya Super Admin yang diizinkan mengakses panel ini',
                ]);
            }

            return app(LoginResponse::class);

        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            $this->throwFailureValidationException();
        }
    }

    public function getHeading(): string
    {
        return 'Masuk ke Sistem';
    }

    public function getSubheading(): string
    {
        return 'Silahkan masukkan data untuk melanjutkan';
    }
}