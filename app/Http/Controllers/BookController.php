<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Mail\BookWishMail;
use App\Events\BookCreated;
use App\Events\BookUpdated;
use App\Events\BookDeleted;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class BookController extends Controller
{

    public function index()
    {
        $books = Book::all();
        return view('book.index', compact('books'));
    }


    public function create()
    {
        return view('book.create');
    }



    public function store(Request $request)
    {
        $request->validate([
            'designation' => 'required|string|max:50|unique:books,designation',
            'auteur' => 'required|string|max:50',
            'prix' => 'required|numeric|min:0',
            'type' => 'required|string|max:100',
            'description' => 'nullable|string',
            'cover' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            [
                'designation.unique' => 'ce livre exist deja',
            ]
        ]);

        $book = new Book();
        $book->designation = $request->input('designation');
        $book->auteur      = $request->input('auteur');
        $book->prix        = $request->input('prix');
        $book->type        = $request->input('type');
        $book->description = $request->input('description');

        if ($request->hasFile('cover') && $request->file('cover')->isValid()) {
            $image = $request->file('cover');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('covers'), $imageName);
            $book->cover = $imageName;
        }
        $book->save();

        event(new BookCreated($book));

        return redirect()
            ->route('book.index')
            ->with('success', 'Livre ajouté avec succès.');
    }

    
    public function show(string $id)
    {
        $book = Book::findOrFail($id);
        return view('book.show', compact('book'));
    }

    
    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        return view('book.edit', compact('book'));
    }

    
    public function update(Request $request, string $id)
    {
        $request->validate([
            'designation' => 'required|string|max:50|unique:books,designation,' . $id,
            'auteur' => 'required|string|max:50',
            'prix' => 'required|numeric|min:0',
            'type' => 'required|string|max:100',
            'description' => 'nullable|string',
            'cover' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $book = Book::findOrFail($id);

        if ($request->hasFile('cover') && $request->file('cover')->isValid()) {
            $image = $request->file('cover');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('covers'), $imageName);
        } else {
            $imageName = $book->cover;
        }

        $book->update([
            'designation' => $request->designation,
            'auteur' => $request->auteur,
            'prix' => $request->prix,
            'type' => $request->type,
            'description' => $request->description,
            'cover' => $imageName,
        ]);

        event(new BookUpdated($book));

        return redirect()->route('book.index');
    }


    public function destroy(string $id)
    {
        $book = Book::find($id);
        if ($book == null) {
            return redirect()->back()->with('error', 'le livre exist pas.');
        }
        if ($book->cover && $book->cover != 'no_cover.jpg') {
            if (file_exists(public_path('covers/' . $book->cover)))
                unlink(public_path('covers/' . $book->cover));
        }

        event(new BookDeleted($book));

        $book->delete();
        return redirect()->route('book.index')->with('success', 'livre supprime avec succes');
    }

    public function sendWish(string $id)
    {
        $book = Book::findOrFail($id);
        $user = Auth::user();

        Mail::to($user->email)->send(new BookWishMail($book, $user->name));

        return redirect()->back()->with('success', 'Un email a été envoyé à ' . $user->email . ' !');
    }
}
