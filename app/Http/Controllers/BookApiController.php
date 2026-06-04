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

        $request->validate(['titre' => 'required', 'auteur' => 'required', 'annee' => 'required|integer']);

        $book = Book::create([
            'titre' => $request->titre,
            'auteur' => $request->auteur,
            'annee' => $request->annee
        ]);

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
            'titre' => 'required',
            'auteur' => 'required',
            'annee' => 'required|integer'
        ]);

        $book = Book::find($id);

        if (!$book) {
            Log::error('Book to update not found id = ' . $id);
            return response()->json(['message' => 'book not found'], 404);
        }

        $book->update([
            'titre' => $request->titre,
            'auteur' => $request->auteur,
            'annee' => $request->annee
        ]);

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
