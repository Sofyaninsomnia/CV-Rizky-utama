<?php

use App\Http\Controllers\DataKaryawanController;
use App\Models\Data_karyawan;
use Illuminate\Support\Facades\Route;

Route::get('/', [DataKaryawanController::class, 'index'])->name('index');

Route::post('add_karyawan', [DataKaryawanController::class, 'add_karyawan'])->name('add');
Route::get('/show/{id}', [DataKaryawanController::class, 'show'])->name('show-data');
Route::put('update/karyawan/{id}', [DataKaryawanController::class, 'update'])->name('update-data');
Route::delete('delete/data-karyawan/{id}', [DataKaryawanController::class, 'delete'])->name('delete');
Route::get('repot/data-individu/{id}', [DataKaryawanController::class, 'reportPdf'])->name('report');
