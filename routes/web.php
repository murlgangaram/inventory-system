
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ComputerController;
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\OtherEquipmentController;

// Redirect homepage to Employee Record
Route::get('/', function () {
    return redirect()->route('employees.index');
});

// Employee Management
Route::resource('employees', EmployeeController::class);

// Computer Management
Route::resource('computers', ComputerController::class)
    ->only(['index', 'store', 'update']);

Route::resource('printers', PrinterController::class)
    ->only(['index', 'store', 'update']);

    // Additional individually tracked equipment: laptops, SSDs, HDDs, RAM and monitors
Route::get('/other-equipment', [OtherEquipmentController::class, 'index'])->name('other-equipment.index');
Route::post('/other-equipment', [OtherEquipmentController::class, 'store'])->name('other-equipment.store');

// Equipment details, maintenance and office transfer history
Route::get('/equipment/{type}/{equipmentId}', [EquipmentController::class, 'show'])->name('equipment.show');
Route::post('/equipment/{type}/{equipmentId}/maintenance', [EquipmentController::class, 'storeMaintenance'])->name('equipment.maintenance.store');
Route::post('/equipment/{type}/{equipmentId}/assignment-activity', [EquipmentController::class, 'storeAssignmentActivity'])->name('equipment.assignment-activity.store');
Route::post('/equipment/{type}/{equipmentId}/transfers', [EquipmentController::class, 'storeTransfer'])->name('equipment.transfers.store');

// Equipment Assignment Routes
Route::resource('assignments', AssignmentController::class)
    ->only(['index', 'store']);

Route::post(
    '/assignments/{assignment}/return',
    [AssignmentController::class, 'returnEquipment']
)->name('assignments.return');

Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
