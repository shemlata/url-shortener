<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InviteController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminInviteController;


Route::get('/', fn() => redirect('/login'));

Route::middleware('auth')->group(function () {

    Route::post('/invite', [InviteController::class , 'invite']);
    Route::post('/url', [ShortUrlController::class , 'store']);

    Route::post('/admin/invite', [AdminInviteController::class , 'invite']);

    Route::post('/admin/short-url', [ShortUrlController::class , 'store']);

});

Route::get('/dashboard', [DashboardController::class , 'index'])->middleware('auth');

Route::get('/r/{code}', function ($code) {
    $url = \App\Models\ShortUrl::where('code', $code)->firstOrFail();
    $url->increment('hits');
    return redirect($url->original_url);
});

Route::get('/set-password/{token}', [AuthController::class , 'showForm']);
Route::post('/set-password', [AuthController::class , 'savePassword']);

require __DIR__ . '/auth.php';