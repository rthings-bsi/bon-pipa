<div>
    <div class="flex justify-between items-center bg-gradient-to-r from-slate-50 to-gray-50 p-6 rounded-xl border border-gray-100/50 shadow-sm">
        <div>
            <h2 class="text-2xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
                Detail Bon Pipa
            </h2>
            <p class="text-slate-500 text-sm mt-1">Kelola informasi bon pipa dengan mudah</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('bon-pipa.index') }}"
               class="group inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium
                      text-slate-600 bg-white/80 backdrop-blur-sm border border-slate-200/60
                      rounded-lg hover:bg-slate-50 hover:border-slate-300 hover:text-slate-700
                      transition-all duration-200 ease-out hover:shadow-md hover:-translate-y-0.5
                      focus:outline-none focus:ring-2 focus:ring-slate-400/20 focus:ring-offset-2">
                <svg class="w-4 h-4 transition-transform group-hover:-translate-x-0.5"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>

            <a href="{{ route('bon-pipa.edit', $bonPipa) }}"
               class="group inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium
                      text-white bg-gradient-to-r from-blue-500 to-blue-600
                      rounded-lg hover:from-blue-600 hover:to-blue-700
                      transition-all duration-200 ease-out hover:shadow-lg hover:shadow-blue-500/25
                      hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:ring-offset-2">
                <svg class="w-4 h-4 transition-transform group-hover:rotate-12"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>

            <a href="{{ route('bon-pipa.pdf', $bonPipa) }}" target="_blank"
               class="group inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium
                      text-white bg-gradient-to-r from-emerald-500 to-teal-600
                      rounded-lg hover:from-emerald-600 hover:to-teal-700
                      transition-all duration-200 ease-out hover:shadow-lg hover:shadow-emerald-500/25
                      hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:ring-offset-2">
                <svg class="w-4 h-4 transition-transform group-hover:translate-y-0.5"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export PDF
            </a>
        </div>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session()->has('message'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <p>{{ session('message') }}</p>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">Bon Pipa #{{ $bonPipa->no_order }}</h3>
                            <p class="text-gray-600 mt-1">
                                <span class="inline-flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    {{ $bonPipa->tanggal->format('d M Y') }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Dasar -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <line x1="10" y1="9" x2="8" y2="9"></line>
                            </svg>
                            Informasi Order
                        </h3>

                        <div class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">No Order</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->no_order }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Tanggal</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->tanggal->format('d M Y') }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Work Center</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ optional($bonPipa->workCenter)->name ?? $bonPipa->work_center ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Digunakan Untuk</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ optional($bonPipa->penggunaan)->name ?? $bonPipa->digunakan_untuk ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-gray-500">Customer</p>
                                <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->customer }}</p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-gray-500">Operator</p>
                                <p class="mt-1 text-base font-semibold text-gray-900">{{ optional($bonPipa->user)->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                <polyline points="3.29 7 12 12 20.71 7"></polyline>
                                <line x1="12" y1="22" x2="12" y2="12"></line>
                            </svg>
                            Detail Material
                        </h3>

                        <div class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Kode Material</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->kode_material }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Ukuran</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->deskripsi }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Diameter</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->diameter ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Tebal</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->tebal ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Panjang</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->panjang ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-gray-200">
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Total Bon</p>
                                        <p class="mt-1 text-lg font-bold text-green-600">
                                            @php
                                                $totalBon = 0;
                                                if (!empty($bonPipa->batch_details)) {
                                                    $details = is_string($bonPipa->batch_details) ? json_decode($bonPipa->batch_details, true) : $bonPipa->batch_details;
                                                    $totalBon = collect($details)->sum(function($batch) {
                                                        return $batch['quantity'] ?? 0;
                                                    });
                                                } else {
                                                    $totalBon = $bonPipa->bon_pipa ?? 0;
                                                }
                                            @endphp
                                            {{ $totalBon }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Terpakai</p>
                                        <p class="mt-1 text-lg font-bold text-orange-600">
                                            @php
                                                $pipaTerpakai = 0;
                                                if (!empty($bonPipa->batch_details)) {
                                                    $details = is_string($bonPipa->batch_details) ? json_decode($bonPipa->batch_details, true) : $bonPipa->batch_details;
                                                    $pipaTerpakai = collect($details)->sum(function($batch) {
                                                        return $batch['qty_terpakai'] ?? 0;
                                                    });
                                                } else {
                                                    $pipaTerpakai = $bonPipa->qty_terpakai ?? 0;
                                                }
                                            @endphp
                                            {{ $pipaTerpakai }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Sisa</p>
                                        <p class="mt-1 text-lg font-bold text-red-600">
                                            @php
                                                $pipaSisa = 0;
                                                if (!empty($bonPipa->batch_details)) {
                                                    $details = is_string($bonPipa->batch_details) ? json_decode($bonPipa->batch_details, true) : $bonPipa->batch_details;
                                                    $pipaSisa = collect($details)->sum(function ($batch) {
                                                        $quantity = $batch['quantity'] ?? 0;
                                                        $terpakai = $batch['qty_terpakai'] ?? 0;
                                                        return max(0, $quantity - $terpakai);
                                                    });
                                                } else {
                                                    $pipaSisa = $bonPipa->sisa_pipa ?? 0;
                                                }
                                            @endphp
                                            {{ $pipaSisa }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Batch Details -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                            <path d="M2 17l10 5 10-5"></path>
                            <path d="M2 12l10 5 10-5"></path>
                        </svg>
                        Detail Batch
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Batch</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pipa Terpakai</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pipa Sisa</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @if(!empty($bonPipa->batch_details))
                                    @foreach(is_string($bonPipa->batch_details) ? json_decode($bonPipa->batch_details, true) : $bonPipa->batch_details as $index => $batch)
                                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $batch['no_batch'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $batch['quantity'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-medium {{ isset($batch['qty_terpakai']) && $batch['qty_terpakai'] > 0 ? 'text-orange-600' : 'text-gray-500' }}">
                                                {{ $batch['qty_terpakai'] ?? 0 }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $qty = $batch['quantity'] ?? 0;
                                                $terpakai = $batch['qty_terpakai'] ?? 0;
                                                $sisa = max(0, $qty - $terpakai);
                                            @endphp
                                            <span class="text-sm font-medium {{ $sisa > 0 ? 'text-red-600' : 'text-gray-500' }}">
                                                {{ $sisa }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $isComplete = isset($batch['qty_terpakai']) && $batch['qty_terpakai'] > 0;
                                            @endphp
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $isComplete ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ $isComplete ? 'Completed' : 'Pending' }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                            Tidak ada data batch
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Informasi Waktu
                        </h3>

                        <div class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Jam Kerja</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->jam_kerja }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Jam Permintaan</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->jam_bon_pipa }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Jam Penerimaan Repro</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->jam_penerimaan_pipa ?? 'Belum diterima' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Jam Penyerahan WH</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ optional($bonPipa->validasiWH)->jam_penyerahan_pipa ?? 'Belum diserahkan' }}</p>
                                </div>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-gray-500">Jam Pengembalian</p>
                                <p class="mt-1 text-base font-semibold text-gray-900">{{ optional($bonPipa->validasiWH)->jam_pengembalian_pipa ?? 'Belum dikembalikan' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            Penanggung Jawab
                        </h3>

                        <div class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Kepala Regu Repro</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $bonPipa->karu_repro }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Operator Warehouse</p>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ optional(optional($bonPipa->validasiWH)->user)->name ?? 'Belum divalidasi' }}</p>
                                </div>
                            </div>

                            @if($bonPipa->keterangan)
                            <div class="pt-2 border-t border-gray-200">
                                <p class="text-sm font-medium text-gray-500">Catatan</p>
                                <p class="mt-1 text-base text-gray-900">{{ $bonPipa->keterangan }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
