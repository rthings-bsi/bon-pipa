<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Select;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\UserResource\Pages;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Management';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count() > 0 ? static::getModel()::count() : null;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('User Information')
                ->description('Details about the user')
                ->schema([
                    TextInput::make('name')
                        ->label('Name')
                        ->placeholder('Masukkan nama')
                        ->required(),
                    TextInput::make('username')
                        ->label('Username')
                        ->placeholder('Masukkan username')
                        ->required(),
                    TextInput::make('email')
                        ->label('Email')
                        ->placeholder('Masukkan email')
                        ->email()
                        ->required(),
                    TextInput::make('password')
                        ->label('Password')
                        ->placeholder('Masukkan password')
                        ->password()
                        ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                        ->dehydrated(fn ($state) => filled($state))
                        ->required(fn (string $context): bool => $context === 'create'),

                    Select::make('roles')
                        ->label('Role')
                        ->multiple()
                        ->relationship('roles', 'name', function ($query) {
                            // Only Super Admin can assign Super Admin role
                            if (!auth()->user()->hasRole('super_admin')) {
                                $query->where('name', '!=', 'super_admin');
                            }
                        })
                        ->preload()
                        ->required(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('username')
                    ->label('Username')
                    ->sortable()
                    ->searchable()
                    ->colors(['primary'])
                    ->size(Tables\Columns\TextColumn\TextColumnSize::ExtraSmall),
                TextColumn::make('name')
                    ->sortable()
                    ->searchable()
                    ->fontFamily(FontFamily::Sans)
                    ->weight(FontWeight::Bold)
                    ->icon('heroicon-o-user')
                    ->iconPosition('before'),
                TextColumn::make('email')
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-envelope')
                    ->copyable()
                    ->copyMessage('Email copied')
                    ->copyMessageDuration(1500),
                TextColumn::make('roles.name')
                    ->label('Role')
                    ->badge()
                    ->separator(',')
                    ->color(fn (string $state): string => match ($state) {
                        'super_admin' => 'danger',
                        'Kasi Repro' => 'warning',
                        'User Repro' => 'success',
                        default => 'primary',
                    }),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->tooltip(fn (Model $record): string => 'Created: ' . $record->created_at->diffForHumans())
                    ->icon('heroicon-o-calendar'),
                TextColumn::make('updated_at')
                    ->label('Last Update')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(function (Model $record): bool {
                        $user = auth()->user();

                        // Super Admin can edit anyone
                        if ($user->hasRole('super_admin')) {
                            return true;
                        }

                        // Others can only edit themselves
                        return $user->id === $record->id;
                    }),
                Tables\Actions\DeleteAction::make()
                    ->visible(function (Model $record): bool {
                        $user = auth()->user();

                        // Super Admin can delete anyone except themselves
                        if ($user->hasRole('super_admin')) {
                            return $record->id !== $user->id;
                        }

                        return false;
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()->hasRole('super_admin'))
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
{
    $user = auth()->user();

    // Super Admin bisa lihat semua
    if ($user->hasRole('super_admin')) {
        return parent::getEloquentQuery();
    }

    // Kasi Repro hanya bisa lihat User Repro
    if ($user->hasRole('Kasi Repro')) {
        return parent::getEloquentQuery()->whereHas('roles', function ($q) {
            $q->where('name', 'User Repro');
        });
    }

    // Selain itu hanya bisa lihat dirinya sendiri
    return parent::getEloquentQuery()->where('id', $user->id);
}

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole(['super_admin', 'Kasi Repro']);
    }
}
