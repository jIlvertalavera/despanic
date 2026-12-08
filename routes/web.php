<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BaleCompositionController;
use App\Http\Controllers\BaleDryingController;
use App\Http\Controllers\BalePackagingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestemmingClousureController;
use App\Http\Controllers\DestemmingDeliveryController;
use App\Http\Controllers\DestemmingDrawerController;
use App\Http\Controllers\DestemmingPreparationController;
use App\Http\Controllers\DetailedDestemmingController;
use App\Http\Controllers\DrawersEntryController;
use App\Http\Controllers\DryingClosureController;
use App\Http\Controllers\DryingReceptionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ExitDryingController;
use App\Http\Controllers\LotsDetailController;
use App\Http\Controllers\LotsReceptionController;
use App\Http\Controllers\OvenHornoController;
use App\Http\Controllers\PilonController;
use App\Http\Controllers\PilonOriginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TemperatureController;
use App\Http\Controllers\TobaccoClassController;
use App\Http\Controllers\VeinDestemmingController;
use App\Http\Middleware\CheckRole;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ÁREA 01: RECEPCIÓN
    Route::middleware([CheckRole::class . ':Administrador General,Encargado Recepcion'])->group(function () {
        Route::get('/reception-menu', fn () => view('receptions.menu'))->name('receptions.menu');

        Route::resource('lots_receptions', LotsReceptionController::class);
        Route::resource('lots_details', LotsDetailController::class);

        Route::get('/reportes/recepcion/pdf', [ReportController::class, 'receptionsPdf'])->name('reports.receptions.pdf');
        Route::get('/reportes/recepcion/excel', [ReportController::class, 'receptionsExcel'])->name('reports.receptions.excel');
    });

    // ÁREA 02: PILONES
    Route::middleware([CheckRole::class . ':Administrador General,Encargado Pilones'])->group(function () {
        Route::get('/pilons-menu', fn () => view('menu.pilons'))->name('pilons.menu');

        Route::resource('pilons', PilonController::class);
        Route::resource('pilon_origins', PilonOriginController::class);
        Route::resource('events', EventController::class);
        Route::resource('temperatures', TemperatureController::class);

        Route::get('/reportes/pilones/pdf', [ReportController::class, 'pilonsPdf'])->name('reports.pilons.pdf');
        Route::get('/reportes/pilones/excel', [ReportController::class, 'pilonsExcel'])->name('reports.pilons.excel');
    });

    // ÁREA 03: DESPALILLO
    Route::middleware([CheckRole::class . ':Administrador General,Encargado Despalillo'])->group(function () {
        Route::get('/destemmings-menu', fn () => view('menu.destemmings'))->name('destemmings.menu');

        Route::resource('destemming_preparations', DestemmingPreparationController::class);
        Route::resource('employees', EmployeeController::class);
        Route::resource('destemming_deliveries', DestemmingDeliveryController::class);
        Route::resource('tobacco_classes', TobaccoClassController::class);
        Route::resource('detailed_destemmings', DetailedDestemmingController::class);
        Route::resource('destemming_drawers', DestemmingDrawerController::class);
        Route::resource('vein_destemmings', VeinDestemmingController::class);
        Route::resource('destemming_closures', DestemmingClousureController::class);

        Route::get('/reportes/despalillo/pdf', [ReportController::class, 'destemmingPdf'])->name('reports.destemming.pdf');
        Route::get('/reportes/despalillo/excel', [ReportController::class, 'destemmingExcel'])->name('reports.destemming.excel');
    });

    // ÁREA 04: SECADERO
    Route::middleware([CheckRole::class . ':Administrador General,Encargado Secadero'])->group(function () {
        Route::get('/dryings-menu', fn () => view('menu.dryings'))->name('dryings.menu');

        Route::resource('drying_receptions', DryingReceptionController::class);
        Route::resource('drawers_entrys', DrawersEntryController::class);
        Route::resource('oven_hornos', OvenHornoController::class);
        Route::resource('exit_dryings', ExitDryingController::class);
        Route::resource('drying_closures', DryingClosureController::class);

        Route::get('/reportes/secadero/pdf', [ReportController::class, 'dryingPdf'])->name('reports.drying.pdf');
        Route::get('/reportes/secadero/excel', [ReportController::class, 'dryingExcel'])->name('reports.drying.excel');
    });

    // ÁREA 05: PACAS
    Route::middleware([CheckRole::class . ':Administrador General,Encargado Pacas'])->group(function () {
        Route::get('/bales-menu', fn () => view('menu.bales'))->name('bales.menu');

        Route::resource('bale_dryings', BaleDryingController::class);
        Route::resource('bale_compositions', BaleCompositionController::class);
        Route::resource('bale_packagings', BalePackagingController::class);

        Route::get('/reportes/pacas/pdf', [ReportController::class, 'balesPdf'])->name('reports.bales.pdf');
        Route::get('/reportes/pacas/excel', [ReportController::class, 'balesExcel'])->name('reports.bales.excel');
    });
});

Route::get('/olvide-mi-contrasena', function () {
    return view('auth.forgot-password');
})->name('soporte.password');

require __DIR__ . '/auth.php';
