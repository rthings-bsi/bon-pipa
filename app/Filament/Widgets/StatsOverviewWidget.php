<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\BonPipa;
use Carbon\Carbon;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Calculate trend percentage for today's reservations
        $todayCount = BonPipa::whereDate('tanggal', Carbon::today())->count();
        $yesterdayCount = BonPipa::whereDate('tanggal', Carbon::yesterday())->count();
        $percentChange = $yesterdayCount > 0
            ? round((($todayCount - $yesterdayCount) / $yesterdayCount) * 100, 1)
            : 0;

        return [
            Stat::make('Total Users', \App\Models\User::count())
                ->description('Total registered users')
                ->descriptionIcon('heroicon-m-user')
                ->color('primary')
                ->chart([7, 4, 6, 8, 10, 12, 9]),

            Stat::make('Permintaan Pipa Hari Ini', $todayCount)
                ->description($percentChange >= 0 ? "+$percentChange% from yesterday" : "$percentChange% from yesterday")
                ->descriptionIcon($percentChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($percentChange >= 0 ? 'success' : 'danger')
                ->chart($this->getReservationTrend()),

            Stat::make('Data Permintaan ', \App\Models\ValidasiWh::whereNull('jam_penyerahan_pipa')->count())
                ->description('Menunggu untuk disuplai')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart([3, 5, 2, 8, 4, 6, 5]),
        ];
    }

    protected function getReservationTrend(): array
    {
        // Get reservation data for the past 7 days
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->toDateString();
            $trend[] = BonPipa::whereDate('tanggal', $date)->count();
        }

        return $trend;
    }
}
