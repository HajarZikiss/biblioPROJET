<?php

use App\Models\Book;
use function Pest\Laravel\getJson;

test('retourne la liste des livres via l\'API', function () {
    Book::factory(3)->create();

    $response = getJson('/api/books');

    $response->assertStatus(200)
             ->assertJsonCount(3); // On vérifie directement le tableau racine
});
