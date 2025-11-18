<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/', 'Index');

/*Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');*/

/*Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';*/
// Inclure les routes d'authentification
require __DIR__.'/auths.php';

//creation d'un memo

Route::post('/memos', [MemoController::class, 'store'])->name('memos.store')->middleware('auth');
Route::post('/memos/{memo}', [MemoController::class, 'update'])->name('memos.update');
Route::get('/memos/del/{memo}', [MemoController::class, 'delete'])->name('memos.delete');

