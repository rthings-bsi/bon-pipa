<div>
    <!-- Header Section -->
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-1 h-8 bg-gradient-to-b from-blue-400 to-purple-500 rounded-full"></div>
                <div>
                    <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                        Permintaan Bon Pipa
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">Kelola permintaan bon pipa dengan mudah</p>
                </div>
            </div>
            <a href="{{ route('bon-pipa.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-br from-[#fdfaf6] to-[#f2ece4] border border-[#e9e2d8] rounded-xl font-semibold text-sm text-neutral-700 shadow-md hover:shadow-lg hover:from-[#f9f5ed] hover:to-[#eee5db] focus:outline-none focus:ring-2 focus:ring-[#decba4]/50 focus:ring-offset-1 transition-all duration-300 hover:scale-[1.03] active:scale-[0.98]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-[#b49f80] group-hover:text-[#9e875f] transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Bon Pipa
            </a>

        </div>
    </div>

    <!-- Main Content Section -->
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filter Section -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl mb-8 border border-gray-100">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                        </svg>
                        Filter & Pencarian
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="group">
                            <label for="searchTerm" class="block text-sm font-semibold text-gray-700 mb-2">Pencarian</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </div>
                                <input type="text" wire:model.debounce.300ms="searchTerm" id="searchTerm"
                                    class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full pl-12 pr-4 py-3 border-gray-300 rounded-xl shadow-sm transition-all duration-200 hover:border-gray-400"
                                    placeholder="Cari No. Order, Kode Material, Customer...">
                            </div>
                        </div>
                        <div class="group">
                            <label for="workCenter" class="block text-sm font-semibold text-gray-700 mb-2">Work Center</label>
                            <select wire:model="workCenter" id="workCenter"
                                class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full py-3 px-4 border-gray-300 rounded-xl shadow-sm transition-all duration-200 hover:border-gray-400">
                                <option value="">Semua Work Center</option>
                                @foreach($workCenters as $wc)
                                    <option value="{{ $wc }}">{{ $wc }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="group">
                            <label for="customer" class="block text-sm font-semibold text-gray-700 mb-2">Customer</label>
                            <select wire:model="customer" id="customer"
                                class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full py-3 px-4 border-gray-300 rounded-xl shadow-sm transition-all duration-200 hover:border-gray-400">
                                <option value="">Semua Customer</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c }}">{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
                        <div class="group">
                            <label for="dariTanggal" class="block text-sm font-semibold text-gray-700 mb-2">Dari Tanggal</label>
                            <input type="date" wire:model="dariTanggal" id="dariTanggal"
                                class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full py-3 px-4 border-gray-300 rounded-xl shadow-sm transition-all duration-200 hover:border-gray-400">
                        </div>
                        <div class="group">
                            <label for="sampaiTanggal" class="block text-sm font-semibold text-gray-700 mb-2">Sampai Tanggal</label>
                            <input type="date" wire:model="sampaiTanggal" id="sampaiTanggal"
                                class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full py-3 px-4 border-gray-300 rounded-xl shadow-sm transition-all duration-200 hover:border-gray-400">
                        </div>
                        <div class="group">
                            <label for="penggunaan" class="block text-sm font-semibold text-gray-700 mb-2">Penggunaan</label>
                            <select wire:model="penggunaan" id="penggunaan"
                                class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full py-3 px-4 border-gray-300 rounded-xl shadow-sm transition-all duration-200 hover:border-gray-400">
                                <option value="">Semua Penggunaan</option>
                                @foreach($penggunaanOptions as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button wire:click="clearFilters"
                                class="px-6 py-3 bg-gradient-to-r from-gray-100 to-gray-200 border border-gray-300 rounded-xl font-semibold text-sm text-gray-700 hover:from-gray-200 hover:to-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105 w-full shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18"></path>
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                </svg>
                                Reset Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11H5a2 2 0 0 0-2 2v3c0 1.1.9 2 2 2h4m4-8v10m6-9.5V9a2 2 0 0 0-2-2h-2m0 0V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2m8 0V9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V7m8 0V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2"></path>
                        </svg>
                        Data Bon Pipa
                    </h3>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider cursor-pointer hover:bg-gray-200 transition-colors duration-200 rounded-tl-lg" wire:click="sortBy('tanggal')">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            Tanggal
                                            @if($sortField === 'tanggal')
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    @if($sortDirection === 'asc')
                                                        <polyline points="18 15 12 9 6 15"></polyline>
                                                    @else
                                                        <polyline points="6 9 12 15 18 9"></polyline>
                                                    @endif
                                                </svg>
                                            @endif
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider cursor-pointer hover:bg-gray-200 transition-colors duration-200" wire:click="sortBy('no_order')">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                <polyline points="14 2 14 8 20 8"></polyline>
                                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                                <polyline points="10 9 9 9 8 9"></polyline>
                                            </svg>
                                            No Order
                                            @if($sortField === 'no_order')
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    @if($sortDirection === 'asc')
                                                        <polyline points="18 15 12 9 6 15"></polyline>
                                                    @else
                                                        <polyline points="6 9 12 15 18 9"></polyline>
                                                    @endif
                                                </svg>
                                            @endif
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider cursor-pointer hover:bg-gray-200 transition-colors duration-200" wire:click="sortBy('customer')">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                            Customer
                                            @if($sortField === 'customer')
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    @if($sortDirection === 'asc')
                                                        <polyline points="18 15 12 9 6 15"></polyline>
                                                    @else
                                                        <polyline points="6 9 12 15 18 9"></polyline>
                                                    @endif
                                                </svg>
                                            @endif
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                            </svg>
                                            Work Center
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                            </svg>
                                            Kode Material
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Ukuran</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Bon Pipa</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Terpakai</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse($bonPipas as $bonPipa)
                                <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 transform hover:scale-[1.01]">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <div class="flex items-center bg-gray-50 rounded-lg px-3 py-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            <span class="font-medium">{{ $bonPipa->tanggal->format('d M Y') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('bon-pipa.show', $bonPipa) }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-100 text-blue-800 hover:bg-blue-200 font-semibold text-sm transition-colors duration-200">
                                            {{ $bonPipa->no_order }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="flex items-center bg-gray-50 rounded-lg px-3 py-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                            <span class="font-semibold text-gray-800">{{ $bonPipa->customer }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-gradient-to-r from-purple-400 to-purple-600 rounded-full flex items-center justify-center mr-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                                                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                                </svg>
                                            </div>
                                            <span class="text-gray-700 font-medium">{{ $bonPipa->work_center }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-gradient-to-r from-orange-400 to-orange-600 rounded-full flex items-center justify-center mr-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                                </svg>
                                            </div>
                                            <span class="text-gray-700 font-medium">{{ $bonPipa->kode_material }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <span class="bg-gray-100 px-3 py-1 rounded-full text-xs font-medium">
                                            {{ \Illuminate\Support\Str::limit($bonPipa->deskripsi, 20) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @php
                                            // Ambil total qty dari batch_details (jumlah semua quantity di setiap batch)
                                            $totalQty = 0;
                                            $batchDetails = $bonPipa->batch_details;
                                            if (is_string($batchDetails)) {
                                                $batchDetails = json_decode($batchDetails, true);
                                            }
                                            if (is_array($batchDetails)) {
                                                $totalQty = collect($batchDetails)
                                                    ->filter(function($batch) {
                                                        return isset($batch['quantity']) && is_numeric($batch['quantity']);
                                                    })
                                                    ->sum('quantity');
                                            }
                                        @endphp
                                        <div class="flex items-center text-green-700 font-bold bg-green-50 px-3 py-2 rounded-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                            {{ $totalQty }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @php
                                            // Ambil total pipa terpakai dari batch_details jika ada, jika tidak tampilkan 0
                                            $pipaTerpakai = 0;
                                            $batchDetails = $bonPipa->batch_details;
                                            if (is_string($batchDetails)) {
                                                $batchDetails = json_decode($batchDetails, true);
                                            }
                                            if (is_array($batchDetails)) {
                                                $pipaTerpakai = collect($batchDetails)
                                                    ->filter(function($batch) {
                                                        return isset($batch['qty_terpakai']) && is_numeric($batch['qty_terpakai']);
                                                    })
                                                    ->sum('qty_terpakai');
                                            }
                                        @endphp
                                        <div class="flex items-center text-orange-700 font-bold bg-orange-50 px-3 py-2 rounded-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-orange-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                            {{ $pipaTerpakai }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $batchDetails = $bonPipa->batch_details;
                                            if (is_string($batchDetails)) {
                                                $batchDetails = json_decode($batchDetails, true);
                                            }
                                            $isComplete = false;
                                            if (is_array($batchDetails) && count($batchDetails) > 0) {
                                                // Completed jika semua batch qty_terpakai > 0
                                                $isComplete = collect($batchDetails)->every(function($batch) {
                                                    return isset($batch['qty_terpakai']) && $batch['qty_terpakai'] > 0;
                                                });
                                            }
                                        @endphp
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $isComplete ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ $isComplete ? 'Completed' : 'Pending' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('bon-pipa.show', $bonPipa) }}" class="p-2 text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded-lg transition-all duration-200 transform hover:scale-110" title="Detail">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                            </a>
                                            <a href="{{ route('bon-pipa.edit', $bonPipa) }}" class="p-2 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded-lg transition-all duration-200 transform hover:scale-110" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                </svg>
                                            </a>
                                            <a href="{{ route('bon-pipa.pdf', $bonPipa) }}" class="p-2 text-green-600 hover:text-green-900 hover:bg-green-50 rounded-lg transition-all duration-200 transform hover:scale-110" title="Download PDF" target="_blank">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                    <polyline points="7 10 12 15 17 10"></polyline>
                                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                                </svg>
                                            </a>
                                            {{-- @if ($canDelete)
                                                <button wire:click="confirmDelete({{ $bonPipa->id }})" class="p-2 text-red-600 hover:text-red-900 hover:bg-red-50 rounded-lg transition-all duration-200 transform hover:scale-110" title="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                                    </svg>
                                                </button>
                                            @endif --}}
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <path d="M16 16s-1.5-2-4-2-4 2-4 2"></path>
                                                <line x1="9" y1="9" x2="9.01" y2="9"></line>
                                                <line x1="15" y1="9" x2="15.01" y2="9"></line>
                                            </svg>
                                            <p class="text-gray-500 text-lg font-medium">Tidak ada data bon pipa yang ditemukan</p>
                                            <p class="text-gray-400 text-sm mt-1">Coba ubah filter atau tambah data baru</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-4">
                        {{ $bonPipas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
