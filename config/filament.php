<?php

return [

    // ... existing code ...

    'broadcasting' => [
        // ... existing code ...
    ],

    // ... existing code ...

    'default_filesystem_disk' => env('FILAMENT_FILESYSTEM_DISK', 'public'),

    // ... existing code ...

    'assets_path' => null,

    // ... existing code ...

    'cache_path' => base_path('bootstrap/cache/filament'),

    // ... existing code ...

    'livewire_loading_delay' => 'default',

    // Tambahkan konfigurasi auth di bawah ini
    'auth' => [
        'guard' => env('FILAMENT_AUTH_GUARD', 'web'),
        // Pastikan menggunakan guard yang sama dengan aplikasi utama
    ],

    'panels' => [
        /* \App\Providers\Filament\WarehousePanelProvider::class, */  // pastikan ini benar
    ],

];
