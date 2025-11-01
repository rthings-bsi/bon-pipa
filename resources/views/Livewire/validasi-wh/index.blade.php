<div>
    <!-- Modern Background Elements -->
    <div class="modern-bg"></div>
    <div class="grain-texture"></div>

    <!-- Minimal Decorative Elements -->
    <div class="minimal-decorative top-20 right-12 w-16 h-16 rounded-full floating-element"
         style="background: radial-gradient(circle, var(--accent-100) 0%, transparent 70%); animation-delay: -2s;"></div>

    <div class="minimal-decorative bottom-24 left-16 w-20 h-20 rounded-full floating-element"
         style="background: radial-gradient(circle, var(--accent-50) 0%, transparent 70%); animation-delay: -4s;"></div>

    <div class="relative min-h-screen">
        <!-- Page Header -->
        <header class="fade-up">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-1 h-8 bg-gradient-to-b from-blue-400 to-purple-500 rounded-full"></div>
                        <div>
                            <h1 class="font-bold text-2xl text-gray-900 leading-tight">Validasi Warehouse</h1>
                            <p class="text-sm text-gray-600 mt-1">Kelola validasi pipa warehouse</p>
                        </div>
                    </div>

                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-8">
                <!-- Alert Section -->
                @if(isset($pendingCount) && $pendingCount > 0)
                    <div class="content-card fade-up mb-8" style="animation-delay: 0.1s;">
                        <div class="p-6">
                            <div class="flex items-center space-x-4 p-4 bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl border border-amber-200">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-500 rounded-full flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                            <line x1="12" y1="9" x2="12" y2="13"></line>
                                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="text-lg font-semibold text-amber-900">{{ $pendingCount ?? 0 }} data menunggu validasi</h4>
                                    <p class="text-amber-700 text-sm">Segera lakukan validasi untuk menjaga kelancaran operasional</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Validasi Card -->
                    <div class="group relative overflow-hidden bg-white/80 backdrop-blur-sm rounded-xl shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-100/50 hover-lift">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-500/5 to-indigo-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative p-6">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-3">
                                        <div class="p-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 shadow-lg shadow-blue-500/25">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                            </svg>
                                        </div>
                                        <h3 class="text-sm font-medium text-gray-600">Total Validasi</h3>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-3xl font-bold text-gray-900">{{ isset($totalValidasi) ? number_format($totalValidasi) : 0 }}</p>
                                        <p class="text-xs text-gray-500">Total validations created</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Selesai Card -->
                    <div class="group relative overflow-hidden bg-white/80 backdrop-blur-sm rounded-xl shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-100/50 hover-lift">
                        <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/5 to-green-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative p-6">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-3">
                                        <div class="p-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 shadow-lg shadow-emerald-500/25">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                            </svg>
                                        </div>
                                        <h3 class="text-sm font-medium text-gray-600">Selesai</h3>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-3xl font-bold text-gray-900">{{ number_format($selesai ?? 0) }}</p>
                                        <p class="text-xs text-gray-500">Completed validations</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Menunggu Card -->
                    <div class="group relative overflow-hidden bg-white/80 backdrop-blur-sm rounded-xl shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-100/50 hover-lift">
                        <div class="absolute inset-0 bg-gradient-to-r from-amber-500/5 to-orange-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative p-6">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-3">
                                        <div class="p-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 shadow-lg shadow-amber-500/25">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-sm font-medium text-gray-600">Menunggu</h3>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-3xl font-bold text-gray-900">{{ number_format($pendingCount ?? 0) }}</p>
                                        <p class="text-xs text-gray-500">Awaiting validation</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Pipa Card -->
                    <div class="group relative overflow-hidden bg-white/80 backdrop-blur-sm rounded-xl shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-100/50 hover-lift">
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-500/5 to-indigo-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative p-6">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-3">
                                        <div class="p-2.5 rounded-xl bg-gradient-to-r from-purple-500 to-indigo-600 shadow-lg shadow-purple-500/25">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-sm font-medium text-gray-600">Total Pipa</h3>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-3xl font-bold text-gray-900">{{ number_format($totalPipa ?? 0) }}</p>
                                        <p class="text-xs text-gray-500">Total pipes handled</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters Section -->
                <div class="content-card fade-up mb-8" style="animation-delay: 0.6s;">
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                            </svg>
                            Filter & Pencarian
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Dari Tanggal</label>
                                <input type="date" wire:model.live="fromDate" class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full py-3 px-4 border-gray-300 rounded-xl shadow-sm transition-all duration-200 hover:border-gray-400">
                            </div>
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Sampai Tanggal</label>
                                <input type="date" wire:model.live="toDate" class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full py-3 px-4 border-gray-300 rounded-xl shadow-sm transition-all duration-200 hover:border-gray-400">
                            </div>
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Customer</label>
                                <select wire:model.live="selectedCustomer" class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full py-3 px-4 border-gray-300 rounded-xl shadow-sm transition-all duration-200 hover:border-gray-400">
                                    <option value="">Semua Customer</option>
                                    @foreach($customers ?? [] as $customer)
                                        <option value="{{ $customer }}">{{ $customer }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Work Center</label>
                                <select wire:model.live="selectedWorkCenter" class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full py-3 px-4 border-gray-300 rounded-xl shadow-sm transition-all duration-200 hover:border-gray-400">
                                    <option value="">Semua Work Center</option>
                                    @foreach($workCenters ?? [] as $workCenter)
                                        <option value="{{ $workCenter }}">{{ $workCenter }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mt-6 group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pencarian</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </div>
                                <input type="text" wire:model.live.debounce.300ms="search" class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full pl-12 pr-4 py-3 border-gray-300 rounded-xl shadow-sm transition-all duration-200 hover:border-gray-400" placeholder="Cari berdasarkan no order, customer, atau kode material...">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="content-card fade-up" style="animation-delay: 0.7s;">
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 11H5a2 2 0 0 0-2 2v3c0 1.1.9 2 2 2h4m4-8v10m6-9.5V9a2 2 0 0 0-2-2h-2m0 0V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2m8 0V9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V7m8 0V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2"></path>
                            </svg>
                            Data Validasi Warehouse
                        </h3>
                    </div>
                    <div class="overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <tr>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider cursor-pointer rounded-tl-lg" wire:click="sortBy('bonPipa.tanggal')">
                                            <div class="flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                                </svg>
                                                Tanggal
                                                @if($sortField === 'bonPipa.tanggal')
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
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">No Order</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Customer</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Work Center</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Material</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Bon Pipa</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Terpakai</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Sisa</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Pipa Kembali</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Jam Serah</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Jam Kembali</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @forelse($validasis ?? [] as $validasi)
                                        <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 transform hover:scale-[1.01]">
                                            <td class="px-6 py-4 whitespace-nowrap align-middle">
                                                <span class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                                    </svg>
                                                    <span class="font-medium text-gray-900">
                                                        {{ $validasi->bonPipa->tanggal ? \Carbon\Carbon::parse($validasi->bonPipa->tanggal)->format('d M Y') : '-' }}
                                                    </span>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap align-middle">
                                                <a href="{{ route('bon-pipa.show', $validasi->bonPipa->id) }}" class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-100 text-blue-800 hover:bg-blue-200 font-semibold text-sm transition-colors duration-200">
                                                    {{ $validasi->bonPipa->no_order ?? '-' }}
                                                </a>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap align-middle">
                                                <span class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                    <span class="font-semibold text-gray-800">{{ Str::limit($validasi->bonPipa->customer ?? '-', 20) }}</span>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap align-middle">
                                                <span class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-purple-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                                                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                                    </svg>
                                                    <span class="text-gray-700 font-medium">{{ $validasi->bonPipa->work_center ?? '-' }}</span>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap align-middle">
                                                <span class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-orange-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                                    </svg>
                                                    <span class="text-gray-700 font-medium">{{ $validasi->bonPipa->kode_material ?? '-' }}</span>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    {{ number_format($this->getBonPipaTotal($validasi)) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                                    {{ number_format($this->getTerpakaiTotal($validasi)) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    {{ number_format($this->getSisaTotal($validasi)) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ number_format($this->getReturnTotal($validasi)) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $validasi->jam_penyerahan_pipa ? \Carbon\Carbon::parse($validasi->jam_penyerahan_pipa)->format('H:i') : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $validasi->jam_pengembalian_pipa ? \Carbon\Carbon::parse($validasi->jam_pengembalian_pipa)->format('H:i') : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($validasi->jam_penyerahan_pipa && $validasi->jam_pengembalian_pipa)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 mr-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        </svg>
                                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                            Completed
                                                        </span>
                                                    </span>
                                                @elseif($validasi->jam_penyerahan_pipa)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 mr-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <circle cx="12" cy="12" r="10"></circle>
                                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                                        </svg>
                                                        Proses
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 mr-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <circle cx="12" cy="12" r="10"></circle>
                                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                                        </svg>
                                                        Menunggu
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex space-x-2">
                                                    <button wire:click="edit({{ $validasi->id }})" class="p-2 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded-lg transition-all duration-200 transform hover:scale-110" title="Edit">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                        </svg>
                                                    </button>
                                                    <a href="{{ route('bon-pipa.show', $validasi->bonPipa->id) }}" class="p-2 text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded-lg transition-all duration-200 transform hover:scale-110" title="View">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                            <circle cx="12" cy="12" r="3"></circle>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="13" class="px-6 py-12 text-center">
                                                <div class="flex flex-col items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <path d="M16 16s-1.5-2-4-2-4 2-4 2"></path>
                                                        <line x1="9" y1="9" x2="9.01" y2="9"></line>
                                                        <line x1="15" y1="9" x2="15.01" y2="9"></line>
                                                    </svg>
                                                    <p class="text-gray-500 text-lg font-medium">Tidak ada data validasi yang ditemukan</p>
                                                    <p class="text-gray-400 text-sm mt-1">Coba ubah filter atau tambah data baru</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if(isset($validasis) && method_exists($validasis, 'hasPages') && $validasis->hasPages())
                            <div class="px-6 py-4 border-t border-gray-200">
                                {{ $validasis->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>