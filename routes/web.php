<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Models\Book;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('index');
})->name('index');

route::get('/contact', function(){
    return view('contact');
})->name('contact');

Route::get('/books', function(){
    return view('books');
})->name('books');


Route::get('/about', function(){
    return view('about');
})->name('about');


Route::get('/books/details', function(){
    return view('books.details');
})->middleware('auth')->name('details');

Route::get('/test-books', function () {
    $books = Book::all();
    return response()->json($books);
})->middleware('auth');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::resource('book', BookController::class)->only(['index', 'show']);
Route::resource('book', BookController::class)->except(['index', 'show'])->middleware('auth');
Route::post('/book/{id}/send-wish', [BookController::class, 'sendWish'])->middleware('auth')->name('book.sendWish');

Route::get('/language/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'fr', 'ar'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('language.switch');

require __DIR__.'/auth.php';
