<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BookApiController extends Controller
{
    public function index()
    {
        Log::info('Books API index called');
        $books = Book::all();
        return response()->json($books);
    }

    public function store(Request $request)
    {
        Log::info('Books API store called');

        $request->validate([
            'designation' => 'required|string|max:50|unique:books,designation',
            'auteur' => 'required|string|max:50',
            'prix' => 'required|numeric|min:0',
            'type' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'cover' => 'nullable|string',
        ]);

        $book = Book::create($request->only(['designation', 'auteur', 'prix', 'type', 'description', 'cover']));

        return response()->json($book, 201);
    }

    public function show(string $id)
    {
        Log::info('Books API show called with id = ' . $id);

        $book = Book::find($id);

        if (!$book) {
            Log::error('Book not found id = ' . $id);
            return response()->json(['message' => 'book not found'], 404);
        }

        return response()->json($book);
    }

    public function update(Request $request, string $id)
    {
        Log::info('Books API update called id=' . $id);

        $request->validate([
            'designation' => 'required|string|max:50|unique:books,designation,' . $id,
            'auteur' => 'required|string|max:50',
            'prix' => 'required|numeric|min:0',
            'type' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'cover' => 'nullable|string',
        ]);

        $book = Book::find($id);

        if (!$book) {
            Log::error('Book to update not found id = ' . $id);
            return response()->json(['message' => 'book not found'], 404);
        }

        $book->update($request->only(['designation', 'auteur', 'prix', 'type', 'description', 'cover']));

        Log::info('Book updated id = ' . $id);

        return response()->json($book);
    }

    public function destroy(string $id)
    {
        Log::info('Books API destroy called id = ' . $id);

        $book = Book::find($id);

        if (!$book) {
            Log::error('Book to delete not found id = ' . $id);
            return response()->json(['message' => 'book not found'], 404);
        }

        $book->delete();

        Log::info('Book deleted id = ' . $id);

        return response()->json(['message' => 'book deleted']);
    }
}
