<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ComputerController;
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\OtherEquipmentController;
use App\Http\Controllers\EquipmentSpreadsheetController;

// Redirect homepage to Employee Record
Route::get('/', function () {
    return redirect()->route('employees.index');
});

Route::view('/dashboard', 'index')->name('dashboard');

// Equipment spreadsheet import/export
Route::get('/equipment-export', [EquipmentSpreadsheetController::class, 'export'])->name('equipment.export');
Route::get('/equipment-import-template', [EquipmentSpreadsheetController::class, 'template'])->name('equipment.import-template');
Route::post('/equipment-import', [EquipmentSpreadsheetController::class, 'import'])->name('equipment.import');

// Employee Management
Route::resource('employees', EmployeeController::class);

// Computer Management
Route::resource('computers', ComputerController::class)
    ->only(['index', 'store', 'update']);

// Update individually tracked equipment (Laptop, SSD, HDD, RAM, Monitor).
Route::put('/equipment-assets/{equipmentAsset}', [ComputerController::class, 'updateOtherEquipment'])
    ->name('equipment-assets.update');

// Keep legacy printer index URL, but show the unified Equipment Record.
Route::get('/printers', function () {
    return redirect()->route('computers.index');
})->name('printers.index');
Route::post('/printers', [PrinterController::class, 'store'])->name('printers.store');
Route::put('/printers/{printer}', [PrinterController::class, 'update'])->name('printers.update');

    // Additional individually tracked equipment: laptops, SSDs, HDDs, RAM and monitors
// Keep the legacy list URL pointing to the unified Equipment Record.
Route::get('/other-equipment', function () {
    return redirect()->route('computers.index');
})->name('other-equipment.index');
Route::post('/other-equipment', [OtherEquipmentController::class, 'store'])->name('other-equipment.store');

// Equipment details, maintenance and office transfer history
Route::get('/equipment/{type}/{equipmentId}', [EquipmentController::class, 'show'])->name('equipment.show');
Route::put('/equipment/{type}/{equipmentId}/purchase-warranty', [EquipmentController::class, 'updatePurchaseWarranty'])->name('equipment.purchase-warranty.update');
Route::post('/equipment/{type}/{equipmentId}/maintenance', [EquipmentController::class, 'storeMaintenance'])->name('equipment.maintenance.store');
Route::post('/equipment/{type}/{equipmentId}/assignment-activity', [EquipmentController::class, 'storeAssignmentActivity'])->name('equipment.assignment-activity.store');
Route::post('/equipment/{type}/{equipmentId}/transfers', [EquipmentController::class, 'storeTransfer'])->name('equipment.transfers.store');

// Return action used by the Manage Equipment History modal.
Route::get('/assignments', function () {
    return redirect()->route('computers.index');
});

Route::post(
    '/assignments/{assignment}/return',
    [AssignmentController::class, 'returnEquipment']
)->name('assignments.return');

Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
