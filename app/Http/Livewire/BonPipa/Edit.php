<?php

namespace App\Http\Livewire\BonPipa;

use App\Models\BonPipa;
use App\Models\DataPipa;
use App\Models\WorkCenter;
use Livewire\Component;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class Edit extends Component
{
    public $bonPipaId;

    // Field yang dikunci (hanya baca dalam mode edit)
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
    public $karu_repro;
    public $keterangan;

    // Field yang dapat diedit
    public $jam_penerimaan_pipa;
    public $batch_details = [];

    // Field yang dikalkulasi
    public $bon_pipa = 0;

    // Flag mode
    public $isEditing = true;

    protected $rules = [
        'jam_penerimaan_pipa' => 'nullable|date_format:H:i',
        'batch_details' => 'array',
        'batch_details.*.qty_terpakai' => 'nullable|numeric|min:0',
    ];

    protected $messages = [
        'batch_details.*.qty_terpakai.numeric' => 'Pipa terpakai harus berupa angka',
        'batch_details.*.qty_terpakai.min' => 'Pipa terpakai minimal 0',
    ];

    public function mount(BonPipa $bonPipa)
    {
        // Periksa izin akses sebelum melakukan apapun
        $this->checkReproUserAccess();

        try {
            $this->bonPipaId = $bonPipa->id;

            $this->loadLockedFields($bonPipa);
            $this->loadEditableFields($bonPipa);

            Log::info('Loaded batch details:', ['batch_details' => $this->batch_details]);

            $this->calculateTotals();
        } catch (\Exception $e) {
            Log::error('Error in Edit mount: ' . $e->getMessage());
            session()->flash('error', 'Terjadi kesalahan saat memuat data: ' . $e->getMessage());
            return redirect()->route('bon-pipa.index');
        }
    }

    /**
     * Memeriksa apakah user saat ini adalah User Repro
     * Jika bukan, akan diarahkan ke halaman index dengan pesan error
     */
    private function checkReproUserAccess()
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'Anda harus login untuk mengakses halaman ini.');
        }

        // Pastikan hanya User Repro atau super_admin yang bisa akses
        if (!$user->hasRole('User Repro') && !$user->hasRole('super_admin')) {
            session()->flash('error', 'Hanya User Repro atau super_admin yang memiliki akses untuk mengedit Bon Pipa.');
            redirect()->route('bon-pipa.index');
        }
    }

    /**
     * Memeriksa apakah user saat ini dapat mengedit
     */
    public function canEdit()
    {
        $user = Auth::user();
        return $user && ($user->hasRole('User Repro') || $user->hasRole('super_admin'));
    }


    private function loadLockedFields(BonPipa $bonPipa)
    {
        $this->tanggal = $bonPipa->tanggal instanceof \Carbon\Carbon
            ? $bonPipa->tanggal->format('Y-m-d')
            : $bonPipa->tanggal;

        $this->no_order = str_starts_with($bonPipa->no_order, '500000')
            ? substr($bonPipa->no_order, 6)
            : $bonPipa->no_order;

        $this->work_center = $bonPipa->work_center;
        $this->digunakan_untuk = $bonPipa->digunakan_untuk;
        $this->customer = $bonPipa->customer;
        $this->kode_material = $bonPipa->kode_material;
        $this->deskripsi = $bonPipa->deskripsi;
        $this->diameter = $bonPipa->diameter;
        $this->tebal = $bonPipa->tebal;
        $this->panjang = $bonPipa->panjang;
        $this->jam_kerja = $bonPipa->jam_kerja;
        $this->jam_bon_pipa = $bonPipa->jam_bon_pipa;
        $this->karu_repro = $bonPipa->karu_repro;
        $this->keterangan = $bonPipa->keterangan;
    }

    private function loadEditableFields(BonPipa $bonPipa)
    {
        $this->jam_penerimaan_pipa = $bonPipa->jam_penerimaan_pipa;

        if (is_string($bonPipa->batch_details)) {
            $decoded = json_decode($bonPipa->batch_details, true);
            $this->batch_details = is_array($decoded) ? $decoded : [];
        } elseif (is_array($bonPipa->batch_details)) {
            $this->batch_details = $bonPipa->batch_details;
        } else {
            $this->batch_details = [];
        }

        foreach ($this->batch_details as &$batch) {
            if (!isset($batch['qty_terpakai'])) {
                $batch['qty_terpakai'] = null;
            }
            if (!isset($batch['qty_sisa'])) {
                $batch['qty_sisa'] = null;
            }
        }
    }

    public function calculateTotals()
    {
        $this->bon_pipa = collect($this->batch_details)->sum(function ($batch) {
            return (float) ($batch['quantity'] ?? 0);
        });

        foreach ($this->batch_details as &$batch) {
            $quantity = (float) ($batch['quantity'] ?? 0);
            $qtyTerpakai = (float) ($batch['qty_terpakai'] ?? 0);
            $batch['qty_sisa'] = $quantity - $qtyTerpakai;
        }
    }

    public function updatedBatchDetails()
    {
        if (!$this->canEdit()) {
            $this->addError('permission', 'Hanya User Repro yang dapat mengubah data ini.');
            return;
        }

        $this->calculateTotals();

        foreach ($this->batch_details as $i => &$batch) {
            $quantity = (float) ($batch['quantity'] ?? 0);
            $qtyTerpakai = (float) ($batch['qty_terpakai'] ?? 0);

            if ($qtyTerpakai > $quantity) {
                $batch['qty_terpakai'] = $quantity;
                $this->addError(
                    "batch_details.{$i}.qty_terpakai",
                    "Pipa terpakai tidak boleh melebihi quantity ({$quantity})"
                );
            }
        }
    }

    public function update()
    {
        if (!$this->canEdit()) {
            session()->flash('error', 'Hanya User Repro yang dapat mengubah data ini.');
            return;
        }

        try {
            if (!empty($this->jam_penerimaan_pipa)) {
                $time = \DateTime::createFromFormat('H:i', $this->jam_penerimaan_pipa);
                if ($time) {
                    $this->jam_penerimaan_pipa = $time->format('H:i');
                } else {
                    $this->jam_penerimaan_pipa = null;
                }
            }

            $this->validate();

            $updateData = [
                'jam_penerimaan_pipa' => $this->jam_penerimaan_pipa,
                'batch_details' => json_encode($this->batch_details)
            ];

            $bonPipa = BonPipa::find($this->bonPipaId);

            if (!$bonPipa) {
                session()->flash('error', 'Data Bon Pipa tidak ditemukan.');
                return redirect()->route('bon-pipa.index');
            }

            $bonPipa->update($updateData);

            session()->flash('message', 'Data Bon Pipa berhasil diperbarui.');
            return redirect()->route('bon-pipa.show', $bonPipa);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error in Edit:', $e->errors());
            throw $e;
        } catch (\Exception $e) {
            Log::error('Update Error: ' . $e->getMessage());
            session()->flash('error', 'Terjadi kesalahan saat menyimpan: ' . $e->getMessage());
        }
    }

    public function isFieldEditable($fieldName)
    {
        $editableFields = ['jam_penerimaan_pipa'];
        return in_array($fieldName, $editableFields) && $this->isEditing && $this->canEdit();
    }

    public function isBatchQtyTerpakaiEditable()
    {
        return $this->isEditing && $this->canEdit();
    }

    public function getTotalTerpakai()
    {
        return collect($this->batch_details)->sum(function ($batch) {
            return (float) ($batch['qty_terpakai'] ?? 0);
        });
    }

    public function getTotalSisa()
    {
        return collect($this->batch_details)->sum(function ($batch) {
            return (float) ($batch['qty_sisa'] ?? 0);
        });
    }

    public function render()
    {
        // Periksa lagi izin sebelum render
        if (!$this->canEdit()) {
            return view('livewire.unauthorized')->layout('layouts.app');
        }

        $workCenters = WorkCenter::all()->pluck('work_center')->toArray();

        $penggunaanOptions = [
            'Cutting' => 'Cutting',
            'Packing' => 'Packing',
            'Deburing' => 'Deburing',
            'Endbrushing' => 'Endbrushing',
            'Swaging' => 'Swaging',
            'Repair' => 'Repair',
        ];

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

        $materials = DataPipa::all();

        return view('livewire.bon-pipa.edit', compact(
            'workCenters',
            'penggunaanOptions',
            'jamKerjaOptions',
            'karuOptions',
            'materials'
        ))->layout('layouts.app');
    }
}