<?php

namespace App\Http\Livewire\BonPipa;

use Carbon\Carbon;
use App\Models\BonPipa;
use Livewire\Component;
use App\Models\DataPipa;
use App\Models\WorkCenter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $tanggal;
    public $no_order;
    public $work_center;
    public $digunakan_untuk;
    public $customer;
    public $kode_material;
    public $deskripsi;
    public $diameter;
    public $tebal;
    public $panjang;
    public $jam_kerja;
    public $jam_bon_pipa;
    public $jam_penerimaan_pipa;
    public $karu_repro;
    public $keterangan;
    public $batch_details = [];
    public $bon_pipa = 0;
    public $user_id;

    public $penggunaanOptions = [
        'Cutting' => 'Cutting',
        'Packing' => 'Packing',
        'Deburing' => 'Deburing',
        'Endbrushing' => 'Endbrushing',
        'Swaging' => 'Swaging',
        'Repair' => 'Repair',
    ];

    public $jamKerjaOptions = [
        '07:00 - 15:00' => '07:00 - 15:00 (Shift 1 Normal)',
        '15:00 - 23:00' => '15:00 - 23:00 (Shift 2 Normal)',
        '23:00 - 07:00' => '23:00 - 07:00 (Shift 3 Normal)',
        '07:00 - 12.00' => '07:00 - 12.00 (Setengah Hari)',
        '13:00 - 18.00' => '13:00 - 18.00 (Setengah Hari)',
        '18:00 - 23.00' => '18:00 - 23.00 (Setengah Hari)',
        '07:00 - 18:00' => '07:00 - 18:00 (Shift 1 Panjang)',
        '18:00 - 07:00' => '18:00 - 07:00 (Shift 2 Panjang)',
    ];

    public $karuOptions = [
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

    protected $rules = [
        'tanggal' => 'required|date',
        'no_order' => 'required|string|max:10',
        'work_center' => 'required|string',
        'digunakan_untuk' => 'required|string',
        'customer' => 'required|string',
        'kode_material' => 'required|string|exists:data_pipas,kode_material',
        'deskripsi' => 'required|string',
        'diameter' => 'nullable|numeric',
        'tebal' => 'nullable|numeric',
        'panjang' => 'nullable|numeric',
        'jam_kerja' => 'required|string',
        'jam_bon_pipa' => 'required|string',
        'karu_repro' => 'required|string',
        'user_id' => 'required|integer',
        'batch_details' => 'required|array|min:1',
        'batch_details.*.no_batch' => 'required|string',
        'batch_details.*.quantity' => 'required|numeric|min:1',
    ];

    protected $messages = [
        'tanggal.required' => 'Tanggal harus diisi',
        'no_order.required' => 'No Order harus diisi',
        'work_center.required' => 'Work Center harus diisi',
        'digunakan_untuk.required' => 'Penggunaan harus diisi',
        'customer.required' => 'Customer harus diisi',
        'kode_material.required' => 'Kode Material harus diisi',
        'kode_material.exists' => 'Kode Material tidak ditemukan',
        'deskripsi.required' => 'Deskripsi harus diisi',
        'jam_kerja.required' => 'Jam Kerja harus diisi',
        'karu_repro.required' => 'Kepala Regu Reproduksi harus diisi',
        'batch_details.*.no_batch.required' => 'No Batch harus diisi',
        'batch_details.*.quantity.required' => 'Quantity harus diisi',
        'batch_details.*.quantity.numeric' => 'Quantity harus berupa angka',
        'batch_details.*.quantity.min' => 'Quantity minimal 1',
    ];

    public function mount()
    {
        // Check if user has WH role and deny access
        $this->checkUserAccess();

        $this->user_id = auth()->id();
        $this->tanggal = $this->getCurrentDate();
        $this->jam_bon_pipa = now()->format('H:i');

        // Ensure batch_details is always an array
        if (is_string($this->batch_details)) {
            $decoded = json_decode($this->batch_details, true);
            $this->batch_details = is_array($decoded) ? $decoded : [];
        } elseif (!is_array($this->batch_details)) {
            $this->batch_details = [];
        }

        $this->calculateTotals();
    }

    private function checkUserAccess()
    {
        $user = Auth::user();

        // Check if user has WH role or specific permission
        if ($user->hasRole('User WH') || $user->role === 'WH' || $user->department === 'WH') {
            abort(403, 'Anda tidak memiliki akses untuk membuat Bon Pipa.');
        }
    }

    private function getCurrentDate()
    {
        $now = now();
        $today7am = Carbon::today()->setHour(7)->setMinute(0)->setSecond(0);

        if ($now->lt($today7am)) {
            return $now->subDay()->format('Y-m-d');
        }

        return $now->format('Y-m-d');
    }

    public function addBatch()
    {
        $this->checkUserAccess(); // Additional check

        $this->batch_details[] = [
            'no_batch' => '',
            'quantity' => '',
            'qty_terpakai' => null,
            'qty_sisa' => null
        ];
        $this->calculateTotals();
    }

    public function removeBatch($index)
    {
        $this->checkUserAccess(); // Additional check

        unset($this->batch_details[$index]);
        $this->batch_details = array_values($this->batch_details);
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        // Ensure batch_details is always an array before foreach/collect
        $batchDetails = $this->batch_details;
        if (is_string($batchDetails)) {
            $batchDetails = json_decode($batchDetails, true);
        }
        if (!is_array($batchDetails)) {
            $batchDetails = [];
        }
        $this->bon_pipa = collect($batchDetails)
            ->sum(function ($batch) {
                return is_numeric($batch['quantity']) ? (float)$batch['quantity'] : 0;
            });
    }

    public function updatedKodeMaterial($value)
    {
        if ($value) {
            $pipa = DataPipa::where('kode_material', $value)->first();
            if ($pipa) {
                $this->deskripsi = $pipa->deskripsi;
                $this->diameter = $pipa->diameter;
                $this->tebal = $pipa->tebal;
                $this->panjang = $pipa->panjang;
                $this->customer = $pipa->customer;
            }
        } else {
            $this->deskripsi = '';
            $this->diameter = '';
            $this->tebal = '';
            $this->panjang = '';
            $this->customer = '';
        }
    }

    public function updatedBatchDetails()
    {
        $this->calculateTotals();
    }

    public function updateMaterialDetails()
    {
        $this->updatedKodeMaterial($this->kode_material);
    }

    public function store()
    {
        try {
            $this->checkUserAccess(); // Check access before storing

            $validatedData = $this->validate();

            Log::info('Validated Data:', $validatedData);

            $validatedData['no_order'] = '500000' . (string)$validatedData['no_order'];
            $validatedData['bon_pipa'] = $this->bon_pipa;
            $validatedData['jam_bon_pipa'] = $this->jam_bon_pipa;
            $validatedData['batch_details'] = json_encode($this->batch_details);

            Log::info('Final Data for Save:', $validatedData);

            $bonPipa = BonPipa::create($validatedData);

            if ($bonPipa) {
                session()->flash('message', 'Data Bon Pipa berhasil disimpan.');
                return redirect()->route('bon-pipa.show', $bonPipa);
            } else {
                session()->flash('error', 'Gagal menyimpan data.');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error:', $e->errors());
            throw $e;
        } catch (\Exception $e) {
            Log::error('Save Error: ' . $e->getMessage());
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $workCenters = WorkCenter::all();

        $penggunaanOptions = [
            'Cutting' => 'Cutting',
            'Packing' => 'Packing',
            'Deburing' => 'Deburing',
            'Endbrushing' => 'Endbrushing',
            'Swaging' => 'Swaging',
            'Repair' => 'Repair',
        ];

        $materials = DataPipa::all();

        $jamKerjaOptions = [
            '07:00 - 15:00' => '07:00 - 15:00 (Shift 1 Normal)',
            '15:00 - 23:00' => '15:00 - 23:00 (Shift 2 Normal)',
            '23:00 - 07:00' => '23:00 - 07:00 (Shift 3 Normal)',
            '07:00 - 12.00' => '07:00 - 12.00 (Setengah Hari)',
            '13:00 - 18.00' => '13:00 - 18.00 (Setengah Hari)',
            '18:00 - 23.00' => '18:00 - 23.00 (Setengah Hari)',
            '07:00 - 18:00' => '07:00 - 18:00 (Shift 1 Panjang)',
            '18:00 - 07:00' => '18:00 - 07:00 (Shift 2 Panjang)',
        ];

        $karuOptions = [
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

        return view('livewire.bon-pipa.create', compact('workCenters', 'penggunaanOptions', 'materials', 'jamKerjaOptions', 'karuOptions'))
            ->layout('components.app-layout');
    }
}