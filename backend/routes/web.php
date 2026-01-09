<?php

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

// Page d'accueil
Route::get('/', function () {
    return view('accueil');
})->name('accueil');

// Stages
Route::get('/stages', 'App\Http\Controllers\StageController@index')->name('stages.index');
Route::get('/stages/{stage}', 'App\Http\Controllers\StageController@show')->name('stages.show');

// Cours
Route::get('/cours', function () {
    return view('cours.index');
})->name('cours.index');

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

        Route::get('/slides', function () {
            return view('admin.slides');
        })->name('slides');

        Route::get('/media', function () {
            return view('admin.media');
        })->name('media');

        // Content management routes
        Route::get('/professeurs', function () {
            return view('admin.professeurs');
        })->name('professeurs');

        Route::get('/cours', function () {
            return view('admin.cours');
        })->name('cours');

        Route::get('/stages', function () {
            return view('admin.stages');
        })->name('stages');

        Route::get('/tarifs', function () {
            return view('admin.tarifs');
        })->name('tarifs');

        Route::get('/faq', function () {
            return view('admin.faq');
        })->name('faq');

        Route::get('/contacts', function () {
            return view('admin.contacts');
        })->name('contacts');



        Route::get('/danses', function () {
            return view('admin.danses');
        })->name('danses');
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
