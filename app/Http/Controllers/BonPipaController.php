<?php

namespace App\Http\Controllers;

use App\Models\BonPipa;
use App\Models\DataPipa;
use App\Models\WorkCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BonPipaController extends Controller
{
    public function index()
    {
        $bonPipas = BonPipa::with('user')->latest()->paginate(10);
        return view('bon-pipa.index', compact('bonPipas'));
    }

    public function create()
    {
        $workCenters = WorkCenter::all();
        $dataPipas = DataPipa::all();

        return view('bon-pipa.create', compact('workCenters', 'dataPipas'));
    }

    // Add this new method to get material details
    public function getMaterialDetails($kodeMaterial)
    {
        $dataPipa = DataPipa::where('kode_material', $kodeMaterial)->first();

        if ($dataPipa) {
            return response()->json([
                'success' => true,
                'data' => [
                    'customer' => $dataPipa->customer,
                    'deskripsi' => $dataPipa->deskripsi,
                    'diameter' => $dataPipa->diameter,
                    'tebal' => $dataPipa->tebal,
                    'panjang' => $dataPipa->panjang,
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Material not found'
        ]);
    }

    // Generate full no_order from 6 digit input
    private function generateNoOrder($lastSixDigits)
    {
        // Validate that it's exactly 6 digits
        if (!preg_match('/^\d{6}$/', $lastSixDigits)) {
            throw new \InvalidArgumentException('No order harus 6 digit angka');
        }

        return '500000' . $lastSixDigits;
    }

    public function store(Request $request)
    {
        // Debug: Check what's being sent
        Log::info('Request data: ', $request->all());

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'no_order_suffix' => 'required|string|size:6|regex:/^\d{6}$/',
            'work_center' => 'required|string',
            'digunakan_untuk' => 'required|string',
            'customer' => 'required|string',
            'kode_material' => 'required|string|exists:data_pipas,kode_material',
            'deskripsi' => 'required|string',
            'jam_kerja' => 'required|string',
            'jam_bon_pipa' => 'required|string',
            'jam_penerimaan_pipa' => 'nullable|string',
            'karu_repro' => 'required|string',
            'batch_details' => 'required|array',
            'batch_details.*.no_batch' => 'required|string',
            'batch_details.*.quantity' => 'required|numeric|min:1',
            'batch_details.*.qty_terpakai' => 'nullable|numeric|min:0',
        ]);

        // Generate full no_order
        $validated['no_order'] = $this->generateNoOrder($validated['no_order_suffix']);

        // Remove the suffix from validated data as we don't need to store it
        unset($validated['no_order_suffix']);

        // Check if no_order already exists
        if (BonPipa::where('no_order', $validated['no_order'])->exists()) {
            return back()->withErrors(['no_order_suffix' => 'No order sudah digunakan'])->withInput();
        }

        // Get data pipa details based on kode_material
        $dataPipa = DataPipa::where('kode_material', $validated['kode_material'])->first();

        // Add diameter, tebal, panjang from data_pipas
        $validated['diameter'] = $dataPipa->diameter;
        $validated['tebal'] = $dataPipa->tebal;
        $validated['panjang'] = $dataPipa->panjang;

        // Calculate totals and add sisa_pipa to each batch
        $batchDetails = collect($validated['batch_details'])->map(function($batch) {
            $batch['sisa_pipa'] = max(0, ($batch['quantity'] ?? 0) - ($batch['qty_terpakai'] ?? 0));
            return $batch;
        })->toArray();

        $validated['batch_details'] = $batchDetails;
        $validated['bon_pipa'] = collect($batchDetails)->sum('quantity');

        // Add user_id
        $validated['user_id'] = auth()->id();

        // Create the record
        BonPipa::create($validated);

        return redirect()->route('bon-pipa.index')
            ->with('success', 'Bon pipa berhasil dibuat!');
    }

    public function show(BonPipa $bonPipa)
    {
        return view('bon-pipa.show', compact('bonPipa'));
    }
}