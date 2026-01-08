<?php

use App\Http\Controllers\AuthConroller;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\UserController;
use App\Models\Status;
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


Route::post('/signup', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/guest/invoice', [InvoiceController::class, 'GuestInvoice']);


Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('/invoice', InvoiceController::class);
    Route::patch('/invoices/{invoice}/status', [StatusController::class, 'updateStatus']);
    Route::get('/statuses', fn () => Status::all());
    Route::apiResource('/company', CompanyController::class);
    Route::get('/dashboard', [DashboardController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('/users', UserController::class);
    Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    $user = $request->user();
    return response()->json([
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'roles' => $user->getRoleNames(),
        'permissions' => $user->getAllPermissions()->pluck('name'),
        ]);
    });
});

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Route::get('/company/invoices/{companyId}', [InvoiceController::class, 'companyInvoices']);
