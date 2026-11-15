<?php

use App\Http\Controllers\AdminController;
use App\Http\Middleware\AntiBotHeaders;
use App\Http\Middleware\SimpleAdminAuth;
use Illuminate\Support\Facades\Route;

// Halaman Depan (Landing Page)
Route::get('/', function () {
    return view('home');
})->name('home');

// Prefix URL Admin dinamis dari .env untuk mengelabui URL scanner / subfinder
$adminPrefix = trim((string) env('ADMIN_PATH', 'admin'), '/');
if (empty($adminPrefix)) {
    $adminPrefix = 'admin';
}

Route::prefix($adminPrefix)->name('admin.')->middleware([AntiBotHeaders::class])->group(function () {
    // Guest CMS Authentication
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    // Protected CMS Routes
    Route::middleware([SimpleAdminAuth::class])->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/posters', [AdminController::class, 'update'])->name('posters.update');
        Route::post('/password', [AdminController::class, 'updatePassword'])->name('password.update');
    });
});

// Decoy 404: Jika rute admin dipindahkan ke path rahasia, request ke /admin langsung di-404 kan
if ($adminPrefix !== 'admin') {
    Route::any('/admin/{any?}', function () {
        abort(404);
    })->where('any', '.*');
}
