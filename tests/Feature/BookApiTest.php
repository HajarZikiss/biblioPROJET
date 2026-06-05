<?php

use App\Models\Book;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use function Pest\Laravel\getJson;

test('un visiteur non authentifié reçoit un code 401 via l\'API', function () {
    $response = getJson('/api/books');
    $response->assertStatus(401);
});

test('retourne la liste des livres via l\'API si authentifié', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Book::factory(3)->create();

    $response = getJson('/api/books');

    $response->assertStatus(200)
             ->assertJsonCount(3);
});
