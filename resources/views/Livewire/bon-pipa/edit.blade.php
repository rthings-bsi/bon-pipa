<div>
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Bon Pipa') }}
        </h2>
        <div class="flex space-x-2">
            <a href="{{ route('bon-pipa.show', $bonPipaId) }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali
            </a>
        </div>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form wire:submit.prevent="update">
                <!-- Informasi Order -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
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
                            <span class="ml-2 text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded-full">Terkunci</span>
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">Detail dasar dokumen bon pipa</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="tanggal" value="Tanggal" />
                                <x-text-input id="tanggal" type="date" class="mt-1 block w-full bg-gray-100 cursor-not-allowed" wire:model="tanggal" disabled readonly />
                                <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="no_order" value="No Order" />
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                        500000
                                    </span>
                                    <x-text-input id="no_order" type="text" class="block w-full rounded-none rounded-r-md bg-gray-100 cursor-not-allowed" wire:model.lazy="no_order" placeholder="Masukkan nomor order" maxlength="10" disabled readonly />
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Nomor order akan otomatis diawali dengan 500000</p>
                                <x-input-error :messages="$errors->get('no_order')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="work_center" value="Work Center" />
                                <select id="work_center" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm bg-gray-100 cursor-not-allowed" wire:model="work_center" disabled>
                                    <option value="">Pilih Work Center</option>
                                    @foreach($workCenters as $wc)
                                        <option value="{{ $wc }}">{{ $wc }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('work_center')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="digunakan_untuk" value="Digunakan Untuk" />
                                <select id="digunakan_untuk" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm bg-gray-100 cursor-not-allowed" wire:model="digunakan_untuk" disabled>
                                    <option value="">Pilih Penggunaan</option>
                                    @foreach($penggunaanOptions as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('digunakan_untuk')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Material -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                <polyline points="3.29 7 12 12 20.71 7"></polyline>
                                <line x1="12" y1="22" x2="12" y2="12"></line>
                            </svg>
                            Detail Material
                            <span class="ml-2 text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded-full">Terkunci</span>
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">Informasi tentang material yang digunakan</p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="customer" value="Customer" />
                                <x-text-input id="customer" type="text" class="mt-1 block w-full bg-gray-100 cursor-not-allowed" wire:model="customer" disabled readonly />
                                <x-input-error :messages="$errors->get('customer')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="kode_material" value="Kode Material" />
                                <select id="kode_material" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm bg-gray-100 cursor-not-allowed" wire:model="kode_material" disabled>
                                    <option value="">Pilih Kode Material</option>
                                    @foreach($materials as $material)
                                        <option value="{{ $material->kode_material }}">{{ $material->kode_material }} - {{ $material->deskripsi }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('kode_material')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="deskripsi" value="Ukuran" />
                                <x-text-input id="deskripsi" type="text" class="mt-1 block w-full bg-gray-100 cursor-not-allowed" wire:model="deskripsi" readonly />
                                <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Penggunaan Pipa -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                                <path d="M2 17l10 5 10-5"></path>
                                <path d="M2 12l10 5 10-5"></path>
                            </svg>
                            Penggunaan Pipa
                            <span class="ml-2 text-xs bg-yellow-200 text-yellow-800 px-2 py-1 rounded-full">Sebagian Dapat Diedit</span>
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">Jumlah dan alokasi penggunaan pipa</p>

                        <div class="space-y-4">
                            @if(is_array($batch_details) && count($batch_details) > 0)
                                @foreach($batch_details as $index => $batch)
                                    <div class="border p-4 rounded-lg bg-gray-50">
                                        <div class="flex justify-between items-center mb-4">
                                            <h4 class="font-medium text-gray-700">Batch #{{ $index + 1 }}</h4>
                                            <button type="button" class="text-gray-400 cursor-not-allowed" disabled title="Tidak dapat menghapus batch saat edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div>
                                                <x-input-label for="batch_details_{{ $index }}_no_batch" value="No Batch" />
                                                <x-text-input id="batch_details_{{ $index }}_no_batch" type="text" class="mt-1 block w-full bg-gray-100 cursor-not-allowed" wire:model="batch_details.{{ $index }}.no_batch" placeholder="Masukkan nomor batch" disabled readonly />
                                                <x-input-error :messages="$errors->get('batch_details.'.$index.'.no_batch')" class="mt-2" />
                                            </div>
                                            <div>
                                                <x-input-label for="batch_details_{{ $index }}_quantity" value="Quantity" />
                                                <x-text-input id="batch_details_{{ $index }}_quantity" type="number" class="mt-1 block w-full bg-gray-100 cursor-not-allowed" wire:model.lazy="batch_details.{{ $index }}.quantity" placeholder="Masukkan jumlah" min="1" step="1" disabled readonly />
                                                <x-input-error :messages="$errors->get('batch_details.'.$index.'.quantity')" class="mt-2" />
                                            </div>
                                            <div>
                                                <x-input-label for="batch_details_{{ $index }}_qty_terpakai" value="Pipa Terpakai" />
                                                <x-text-input
                                                    id="batch_details_{{ $index }}_qty_terpakai"
                                                    type="number"
                                                    class="mt-1 block w-full border-2 border-green-300 focus:border-green-500 focus:ring-green-500 bg-white"
                                                    wire:model.lazy="batch_details.{{ $index }}.qty_terpakai"
                                                    placeholder="Masukkan jumlah terpakai"
                                                    min="0"
                                                    step="1"
                                                    max="{{ is_array($batch) && isset($batch['quantity']) ? $batch['quantity'] : '' }}"
                                                />
                                                <p class="mt-1 text-xs text-green-600 flex items-center">
                                                    <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                    </svg>
                                                    Field ini dapat diedit
                                                </p>
                                                <x-input-error :messages="$errors->get('batch_details.'.$index.'.qty_terpakai')" class="mt-2" />
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <x-input-label for="batch_details_{{ $index }}_qty_sisa" value="Pipa Sisa (Return)" />
                                            <x-text-input id="batch_details_{{ $index }}_qty_sisa" type="number" class="mt-1 block w-full bg-gray-100 cursor-not-allowed" wire:model="batch_details.{{ $index }}.qty_sisa" disabled step="1" readonly />
                                            <p class="mt-1 text-xs text-gray-500">Otomatis dihitung: Quantity - Pipa Terpakai</p>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="border border-dashed border-gray-300 p-8 rounded-lg text-center bg-gray-50">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2 2m16-7l-3.5 3.5a2.121 2.121 0 01-3 0L10 15.5"/>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada batch detail</h3>
                                    <p class="mt-1 text-sm text-gray-500">Data batch belum tersedia untuk bon pipa ini.</p>
                                </div>
                            @endif

                            <div class="flex justify-between items-center">
                                <button type="button" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-500 uppercase tracking-widest cursor-not-allowed" disabled title="Tidak dapat menambah batch saat edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="12" y1="5" x2="12" y2="19"></line>
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                    </svg>
                                    Tambah Batch (Terkunci)
                                </button>

                                <div class="text-right">
                                    <span class="text-sm text-gray-600">Total Bon Pipa:</span>
                                    <span class="ml-2 font-medium text-lg text-blue-600">{{ is_numeric($bon_pipa) ? number_format($bon_pipa) : 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Waktu -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Informasi Waktu
                            <span class="ml-2 text-xs bg-yellow-200 text-yellow-800 px-2 py-1 rounded-full">Sebagian Dapat Diedit</span>
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">Detail waktu proses bon pipa</p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="jam_kerja" value="Jam Kerja" />
                                <select id="jam_kerja" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm bg-gray-100 cursor-not-allowed" wire:model="jam_kerja" disabled>
                                    <option value="">Pilih Jam Kerja</option>
                                    @foreach($jamKerjaOptions as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('jam_kerja')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="jam_bon_pipa" value="Jam Permintaan Pipa" />
                                <x-text-input id="jam_bon_pipa" type="time" class="mt-1 block w-full bg-gray-100 cursor-not-allowed" wire:model="jam_bon_pipa" readonly />
                                <x-input-error :messages="$errors->get('jam_bon_pipa')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="jam_penerimaan_pipa" value="Jam Penerimaan Pipa" />
                                <x-text-input
                                    id="jam_penerimaan_pipa"
                                    type="time"
                                    class="mt-1 block w-full border-2 border-green-300 focus:border-green-500 focus:ring-green-500 bg-white"
                                    wire:model="jam_penerimaan_pipa"
                                />
                                <p class="mt-1 text-xs text-green-600 flex items-center">
                                    <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Field ini dapat diedit
                                </p>
                                <x-input-error :messages="$errors->get('jam_penerimaan_pipa')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Penanggung Jawab -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            Penanggung Jawab
                            <span class="ml-2 text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded-full">Terkunci</span>
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">Informasi operator dan kepala regu</p>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-700 mb-3">Reproduksi</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <x-input-label for="karu_repro" value="Kepala Regu Repro" />
                                    <select id="karu_repro" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm bg-gray-100 cursor-not-allowed" wire:model="karu_repro" disabled>
                                        <option value="">Pilih Kepala Regu</option>
                                        @foreach($karuOptions as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('karu_repro')" class="mt-2" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Catatan Tambahan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                            </svg>
                            Catatan Tambahan
                            <span class="ml-2 text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded-full">Terkunci</span>
                        </h3>

                        <div>
                            <x-input-label for="keterangan" value="Keterangan" />
                            <textarea id="keterangan" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm bg-gray-100 cursor-not-allowed" wire:model="keterangan" rows="3" disabled readonly></textarea>
                            <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <!-- Enhanced Warning Notice -->
                <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border-l-4 border-yellow-400 rounded-lg p-4 mb-6">
                    <div class="flex">
                        <svg class="h-5 w-5 text-yellow-400 mr-3 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <div class="text-sm">
                            <h4 class="font-semibold text-yellow-800 mb-1">Mode Edit - Pembatasan Akses</h4>
                            <div class="text-yellow-700 space-y-1">
                                <p><strong>Field yang dapat diedit:</strong></p>
                                <ul class="list-disc list-inside ml-2 space-y-1">
                                    <li>Jam Penerimaan Pipa</li>
                                    <li>Pipa Terpakai (pada setiap batch)</li>
                                </ul>
                                <p class="mt-2"><strong>Semua field lainnya terkunci</strong> untuk menjaga integritas data historis.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <x-secondary-button type="button" onclick="window.location.href='{{ route('bon-pipa.show', $bonPipaId) }}'">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        Batal
                    </x-secondary-button>
                    <x-primary-button type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Simpan Perubahan
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</div>
