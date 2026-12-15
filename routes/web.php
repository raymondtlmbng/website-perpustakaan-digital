<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth')->group(function () {
    Route::view('/', 'beranda');
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/buku', [\App\Http\Controllers\BookController::class, 'index']);
    Route::get('/sampul/{book}', [\App\Http\Controllers\BookController::class, 'sampul']);

    Route::middleware('can:kelola')->group(function () {
        
    foreach (['buku' => ['book', \App\Http\Controllers\BookController::class],
              'anggota' => ['member', \App\Http\Controllers\MemberController::class]] as $url => [$p, $c]) {
        Route::get("/$url/tambah", [$c, 'form']);
        Route::post("/$url", [$c, 'save']);
        Route::get("/$url/{{$p}}/ubah", [$c, 'form']);
        Route::put("/$url/{{$p}}", [$c, 'save']);
        Route::delete("/$url/{{$p}}", [$c, 'destroy']);
    }
    Route::get('/anggota', [\App\Http\Controllers\MemberController::class, 'index']);
    Route::get('/pinjam', [\App\Http\Controllers\LoanController::class, 'index']);
    Route::post('/pinjam', [\App\Http\Controllers\LoanController::class, 'store']);
    Route::post('/pinjam/{loan}/kembali', [\App\Http\Controllers\LoanController::class, 'kembali']);
    Route::post('/denda/{fine}/lunas', [\App\Http\Controllers\LoanController::class, 'lunas']);
    Route::get('/laporan', [\App\Http\Controllers\ReportController::class, 'index']);
});
Route::middleware('can:admin')->group(function () {
    $c = \App\Http\Controllers\UserController::class;
    Route::get('/akun', [$c, 'index']);
    Route::get('/akun/tambah', [$c, 'form']);
    Route::post('/akun', [$c, 'save']);
    Route::get('/akun/{user}/ubah', [$c, 'form']);
    Route::put('/akun/{user}', [$c, 'save']);
    Route::delete('/akun/{user}', [$c, 'destroy']);
});
});