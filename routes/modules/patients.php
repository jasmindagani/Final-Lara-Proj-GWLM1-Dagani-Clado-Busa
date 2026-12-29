<?php

use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use Illuminate\Support\Facades\Route;

Route::resource('patients', PatientController::class)->except('destroy');
Route::delete('patients/{patient}', [PatientController::class, 'destroy'])->middleware('admin')->name('patients.destroy');
Route::get('patients/{patient}/photo', [PatientController::class, 'photo'])->name('patients.photo');

Route::resource('records', MedicalRecordController::class)->except('destroy');
Route::delete('records/{record}', [MedicalRecordController::class, 'destroy'])->middleware('admin')->name('records.destroy');

Route::post('records/{record}/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
Route::put('prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('prescriptions.update');
Route::delete('prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->middleware('admin')->name('prescriptions.destroy');
