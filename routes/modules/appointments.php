<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorScheduleController;
use App\Http\Controllers\SpecialtyController;
use Illuminate\Support\Facades\Route;

Route::resource('appointments', AppointmentController::class)->except('destroy');
Route::delete('appointments/{appointment}', [AppointmentController::class, 'destroy'])->middleware('admin')->name('appointments.destroy');
Route::patch('appointments/{appointment}/status', [AppointmentController::class, 'status'])->name('appointments.status');
Route::get('availability/{doctor}', [AppointmentController::class, 'availability'])->name('availability');

Route::resource('doctors', DoctorController::class)->except('destroy');
Route::delete('doctors/{doctor}', [DoctorController::class, 'destroy'])->middleware('admin')->name('doctors.destroy');

Route::resource('specialties', SpecialtyController::class)->only(['index', 'store', 'update']);
Route::delete('specialties/{specialty}', [SpecialtyController::class, 'destroy'])->middleware('admin')->name('specialties.destroy');

Route::post('doctors/{doctor}/schedules', [DoctorScheduleController::class, 'store'])->name('schedules.store');
Route::put('schedules/{schedule}', [DoctorScheduleController::class, 'update'])->name('schedules.update');
Route::delete('schedules/{schedule}', [DoctorScheduleController::class, 'destroy'])->middleware('admin')->name('schedules.destroy');
