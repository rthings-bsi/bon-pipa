<?php

namespace App\Http\Controllers;

use App\Models\BonPipa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total bon pipa
        $totalBonPipa = BonPipa::count();

        // Bon pipa hari ini
        $today = Carbon::today();
        $todayBonPipa = BonPipa::whereDate('tanggal', $today)->count();

        // Bon pipa pending
        $pendingBonPipa = BonPipa::where(function ($query) {
            $query->whereNull('batch_details')
                ->orWhereRaw("JSON_LENGTH(batch_details) = 0")
                ->orWhereRaw("JSON_CONTAINS(JSON_EXTRACT(batch_details, '$[*].qty_terpakai'), '\"0\"')")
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

        // Total pipa yang dibon
        $totalPipa = BonPipa::sum('bon_pipa');

        // Recent bon pipa
        $recentBonPipa = BonPipa::with(['user', 'validasiWH.user'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Work center statistics
        $workCenterStats = BonPipa::select('work_center', DB::raw('count(*) as count'))
            ->groupBy('work_center')
            ->orderByDesc('count')
            ->limit(6)
            ->pluck('count', 'work_center')
            ->toArray();

        $maxWorkCenterCount = !empty($workCenterStats) ? max($workCenterStats) : 1;
        return view('dashboard', compact(
            'totalBonPipa',
            'todayBonPipa',
            'pendingBonPipa',
            'totalPipa',
            'recentBonPipa',
            'workCenterStats',
            'maxWorkCenterCount'
        ));
    }
}
