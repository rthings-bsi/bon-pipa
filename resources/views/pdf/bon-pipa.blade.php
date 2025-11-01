<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pipe Request Form</title>
    <style>
        /* Global Styles */
        @page {
            margin: 0.5cm;
            padding: 0;
            font-size: 12px;
            line-height: 1.5;
            size: a4;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
            position: relative;
            width: 100%;
            margin: 0 auto;
            padding: 0;
            box-sizing: border-box;
        }

        .container {
            width: 95%;
            margin: 0 auto;
            border: 1px solid #000;
            padding: 15px;
            box-sizing: border-box;
            background-color: #fff;
            position: relative;
        }

        /* Header Styles */
        .header h1 {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
            text-decoration: underline;
            letter-spacing: 1px;
        }

        .header h2 {
            text-align: center;
            font-size: 14px;
            margin-top: 0;
            margin-bottom: 20px;
            font-weight: normal;
        }

        /* Grid Layout */
        .grid {
            display: table;
            width: 100%;
            border-spacing: 0;
        }

        .grid > div {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        /* Info Panels */
        .info-panel {
            border: 1px solid #000;
            padding: 10px 15px;
            margin-bottom: 15px;
        }

        .info-panel p {
            margin: 5px 0;
        }

        .label {
            font-weight: 500;
            min-width: 180px;
            display: inline-block;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 10px;
            table-layout: fixed;
        }

        th, td {
            border: 1px solid #000;
            padding: 4px 5px;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
        }

        /* Column widths */
        th:nth-child(1), td:nth-child(1) { width:4%; }    /* No. */
        th:nth-child(2), td:nth-child(2) { width: 10%; }   /* No. Batch */
        th:nth-child(3), td:nth-child(3) { width: 8%; }    /* Quantity */
        th:nth-child(4), td:nth-child(4) { width: 20%; }   /* Kode Material */
        th:nth-child(5), td:nth-child(5) { width: 6%; }    /* Diameter */
        th:nth-child(6), td:nth-child(6) { width: 6%; }    /* Tebal */
        th:nth-child(7), td:nth-child(7) { width: 8%; }    /* Panjang */
        th:nth-child(8), td:nth-child(8) { width: 8%; }    /* Bon */
        th:nth-child(9), td:nth-child(9) { width: 8%; }    /* Pakai */
        th:nth-child(10), td:nth-child(10) { width: 8%; }  /* Sisa */
        th:nth-child(11), td:nth-child(11) { width: 15%; } /* Keterangan */

        /* Signatures Section */
        .signatures {
            display: table;
            width: 100%;
            margin-top: 30px;
            border-spacing: 5px;
        }

        .signature-box {
            display: table-cell;
            width: 25%;
            text-align: center;
            vertical-align: top;
            padding: 5px;
        }

        .signature-title {
            font-weight: bold;
            margin-bottom: 2px;
        }

        /* Utility Classes */
        .font-bold { font-weight: bold; }
        .italic { font-style: italic; }
        .text-center { text-align: center; }

        /* Checkbox styling */
        .checkbox-item { line-height: 2; }
        .checkbox {
            margin-right: 8px;
            position: relative;
            top: 2px;
        }

        /* Signature line */
        .signature-line {
            margin-top: 30px;
            margin-bottom: 5px;
        }

        /* Logo styling */
        .logo {
            text-align: left;
            margin-bottom: 10px;
        }

        .logo img {
            height: 50px;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Logo placement (commented out) --}}
        {{-- <div class="logo">
            <img src="{{ public_path('images/logo.png') }}" alt="Logo Perusahaan">
        </div> --}}

        <div class="header">
            <h1>BON PERMINTAAN PIPA (RESERVATION)</h1>
            <h2>(PIPE REQUEST FORM) (RESERVATION)</h2>
        </div>

        <div class="info-panel">
            <div class="grid">
                <div>
                    <p><span class="label">TANGGAL (DATE)</span>: {{ \Carbon\Carbon::parse($records->first()->tanggal)->format('d F Y') }}</p>
                    <p><span class="label">MESIN NO. (MACHINE)</span>: {{ $records->first()->work_center }}</p>
                    @php
                        $jam_kerja = trim($records->first()->jam_kerja ?? '');
                        $shift = '';

                        // Convert all formats to consistent format for comparison
                        $jam_kerja_clean = str_replace([' ', '.'], ['', ':'], strtolower($jam_kerja));

                        if (strpos($jam_kerja_clean, '07:00-15:00') !== false || strpos($jam_kerja_clean, '0700-1500') !== false) {
                            $shift = 'I (Normal)';
                        } elseif (strpos($jam_kerja_clean, '15:00-23:00') !== false || strpos($jam_kerja_clean, '1500-2300') !== false) {
                            $shift = 'II (Normal)';
                        } elseif (strpos($jam_kerja_clean, '23:00-07:00') !== false || strpos($jam_kerja_clean, '2300-0700') !== false) {
                            $shift = 'III (Normal)';
                        } elseif (strpos($jam_kerja_clean, '07:00-18:00') !== false || strpos($jam_kerja_clean, '0700-1800') !== false) {
                            $shift = 'I (Long Shift)';
                        } elseif (strpos($jam_kerja_clean, '18:00-07:00') !== false || strpos($jam_kerja_clean, '1800-0700') !== false) {
                            $shift = 'II (Long Shift)';
                        } elseif (strpos($jam_kerja_clean, '07:00-12:00') !== false || strpos($jam_kerja_clean, '0700-1200') !== false) {
                            $shift = 'I (Setengah Hari)';
                        } elseif (strpos($jam_kerja_clean, '13:00-18:00') !== false || strpos($jam_kerja_clean, '1300-1800') !== false) {
                            $shift = 'II (Setengah Hari)';
                        } elseif (strpos($jam_kerja_clean, '18:00-23:00') !== false || strpos($jam_kerja_clean, '1800-2300') !== false) {
                            $shift = 'II (Setengah Hari)';
                        }
                    @endphp
                    <p><span class="label">SHIFT (SHIFT)</span>: {{ $shift }}</p>
                    <p><span class="label">CUSTOMER (CUSTOMER)</span>: {{ $records->first()->customer }}</p>
                </div>
                <div>
                    <p><span class="label">PLANT (PLANT)</span>: 1105</p>
                    <p><span class="label">NO ORDER (ORDER NUMBER)</span>: {{ $records->first()->no_order }}</p>
                    <p><span class="label">JAM KERJA (WORK HOUR)</span>: {{ $records->first()->jam_kerja }}</p>
                </div>
            </div>
        </div>

        <div>
            <p class="font-bold">Digunakan Untuk <span class="italic">(Used to)</span> :</p>
            <div class="grid">
                <div>
                    <p class="checkbox-item">
                        <input type="checkbox" class="checkbox" {{ $records->first()->digunakan_untuk == 'Cutting' ? 'checked' : '' }}>
                        Potong Pipa <span class="italic">(Pipe Cutting)</span>
                    </p>
                    <p class="checkbox-item">
                        <input type="checkbox" class="checkbox" {{ $records->first()->digunakan_untuk == 'Packing' ? 'checked' : '' }}>
                        Marking & Packing <span class="italic">(Marking & Packing)</span>
                    </p>
                    <p class="checkbox-item">
                        <input type="checkbox" class="checkbox" {{ !in_array($records->first()->digunakan_untuk, ['Cutting', 'Packing']) ? 'checked' : '' }}>
                        Lain - Lain <span class="italic">(Others)</span>:
                        @if(!in_array($records->first()->digunakan_untuk, ['Cutting', 'Packing']))
                            <span class="font-bold">{{ $records->first()->digunakan_untuk }}</span>
                        @endif
                    </p>
                </div>
                <div>
                    <p>Jam Bon Pipa <span class="italic">(Pipe Request Hour)</span>:
                       <span class="font-bold">{{ $records->first()->jam_bon_pipa ? \Carbon\Carbon::parse($records->first()->jam_bon_pipa)->format('H:i') : '' }}</span>
                    </p>
                    <p>Jam Penyerahan Pipa <span class="italic">(Pipe Supply Hour)</span>:
                       <span class="font-bold">{{ optional($records->first()->validasiWh)->jam_penyerahan_pipa ? \Carbon\Carbon::parse(optional($records->first()->validasiWh)->jam_penyerahan_pipa)->format('H:i') : '' }}</span>
                    </p>
                    <p>Jam Pengambilan Sisa <span class="italic">(Pipe Return Picking Hour)</span>:
                       <span class="font-bold">{{ optional($records->first()->validasiWh)->jam_pengembalian_pipa ? \Carbon\Carbon::parse(optional($records->first()->validasiWh)->jam_pengembalian_pipa)->format('H:i') : '' }}</span>
                    </p>
                </div>
            </div>
        </div>

        <table>
            <thead>
            <tr>
            <th>No.</th>
            <th>No. Batch</th>
            <th>Quantity</th>
            <th>KODE MATERIAL</th>
            <th>Diameter (mm)</th>
            <th>Tebal (mm)</th>
            <th>Panjang (mm)</th>
            <th>Bon (Pcs)</th>
            <th>Pakai (Pcs)</th>
            <th>Sisa (Pcs)</th>
            <th>Keterangan</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($records as $index => $item)
            @php
            $batchDetails = $item->batch_details ?? [];
            // Ensure it's an array
            if (!is_array($batchDetails)) {
                $batchDetails = json_decode($batchDetails, true);
            }
            $batchDetails = $batchDetails ?: []; // Default to empty array if null

            // Calculate totals from batch details
            $totalQuantity = 0;
            $totalUsed = 0;
            $totalRemaining = 0;

            foreach ($batchDetails as $batch) {
                $batchQty = intval($batch['quantity'] ?? 0);
                $batchUsed = intval($batch['qty_terpakai'] ?? 0);
                $totalQuantity += $batchQty;
                $totalUsed += $batchUsed;
                $totalRemaining += ($batchQty - $batchUsed);
            }

            // Fallback to item properties if batch details don't have the values
            $bonPipa = $totalQuantity > 0 ? $totalQuantity : $item->bon_pipa;
            $pipaTerpakai = $totalUsed > 0 ? $totalUsed : $item->pipa_terpakai;
            $sisaPipa = $totalRemaining > 0 ? $totalRemaining : $item->sisa_pipa;
            @endphp

            @foreach ($batchDetails as $i => $batch)
            <tr>
                @if ($i == 0)
                <td rowspan="{{ count($batchDetails) }}">{{ $index + 1 }}</td>
                @endif
                <td>{{ $batch['no_batch'] ?? '-' }}</td>
                <td>{{ $batch['quantity'] ?? '-' }}</td>

                @if ($i == 0)
                <td rowspan="{{ count($batchDetails) }}">{{ $item->kode_material }}</td>
                <td rowspan="{{ count($batchDetails) }}">{{ $item->diameter }}</td>
                <td rowspan="{{ count($batchDetails) }}">{{ $item->tebal }}</td>
                <td rowspan="{{ count($batchDetails) }}">{{ $item->panjang }}</td>
                <td rowspan="{{ count($batchDetails) }}">{{ $bonPipa }}</td>
                <td rowspan="{{ count($batchDetails) }}">{{ $pipaTerpakai }}</td>
                <td rowspan="{{ count($batchDetails) }}">{{ $sisaPipa }}</td>
                <td rowspan="{{ count($batchDetails) }}">{{ $item->keterangan }}</td>
                @endif
            </tr>
            @endforeach
            @endforeach
            </tbody>
        </table>

        <div class="signatures">
            <div class="signature-box">
            <p class="signature-title">DIBUAT OLEH :</p>
            <p>(CREATED BY)</p>
            <p class="signature-line">(........................)</p>
            <p>{{ $records->first()->user ? $records->first()->user->name :'-' }}</p>
            </div>
            <div class="signature-box">
                <p class="signature-title">DIKETAHUI OLEH :</p>
                <p>(ACKNOWLEDGE BY)</p>
                <p class="signature-line">(........................)</p>
                <p>{{ $records->first()->karu_repro }}</p>
            </div>
            <div class="signature-box">
                <p class="signature-title">DIKELUARKAN OLEH :</p>
                <p>(ISSUED BY)</p>
                <p class="signature-line">(........................)</p>
                <p>{{ optional($records->first()->validasiWh->user)->name ?? '-' }}</p>
            </div>
            <div class="signature-box">
                <p class="signature-title">DISETUJUI :</p>
                <p>(APPROVED BY)</p>
                <p class="signature-line">(........................)</p>
                <p>{{ optional($records->first()->validasiWh)->karu_wh ?? '-' }}</p>
            </div>
        </div>
    </div>
</body>
</html>
