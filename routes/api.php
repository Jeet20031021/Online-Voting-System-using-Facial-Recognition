<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FetchController;
use App\Http\Middleware\AuthAdmin;
use App\Http\Controllers\ElectionController;

Route::post('/Admin/login', [AdminController::class, 'log_info'])->name('log_info');
Route::post('/Admin/verify-otp', [AdminController::class, 'otp_verify'])->name('otpverify');
Route::post('/Admin/Logout', [AdminController::class, 'logout'])->name('outLog');
Route::get('/Admin/State',[FetchController::class, 'fetch_state'])->name('fetchState');
Route::post('/Admin/District',[FetchController::class, 'fetch_dis'])->name('fetchDist');
Route::post('/Admin/Parlament',[FetchController::class, 'parlamentFetch'])->name('parlamentFetch');
Route::post('/Admin/Local Assembly',[FetchController::class, 'localAssembly'])->name('localAssembly');
Route::post('/Admin/Registration Submit', [FetchController::class, 'formSubmit'])->name('fSubit');
Route::post('/Search', [FetchController::class, 'search'])->name('ss');
Route::post('/Admin/Const', [FetchController::class, 'fetch_assembly']);
Route::post('/Admin/Submit Election Form', [ElectionController::class, 'eForm']);
