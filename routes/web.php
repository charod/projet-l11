<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PhotoController;

Route::get('/', function () {
    return view('welcome');
});
Route ::get('/create',  function(){
  return view('users.create');
});


Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/users', [RegisterController::class, 'index'])->name('users.index');
Route::get('/users/{id}/edit', [RegisterController::class,'edit'])->name('users.edit');

// Traiter la mise à jour des données
Route::put('/users/{id}', [RegisterController::class,'update'])->name('users.update');
Route::delete('/users/{id}',[RegisterController::class, 'delete'])->name('users.delete');
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');

// Route pour mettre à jour un article
Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');

// Route pour supprimer un article
Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
// Routes pour la gestion des photos de l'article
Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');
Route::get('articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::delete('articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
Route::resource('articles', ArticleController::class);
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

Route::get('/api/cities', function (Request $request) {
    $postal_code = $request->query('postal_code');

    if (!$postal_code) {
        return response()->json([]);
    }

    $cities = City::where('postal_code', 'LIKE', $postal_code . '%')->get();
    return response()->json($cities);
});
Route::get('/private/{filename}', function ($filename) {
    $path = storage_path("app/private/{$filename}");

    if (!file_exists($path)) {
        abort(404);
    }

    return Response::file($path); // ou Response::download($path);
})->where('filename', '.*');