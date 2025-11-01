<?php

namespace App\Http\Controllers;

use App\Models\BonPipa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Routing\Controller as BaseController;

class BonPipaPdfController extends BaseController
{
    public function downloadSingle($bonPipa, Request $request)
    {
        try {
            $record = BonPipa::findOrFail($bonPipa);

            return $this->generatePdfResponse(collect([$record]), 'bon-pipa-' . $bonPipa . '.pdf');
        } catch (\Exception $e) {
            abort(404, 'Data bon pipa tidak ditemukan.');
        }
    }

    public function downloadBulk(Request $request)
    {
        $ids = explode(',', $request->input('ids'));
        $records = BonPipa::whereIn('id', $ids)->get();

        if ($records->isEmpty()) {
            abort(404, 'Data tidak ditemukan.');
        }

        return $this->generatePdfResponse($records, 'bon-pipa-bulk-' . now()->format('Y-m-d') . '.pdf');
    }

    private function generatePdfResponse(Collection $records, string $filename)
    {
        try {
            $data = [
                'title' => 'Data Bon Pipa',
                'records' => $records,
                'date' => now()->format('d-m-Y H:i:s'),
            ];

            $pdf = Pdf::loadView('pdf.bon-pipa', $data)
                ->setPaper('a4', 'landscape')
                ->setOptions([
                    'defaultFont' => 'sans-serif',
                    'isRemoteEnabled' => true,
                    'isHtml5ParserEnabled' => true,
                ]);

            return $pdf->stream($filename);
        } catch (\Exception $e) {
            abort(500, 'Error generating PDF: ' . $e->getMessage());
        }
    }
}
