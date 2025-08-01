<?php

use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\ItemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('throttle:api')->group(function () {
    
    // Health check endpoint
    Route::get('/health', function () {
        return response()->json([
            'status' => 'OK',
            'timestamp' => now(),
            'environment' => app()->environment(),
            'version' => '1.0.0'
        ]);
    })->name('health');

    // Department routes
    Route::apiResource('departments', DepartmentController::class);
    Route::get('departments/{id}/items', [DepartmentController::class, 'withItems'])
        ->name('departments.items');
    Route::get('departments/{id}/statistics', [DepartmentController::class, 'statistics'])
        ->name('departments.statistics');
    Route::get('departments-options', [DepartmentController::class, 'options'])
        ->name('departments.options');

    // Item routes
    Route::apiResource('items', ItemController::class);
    Route::get('items-low-stock', [ItemController::class, 'lowStock'])
        ->name('items.low-stock');
    Route::patch('items/{id}/stock', [ItemController::class, 'updateStock'])
        ->name('items.update-stock');
    Route::get('departments/{departmentId}/items', [ItemController::class, 'byDepartment'])
        ->name('departments.items.index');

});

// Fallback route for undefined API endpoints
Route::fallback(function () {
    return response()->json([
        'message' => 'Endpoint não encontrado.',
        'available_endpoints' => [
            'GET /api/health' => 'Health check',
            'GET /api/departments' => 'List departments',
            'POST /api/departments' => 'Create department',
            'GET /api/departments/{id}' => 'Show department',
            'PUT /api/departments/{id}' => 'Update department',
            'DELETE /api/departments/{id}' => 'Delete department',
            'GET /api/departments/{id}/items' => 'Department with items',
            'GET /api/departments/{id}/statistics' => 'Department statistics',
            'GET /api/departments-options' => 'Department options for select',
            'GET /api/items' => 'List items',
            'POST /api/items' => 'Create item',
            'GET /api/items/{id}' => 'Show item',
            'PUT /api/items/{id}' => 'Update item',
            'DELETE /api/items/{id}' => 'Delete item',
            'GET /api/items-low-stock' => 'Items with low stock',
            'PATCH /api/items/{id}/stock' => 'Update item stock',
            'GET /api/departments/{departmentId}/items' => 'Items by department',
        ]
    ], 404);
});
