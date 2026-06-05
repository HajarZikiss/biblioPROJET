<?php

use App\Models\Book;
use function Pest\Laravel\assertDatabaseHas;

it('peut créer un livre', function () {
    $book = Book::factory()->create([
        'designation' => 'Laravel pour tous',
        'prix' => 29.99,
    ]);

    assertDatabaseHas('books', [
        'designation' => 'Laravel pour tous',
        'prix' => 29.99,
    ]);
});

it('a des attributs par défaut', function () {
    $book = Book::factory()->create();

    expect($book->cover)->not->toBeNull();
    expect($book->type)->not->toBeNull();
});

it('peut mettre à jour un livre', function () {
    $book = Book::factory()->create();

    $book->update(['designation' => 'Nouveau Titre']);

    assertDatabaseHas('books', [
        'id' => $book->id,
        'designation' => 'Nouveau Titre',
    ]);
});

it('peut supprimer un livre', function () {
    $book = Book::factory()->create();
    $bookId = $book->id;

    $book->delete();

    expect(Book::find($bookId))->toBeNull();
});

it('requiert une désignation unique', function () {
    Book::factory()->create(['designation' => 'Livre Unique']);

    expect(fn () => Book::factory()->create(['designation' => 'Livre Unique']))
        ->toThrow(\Illuminate\Database\QueryException::class);
});
