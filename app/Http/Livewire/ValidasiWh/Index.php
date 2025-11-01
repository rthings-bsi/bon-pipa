<?php

namespace App\Http\Livewire\ValidasiWh;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ValidasiWh;
use App\Models\BonPipa;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use WithPagination, AuthorizesRequests;

    public $search = '';
    public $fromDate;
    public $toDate;
    public $selectedCustomer = '';
    public $selectedWorkCenter = '';

    public $sortField = 'bon_pipas.tanggal'; // Urutan default berdasarkan tabel terkait
    public $sortDirection = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
        'fromDate' => ['except' => ''],
        'toDate' => ['except' => ''],
        'selectedCustomer' => ['except' => ''],
        'selectedWorkCenter' => ['except' => ''],
        'sortField' => ['except' => 'bon_pipas.tanggal'],
        'sortDirection' => ['except' => 'desc'],
    ];

    public function mount()
    {
        // Periksa apakah user memiliki role "User Repro" dan tolak akses
        if (auth()->check()) {
            $user = auth()->user();

            // Periksa beberapa kemungkinan implementasi role dengan null checking
            $userRole = null;
            if (isset($user->roles)) {
                $userRole = $user->roles;
            } elseif (isset($user->role)) {
                $userRole = $user->role;
            }

            if ($userRole === 'User Repro' ||
                (is_array($userRole) && in_array('User Repro', $userRole)) ||
                (method_exists($user, 'hasRole') && $user->hasRole('User Repro'))) {
                abort(403, 'Access denied. User Repro role is not allowed to access this page.');
            }
        }
        $now = now();
        $this->fromDate = $now->hour >= 7 ? $now->format('Y-m-d') : $now->subDay()->format('Y-m-d');
        $this->toDate = $now->hour >= 7 ? $now->format('Y-m-d') : $now->subDay()->format('Y-m-d');
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
    }

    public function edit($id)
    {
        return redirect()->route('validasi-wh.edit', $id);
    }

    public function view($id)
    {
        return redirect()->route('validasi-wh.show', $id);
    }

    // Metode bantuan untuk perhitungan
    public function getBonPipaTotal($validasi)
    {
        if (!$validasi->bonPipa || empty($validasi->bonPipa->batch_details)) {
            return $validasi->bonPipa->bon_pipa ?? 0;
        }

        $batchDetails = $validasi->bonPipa->batch_details;
        if (is_string($batchDetails)) {
            $batchDetails = json_decode($batchDetails, true);
        }

        return collect($batchDetails)->sum('quantity');
    }

    public function getTerpakaiTotal($validasi)
    {
        $bonPipa = $validasi->bonPipa;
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
    }

    public function getSisaTotal($validasi)
    {
        $bonPipa = $validasi->bonPipa;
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
    }

    public function getReturnTotal($validasi)
    {
        if (empty($validasi->act_return_pipa)) {
            return $validasi->quantity ?? 0;
        }

        return collect($validasi->act_return_pipa)->sum(function ($batch) {
            $quantity = $batch['quantity'] ?? 0;
            return max(0, $quantity);
        });
    }

    public function clearFilters()
    {
        $this->reset(['search', 'selectedCustomer', 'selectedWorkCenter']);
        $now = now();
        $this->fromDate = $now->hour >= 7 ? $now->format('Y-m-d') : $now->subDay()->format('Y-m-d');
        $this->toDate = $now->hour >= 7 ? $now->format('Y-m-d') : $now->subDay()->format('Y-m-d');
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedCustomer()
    {
        $this->resetPage();
    }

    public function updatingSelectedWorkCenter()
    {
        $this->resetPage();
    }

    public function updatingFromDate()
    {
        $this->resetPage();
    }

    public function updatingToDate()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Query utama dengan join untuk pengurutan yang efisien
        $validasisQuery = ValidasiWh::query()
            ->select('validasi_wh.*')
            ->join('bon_pipas', 'validasi_wh.bon_pipas_id', '=', 'bon_pipas.id')
            ->with(['bonPipa', 'bonPipa.user', 'user']);
        // Terapkan filter
        if ($this->search) {
            $validasisQuery->where(function($query) {
                $query->where('bon_pipas.no_order', 'like', '%'.$this->search.'%')
                    ->orWhere('bon_pipas.customer', 'like', '%'.$this->search.'%')
                    ->orWhere('bon_pipas.kode_material', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->fromDate) {
            $validasisQuery->whereDate('bon_pipas.tanggal', '>=', $this->fromDate);
        }

        if ($this->toDate) {
            $validasisQuery->whereDate('bon_pipas.tanggal', '<=', $this->toDate);
        }

        if ($this->selectedCustomer) {
            $validasisQuery->where('bon_pipas.customer', $this->selectedCustomer);
        }

        if ($this->selectedWorkCenter) {
            $validasisQuery->where('bon_pipas.work_center', $this->selectedWorkCenter);
        }

        // Handle sorting
        if (str_contains($this->sortField, '.')) {
            // Sorting by related table field (contains table prefix)
            $validasisQuery->orderBy($this->sortField, $this->sortDirection);
        } else {
            // Sorting by main table field
            $validasisQuery->orderBy('validasi_wh.'.$this->sortField, $this->sortDirection);
        }

        $validasis = $validasisQuery->paginate(15);

        // Get filter options (optimized)
        $customers = BonPipa::whereHas('validasiWh')
            ->distinct()
            ->pluck('customer')
            ->filter()
            ->sort()
            ->values();

        $workCenters = BonPipa::whereHas('validasiWh')
            ->distinct()
            ->pluck('work_center')
            ->filter()
            ->sort()
            ->values();

        // Calculate statistics (optimized)
        // Hitung statistik (dioptimalkan)
        // Calculate statistics (optimized)
        $statsQuery = ValidasiWh::query()
            ->selectRaw('COUNT(*) as total_validasi')
            ->selectRaw('SUM(CASE WHEN jam_penyerahan_pipa IS NOT NULL AND jam_pengembalian_pipa IS NOT NULL THEN 1 ELSE 0 END) as selesai')
            ->selectRaw('SUM(CASE WHEN jam_penyerahan_pipa IS NULL THEN 1 ELSE 0 END) as pending_count')
            ->join('bon_pipas', 'validasi_wh.bon_pipas_id', '=', 'bon_pipas.id');
        // Apply the same filters to stats query
        if ($this->fromDate) {
            $statsQuery->whereDate('bon_pipas.tanggal', '>=', $this->fromDate);
        }
        if ($this->toDate) {
            $statsQuery->whereDate('bon_pipas.tanggal', '<=', $this->toDate);
        }
        if ($this->selectedCustomer) {
            $statsQuery->where('bon_pipas.customer', $this->selectedCustomer);
        }
        if ($this->selectedWorkCenter) {
            $statsQuery->where('bon_pipas.work_center', $this->selectedWorkCenter);
        }

        $stats = $statsQuery->first();

        // Calculate total pipa
        $totalPipaQuery = BonPipa::whereHas('validasiWh')
            ->selectRaw('COALESCE(SUM(bon_pipa), 0) as total_pipa');
        if ($this->fromDate) {
            $totalPipaQuery->whereDate('tanggal', '>=', $this->fromDate);
        }
        if ($this->toDate) {
            $totalPipaQuery->whereDate('tanggal', '<=', $this->toDate);
        }
        if ($this->selectedCustomer) {
            $totalPipaQuery->where('customer', $this->selectedCustomer);
        }
        if ($this->selectedWorkCenter) {
            $totalPipaQuery->where('work_center', $this->selectedWorkCenter);
        }

        $totalPipa = $totalPipaQuery->value('total_pipa') ?? 0;

        return view('livewire.validasi-wh.index', [
            'validasis' => $validasis,
            'customers' => $customers,
            'workCenters' => $workCenters,
            'totalValidasi' => $stats->total_validasi ?? 0,
            'selesai' => $stats->selesai ?? 0,
            'pendingCount' => $stats->pending_count ?? 0,
            'totalPipa' => $totalPipa,
        ])->layout('layouts.app');
    }
}