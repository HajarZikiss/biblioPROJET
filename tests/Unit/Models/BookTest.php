<?php
use App\Models\Book;
use App\Models\Categorie;
use App\Models\Tag;
use App\Models\Type;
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

it('appartient à une catégorie et à un type', function () {
    $categorie = Categorie::factory()->create();
    $type = Type::factory()->create();

    $book = Book::factory()->create([
        'categorie_id' => $categorie->id,
        'type_id' => $type->id,
    ]);

    expect($book->categorie)->toBeInstanceOf(Categorie::class);
    expect($book->type)->toBeInstanceOf(Type::class);
});

it('peut avoir plusieurs tags', function () {
    $book = Book::factory()->create();
    $tags = Tag::factory(3)->create();

    $book->tags()->attach($tags->pluck('id'));

    expect($book->tags)->toHaveCount(3);
});
