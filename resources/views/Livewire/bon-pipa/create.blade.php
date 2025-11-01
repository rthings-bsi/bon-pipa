<div class="livewire-component">
            <div class="hero-section py-8 mb-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
                        <!-- Title Section -->
                        <div class="flex flex-col space-y-2">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="16" y1="13" x2="8" y2="13"></line>
                                        <line x1="16" y1="17" x2="8" y2="17"></line>
                                        <line x1="10" y1="9" x2="8" y2="9"></line>
                                    </svg>
                                </div>
                                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 section-title">
                                    {{ __('Tambah Bon Pipa') }}
                                </h1>
                            </div>
                            <p class="text-sm sm:text-base text-gray-600 leading-relaxed max-w-2xl">
                                Buat dokumen bon pipa baru untuk permintaan material dari gudang ke area produksi
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-3 lg:flex-shrink-0">
                            <!-- Quick Help Button -->
                            {{-- <button type="button" class="inline-flex items-center justify-center px-4 py-2.5 bg-white border border-gray-300 rounded-xl font-medium text-sm text-gray-700 hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                    <path d="M12 17h.01"></path>
                                </svg>
                                <span class="hidden sm:inline">Bantuan</span>
                                <span class="sm:hidden">Help</span>
                            </button> --}}

                            <!-- Back Button -->
                            <a href="{{ route('bon-pipa.index') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-white border-2 border-gray-300 rounded-xl font-semibold text-sm text-gray-700 hover:bg-gray-50 hover:border-blue-400 hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-sm group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 transition-transform duration-200 group-hover:-translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="19" y1="12" x2="5" y2="12"></line>
                                    <polyline points="12 19 5 12 12 5"></polyline>
                                </svg>
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Display flash messages -->
            @if (session()->has('message'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form wire:submit.prevent="store">
                <!-- Hidden Fields -->
                <input type="hidden" wire:model="diameter" />
                <input type="hidden" wire:model="tebal" />
                <input type="hidden" wire:model="panjang" />
                <input type="hidden" wire:model="user_id" />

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
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">Detail dasar dokumen bon pipa</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="tanggal" value="Tanggal" />
                                <x-text-input id="tanggal" type="date" class="mt-1 block w-full" wire:model="tanggal" disabled />
                                <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="no_order" value="No Order" />
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                        500000
                                    </span>
                                    <x-text-input id="no_order" type="text" class="block w-full rounded-none rounded-r-md" wire:model.lazy="no_order" placeholder="Masukkan nomor order" maxlength="10" />
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Nomor order akan otomatis diawali dengan 500000</p>
                                <x-input-error :messages="$errors->get('no_order')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="work_center" value="Work Center" />
                                <select id="work_center" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" wire:model="work_center">
                                    <option value="">Pilih Work Center</option>
                                    @foreach ($workCenters as $center)
                                        <option value="{{ $center->work_center }}">{{ $center->work_center }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('work_center')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="digunakan_untuk" value="Digunakan Untuk" />
                                <select id="digunakan_untuk" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" wire:model="digunakan_untuk">
                                    <option value="">Pilih Penggunaan</option>
                                    <option value="Cutting">Cutting</option>
                                    <option value="Packing">Packing</option>
                                    <option value="Deburing">Deburing</option>
                                    <option value="Endbrushing">Endbrushing</option>
                                    <option value="Swaging">Swaging</option>
                                    <option value="Repair">Repair</option>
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
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">Informasi tentang material yang digunakan</p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="customer" value="Customer" />
                                <x-text-input id="customer" type="text" class="mt-1 block w-full bg-gray-100" wire:model="customer" readonly />
                                <x-input-error :messages="$errors->get('customer')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="kode_material" value="Kode Material" />
                                <select id="kode_material" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" wire:model="kode_material">
                                    <option value="">Pilih Kode Material</option>
                                    @foreach($materials as $material)
                                        <option value="{{ $material->kode_material }}">
                                            {{ $material->kode_material }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('kode_material')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="deskripsi" value="Ukuran" />
                                <x-text-input id="deskripsi" type="text" class="mt-1 block w-full bg-gray-100" wire:model="deskripsi" readonly />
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
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">Jumlah dan alokasi penggunaan pipa</p>

                        <div class="space-y-4">
                            @foreach($batch_details as $index => $batch)
                            <div class="border p-4 rounded-lg bg-gray-50">
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="font-medium text-gray-700">Batch #{{ $index + 1 }}</h4>
                                    <button type="button" wire:click="removeBatch({{ $index }})" class="text-red-600 hover:text-red-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="15" y1="9" x2="9" y2="15"></line>
                                            <line x1="9" y1="9" x2="15" y2="15"></line>
                                        </svg>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="batch_details.{{ $index }}.no_batch" value="No Batch" />
                                        <x-text-input id="batch_details.{{ $index }}.no_batch" type="text" class="mt-1 block w-full" wire:model="batch_details.{{ $index }}.no_batch" placeholder="Masukkan nomor batch" />
                                        <x-input-error :messages="$errors->get('batch_details.'.$index.'.no_batch')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="batch_details.{{ $index }}.quantity" value="Quantity" />
                                        <x-text-input id="batch_details.{{ $index }}.quantity" type="number" class="mt-1 block w-full" wire:model="batch_details.{{ $index }}.quantity" placeholder="Masukkan jumlah" min="1" />
                                        <x-input-error :messages="$errors->get('batch_details.'.$index.'.quantity')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            <div class="flex justify-between items-center">
                                <button type="button" wire:click="addBatch" class="inline-flex items-center px-4 py-2 bg-blue-100 border border-transparent rounded-md font-semibold text-xs text-blue-700 uppercase tracking-widest hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="12" y1="5" x2="12" y2="19"></line>
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                    </svg>
                                    Tambah Batch
                                </button>

                                <div class="text-right">
                                    <span class="text-sm text-gray-600">Total Bon Pipa:</span>
                                    <span class="ml-2 font-medium text-lg text-blue-600">{{ $bon_pipa }}</span>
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
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">Detail waktu proses bon pipa</p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="jam_kerja" value="Jam Kerja" />
                                <select id="jam_kerja" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" wire:model="jam_kerja">
                                    <option value="">Pilih Jam Kerja</option>
                                    <option value="07:00 - 15:00">07:00 - 15:00 (Shift 1 Normal)</option>
                                    <option value="15:00 - 23:00">15:00 - 23:00 (Shift 2 Normal)</option>
                                    <option value="23:00 - 07:00">23:00 - 07:00 (Shift 3 Normal)</option>
                                    <option value="07:00 - 12.00">07:00 - 12.00 (Setengah Hari)</option>
                                    <option value="13:00 - 18.00">13:00 - 18.00 (Setengah Hari)</option>
                                    <option value="18:00 - 23.00">18:00 - 23.00 (Setengah Hari)</option>
                                    <option value="07:00 - 18:00">07:00 - 18:00 (Shift 1 Panjang)</option>
                                    <option value="18:00 - 07:00">18:00 - 07:00 (Shift 2 Panjang)</option>
                                </select>
                                <x-input-error :messages="$errors->get('jam_kerja')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="jam_bon_pipa" value="Jam Permintaan Pipa" />
                                <x-text-input id="jam_bon_pipa" type="time" class="mt-1 block w-full bg-gray-100" wire:model="jam_bon_pipa" readonly />
                                <x-input-error :messages="$errors->get('jam_bon_pipa')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="jam_penerimaan_pipa" value="Jam Penerimaan Pipa" />
                                <x-text-input id="jam_penerimaan_pipa" type="time" class="mt-1 block w-full" wire:model="jam_penerimaan_pipa" />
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
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">Informasi operator dan kepala regu</p>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-700 mb-3">Reproduksi</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <x-input-label for="karu_repro" value="Kepala Regu Repro" />
                                    <select id="karu_repro" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" wire:model="karu_repro">
                                        <option value="">Pilih Kepala Regu</option>
                                        <option value="Kurniawan">Kurniawan</option>
                                        <option value="Purwadi">Purwadi</option>
                                        <option value="Andika Mandala">Andika Mandala</option>
                                        <option value="Triyono">Triyono</option>
                                        <option value="Sugeng Ismail">Sugeng Ismail</option>
                                        <option value="Wakhyu Hendrik">Wakhyu Hendrik</option>
                                        <option value="Syarif Hidayatullah">Syarif Hidayatullah</option>
                                        <option value="Safrul Hidayat">Safrul Hidayat</option>
                                        <option value="Dadang Iskandar">Dadang Iskandar</option>
                                        <option value="Edi Supriadi">Edi Supriadi</option>
                                        <option value="Endang Suhendar">Endang Suhendar</option>
                                        <option value="Firyono">Firyono</option>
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
                        </h3>

                        <div>
                            <x-input-label for="keterangan" value="Keterangan" />
                            <textarea id="keterangan" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" wire:model="keterangan" rows="3"></textarea>
                            <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <x-secondary-button type="button" class="mr-3" onclick="window.location.href='{{ route('bon-pipa.index') }}'">
                        Batal
                    </x-secondary-button>
                    <x-primary-button type="submit">
                        Simpan
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
/* Modern Soft Luxury Color Palette */
:root {
    --primary-50: #fdf7f0;
    --primary-100: #f9e8d9;
    --primary-200: #f2d1b3;
    --primary-300: #e9b087;
    --primary-400: #de8a5a;
    --primary-500: #d4613a;
    --primary-600: #c54d2c;
    --primary-700: #a43f26;
    --primary-800: #843425;
    --primary-900: #6c2c20;

    --neutral-50: #fafaf9;
    --neutral-100: #f5f5f4;
    --neutral-200: #e7e5e4;
    --neutral-300: #d6d3d1;
    --neutral-400: #a8a29e;
    --neutral-500: #78716c;
    --neutral-600: #57534e;
    --neutral-700: #44403c;
    --neutral-800: #292524;
    --neutral-900: #1c1917;
}

/* Modern Glass Morphism Effects */
.glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

/* Gradient Backgrounds */
.gradient-primary {
    background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
}

.gradient-neutral {
    background: linear-gradient(135deg, var(--neutral-100), var(--neutral-200));
}

/* Modern Input Styling */
.modern-input {
    background: rgba(255, 255, 255, 0.8);
    border: 2px solid transparent;
    border-radius: 12px;
    padding: 14px 18px;
    transition: all 0.3s ease;
    font-size: 14px;
    backdrop-filter: blur(10px);
}

.modern-input:focus {
    background: rgba(255, 255, 255, 0.95);
    border-color: var(--primary-400);
    box-shadow: 0 0 0 4px rgba(212, 97, 58, 0.1);
    transform: translateY(-1px);
}

/* Modern Button Styling */
.btn-primary-modern {
    background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
    border: none;
    border-radius: 12px;
    padding: 14px 28px;
    color: white;
    font-weight: 600;
    font-size: 14px;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(212, 97, 58, 0.3);
}

.btn-primary-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(212, 97, 58, 0.4);
}

.btn-secondary-modern {
    background: rgba(255, 255, 255, 0.9);
    border: 2px solid var(--neutral-300);
    border-radius: 12px;
    padding: 12px 26px;
    color: var(--neutral-700);
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-secondary-modern:hover {
    background: rgba(255, 255, 255, 1);
    border-color: var(--primary-400);
    transform: translateY(-1px);
}

/* Section Headers */
.section-header {
    background: linear-gradient(135deg, var(--primary-50), var(--primary-100));
    border-left: 4px solid var(--primary-500);
    border-radius: 12px;
    padding: 20px 24px;
    margin-bottom: 24px;
}

/* Batch Cards */
.batch-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(245, 245, 244, 0.8));
    border: 1px solid var(--neutral-200);
    border-radius: 16px;
    padding: 24px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.batch-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-400), var(--primary-500));
}

.batch-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
}

/* Modern Select Styling */
.modern-select {
    background: rgba(255, 255, 255, 0.8);
    border: 2px solid transparent;
    border-radius: 12px;
    padding: 14px 18px;
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23d4613a' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 20px;
    transition: all 0.3s ease;
}

.modern-select:focus {
    background: rgba(255, 255, 255, 0.95);
    border-color: var(--primary-400);
    box-shadow: 0 0 0 4px rgba(212, 97, 58, 0.1);
}

/* Icon Styling */
.icon-primary {
    color: var(--primary-500);
    filter: drop-shadow(0 2px 4px rgba(212, 97, 58, 0.2));
}

/* Toast Messages */
.toast-success {
    background: linear-gradient(135deg, #10b981, #059669);
    border: none;
    border-radius: 12px;
    color: white;
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
}

.toast-error {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    border: none;
    border-radius: 12px;
    color: white;
    box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
}

/* Floating Action Elements */
.floating-summary {
    position: sticky;
    top: 20px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

/* Responsive Enhancements */
@media (max-width: 768px) {
    .glass-card {
        margin: 10px;
        border-radius: 16px;
    }

    .section-header {
        padding: 16px 20px;
    }

    .batch-card {
        padding: 20px;
    }
}

/* Animation Classes */
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-in {
    animation: slideInUp 0.6s ease-out;
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: var(--neutral-100);
}

::-webkit-scrollbar-thumb {
    background: var(--primary-300);
    border-radius: 4px;
}

</style>
@endpush

@push('scripts')
<script>
// Add smooth interactions
document.addEventListener('DOMContentLoaded', function() {
    // Add animation classes to cards
    const cards = document.querySelectorAll('.glass-card');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('animate-slide-in');
        }, index * 100);
    });

    // Enhanced form interactions
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
            this.parentElement.style.transition = 'transform 0.2s ease';
        });

        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });

    // Page transition animation
    document.body.classList.add('page-transition');

    // Staggered card animations
    const sectionCards = document.querySelectorAll('.section-card');
    sectionCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 150}ms`;
        card.classList.add('page-transition');
    });

    // Enhanced input interactions
    const modernInputs = document.querySelectorAll('.input-modern');
    modernInputs.forEach(input => {
        // Focus enhancement
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
            this.parentElement.style.transition = 'transform 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
        });

        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });

        // Typing effect
        input.addEventListener('input', function() {
            if (this.value.length > 0) {
                this.style.backgroundColor = 'rgba(255, 255, 255, 0.98)';
            } else {
                this.style.backgroundColor = 'rgba(248, 250, 252, 0.8)';
            }
        });
    });

    // Button ripple effect
    const buttons = document.querySelectorAll('.btn-primary-luxury, .btn-secondary-luxury');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.position = 'absolute';
            ripple.style.borderRadius = '50%';
            ripple.style.backgroundColor = 'rgba(255, 255, 255, 0.6)';
            ripple.style.transform = 'scale(0)';
            ripple.style.animation = 'ripple 0.6s linear';
            ripple.style.pointerEvents = 'none';

            this.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });

    // Smooth scroll enhancement
    const links = document.querySelectorAll('a[href^="#"]');
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Form validation enhancement
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('.btn-primary-luxury');
            if (submitBtn) {
                submitBtn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Menyimpan...
                `;
                submitBtn.disabled = true;
            }
        });
    }

    // Add ripple animation keyframes
    const style = document.createElement('style');
    style.textContent = `
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
});
</script>
@endpush

@push('styles')
<style>
/* Additional Modern Enhancements */
.hero-section {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23e2e8f0' fill-opacity='0.3'%3E%3Ccircle cx='30' cy='30' r='1'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
    opacity: 0.5;
}

.form-container {
    position: relative;
    z-index: 10;
}

.section-card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(226, 232, 240, 0.3);
    border-radius: 20px;
    box-shadow:
        0 10px 40px rgba(0, 0, 0, 0.05),
        0 4px 20px rgba(0, 0, 0, 0.03),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.section-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(226, 232, 240, 0.6), transparent);
}

.section-card:hover {
    transform: translateY(-4px);
    box-shadow:
        0 20px 60px rgba(0, 0, 0, 0.08),
        0 8px 30px rgba(0, 0, 0, 0.05);
}

.section-title {
    background: linear-gradient(135deg, #1e293b, #334155);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 700;
    letter-spacing: -0.025em;
}

.input-modern {
    background: rgba(248, 250, 252, 0.8);
    border: 2px solid rgba(226, 232, 240, 0.6);
    border-radius: 14px;
    padding: 16px 20px;
    font-size: 14px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1);
}

.input-modern:focus {
    background: rgba(255, 255, 255, 0.95);
    border-color: #818cf8;
    box-shadow:
        0 0 0 4px rgba(129, 140, 248, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
    transform: translateY(-1px);
}

.btn-primary-luxury {
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    border: none;
    border-radius: 14px;
    padding: 16px 32px;
    color: white;
    font-weight: 600;
    font-size: 14px;
    letter-spacing: 0.5px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow:
        0 8px 25px rgba(99, 102, 241, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
    position: relative;
    overflow: hidden;
}

.btn-primary-luxury::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-primary-luxury:hover::before {
    left: 100%;
}

.btn-primary-luxury:hover {
    transform: translateY(-2px);
    box-shadow:
        0 12px 40px rgba(99, 102, 241, 0.4),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
}

.btn-secondary-luxury {
    background: rgba(248, 250, 252, 0.9);
    border: 2px solid rgba(226, 232, 240, 0.6);
    border-radius: 14px;
    padding: 14px 30px;
    color: #475569;
    font-weight: 500;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1);
}

.btn-secondary-luxury:hover {
    background: rgba(255, 255, 255, 1);
    border-color: #818cf8;
    transform: translateY(-1px);
    box-shadow:
        0 4px 15px rgba(0, 0, 0, 0.05),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
}

.batch-card-luxury {
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.95), rgba(248, 250, 252, 0.9));
    border: 1px solid rgba(226, 232, 240, 0.4);
    border-radius: 18px;
    padding: 28px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    box-shadow:
        0 4px 20px rgba(0, 0, 0, 0.03),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
}

.batch-card-luxury::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #6366f1, #8b5cf6);
    border-radius: 18px 18px 0 0;
}

.batch-card-luxury:hover {
    transform: translateY(-3px);
    box-shadow:
        0 15px 40px rgba(0, 0, 0, 0.06),
        inset 0 1px 0 rgba(255, 255, 255, 0.9);
}

.icon-luxury {
    color: #6366f1;
    filter: drop-shadow(0 2px 8px rgba(99, 102, 241, 0.2));
}

.floating-total {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(248, 250, 252, 0.9));
    backdrop-filter: blur(25px);
    border: 1px solid rgba(226, 232, 240, 0.3);
    border-radius: 16px;
    padding: 20px 24px;
    box-shadow:
        0 10px 35px rgba(0, 0, 0, 0.08),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    position: sticky;
    top: 20px;
    z-index: 20;
}

.gradient-text {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 700;
}

/* Loading Animation */
.loading-shimmer {
    background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
    background-size: 200% 100%;
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

/* Enhanced Transitions */
.page-transition {
    animation: pageSlideIn 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes pageSlideIn {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .section-card {
        margin: 16px;
        border-radius: 16px;
        padding: 20px;
    }

    .batch-card-luxury {
        padding: 20px;
        border-radius: 14px;
    }

    .btn-primary-luxury,
    .btn-secondary-luxury {
        padding: 14px 24px;
        font-size: 13px;
    }
}

/* Accessibility Improvements */
.focus-visible {
    outline: 2px solid #6366f1;
    outline-offset: 2px;
}

/* Dark Mode Support */
@media (prefers-color-scheme: dark) {
    .section-card {
        background: rgba(30, 41, 59, 0.95);
        border-color: rgba(71, 85, 105, 0.3);
    }

    .input-modern {
        background: rgba(51, 65, 85, 0.8);
        border-color: rgba(71, 85, 105, 0.6);
        color: #e2e8f0;
    }
}
</style>
@endpush
