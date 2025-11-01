<?php

namespace App\Exports;

use App\Models\BonPipa;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\FromCollection;

class BonPipaExport implements FromCollection, WithMapping, WithHeadings, WithStyles, WithColumnWidths, ShouldAutoSize, WithTitle
{
    protected $selectedIds = null;

    public function __construct($selectedIds = null)
    {
        $this->selectedIds = $selectedIds;
    }

    public function collection()
    {
        $query = BonPipa::with(['user', 'validasiWH.user'])
            ->orderBy('tanggal', 'desc');

        if ($this->selectedIds) {
            $query->whereIn('id', $this->selectedIds);
        }

        return $query->get();
    }

    public function map($bonPipa): array
    {
        // Calculate totals
        $bonPipaTotal = 0;
        $pipaTerpakaiTotal = 0;
        $sisaPipaTotal = 0;
        $actReturnTotal = 0;

        if (!empty($bonPipa->batch_details)) {
            $bonPipaTotal = collect($bonPipa->batch_details)->sum('quantity');
            $pipaTerpakaiTotal = collect($bonPipa->batch_details)->sum('qty_terpakai');
            $sisaPipaTotal = collect($bonPipa->batch_details)->sum(function ($batch) {
                $quantity = $batch['quantity'] ?? 0;
                $terpakai = $batch['qty_terpakai'] ?? 0;
                return max(0, $quantity - $terpakai);
            });
        } else {
            $bonPipaTotal = $bonPipa->bon_pipa ?? 0;
            $pipaTerpakaiTotal = $bonPipa->pipa_terpakai ?? 0;
            $sisaPipaTotal = $bonPipa->sisa_pipa ?? 0;
        }

        if ($bonPipa->validasiWH) {
            $actReturnData = $bonPipa->validasiWH->act_return_pipa;
            if (!empty($actReturnData)) {
                if (is_string($actReturnData)) {
                    $actReturnData = json_decode($actReturnData, true);
                }
                $actReturnTotal = is_array($actReturnData)
                    ? collect($actReturnData)->sum('quantity')
                    : $actReturnData;
            }
        }

        // Format dates and times
        $tanggal = $bonPipa->tanggal ? \Carbon\Carbon::parse($bonPipa->tanggal)->format('d/m/Y') : '';
        $jamPenyerahan = $bonPipa->validasiWH && $bonPipa->validasiWH->jam_penyerahan_pipa
            ? \Carbon\Carbon::parse($bonPipa->validasiWH->jam_penyerahan_pipa)->format('H:i')
            : '';
        $jamPenerimaan = $bonPipa->jam_penerimaan_pipa
            ? \Carbon\Carbon::parse($bonPipa->jam_penerimaan_pipa)->format('H:i')
            : '';
        $jamPengembalian = $bonPipa->validasiWH && $bonPipa->validasiWH->jam_pengembalian_pipa
            ? \Carbon\Carbon::parse($bonPipa->validasiWH->jam_pengembalian_pipa)->format('H:i')
            : '';

        return [
            $tanggal,
            $bonPipa->no_order,
            $bonPipa->customer,
            $bonPipa->work_center,
            $bonPipa->kode_material,
            $bonPipa->deskripsi,
            $bonPipaTotal,
            $pipaTerpakaiTotal,
            $sisaPipaTotal,
            $actReturnTotal,
            $jamPenyerahan,
            $jamPenerimaan,
            $jamPengembalian,
            $bonPipa->digunakan_untuk,
            $bonPipa->jam_kerja,
            $bonPipa->user->name ?? '',
            $bonPipa->validasiWH->user->name ?? '',
            $bonPipa->karu_repro,
            $bonPipa->keterangan,
        ];
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'No Order',
            'Customer',
            'Work Center',
            'Kode Material',
            'Ukuran',
            'Bon Pipa',
            'Terpakai',
            'Sisa',
            'Act Return',
            'Jam Penyerahan',
            'Jam Penerimaan Repro',
            'Jam Pengembalian',
            'Penggunaan',
            'Jam Kerja',
            'PIC Repro',
            'Operator WH',
            'Karu Repro',
            'Catatan',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15, // Tanggal
            'B' => 15, // No Order
            'C' => 20, // Customer
            'D' => 15, // Work Center
            'E' => 20, // Kode Material
            'F' => 30, // Ukuran
            'G' => 10, // Bon Pipa
            'H' => 10, // Terpakai
            'I' => 10, // Sisa
            'J' => 10, // Act Return
            'S' => 40, // Catatan
        ];
    }

    public function title(): string
    {
        return 'Bon Pipa Records';
    }
}
