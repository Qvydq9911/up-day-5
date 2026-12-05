<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'showRegister']);
Route::get('/login', [AuthController::class, 'showLogin']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/logout',   [AuthController::class, 'logout']);

Route::get('/dashboard',       [DashboardController::class, 'index']);
Route::post('/review/{order}', [DashboardController::class, 'addReview']);

Route::get('/order/create', [OrderController::class, 'create']);
Route::post('/order',       [OrderController::class, 'store']);

Route::get('/admin',                [AdminController::class, 'index']);
Route::post('/admin/order/{id}',    [AdminController::class, 'updateStatus']);
