<?php

namespace App\Http\Livewire\ValidasiWh;

use Livewire\Component;
use App\Models\ValidasiWh;
use Illuminate\Support\Facades\Auth;

class Edit extends Component
{
    public $validasiWhId;
    public $bon_pipa_id;
    public $jam_penyerahan_pipa;
    public $jam_pengembalian_pipa;
    public $act_return_pipa = [];
    public $karu_wh;
    public $user_id;

    public $validasiWh;
    public $bonPipa;

    protected $rules = [
        'jam_penyerahan_pipa' => 'required',
        'jam_pengembalian_pipa' => 'nullable',
        'act_return_pipa.*.no_batch' => 'required',
        'act_return_pipa.*.quantity' => 'required|numeric|min:0',
        'karu_wh' => 'required',
    ];

    protected $messages = [
        'jam_penyerahan_pipa.required' => 'Jam penyerahan pipa wajib diisi.',
        'act_return_pipa.*.quantity.required' => 'Jumlah pengembalian wajib diisi.',
        'act_return_pipa.*.quantity.numeric' => 'Jumlah pengembalian harus berupa angka.',
        'act_return_pipa.*.quantity.min' => 'Jumlah pengembalian tidak boleh kurang dari 0.',
        'karu_wh.required' => 'Kepala Regu Warehouse wajib dipilih.',
    ];

    public function mount($id)
    {
        $this->validasiWhId = $id;
        $this->validasiWh = ValidasiWh::with('bonPipa')->findOrFail($id);
        $this->bonPipa = $this->validasiWh->bonPipa;

        $this->bon_pipa_id = $this->validasiWh->bon_pipa_id;
        $this->jam_penyerahan_pipa = $this->validasiWh->jam_penyerahan_pipa;
        $this->jam_pengembalian_pipa = $this->validasiWh->jam_pengembalian_pipa;
        $this->karu_wh = $this->validasiWh->karu_wh;
        $this->user_id = $this->validasiWh->user_id ?? Auth::id();

        $this->loadBatchDetails();
    }

    public function loadBatchDetails()
    {
        if (!$this->bonPipa) return;

        $batchDetails = $this->bonPipa->batch_details;
        if (is_string($batchDetails)) {
            $batchDetails = json_decode($batchDetails, true);
        }

        if (empty($batchDetails) || !is_array($batchDetails)) {
            return;
        }

        $existingReturnData = $this->validasiWh->act_return_pipa ?? [];
        if (is_string($existingReturnData)) {
            $existingReturnData = json_decode($existingReturnData, true);
        }

        $this->act_return_pipa = collect($batchDetails)->map(function ($item) use ($existingReturnData) {
            $existingItem = collect($existingReturnData)
                ->firstWhere('no_batch', $item['no_batch'] ?? 'Tidak diketahui');

            return [
                'no_batch' => $item['no_batch'] ?? 'Tidak diketahui',
                'bon_quantity' => $item['quantity'] ?? 0,
                'quantity' => $existingItem['quantity'] ?? null,
            ];
        })->toArray();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        $this->validate();

        $this->validasiWh->update([
            'jam_penyerahan_pipa' => $this->jam_penyerahan_pipa,
            'jam_pengembalian_pipa' => $this->jam_pengembalian_pipa,
            'act_return_pipa' => $this->act_return_pipa,
            'karu_wh' => $this->karu_wh,
            'user_id' => $this->user_id,
        ]);

        session()->flash('message', 'Validasi warehouse berhasil diperbarui!');
        return redirect()->route('validasi-wh.index');
    }

    public function cancel()
    {
        return redirect()->route('validasi-wh.index');
    }

    public function render()
    {
        $karuOptions = [
            'Iwan Setiawan' => 'Iwan Setiawan',
            'Suharman' => 'Suharman',
            'Nasoka' => 'Nasoka',
            'Situsin' => 'Situsin',
            'Trisno Waluyo' => 'Trisno Waluyo',
            'Mulyono' => 'Mulyono',
        ];

        return view('livewire.validasi-wh.edit', [
            'karuOptions' => $karuOptions,
        ])->layout('components.app-layout');
        }
    }
