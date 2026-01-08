<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('accueil');
})->name('accueil');

// Stages
Route::get('/stages', [StageController::class, 'index'])->name('stages.index');
Route::get('/stages/{stage}', [StageController::class, 'show'])->name('stages.show');

// Cours
Route::get('/cours', [CoursController::class, 'index'])->name('cours.index');

// Professeurs
Route::get('/professeurs', [ProfesseurController::class, 'index'])->name('professeurs.index');

// Tarifs
Route::get('/tarifs', function () {
    return view('tarifs');
})->name('tarifs');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// FAQ
Route::get('/faq', function () {
    return view('faq');
})->name('faq');

// Dashboard admin
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
