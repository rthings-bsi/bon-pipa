<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white shadow rounded-lg mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h1 class="text-2xl font-bold text-gray-900">Edit Validasi Warehouse</h1>
                    </div>
                    <a href="{{ route('validasi-wh.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white shadow rounded-lg">
            <form wire:submit.prevent="update">
                <!-- Section: Waktu dan Validasi Pipa -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center space-x-2 mb-4">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h2 class="text-lg font-semibold text-gray-900">Waktu dan Validasi Pipa</h2>
                    </div>
                    <p class="text-sm text-gray-600 mb-6">Isi informasi penyerahan dan pengembalian pipa dibawah ini</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Jam Penyerahan Pipa -->
                        <div>
                            <label for="jam_penyerahan_pipa" class="block text-sm font-medium text-gray-700 mb-2">
                                ⏱️ Jam Penyerahan Pipa *
                            </label>
                            <input type="time" wire:model="jam_penyerahan_pipa" id="jam_penyerahan_pipa"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   required>
                            <p class="mt-1 text-xs text-gray-500">Waktu pipa diserahkan ke Repro</p>
                            @error('jam_penyerahan_pipa') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Jam Pengembalian Pipa -->
                        <div>
                            <label for="jam_pengembalian_pipa" class="block text-sm font-medium text-gray-700 mb-2">
                                ⏱️ Jam Pengembalian Pipa
                            </label>
                            <input type="time" wire:model="jam_pengembalian_pipa" id="jam_pengembalian_pipa"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <p class="mt-1 text-xs text-gray-500">Waktu pipa dikembalikan oleh Repro</p>
                            @error('jam_pengembalian_pipa') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Section: Detail Pengembalian Pipa Per Batch -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center space-x-2 mb-4">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900">Detail Pengembalian Pipa Per Batch</h3>
                    </div>
                    <p class="text-sm text-gray-600 mb-6">Masukkan jumlah pipa yang dikembalikan untuk setiap batch</p>

                    <div class="space-y-4">
                        @if($act_return_pipa)
                            @foreach($act_return_pipa as $index => $batch)
                                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                    <div class="flex items-center justify-between mb-3">
                                        <h4 class="font-medium text-gray-900">
                                            Batch {{ $batch['no_batch'] ?? 'Tidak diketahui' }} -
                                            Jumlah Bon: {{ $batch['bon_quantity'] ?? '0' }} pcs
                                        </h4>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <!-- Nomor Batch -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Batch</label>
                                            <input type="text" value="{{ $batch['no_batch'] ?? 'Tidak diketahui' }}"
                                                   class="w-full rounded-md border-gray-300 bg-gray-50 shadow-sm"
                                                   disabled>
                                            <p class="mt-1 text-xs text-gray-500">Nomor batch otomatis dari sistem</p>
                                        </div>

                                        <!-- Jumlah Pengembalian -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Jumlah Pengembalian *
                                            </label>
                                            <div class="relative">
                                                <input type="number" wire:model="act_return_pipa.{{ $index }}.quantity"
                                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pr-12"
                                                       min="0" placeholder="Jumlah" required>
                                                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                                    <span class="text-gray-500 text-sm">pcs</span>
                                                </div>
                                            </div>
                                            <p class="mt-1 text-xs text-gray-500">Masukkan jumlah pipa yang dikembalikan</p>
                                            @error('act_return_pipa.' . $index . '.quantity')
                                                <span class="text-red-500 text-xs">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2 2v-5m16 0h-2M4 13h2m8-8v2m0 6v2"></path>
                                </svg>
                                <p>Tidak ada data batch tersedia</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Karu Warehouse -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div>
                        <label for="karu_wh" class="block text-sm font-medium text-gray-700 mb-2">
                            Karu Warehouse *
                        </label>
                        <select wire:model="karu_wh" id="karu_wh"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required>
                            <option value="">Pilih Kepala Regu</option>
                            <option value="Iwan Setiawan">Iwan Setiawan</option>
                            <option value="Suharman">Suharman</option>
                            <option value="Nasoka">Nasoka</option>
                            <option value="Situsin">Situsin</option>
                            <option value="Trisno Waluyo">Trisno Waluyo</option>
                            <option value="Mulyono">Mulyono</option>
                        </select>
                        @error('karu_wh') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                    <a href="{{ route('validasi-wh.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove>Simpan</span>
                        <span wire:loading>Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
