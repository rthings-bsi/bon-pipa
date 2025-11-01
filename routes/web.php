<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BonPipaPdfController;
use App\Http\Livewire\BonPipa\Edit as BonPipaEdit;
use App\Http\Livewire\BonPipa\Show as BonPipaShow;
use App\Http\Livewire\BonPipa\Index as BonPipaIndex;
use App\Http\Livewire\BonPipa\Create as BonPipaCreate;
use App\Http\Livewire\ValidasiWh\Create as ValidasiWhCreate;
use App\Http\Livewire\ValidasiWh\Edit as ValidasiWhEdit;
use App\Http\Livewire\ValidasiWh\Index as ValidasiWhIndex;
use App\Http\Livewire\ValidasiWh\ValidasiWhComponent;
use App\Http\Livewire\ValidasiWh\ValidasiWhShow;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Home page
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Bon Pipa Routes
    Route::prefix('bon-pipa')->name('bon-pipa.')->group(function () {
        Route::get('/', BonPipaIndex::class)->name('index');
        Route::get('/create', BonPipaCreate::class)->name('create');
        Route::get('/{bonPipa}', BonPipaShow::class)->name('show');
        Route::get('/{bonPipa}/edit', BonPipaEdit::class)->name('edit');
        // PDF download route - use the controller
        Route::get('/{bonPipa}/pdf', [BonPipaPdfController::class, 'downloadSingle'])->name('pdf');
    });

    // Validasi Warehouse Routes
    Route::prefix('validasi-warehouse')->name('validasi-warehouse.')->group(function () {
        Route::get('/', ValidasiWhIndex::class)->name('index');
        Route::get('/{validasiWh}/edit', ValidasiWhEdit::class)->name('edit');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/validasi-wh', ValidasiWhIndex::class)->name('validasi-wh.index');
    Route::get('/validasi-wh/{id}/edit', ValidasiWhEdit::class)->name('validasi-wh.edit');
});

// PDF download - Bulk Bon Pipa
Route::get('/bon-pipa-bulk/pdf', [BonPipaPdfController::class, 'downloadBulk'])
    ->name('bon-pipa.bulk-pdf');


// HTML Preview - Bulk Data Kirim Sanko
/* Route::get('/data-kirim-sanko/preview', function (Request $request) {
    $idsParam = $request->query('ids', '');

    $ids = collect(explode(',', $idsParam))
        ->map(fn($id) => trim($id))
        ->filter(fn($id) => is_numeric($id) && $id > 0)
        ->unique()
        ->values();

    $dataKirim = $ids->isNotEmpty()
        ? DataKirimSanko::whereIn('id', $ids)->get()
        : collect();

    return view('pdf.data-kirim-sanko-bulk', compact('dataKirim'));
})->name('data-kirim-sanko.preview'); */

// Admin login redirect
Route::get('/admin-login', fn() => redirect()->route('filament.admin.auth.login'));

/* // Tes route ke controller cek
Route::get('/cek', [cek::class, 'index'])->name('cek.index'); */

Route::post('/login', [AuthController::class, 'login']);

// Add GET route for login form
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

// Alternative: Use Laravel's built-in logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Add this route for password update functionality
/* Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.update'); */

Route::middleware(['auth', 'super_admin'])->group(function () {
    // Routes that require super admin access
    Route::prefix('admin')->name('admin.')->group(function () {
        // Add your super admin specific routes here
    });
});

Route::middleware(['auth', 'role:superadmin'])->group(function () {
    // routes for superadmin (keeping existing for compatibility)
});

Route::middleware(['auth', 'role:user repro'])->group(function () {
    // routes for user repro
});

Route::middleware(['auth', 'role:user wh'])->group(function () {
    // routes for user wh
});

if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}


