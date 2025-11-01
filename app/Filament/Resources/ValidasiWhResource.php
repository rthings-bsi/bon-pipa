<?php

namespace App\Filament\Resources;

use Dom\Text;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use App\Models\BonPipa;
use Filament\Forms\Form;
use App\Models\ValidasiWh;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ValidasiWhResource\Pages;
use App\Filament\Resources\ValidasiWhResource\RelationManagers;

class ValidasiWhResource extends Resource
{
    protected static ?string $model = ValidasiWh::class;
    protected static ?string $navigationIcon = 'heroicon-o-check-circle';
    protected static ?string $navigationGroup = 'Reservasi System';
    protected static ?string $navigationLabel = 'Validasi Pipa';
    protected static ?string $pluralModelLabel = 'Validasi Warehouse';
    protected static ?int $navigationSort = 3;

    /**
     * Mengambil jumlah data yang belum diproses untuk badge navigasi.
     */
    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::whereNull('jam_penyerahan_pipa')->count();
        return $count > 0 ? $count : null;
    }

    /**
     * Menentukan warna badge navigasi berdasarkan jumlah data.
     */
    public static function getNavigationBadgeColor(): string
    {
        return static::getModel()::count() > 5 ? 'warning' : 'success';
    }

    /**
     * Query Eloquent utama, memuat relasi bonPipa.
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('bonPipa');
    }

    /**
     * Mendefinisikan form input untuk resource ini.
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Waktu dan Validasi Pipa')
                    ->description('Isi informasi penyerahan dan pengembalian pipa dibawah ini')
                    ->icon('heroicon-o-clock')
                    ->collapsible(false)
                    ->schema([
                        TimePicker::make('jam_penyerahan_pipa')
                            ->label('Jam Penyerahan Pipa')
                            ->format('H:i')
                            ->seconds(false)
                            ->required()
                            ->helperText('Waktu pipa diserahkan ke Repro')
                            ->placeholder('Pilih jam penyerahan')
                            ->prefix('⏱️')
                            ->columnSpan(1),

                        TimePicker::make('jam_pengembalian_pipa')
                            ->label('Jam Pengembalian Pipa')
                            ->format('H:i')
                            ->seconds(false)
                            ->helperText('Waktu pipa dikembalikan oleh Repro')
                            ->placeholder('Pilih jam pengembalian')
                            ->prefix('⏱️')
                            ->columnSpan(1),

                        Section::make('Detail Pengembalian Pipa Per Batch')
                            ->description('Masukkan jumlah pipa yang dikembalikan untuk setiap batch')
                            ->icon('heroicon-o-arrow-path')
                            ->collapsible(false)
                            ->columnSpanFull()
                            ->schema([
                                Repeater::make('act_return_pipa')
                                    ->schema([
                                        TextInput::make('no_batch')
                                            ->label('Nomor Batch')
                                            ->disabled()
                                            ->dehydrated(true)
                                            ->extraAttributes(['class' => 'bg-gray-50'])
                                            ->helperText('Nomor batch otomatis dari sistem'),
                                        TextInput::make('quantity')
                                            ->label('Jumlah Pengembalian')
                                            ->numeric()
                                            ->required()
                                            ->minValue(0)
                                            ->helperText('Masukkan jumlah pipa yang dikembalikan')
                                            ->placeholder('Jumlah')
                                            ->suffixIcon('heroicon-o-cube')
                                            ->suffix('pcs'),
                                    ])
                                    ->columns(2)
                                    ->reorderable(false)
                                    ->collapsible(false)
                                    ->disableItemCreation()
                                    ->disableItemDeletion()
                                    ->disableItemMovement()
                                    ->columnSpanFull()
                                    ->itemLabel(fn(array $state): ?string =>
                                        "Batch {$state['no_batch']} - Jumlah Bon: " . (isset($state['bon_quantity']) ? $state['bon_quantity'] : '0') . " pcs"
                                    )
                                    ->afterStateHydrated(function ($component, $record) {
                                        // Mengatur state default repeater berdasarkan batch_details dari bonPipa
                                        if (!$record || !$record->exists) {
                                            return;
                                        }
                                        if (!$record->relationLoaded('bonPipa')) {
                                            $record->load('bonPipa');
                                        }
                                        $bonPipa = $record->bonPipa;
                                        if (!$bonPipa) {
                                            return;
                                        }
                                        $batchDetails = $bonPipa->batch_details;
                                        if (is_string($batchDetails)) {
                                            $batchDetails = json_decode($batchDetails, true);
                                        }
                                        if (empty($batchDetails) || !is_array($batchDetails)) {
                                            return;
                                        }
                                        $defaultState = collect($batchDetails)->map(function ($item) use ($record) {
                                            $existingItem = null;
                                            if (!empty($record->act_return_pipa) && is_array($record->act_return_pipa)) {
                                                $existingItem = collect($record->act_return_pipa)
                                                    ->firstWhere('no_batch', $item['no_batch'] ?? 'Tidak diketahui');
                                            }
                                            return [
                                                'no_batch' => $item['no_batch'] ?? 'Tidak diketahui',
                                                'bon_quantity' => $item['quantity'] ?? 0,
                                                'quantity' => $existingItem['quantity'] ?? null,
                                            ];
                                        })->toArray();
                                        $component->state($defaultState);
                                    }),
                            ]),
                        Select::make('karu_wh')
                            ->placeholder('Pilih Kepala Regu')
                            ->Label('Karu Warehouse')
                            ->options([
                                'Iwan Setiawan' => 'Iwan Setiawan',
                                'Suharman' => 'Suharman',
                                'Nasoka' => 'Nasoka',
                                'Situsin' => 'Situsin',
                                'Trisno Waluyo' => 'Trisno Waluyo',
                                'Mulyono' => 'Mulyono',
                            ])
                            ->required(),
                        Hidden::make('user_id')
                            ->default(Auth::id())
                    ]),
            ])
            ->columns(2);
    }

    /**
     * Mendefinisikan tampilan tabel data resource ini.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('bonPipa.tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable()
                    ->searchable()
                    ->tooltip(fn($record) => "Tanggal bon pipa: " . ($record->bonPipa->tanggal ?? 'N/A'))
                    ->icon('heroicon-o-calendar')
                    ->alignCenter(),

                TextColumn::make('bonPipa.no_order')
                    ->label('No Order')
                    ->sortable()
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor order disalin!')
                    ->weight('bold')
                    ->icon('heroicon-o-document-text')
                    ->tooltip('Klik untuk menyalin nomor order'),

                TextColumn::make('bonPipa.customer')
                    ->label('Customer')
                    ->sortable()
                    ->searchable()
                    ->color('primary')
                    ->limit(20)
                    ->tooltip(fn($record) => $record->bonPipa->customer ?? 'N/A')
                    ->icon('heroicon-o-building-storefront'),

                TextColumn::make('bonPipa.work_center')
                    ->label('Work Center')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('gray')
                    ->icon('heroicon-o-briefcase'),

                TextColumn::make('bonPipa.kode_material')
                    ->label('Kode Material')
                    ->sortable()
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Kode material disalin!')
                    ->icon('heroicon-o-identification'),

                TextColumn::make('bonPipa.deskripsi')
                    ->label('Ukuran')
                    ->sortable()
                    ->searchable()
                    ->limit(30)
                    ->tooltip(fn($record) => $record->bonPipa->deskripsi ?? 'N/A')
                    ->icon('heroicon-o-arrow-right-circle'),

                TextColumn::make('bonPipa.bon_pipa')
                    ->label('Bon Pipa')
                    ->numeric(0)
                    ->sortable()
                    ->color('success')
                    ->icon('heroicon-o-shopping-cart')
                    ->getStateUsing(function ($record) {
                        // Menjumlahkan quantity dari batch_details
                        if (!$record->bonPipa || empty($record->bonPipa->batch_details)) {
                            return $record->bonPipa->bon_pipa ?? 0;
                        }
                        $batchDetails = $record->bonPipa->batch_details;
                        if (is_string($batchDetails)) {
                            $batchDetails = json_decode($batchDetails, true);
                        }
                        return collect($batchDetails)->sum('quantity');
                    }),

                TextColumn::make('bonPipa.pipa_terpakai')
                    ->label('Terpakai')
                    ->numeric(0)
                    ->sortable()
                    ->color('warning')
                    ->icon('heroicon-o-check-circle')
                    ->getStateUsing(function ($record) {
                        // Menjumlahkan qty_terpakai dari batch_details
                        $bonPipa = $record->bonPipa;
                        if (!$bonPipa) {
                            return 0;
                        }
                        $batchDetails = $bonPipa->batch_details ?? [];
                        if (is_string($batchDetails)) {
                            $batchDetails = json_decode($batchDetails, true);
                        }
                        if (empty($batchDetails) || !is_array($batchDetails)) {
                            return $bonPipa->pipa_terpakai ?? 0;
                        }
                        return collect($batchDetails)->sum(function ($item) {
                            return isset($item['qty_terpakai']) ? (int)$item['qty_terpakai'] : 0;
                        });
                    }),

                TextColumn::make('bonPipa.sisa_pipa')
                    ->label('Sisa Pipa')
                    ->numeric(0)
                    ->sortable()
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->getStateUsing(function ($record) {
                        // Menjumlahkan sisa_pipa dari batch_details
                        $bonPipa = $record->bonPipa;
                        if (!$bonPipa) {
                            return 0;
                        }
                        $batchDetails = $bonPipa->batch_details ?? [];
                        if (is_string($batchDetails)) {
                            $batchDetails = json_decode($batchDetails, true);
                        }
                        if (empty($batchDetails) || !is_array($batchDetails)) {
                            return $bonPipa->sisa_pipa ?? 0;
                        }
                        return collect($batchDetails)->sum(function ($item) {
                            if (isset($item['sisa_pipa'])) {
                                return (int)$item['sisa_pipa'];
                            }
                            $qty = isset($item['quantity']) ? (int)$item['quantity'] : 0;
                            $terpakai = isset($item['qty_terpakai']) ? (int)$item['qty_terpakai'] : 0;
                            return $qty - $terpakai;
                        });
                    }),

                TextColumn::make('act_return_pipa')
                    ->label('Jumlah Pipa Kembali')
                    ->getStateUsing(function ($record) {
                        // Menjumlahkan quantity dari act_return_pipa
                        if (empty($record->act_return_pipa)) {
                            return $record->quantity ?? 0;
                        }
                        return collect($record->act_return_pipa)
                            ->sum(function ($batch) {
                                $quantity = $batch['quantity'] ?? 0;
                                return max(0, $quantity);
                            });
                    })
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('info')
                    ->alignCenter()
                    ->icon('heroicon-o-arrow-path')
                    ->tooltip('Total actua pipa yang dikembalikan ke warehouse'),

                TextColumn::make('jam_penyerahan_pipa')
                    ->label('Jam Penyerahan')
                    ->time('H:i')
                    ->sortable()
                    ->searchable()
                    ->color('success')
                    ->icon('heroicon-o-arrow-right')
                    ->tooltip('Waktu pipa diserahkan ke Repro'),

                TextColumn::make('bonPipa.jam_penerimaan_pipa')
                    ->label('Jam Penerimaan Repro')
                    ->time('H:i')
                    ->sortable()
                    ->searchable()
                    ->color('success')
                    ->icon('heroicon-o-arrow-right')
                    ->tooltip('Waktu pipa diterima oleh Repro'),

                TextColumn::make('jam_pengembalian_pipa')
                    ->label('Jam Pengembalian')
                    ->time('H:i')
                    ->sortable()
                    ->searchable()
                    ->color('warning')
                    ->icon('heroicon-o-arrow-left')
                    ->tooltip('Waktu pipa dikembalikan oleh Repro'),

                TextColumn::make('bonPipa.user.name')
                    ->label('PIC Repro')
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-user')
                    ->color('purple')
                    ->tooltip(fn($record) => 'Dibuat oleh: ' . ($record->bonPipa->user->name ?? 'N/A')),

                TextColumn::make('user.name')
                    ->label('PIC Warehouse')
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-user')
                    ->color('purple')
                    ->tooltip(fn($record) => 'Dibuat oleh: ' . ($record->bonPipa->user->name ?? 'N/A')),
            ])
            ->defaultSort('bonPipa.tanggal', 'desc')
            ->filters([
                // Filter berdasarkan rentang tanggal
                Filter::make('date_range')
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal')
                            ->placeholder('Pilih tanggal awal')
                            ->default(function () {
                                $now = now();
                                return $now->hour >= 7 ? $now->startOfDay() : $now->subDay()->startOfDay();
                            })
                            ->live(),
                        Forms\Components\DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal')
                            ->placeholder('Pilih tanggal akhir')
                            ->default(function () {
                                $now = now();
                                return $now->hour >= 7 ? $now->endOfDay() : $now->subDay()->endOfDay();
                            })
                            ->live(),
                    ])
                    ->columnSpanFull()
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['dari_tanggal'] ?? null) {
                            $indicators['dari_tanggal'] = 'Dari: ' . Carbon::parse($data['dari_tanggal'])->format('d M Y');
                        }
                        if ($data['sampai_tanggal'] ?? null) {
                            $indicators['sampai_tanggal'] = 'Sampai: ' . Carbon::parse($data['sampai_tanggal'])->format('d M Y');
                        }
                        return $indicators;
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['dari_tanggal'] ?? null,
                            fn(Builder $query, $date): Builder => $query->whereHas('bonPipa', function ($query) use ($date) {
                                $query->whereDate('tanggal', '>=', $date);
                            })
                        )->when(
                            $data['sampai_tanggal'] ?? null,
                            fn(Builder $query, $date): Builder => $query->whereHas('bonPipa', function ($query) use ($date) {
                                $query->whereDate('tanggal', '<=', $date);
                            })
                        );
                    })
                    ->default(true),

                // Filter berdasarkan customer
                Filter::make('customer')
                    ->form([
                        Forms\Components\Select::make('customer')
                            ->label('Customer')
                            ->placeholder('Pilih customer')
                            ->searchable()
                            ->preload()
                            ->options(function () {
                                return BonPipa::distinct()
                                    ->pluck('customer', 'customer')
                                    ->filter()
                                    ->toArray();
                            })
                    ])
                    ->indicateUsing(function (array $data): ?string {
                        return $data['customer'] ?? null ? 'Customer: ' . $data['customer'] : null;
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['customer'] ?? null,
                            fn(Builder $query, $customer): Builder => $query->whereHas('bonPipa', function ($query) use ($customer) {
                                $query->where('customer', $customer);
                            })
                        );
                    }),

                // Filter berdasarkan work center
                Filter::make('workCenter')
                    ->form([
                        Forms\Components\Select::make('work_center')
                            ->label('Work Center')
                            ->placeholder('Pilih work center')
                            ->options(function () {
                                return BonPipa::distinct()->pluck('work_center', 'work_center')->toArray();
                            })
                    ])
                    ->indicateUsing(function (array $data): ?string {
                        return $data['work_center'] ?? null ? 'Work Center: ' . $data['work_center'] : null;
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['work_center'] ?? null,
                            fn(Builder $query, $workCenter): Builder => $query->whereHas('bonPipa', function ($query) use ($workCenter) {
                                $query->where('work_center', $workCenter);
                            })
                        );
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Mendefinisikan relasi yang tersedia untuk resource ini.
     */
    public static function getRelations(): array
    {
        return [
            //
        ];  
    }

    /**
     * Mendefinisikan halaman-halaman yang tersedia untuk resource ini.
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListValidasiWhs::route('/'),
            'create' => Pages\CreateValidasiWh::route('/create'),
            'edit' => Pages\EditValidasiWh::route('/{record}/edit'),
        ];
    }
}
