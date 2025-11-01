<?php

namespace App\Http\Livewire\BonPipa;

use App\Models\BonPipa;
use App\Models\WorkCenter;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $searchTerm = '';
    public $dariTanggal;
    public $sampaiTanggal;
    public $workCenter = '';
    public $customer = '';
    public $penggunaan = '';
    public $sortField = 'tanggal';
    public $sortDirection = 'desc';
    public $perPage = 10;

    public function mount()
    {
        // Cegah role User WH mengakses halaman ini
        if (Auth::user()->hasRole('User WH')) {
            abort(403, 'Anda tidak diizinkan mengakses halaman ini.');
        }

        $now = now();
        $today7am = Carbon::today()->setHour(7)->setMinute(0)->setSecond(0);

        // Set tanggal awal berdasarkan waktu sekarang dan jam 7 pagi
        $this->dariTanggal = $now->lt($today7am)
            ? $now->subDay()->format('Y-m-d')
            : $now->format('Y-m-d');

        $this->sampaiTanggal = $now->format('Y-m-d');
    }

    // Reset halaman ketika filter berubah
    public function updatingSearchTerm()     { $this->resetPage(); }
    public function updatingWorkCenter()     { $this->resetPage(); }
    public function updatingCustomer()       { $this->resetPage(); }
    public function updatingPenggunaan()     { $this->resetPage(); }

    public function sortBy($field)
    {
        // Ubah arah sorting jika field yang sama diklik
        $this->sortDirection = $this->sortField === $field
            ? ($this->sortDirection === 'asc' ? 'desc' : 'asc')
            : 'asc';

        $this->sortField = $field;
    }

    public function deleteBonPipa($id)
    {
        // Pastikan user memiliki izin hapus
        abort_unless(Auth::user()->can('bon-pipa.delete'), 403);

        $bonPipa = BonPipa::findOrFail($id);
        $bonPipa->delete();

        // Tampilkan pesan sukses
        $this->dispatchBrowserEvent('show-message', [
            'type' => 'success',
            'title' => 'Berhasil',
            'text' => 'Data Bon Pipa berhasil dihapus!'
        ]);
    }

    public function confirmDelete($id)
    {
        // Tampilkan dialog konfirmasi hapus
        $this->dispatchBrowserEvent('show-confirm-dialog', [
            'title' => 'Hapus Data',
            'text' => 'Anda yakin ingin menghapus data ini?',
            'type' => 'warning',
            'confirmText' => 'Ya, Hapus',
            'eventName' => 'deleteBonPipa',
            'id' => $id
        ]);
    }

    public function clearFilters()
    {
        // Reset semua filter dan kembali ke halaman pertama
        $this->reset(['searchTerm', 'workCenter', 'customer', 'penggunaan']);
        $this->resetPage();
    }

    public function render()
    {
        // Ambil data untuk dropdown filter
        $workCenters = WorkCenter::pluck('work_center', 'work_center')->toArray();
        $customers = BonPipa::distinct()->pluck('customer')->toArray();

        // Opsi penggunaan yang tersedia
        $penggunaanOptions = [
            'Cutting' => 'Cutting',
            'Packing' => 'Packing',
            'Deburing' => 'Deburing',
            'Endbrushing' => 'Endbrushing',
            'Swaging' => 'Swaging',
            'Repair' => 'Repair',
        ];

        // Query data bon pipa dengan filter dan sorting
        $bonPipas = BonPipa::query()
            ->with(['user', 'validasiWH.user'])
            ->when($this->searchTerm, fn($query) =>
                $query->where(function ($q) {
                    $q->where('no_order', 'like', '%' . $this->searchTerm . '%')
                      ->orWhere('kode_material', 'like', '%' . $this->searchTerm . '%')
                      ->orWhere('deskripsi', 'like', '%' . $this->searchTerm . '%')
                      ->orWhere('customer', 'like', '%' . $this->searchTerm . '%');
                })
            )
            ->when($this->dariTanggal, fn($q) => $q->whereDate('tanggal', '>=', $this->dariTanggal))
            ->when($this->sampaiTanggal, fn($q) => $q->whereDate('tanggal', '<=', $this->sampaiTanggal))
            ->when($this->workCenter, fn($q) => $q->where('work_center', $this->workCenter))
            ->when($this->customer, fn($q) => $q->where('customer', $this->customer))
            ->when($this->penggunaan, fn($q) => $q->where('digunakan_untuk', $this->penggunaan))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        // Cek izin hapus untuk user saat ini
        $canDelete = Auth::user()->can('bon-pipa.delete');

        return view('livewire.bon-pipa.index', [
            'bonPipas' => $bonPipas,
            'workCenters' => $workCenters,
            'customers' => $customers,
            'penggunaanOptions' => $penggunaanOptions,
            'canDelete' => $canDelete,
        ])->layout('components.app-layout');
    }
}
