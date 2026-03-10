<?php

use App\Http\Controllers\ProfileController;
// use App\Http\Controllers\LeadController;
// use App\Http\Controllers\CustomerController;
// use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MiscController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/data', [UserController::class, 'data'])->name('users.data');
    Route::post('/users/{user}/status', [UserController::class, 'updateStatus'])->name('users.status');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');


    Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
    Route::get('/projects/data', [ProjectController::class, 'data'])->name('projects.data');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // Route::get('/leads', [LeadController::class, 'index'])->name('leads');
    // Route::get('/leads/data', [LeadController::class, 'data'])->name('leads.data');
    // Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
    
    // Route::get('/leads/{lead}/edit', [LeadController::class, 'edit'])->name('leads.edit');
    // Route::get('/leads/{lead}', [LeadController::class, 'show'])->name('leads.show');
    
    // Route::put('/leads/{lead}', [LeadController::class, 'update'])->name('leads.update');
    // Route::delete('/leads/{lead}', [LeadController::class, 'destroy'])->name('leads.destroy');
    // Route::get('/leads/{lead}', [LeadController::class, 'view'])->name('leads.view');
    // Route::post('/leads/{lead}/update-status', [LeadController::class, 'updateStatus'])
    // ->name('leads.updateStatus');

    Route::post('/projects/{project}/files', [ProjectController::class, 'storeFile'])->name('projects.files.store');
    Route::delete('/projects/{project}/files/{file}', [ProjectController::class, 'destroyFile'])->name('projects.files.destroy');
    Route::get('/projects/{project}/files', [ProjectController::class, 'filesIndex'])->name('projects.files.index');
    
    
    
    // Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    // Route::get('/bookings/data/{id?}', [BookingController::class, 'data'])->name('bookings.data');


    // Route::post('/bookings/store', [BookingController::class, 'store'])->name('bookings.store');
    // Route::get('/bookings/edit/{id}', [BookingController::class, 'edit'])->name('bookings.edit');
    // Route::post('/bookings/update/{id}', [BookingController::class, 'update'])->name('bookings.update');
    // Route::delete('/bookings/delete/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');
    // Route::patch('/bookings/{booking}', [BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
    // Route::post('/bookings/assign', [BookingController::class, 'assign'])->name('bookings.assign');




    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
    ->name('notifications.read');




});


require __DIR__.'/auth.php';