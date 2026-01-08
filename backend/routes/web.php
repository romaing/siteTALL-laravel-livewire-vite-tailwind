<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DanceController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('accueil');
})->name('accueil');

// Stages
Route::get('/stages', 'App\Http\Controllers\StageController@index')->name('stages.index');
Route::get('/stages/{stage}', 'App\Http\Controllers\StageController@show')->name('stages.show');

// Cours
Route::get('/cours', 'App\Http\Controllers\CoursController@index')->name('cours.index');

// Danses
Route::get('/danses/{dance}', [DanceController::class, 'show'])->name('dances.show');

// Professeurs
Route::get('/professeurs', 'App\Http\Controllers\ProfesseurController@index')->name('professeurs.index');

// Tarifs
Route::get('/tarifs', function () {
    return view('tarifs');
})->name('tarifs');

// Contact
Route::get('/contact', 'App\Http\Controllers\ContactController@index')->name('contact');
Route::post('/contact', 'App\Http\Controllers\ContactController@store')->name('contact.store');

// FAQ
Route::get('/faq', function () {
    return view('faq');
})->name('faq');

// Dashboard admin
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes d'administration (accès libre pour développement)
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

Route::get('/admin/danses', function () {
    return view('admin.danses');
})->name('admin.danses');

Route::get('/admin/stages', function () {
    return view('admin.stages');
})->name('admin.stages');

Route::get('/admin/cours', function () {
    return view('admin.cours');
})->name('admin.cours');

Route::get('/admin/professeurs', function () {
    return view('admin.professeurs');
})->name('admin.professeurs');

Route::middleware('auth')->group(function () {
    Route::get('/profile', 'App\Http\Controllers\ProfileController@edit')->name('profile.edit');
    Route::patch('/profile', 'App\Http\Controllers\ProfileController@update')->name('profile.update');
    Route::delete('/profile', 'App\Http\Controllers\ProfileController@destroy')->name('profile.destroy');
    
    // Routes d'administration
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');
        
        Route::get('/danses', function () {
            return view('admin.danses');
        })->name('danses');
        
        Route::get('/stages', function () {
            return view('admin.stages');
        })->name('stages');
        
        Route::get('/cours', function () {
            return view('admin.cours');
        })->name('cours');
        
        Route::get('/professeurs', function () {
            return view('admin.professeurs');
        })->name('professeurs');
    });
});

require __DIR__.'/auth.php';
