{{-- Save as: resources/views/filament/widgets/stats-filter-controls.blade.php --}}

<div class="px-4 py-2 bg-white rounded-lg shadow dark:bg-gray-800 mb-4 flex items-center justify-between">
    <div class="flex items-center space-x-2">
        <x-heroicon-o-adjustments-horizontal class="w-5 h-5 text-gray-500" />
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Data Range:</span>
    </div>

    <div class="flex space-x-2">
        @foreach ([7, 14, 30] as $days)
            <button
                wire:click="$set('filterDays', {{ $days }})"
                type="button"
                class="px-3 py-1 text-xs rounded-full transition-colors {{ $filterDays == $days ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' }}"
            >
                {{ $days }} days
            </button>
        @endforeach
    </div>

    <div>
        <button
            id="refreshStatsButton"
            wire:click="$refresh"
            class="p-1 text-gray-500 hover:text-primary-500 transition-colors rounded-full hover:bg-gray-100 dark:hover:bg-gray-700"
        >
            <x-heroicon-o-arrow-path class="w-5 h-5" />
        </button>
    </div>
</div>

<script>
    // Add rotating animation when refresh button is clicked
    document.addEventListener('livewire:load', function() {
        const refreshButton = document.getElementById('refreshStatsButton');
        if (refreshButton) {
            refreshButton.addEventListener('click', function() {
                const icon = this.querySelector('svg');
                icon.classList.add('animate-spin');

                setTimeout(() => {
                    icon.classList.remove('animate-spin');
                }, 1000);
            });
        }
    });
</script>