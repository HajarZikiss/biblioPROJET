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

Route::get('/books', function(\Illuminate\Http\Request $request){
    $query = \App\Models\Book::query();
    
    // Keyword search
    if ($request->filled('q')) {
        $search = $request->input('q');
        $query->where(function($q) use ($search) {
            $q->where('designation', 'like', "%{$search}%")
              ->orWhere('auteur', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    // Category filter
    if ($request->filled('category')) {
        $query->where('categorie', $request->input('category'));
    }

    // Type filter
    if ($request->filled('type')) {
        $query->whereIn('type', $request->input('type'));
    }

    // Sorting
    if ($request->filled('sort')) {
        $sort = $request->input('sort');
        if ($sort === 'Titre') {
            $query->orderBy('designation', 'asc');
        } elseif ($sort === 'Prix') {
            $query->orderBy('prix', 'asc');
        } elseif ($sort === 'Date') {
            $query->orderBy('created_at', 'desc');
        }
    }

    $books = $query->paginate(3)->withQueryString();
    
    // Get unique categories and types for the sidebar filters
    $categories = \App\Models\Book::select('categorie')->distinct()->pluck('categorie');
    $types = ['Image', 'Video', 'Text', 'Audio'];

    return view('books', compact('books', 'categories', 'types'));
})->middleware('auth')->name('books');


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


Route::resource('book', BookController::class)->middleware('auth');
Route::post('/book/{id}/send-wish', [BookController::class, 'sendWish'])->middleware('auth')->name('book.sendWish');

Route::get('/language/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'fr', 'ar'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('language.switch');

require __DIR__.'/auth.php';
