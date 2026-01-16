<?php

use App\Http\Controllers\AdminCoursController;
use App\Http\Controllers\AdminProfesseursController;
use App\Http\Controllers\AdminStagesController;
use App\Http\Controllers\AdminDansesController;
use App\Http\Controllers\AdminSlidesController;
use App\Http\Controllers\AdminMediaController;
use App\Http\Controllers\AdminTarifsController;
use App\Http\Controllers\AdminFaqController;
use App\Http\Controllers\AdminContactsController;
use App\Http\Controllers\DanceController;
use Illuminate\Support\Facades\Route;

// Media files serving
Route::get('/media/{path}', function ($path) {
    $fullPath = storage_path('app/public/media/' . $path);

    if (!file_exists($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*');

// Static images serving (remplace le lien symbolique)
Route::get('/medias/{path}', function ($path) {
    $fullPath = storage_path('app/public/images/' . $path);

    if (!file_exists($fullPath)) {
        abort(404);
    }

    $mimeType = mime_content_type($fullPath);
    $headers = [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000', // 1 an
    ];
    
    return response()->file($fullPath, $headers);
})->where('path', '.*');



// Route temporaire pour tester les pages admin sans auth
Route::get('/test-admin/{page}', function ($page) {
    $validPages = ['dashboard', 'cours', 'professeurs', 'stages', 'faq', 'contacts'];
    if (!in_array($page, $validPages)) {
        abort(404);
    }
    return view("admin.{$page}");
})->name('test.admin.page');

// Page d'accueil
Route::get('/', function () {
    return view('accueil');
})->name('accueil');

// Stages
Route::get('/stages', 'App\Http\Controllers\StageController@index')->name('stages.index');
Route::get('/stages/{stage}', 'App\Http\Controllers\StageController@show')->name('stages.show');

// Soirées
Route::get('/soirees', 'App\Http\Controllers\SoireeController@index')->name('soirees.index');
Route::get('/soirees/{soiree}', 'App\Http\Controllers\SoireeController@show')->name('soirees.show');

// Cours
Route::get('/cours', function () {
    $cours = \App\Models\Cours::actif()->with('professeurs')->get();
    return view('cours.index', compact('cours'));
})->name('cours.index');

Route::get('/cours/{cour}', function ($id) {
    // Pour l'instant, rediriger vers la page de listing
    // À implémenter plus tard avec un vrai contrôleur
    return redirect()->route('cours.index');
})->name('cours.show');

// Danses
Route::get('/danses/{dance}', [DanceController::class, 'show'])->name('dances.show');

// Professeurs
Route::get('/professeurs', function () {
    return view('professeurs');
})->name('professeurs.index');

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

Route::middleware('auth')->group(function () {
    Route::get('/profile', 'App\Http\Controllers\ProfileController@edit')->name('profile.edit');
    Route::patch('/profile', 'App\Http\Controllers\ProfileController@update')->name('profile.update');
    Route::delete('/profile', 'App\Http\Controllers\ProfileController@destroy')->name('profile.destroy');

    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard.index');

        Route::resource('slides', AdminSlidesController::class)->names([
            'index' => 'slides',
            'create' => 'slides.create',
            'store' => 'slides.store',
            'show' => 'slides.show',
            'edit' => 'slides.edit',
            'update' => 'slides.update',
            'destroy' => 'slides.destroy',
        ]);

        Route::resource('media', AdminMediaController::class)->names([
            'index' => 'media',
            'create' => 'media.create',
            'store' => 'media.store',
            'show' => 'media.show',
            'edit' => 'media.edit',
            'update' => 'media.update',
            'destroy' => 'media.destroy',
        ]);

        // Content management routes
        Route::resource('professeurs', AdminProfesseursController::class)->names([
            'index' => 'professeurs',
            'create' => 'professeurs.create',
            'store' => 'professeurs.store',
            'show' => 'professeurs.show',
            'edit' => 'professeurs.edit',
            'update' => 'professeurs.update',
            'destroy' => 'professeurs.destroy',
        ]);

        Route::resource('cours', AdminCoursController::class)->names([
            'index' => 'cours',
            'create' => 'cours.create',
            'store' => 'cours.store',
            'show' => 'cours.show',
            'edit' => 'cours.edit',
            'update' => 'cours.update',
            'destroy' => 'cours.destroy',
        ]);

        Route::resource('stages', AdminStagesController::class)->names([
            'index' => 'stages',
            'create' => 'stages.create',
            'store' => 'stages.store',
            'show' => 'stages.show',
            'edit' => 'stages.edit',
            'update' => 'stages.update',
            'destroy' => 'stages.destroy',
        ]);

        Route::get('/tarifs', [AdminTarifsController::class, 'index'])->name('tarifs');

        Route::get('/faq', [AdminFaqController::class, 'index'])->name('faq');

         Route::get('/contacts', [AdminContactsController::class, 'index'])->name('contacts');
         Route::get('/contacts/{message}/edit', [AdminContactsController::class, 'edit'])->name('contacts.edit');
         Route::post('/contacts/{message}/reply', [AdminContactsController::class, 'reply'])->name('contacts.reply');



        Route::resource('danses', AdminDansesController::class)->names([
            'index' => 'danses',
            'create' => 'danses.create',
            'store' => 'danses.store',
            'show' => 'danses.show',
            'edit' => 'danses.edit',
            'update' => 'danses.update',
            'destroy' => 'danses.destroy',
        ]);
    });
});

// Route temporaire pour tester admin/slides sans auth
Route::get('/admin/test-slides', function () {
    return view('admin.slides');
})->name('admin.test.slides');

// Route temporaire pour tester le dashboard admin sans auth
Route::get('/admin/test-dashboard', function () {
    return view('admin.dashboard');
})->name('admin.test.dashboard');

// Route temporaire pour déboguer le drag & drop
Route::get('/admin/debug-slides', function () {
    return view('debug.slides');
})->name('admin.debug.slides');

// Route de test simple pour SortableJS
Route::get('/admin/test-sortable', function () {
    return '
    <!DOCTYPE html>
    <html>
    <head>
        <title>Test Sortable</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    </head>
    <body class="p-8">
        <h1 class="text-2xl font-bold mb-4">Test SortableJS</h1>
        <div id="test-list" class="space-y-2">
            <div class="p-4 bg-blue-100 border border-blue-300 rounded cursor-move">
                <div class="drag-handle inline-block mr-2">⋮⋮</div>
                Item 1
            </div>
            <div class="p-4 bg-green-100 border border-green-300 rounded cursor-move">
                <div class="drag-handle inline-block mr-2">⋮⋮</div>
                Item 2
            </div>
            <div class="p-4 bg-red-100 border border-red-300 rounded cursor-move">
                <div class="drag-handle inline-block mr-2">⋮⋮</div>
                Item 3
            </div>
        </div>

        <script>
            const list = document.getElementById("test-list");

            if (typeof Sortable !== "undefined") {
                Sortable.create(list, {
                    handle: ".drag-handle",
                    animation: 150,
                    onEnd: function(evt) {
                        // Item moved
                    }
                });
            }
        </script>
    </body>
    </html>';
})->name('admin.test.sortable');

// Route API pour mettre à jour l'ordre des slides (sans CSRF pour test)
Route::post('/admin/slides/update-order', function (Illuminate\Http\Request $request) {
    $orderData = $request->input('order', []);

    if (!empty($orderData)) {
        foreach ($orderData as $item) {
            if (isset($item['id']) && isset($item['order'])) {
                App\Models\Slide::find($item['id'])?->update(['order' => $item['order']]);
            }
        }

        file_put_contents(storage_path('logs/slides_debug.log'),
            date('Y-m-d H:i:s') . ' - API ORDER UPDATE: ' . json_encode($orderData) . PHP_EOL,
            FILE_APPEND);

        return response()->json(['success' => true, 'message' => 'Order updated']);
    }

    return response()->json(['success' => false, 'message' => 'No data']);
})->name('admin.slides.update-order')->withoutMiddleware('csrf');

require __DIR__.'/auth.php';
