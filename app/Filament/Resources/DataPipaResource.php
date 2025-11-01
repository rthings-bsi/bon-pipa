<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\DataPipa;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\DataPipaResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\DataPipaResource\RelationManagers;
use Filament\Tables\Columns\TextColumn;

class DataPipaResource extends Resource
{
    protected static ?string $model = DataPipa::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Management';

    protected static ?string $navigationLabel = 'Data Pipa';

    protected static ?string $modelLabel = 'Data Pipa';

    protected static ?string $pluralModelLabel = 'Data Pipa';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count() > 0 ? static::getModel()::count() : null;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Umum')
                    ->description('Detail utama data pipa')
                    ->schema([
                        TextInput::make('customer')
                            ->label('Customer')
                            ->placeholder('Masukkan nama customer')
                            ->required(),

                        TextInput::make('kode_material')
                            ->label('Kode Material')
                            ->placeholder('Masukkan kode material')
                            ->required(),

                        TextInput::make('deskripsi')
                            ->label('Deskripsi')
                            ->placeholder('Deskripsi material')
                            ->required(),
                    ])->columns(2),

                Section::make('Spesifikasi Teknis')
                    ->description('Detail dimensi pipa')
                    ->schema([
                        TextInput::make('dia_inch')
                            ->label('Ukuran (inch)')
                            ->placeholder('2"')
                            ->required(),

                        TextInput::make('diameter')
                            ->label('Diameter (mm)')
                            ->placeholder('60.3')
                            ->required(),

                        TextInput::make('tebal')
                            ->label('Tebal (mm)')
                            ->numeric()
                            ->placeholder('3.91')
                            ->required(),

                        TextInput::make('panjang')
                            ->label('Panjang (m)')
                            ->placeholder('6')
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('kode_material')
                ->label('Kode Material')
                ->searchable()
                ->sortable()
                ->weight('bold')
                ->copyable()
                ->icon('heroicon-o-tag'),

            TextColumn::make('customer')
                ->label('Customer')
                ->searchable()
                ->sortable()
                ->icon('heroicon-o-user')
                ->toggleable(),

            TextColumn::make('dia_inch')
                ->label('Ukuran')
                ->searchable()
                ->sortable()
                ->badge()
                ->color('primary'),

            TextColumn::make('diameter')
                ->label('Diameter (mm)')
                ->searchable()
                ->sortable()
                ->numeric(decimalPlaces: 2)
                ->toggleable(),

            TextColumn::make('tebal')
                ->label('Tebal (mm)')
                ->searchable()
                ->sortable()
                ->numeric(decimalPlaces: 2)
                ->toggleable(),

            TextColumn::make('panjang')
                ->label('Panjang (m)')
                ->searchable()
                ->sortable()
                ->numeric(decimalPlaces: 1)
                ->toggleable(),

            TextColumn::make('deskripsi')
                ->label('Deskripsi')
                ->searchable()
                ->sortable()
                ->limit(30)
                ->tooltip(function (TextColumn $column): ?string {
                $state = $column->getState();
                if (strlen($state) <= 30) {
                    return null;
                }
                return $state;
                })
                ->wrap(),
            ])
            ->defaultSort('kode_material', 'asc')
            ->striped()
            ->searchable()
            ->paginated([10, 25, 50, 100])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDataPipas::route('/'),
            'create' => Pages\CreateDataPipa::route('/create'),
            'edit' => Pages\EditDataPipa::route('/{record}/edit'),
        ];
    }
}
