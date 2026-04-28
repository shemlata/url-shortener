<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\UrlController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});


// super admin code start here
Route::middleware(['auth','role:super_admin'])->group(function(){
    Route::get('/admin',[SuperAdminController::class,'index']);

    Route::get('/admin/clients',[SuperAdminController::class,'clients']);
    Route::post('/admin/client/store',[SuperAdminController::class,'storeClient']);

    Route::get('/admin/urls',[SuperAdminController::class,'urls']);
    Route::get('/admin/report',[SuperAdminController::class,'report']);
    Route::get('/admin/export',[SuperAdminController::class,'export']);
});

Route::get('/admin/stats',[SuperAdminController::class,'stats']);
// super admin code end here

// client admin code start here
Route::middleware(['auth','role:client_admin'])->group(function(){
    Route::get('/client',[ClientController::class,'index']);

    Route::get('/client/urls',[ClientController::class,'urls']);

    Route::get('/client/members',[ClientController::class,'members']);
    Route::post('/client/invite',[ClientController::class,'invite']);

    Route::get('/client/report',[ClientController::class,'report']);
    Route::get('/client/export',[ClientController::class,'export']);
});
// client admin end here


// member code start here
Route::middleware(['auth','role:member'])->group(function(){
    Route::get('/member',[MemberController::class,'index']);
    Route::post('/member/url',[MemberController::class,'store']);

   Route::get('/member/export',[MemberController::class,'export'])->middleware('auth');
});
// member code end here



Route::post('/generate-url',[UrlController::class,'store']);



Route::middleware('auth')->group(function () {
    Route::get('/profile',[ProfileController::class,'edit'])->name('profile.edit');
});

 Route::get('/generate-code/{code}',[UrlController::class,'redirect']);


require __DIR__.'/auth.php';