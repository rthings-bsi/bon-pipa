<?php

namespace App\Filament\Resources;

use App\Models\BonPipa;
use App\Models\DataPipa;
use App\Models\WorkCenter;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\{
    DatePicker, Hidden, Select, Textarea, TextInput, TimePicker, Repeater
};
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use App\Filament\Resources\BonPipaResource\Pages\{
    CreateBonPipa, EditBonPipa, ListBonPipas
};
use App\Exports\BonPipaExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BonPipaPdfController;

class BonPipaResource extends Resource
{
    protected static ?string $model = BonPipa::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Reservasi System';
    protected static ?string $navigationLabel = 'Permintaan Bon Pipa';
    protected static ?string $label = 'Bon Pipa';
    protected static ?string $pluralLabel = 'Permintaan Bon Pipa';
    protected static ?string $permissionPrefix = 'bon-pipa';

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where(function ($query) {
            $query->whereNull('batch_details')
                ->orWhereRaw("JSON_LENGTH(batch_details) = 0")
                ->orWhereRaw("
                    JSON_CONTAINS(
                        JSON_EXTRACT(batch_details, '$[*].qty_terpakai'),
                        '\"0\"'
                    )
                ")
                ->orWhereRaw("
                    EXISTS (
                        SELECT 1
                        FROM JSON_TABLE(
                            batch_details, '$[*]' COLUMNS(
                                qty_terpakai VARCHAR(255) PATH '$.qty_terpakai'
                            )
                        ) as jt
                        WHERE jt.qty_terpakai IS NULL OR jt.qty_terpakai = 'null'
                    )
                ");
        })->count();

        return $count > 0 ? $count : null;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            self::getInformasiOrderSection(),
            self::getDetailMaterialSection(),
            self::getPenggunaanPipaSection(),
            self::getInformasiWaktuSection(),
            self::getPenanggungJawabSection(),
            self::getCatatanTambahanSection(),
        ]);
    }

    private static function getInformasiOrderSection(): Forms\Components\Section
    {
        return Forms\Components\Section::make('Informasi Order')
            ->description('Detail dasar dokumen bon pipa')
            ->icon('heroicon-o-document-text')
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    DatePicker::make('tanggal')
                        ->label('Tanggal')
                        ->default(function() {
                            $now = now();
                            $today7am = Carbon::today()->setHour(7)->setMinute(0)->setSecond(0);

                            if ($now->lt($today7am)) {
                                return $now->subDay();
                            }

                            return $now;
                        })
                        ->disabled()
                        ->dehydrated(true),
                    TextInput::make('no_order')
                        ->label('No Order')
                        ->placeholder('Masukkan nomor order')
                        ->prefix('500000')
                        ->suffixAction(
                            Forms\Components\Actions\Action::make('info')
                                ->icon('heroicon-o-information-circle')
                                ->tooltip('Nomor akan otomatis diawali dengan 500000')
                        )
                        ->required()
                        ->maxLength(10)
                        ->dehydrateStateUsing(fn ($state) => '500000' . $state)
                        ->formatStateUsing(fn ($state) => str_starts_with($state, '500000') ? substr($state, 6) : $state)
                        ->helperText('Nomor order akan otomatis diawali dengan 500000')
                        ->mask('9999999999')
                        ->extraInputAttributes(['class' => 'font-medium']),
                ]),
                Forms\Components\Grid::make(2)->schema([
                    Select::make('work_center')
                        ->label('Work Center')
                        ->options(WorkCenter::pluck('work_center', 'work_center')->toArray())
                        ->searchable()
                        ->required(),
                    Select::make('digunakan_untuk')
                        ->label('Digunakan Untuk')
                        ->options([
                            'Cutting' => 'Cutting',
                            'Packing' => 'Packing',
                            'Deburing' => 'Deburing',
                            'Endbrushing' => 'Endbrushing',
                            'Swaging' => 'Swaging',
                            'Repair' => 'Repair',
                        ])
                        ->required(),
                ]),
            ]);
    }

    private static function getDetailMaterialSection(): Forms\Components\Section
    {
        return Forms\Components\Section::make('Detail Material')
            ->description('Informasi tentang material yang digunakan')
            ->icon('heroicon-o-cube')
            ->schema([
                Forms\Components\Grid::make(3)->schema([
                    TextInput::make('customer')
                        ->label('Customer')
                        ->required(),
                    Select::make('kode_material')
                        ->label('Kode Material')
                        ->options(DataPipa::pluck('kode_material', 'kode_material')->toArray())
                        ->searchable()
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(fn($state, $set) => static::updateMaterialFields($state, $set))
                        ->afterStateHydrated(fn($state, $set) => static::updateMaterialFields($state, $set)),
                    TextInput::make('deskripsi')
                        ->label('Ukuran')
                        ->disabled(true)
                        ->required()
                        ->dehydrated(),
                    Hidden::make('diameter')->dehydrated(),
                    Hidden::make('tebal')->dehydrated(),
                    Hidden::make('panjang')->dehydrated(),
                    Hidden::make('user_id')
                        ->default(fn() => auth()->id())
                        ->required(),
                ]),
            ]);
    }

    private static function getPenggunaanPipaSection(): Forms\Components\Section
    {
        return Forms\Components\Section::make('Penggunaan Pipa')
            ->description('Jumlah dan alokasi penggunaan pipa')
            ->icon('heroicon-o-calculator')
            ->schema([
                Forms\Components\Grid::make(1)->schema([
                    Repeater::make('batch_details')
                        ->collapsible()
                        ->collapsed(true)
                        ->schema([
                            TextInput::make('no_batch')
                                ->label('No Batch')
                                ->required(),
                            TextInput::make('quantity')
                                ->label('Quantity')
                                ->numeric()
                                ->required(),
                            TextInput::make('qty_terpakai')
                                ->label('Pipa Terpakai')
                                ->numeric(),
                            TextInput::make('qty_sisa')
                                ->label('Pipa Sisa (Return)')
                                ->numeric()
                                ->disabled(true)
                                ->reactive()
                                ->afterStateHydrated(function ($state, $set, $get) {
                                    $quantity = $get('quantity') ?? 0;
                                    $terpakai = $get('qty_terpakai') ?? 0;
                                    $set('qty_sisa', max(0, $quantity - $terpakai));
                                })
                                ->dehydrateStateUsing(function (mixed $_, $get) {
                                    $quantity = $get('quantity') ?? 0;
                                    $terpakai = $get('qty_terpakai') ?? 0;
                                    return max(0, $quantity - $terpakai);
                                }),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->createItemButtonLabel('Tambah Data'),

                    Hidden::make('bon_pipa')
                        ->reactive()
                        ->afterStateHydrated(function ($state, $set, $get) {
                            $total = collect($get('batch_details') ?? [])->sum('quantity');
                            $set('bon_pipa', $total);
                        })
                        ->dehydrated(true),

                    TextInput::make('sisa_pipa')
                        ->label('Sisa Pipa (Return)')
                        ->numeric()
                        ->hidden()
                        ->disabled(true)
                        ->dehydrated(),
                ]),
            ]);
    }

    private static function getInformasiWaktuSection(): Forms\Components\Section
    {
        return Forms\Components\Section::make('Informasi Waktu')
            ->description('Detail waktu proses bon pipa')
            ->icon('heroicon-o-clock')
            ->schema([
                Forms\Components\Grid::make(4)->schema([
                    Select::make('jam_kerja')
                        ->label('Jam Kerja')
                        ->options([
                            '07:00 - 15:00' => '07:00 - 15:00 (Shift 1 Normal)',
                            '15:00 - 23:00' => '15:00 - 23:00 (Shift 2 Normal)',
                            '23:00 - 07:00' => '23:00 - 07:00 (Shift 3 Normal)',
                            '07:00 - 12.00' => '07:00 - 12.00 (Setengah Hari)',
                            '13:00 - 18.00' => '13:00 - 18.00 (Setengah Hari)',
                            '18:00 - 23.00' => '18:00 - 23.00 (Setengah Hari)',
                            '07:00 - 18:00' => '07:00 - 18:00 (Shift 1 Panjang)',
                            '18:00 - 07:00' => '18:00 - 07:00 (Shift 2 Panjang)',
                        ])
                        ->required(),
                    TimePicker::make('jam_bon_pipa')
                        ->label('Jam Permintaan Pipa')
                        ->default(now())
                        ->format('H:i')
                        ->seconds(false)
                        ->disabled()
                        ->dehydrated(true),
                    TimePicker::make('jam_penerimaan_pipa')
                        ->label('Jam Penerimaan Pipa')
                        ->format('H:i')
                        ->seconds(false)
                        ->dehydrated(true),
                ]),
            ]);
    }

    private static function getPenanggungJawabSection(): Forms\Components\Section
    {
        return Forms\Components\Section::make('Penanggung Jawab')
            ->description('Informasi operator dan kepala regu')
            ->icon('heroicon-o-user-group')
            ->schema([
                Forms\Components\Grid::make(1)->schema([
                    Forms\Components\Card::make()->schema([
                        Forms\Components\Placeholder::make('repro_label')
                            ->label('Reproduksi')
                            ->content('Penanggung Jawab Reproduksi'),
                        Select::make('karu_repro')
                            ->placeholder('Pilih Kepala Regu')
                            ->options([
                                'Kurniawan' => 'Kurniawan',
                                'Purwadi' => 'Purwadi',
                                'Andika Mandala' => 'Andika Mandala',
                                'Triyono' => 'Triyono',
                                'Sugeng Ismail' => 'Sugeng Ismail',
                                'Wakhyu Hendrik' => 'Wakhyu Hendrik',
                                'Syarif Hidayatullah' => 'Syarif Hidayatullah',
                                'Safrul Hidayat' => 'Safrul Hidayat',
                                'Dadang Iskandar' => 'Dadang Iskandar',
                                'Edi Supriadi' => 'Edi Supriadi',
                                'Endang Suhendar' => 'Endang Suhendar',
                                'Firyono' => 'Firyono',
                            ])
                            ->label('Kepala Regu Repro')
                            ->required()
                            ->mutateDehydratedStateUsing(fn ($state) => ucwords($state))
                            ->formatStateUsing(fn ($state) => ucwords($state)),
                    ])->columns(3),
                ]),
            ]);
    }

    private static function getCatatanTambahanSection(): Forms\Components\Section
    {
        return Forms\Components\Section::make('Catatan Tambahan')
            ->schema([
                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'validasiWH.user']))
            ->columns([
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-calendar')
                    ->tooltip(fn($record) => "Created: " . $record->created_at->format('d M Y H:i')),
                TextColumn::make('no_order')
                    ->label('No Order')
                    ->sortable()
                    ->searchable()
                    ->copyable()
                    ->color('primary')
                    ->icon('heroicon-o-document-text')
                    ->copyMessage('No Order berhasil disalin!'),
                TextColumn::make('customer')
                    ->label('Customer')
                    ->sortable()
                    ->searchable()
                    ->weight('bold')
                    ->icon('heroicon-o-building-office'),
                TextColumn::make('work_center')
                    ->label('Work Center')
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-briefcase'),
                TextColumn::make('kode_material')
                    ->label('Kode Material')
                    ->sortable()
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-cube')
                    ->tooltip(fn($record) => $record->deskripsi),
                TextColumn::make('deskripsi')
                    ->label('Ukuran')
                    ->searchable()
                    ->limit(20)
                    ->tooltip(fn($record) => $record->deskripsi),
                TextColumn::make('bon_pipa')
                    ->label('Bon Pipa')
                    ->numeric(0)
                    ->sortable()
                    ->color('success')
                    ->icon('heroicon-o-shopping-cart')
                    ->getStateUsing(function ($record) {
                        $batchDetails = $record->batch_details;
                        if (is_string($batchDetails)) {
                            $batchDetails = json_decode($batchDetails, true);
                        }
                        if (!is_array($batchDetails)) {
                            $batchDetails = [];
                        }
                        return collect($batchDetails)->sum('quantity');
                    }),
                TextColumn::make('pipa_terpakai')
                    ->label('Terpakai')
                    ->numeric(0)
                    ->sortable()
                    ->color('warning')
                    ->icon('heroicon-o-check-circle')
                    ->getStateUsing(function ($record) {
                        $batchDetails = $record->batch_details;
                        if (is_string($batchDetails)) {
                            $batchDetails = json_decode($batchDetails, true);
                        }
                        if (!is_array($batchDetails)) {
                            $batchDetails = [];
                        }
                        return collect($batchDetails)->sum('qty_terpakai');
                    }),
                TextColumn::make('sisa_pipa')
                    ->label('Sisa')
                    ->numeric(0)
                    ->sortable()
                    ->color('danger')
                    ->icon('heroicon-o-arrow-path')
                    ->getStateUsing(function ($record) {
                        $batchDetails = $record->batch_details;
                        if (is_string($batchDetails)) {
                            $batchDetails = json_decode($batchDetails, true);
                        }
                        if (!is_array($batchDetails)) {
                            $batchDetails = [];
                        }
                        return collect($batchDetails)->sum(function ($batch) {
                            $quantity = $batch['quantity'] ?? 0;
                            $terpakai = $batch['qty_terpakai'] ?? 0;
                            return max(0, $quantity - $terpakai);
                        });
                    }),
                TextColumn::make('validasiWH.act_return_pipa')
                    ->label('Act Return')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->badge()
                    ->color('success')
                    ->getStateUsing(function ($record) {
                        if (!$record->validasiWH) {
                            return 0;
                        }
                        $actReturnData = $record->validasiWH->act_return_pipa;
                        if (empty($actReturnData)) {
                            return 0;
                        }
                        if (is_string($actReturnData)) {
                            $actReturnData = json_decode($actReturnData, true);
                        }
                        return is_array($actReturnData)
                            ? collect($actReturnData)->sum('quantity')
                            : $actReturnData;
                    })
                    ->tooltip(fn($record) => $record->validasiWH ? 'Return tervalidasi' : 'Belum validasi')
                    ->toggleable(),
                TextColumn::make('validasiWH.jam_penyerahan_pipa')
                    ->label('Jam Penyerahan')
                    ->time('H:i')
                    ->sortable()
                    ->searchable()
                    ->color('success')
                    ->icon('heroicon-o-arrow-right')
                    ->tooltip('Waktu pipa diserahkan ke Repro'),
                TextColumn::make('jam_penerimaan_pipa')
                    ->label('Jam Penerimaan Repro')
                    ->time('H:i')
                    ->sortable()
                    ->searchable()
                    ->color('success')
                    ->icon('heroicon-o-arrow-right')
                    ->tooltip('Waktu pipa diterima oleh Repro'),
                TextColumn::make('validasiWH.jam_pengembalian_pipa')
                    ->label('Jam Pengembalian')
                    ->time('H:i')
                    ->sortable()
                    ->searchable()
                    ->color('warning')
                    ->icon('heroicon-o-arrow-left')
                    ->tooltip('Waktu pipa dikembalikan oleh Repro'),
                TextColumn::make('digunakan_untuk')
                    ->label('Digunakan Untuk')
                    ->searchable()
                    ->badge()
                    ->color('gray')
                    ->icon('heroicon-o-wrench-screwdriver')
                    ->formatStateUsing(function ($state) {
                        $options = [
                            'Cutting' => 'Cutting',
                            'Packing' => 'Packing',
                            'Deburing' => 'Deburing',
                            'Endbrushing' => 'Endbrushing',
                            'Swaging' => 'Swaging',
                            'Repair' => 'Repair',
                        ];
                        return $options[$state] ?? $state;
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('jam_kerja')
                    ->label('Jam Kerja')
                    ->searchable()
                    ->icon('heroicon-o-clock')
                    ->formatStateUsing(function ($state) {
                        $options = [
                            '07:00 - 15:00' => '07:00 - 15:00 (Shift 1 Normal)',
                            '15:00 - 23:00' => '15:00 - 23:00 (Shift 2 Normal)',
                            '23:00 - 07:00' => '23:00 - 07:00 (Shift 3 Normal)',
                            '07:00 - 12.00' => '07:00 - 12.00 (Setengah Hari)',
                            '13:00 - 18.00' => '13:00 - 18.00 (Setengah Hari)',
                            '18:00 - 23.00' => '18:00 - 23.00 (Setengah Hari)',
                            '07:00 - 18:00' => '07:00 - 18:00 (Shift 1 Panjang)',
                            '18:00 - 07:00' => '18:00 - 07:00 (Shift 2 Panjang)',
                        ];
                        return $options[$state] ?? $state;
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('user.name')
                    ->label('Operator Repro')
                    ->searchable()
                    ->icon('heroicon-o-user')
                    ->color('primary'),
                TextColumn::make('validasiWH.user.name')
                    ->label('Operator WH')
                    ->searchable()
                    ->placeholder('Belum divalidasi')
                    ->getStateUsing(function ($record) {
                        $validasi = $record->validasiWH;
                        if ($validasi && $validasi->user_id && isset($validasi->user)) {
                            return $validasi->user->name;
                        }
                        return null;
                    })
                    ->tooltip(function ($record) {
                        $validasi = $record->validasiWH;
                        if ($validasi && $validasi->user) {
                            return 'Divalidasi oleh: ' . $validasi->user->name .
                                ' pada ' . optional($validasi->created_at)->format('d M Y H:i');
                        }
                        return 'Belum divalidasi oleh WH';
                    })
                    ->color(fn ($record) => $record->validasiWH && $record->validasiWH->user ? 'success' : 'danger')
                    ->icon(fn ($record) => $record->validasiWH && $record->validasiWH->user ? 'heroicon-o-user' : 'heroicon-o-exclamation-circle')
                    ->toggleable(),
                TextColumn::make('karu_repro')
                    ->label('Karu Repro')
                    ->searchable()
                    ->icon('heroicon-o-user-circle')
                    ->formatStateUsing(function ($state) {
                        $options = [
                            'Kurniawan' => 'Kurniawan',
                            'Purwadi' => 'Purwadi',
                            'Andika Mandala' => 'Andika Mandala',
                            'Triyono' => 'Triyono',
                            'Sugeng Ismail' => 'Sugeng Ismail',
                            'Wakhyu Hendrik' => 'Wakhyu Hendrik',
                            'Syarif Hidayatullah' => 'Syarif Hidayatullah',
                            'Safrul Hidayat' => 'Safrul Hidayat',
                            'Dadang Iskandar' => 'Dadang Iskandar',
                            'Edi Supriadi' => 'Edi Supriadi',
                            'Endang Suhendar' => 'Endang Suhendar',
                            'Firyono' => 'Firyono',
                        ];
                        return $options[$state] ?? ucwords($state);
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('keterangan')
                    ->label('Catatan')
                    ->searchable()
                    ->wrap()
                    ->limit(30)
                    ->icon('heroicon-o-chat-bubble-bottom-center-text')
                    ->tooltip(fn($record) => $record->keterangan)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([
                Filter::make('date_range')
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal')
                            ->placeholder('Pilih tanggal awal')
                            ->default(function() {
                                $now = now();
                                $today7am = Carbon::today()->setHour(7)->setMinute(0)->setSecond(0);
                                if ($now->lt($today7am)) {
                                    return $now->subDay()->startOfDay();
                                }
                                return $now->startOfDay();
                            })
                            ->live(),
                        Forms\Components\DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal')
                            ->placeholder('Pilih tanggal akhir')
                            ->default(function() {
                                $now = now();
                                $today7am = Carbon::today()->setHour(7)->setMinute(0)->setSecond(0);
                                if ($now->lt($today7am)) {
                                    return $now->subDay()->endOfDay();
                                }
                                return $now->endOfDay();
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
                            fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '>=', $date)
                        )->when(
                            $data['sampai_tanggal'] ?? null,
                            fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '<=', $date)
                        );
                    })
                    ->default(true),
                Filter::make('customer')
                    ->form([
                        Forms\Components\Select::make('customer')
                            ->label('Customer')
                            ->placeholder('Pilih customer')
                            ->options(function () {
                                return BonPipa::distinct()->pluck('customer', 'customer')->toArray();
                            })
                            ->searchable()
                    ])
                    ->indicateUsing(function (array $data): ?string {
                        return $data['customer'] ?? null ? 'Customer: ' . $data['customer'] : null;
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['customer'] ?? null,
                            fn (Builder $query, $customer): Builder => $query->where('customer', $customer)
                        );
                    }),
                Filter::make('work_center')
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
                            fn (Builder $query, $workCenter): Builder => $query->where('work_center', $workCenter)
                        );
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Action::make('view_frontend')
                    ->label('View in Frontend')
                    ->icon('heroicon-o-eye')
                    ->url(fn (BonPipa $record): string => route('bon-pipa.show', $record))
                    ->openUrlInNewTab(),
                Action::make('downloadPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->url(fn (BonPipa $record) => route('bon-pipa.pdf', ['bonPipa' => $record->id]))
                    ->visible(fn (BonPipa $record) => $record->exists),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    BulkAction::make('export_selected')
                        ->label('Export Selected')
                        ->icon('heroicon-o-document-arrow-down')
                        ->action(function (Collection $records) {
                            return Excel::download(
                                new BonPipaExport($records->pluck('id')->toArray()),
                                'selected-bon-pipa-' . now()->format('Y-m-d') . '.xlsx'
                            );
                        })
                        ->color('success')
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    /**
     * Register custom routes for the resource
     */
    public static function getRoutes(): \Closure
    {
        return function () {
            Route::get('/api/bon-pipa/material/{kode}', [static::class, 'getMaterialData'])
                ->name('api.bon-pipa.material');
            // Add more API routes as needed
        };
    }

    /**
     * Get material data for AJAX requests
     */
    public static function getMaterialData(string $kode)
    {
        $pipa = DataPipa::where('kode_material', $kode)->first();
        if ($pipa) {
            return response()->json([
                'success' => true,
                'data' => $pipa
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Material tidak ditemukan'
        ], 404);
    }

    /**
     * Get the validation rules for the model
     */
    public static function getValidationRules(): array
    {
        return [
            'tanggal' => ['required', 'date'],
            'no_order' => ['required', 'string', 'max:16'],
            'work_center' => ['required', 'string'],
            'digunakan_untuk' => ['required', 'string'],
            'customer' => ['required', 'string'],
            'kode_material' => ['required', 'string', 'exists:data_pipas,kode_material'],
            'deskripsi' => ['required', 'string'],
            'jam_kerja' => ['required', 'string'],
            'karu_repro' => ['required', 'string'],
            'batch_details' => ['sometimes', 'array'],
            'batch_details.*.no_batch' => ['required', 'string'],
            'batch_details.*.quantity' => ['required', 'numeric', 'min:1'],
            'batch_details.*.qty_terpakai' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    protected static function updateMaterialFields($state, callable $set): void
    {
        if ($state) {
            $pipa = DataPipa::where('kode_material', $state)->first();
            if ($pipa) {
                $set('deskripsi', $pipa->deskripsi);
                $set('dia_inch', $pipa->dia_inch);
                $set('diameter', $pipa->diameter);
                $set('tebal', $pipa->tebal);
                $set('panjang', $pipa->panjang);
                $set('customer', $pipa->customer);
            }
        }
    }

    /**
     * Calculate statistics for dashboard
     */
    public static function getStats(): array
    {
        $today = now()->startOfDay();
        $todayBons = static::getModel()::whereDate('tanggal', $today)->count();
        $pendingBons = static::getModel()::where(function ($query) {
            $query->whereNull('batch_details')
                ->orWhereRaw("JSON_LENGTH(batch_details) = 0")
                ->orWhereRaw("JSON_CONTAINS(JSON_EXTRACT(batch_details, '$[*].qty_terpakai'), '\"0\"')");
        })->count();

        return [
            'today' => $todayBons,
            'pending' => $pendingBons,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBonPipas::route('/'),
            'create' => CreateBonPipa::route('/create'),
            'edit' => EditBonPipa::route('/{record}/edit'),
        ];
    }

    public static function getRelations(): array
    {
        return [];
    }
}