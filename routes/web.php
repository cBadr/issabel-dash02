<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CallCenterController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// مسارات المصادقة
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// مسارات تتطلب تسجيل الدخول
Route::middleware(['auth'])->group(function () {
    
    // لوحة التحكم الرئيسية
    Route::get('/dashboard', [CallCenterController::class, 'index'])->name('dashboard');
    
    // سجلات المكالمات
    Route::get('/cdr', [CallCenterController::class, 'cdr'])->name('cdr.index');
    
    // إجراء مكالمة (Click-to-Call)
    Route::post('/call/make', [CallCenterController::class, 'makeCall'])->name('call.make');
    
    // تحديث الإعدادات
    Route::post('/extension/update', [CallCenterController::class, 'updateExtension'])->name('extension.update');

});

Route::get('/', function () {
    return redirect()->route('dashboard');
});
