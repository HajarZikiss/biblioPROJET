<?php

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\put;
use function Pest\Laravel\delete;

beforeEach(function () {
    $this->user = User::factory()->create();
});

describe('Authentification et Autorisations', function () {
    it('un visiteur non authentifié peut voir la liste des livres', function () {
        Book::factory(3)->create();
        $response = get(route('book.index'));
        $response->assertStatus(200);
    });

    it('un visiteur non authentifié ne peut pas créer de livre', function () {
        $response = post(route('book.store'), []);
        $response->assertRedirect(route('login'));
    });

    it('un visiteur non authentifié ne peut pas modifier de livre', function () {
        $book = Book::factory()->create();
        $response = put(route('book.update', $book), []);
        $response->assertRedirect(route('login'));
    });

    it('un visiteur non authentifié ne peut pas supprimer de livre', function () {
        $book = Book::factory()->create();
        $response = delete(route('book.destroy', $book));
        $response->assertRedirect(route('login'));
    });
});

describe('Gestion des Livres (CRUD)', function () {
    it('un utilisateur authentifié peut voir la liste des livres', function () {
        actingAs($this->user);
        Book::factory(5)->create();

        $response = get(route('book.index'));

        $response->assertStatus(200)
            ->assertViewIs('book.index');
    });

    it('peut créer un nouveau livre', function () {
        actingAs($this->user);
        
        // On utilise fake()->create pour éviter l'erreur GD (absence de l'extension GD sur le système)
        $file = UploadedFile::fake()->create('couverture.jpg', 100, 'image/jpeg');

        $data = [
            'designation' => 'Test Book Pest',
            'auteur' => 'Auteur Test',
            'prix' => 25.50,
            'type' => 'Roman',
            'description' => 'Description de test avec Pest',
            'cover' => $file,
        ];

        $response = post(route('book.store'), $data);

        $response->assertRedirect(route('book.index'));
        assertDatabaseHas('books', ['designation' => 'Test Book Pest']);
    });

    it('valide les champs obligatoires lors de la création', function () {
        actingAs($this->user);
        $response = post(route('book.store'), []);
        
        $response->assertSessionHasErrors(['designation', 'auteur', 'prix', 'type', 'cover']);
    });

    it('peut mettre à jour un livre', function () {
        actingAs($this->user);
        $book = Book::factory()->create();
        $file = UploadedFile::fake()->create('nouvelle_couverture.jpg', 100, 'image/jpeg');

        $data = [
            'designation' => 'Livre Modifie',
            'auteur' => 'Nouvel Auteur',
            'prix' => 35.00,
            'type' => 'Essai',
            'description' => 'Nouvelle description',
            'cover' => $file,
        ];

        $response = put(route('book.update', $book), $data);

        $response->assertRedirect(route('book.index'));
        assertDatabaseHas('books', [
            'id' => $book->id,
            'designation' => 'Livre Modifie',
            'auteur' => 'Nouvel Auteur',
        ]);
    });

    it('peut supprimer un livre', function () {
        actingAs($this->user);
        $book = Book::factory()->create(['cover' => 'no_cover.jpg']);

        $response = delete(route('book.destroy', $book));

        $response->assertRedirect(route('book.index'));
        assertDatabaseMissing('books', ['id' => $book->id]);
    });
});

describe('Actions spécifiques (Email)', function () {
    it('envoie un email de souhait avec les détails du livre', function () {
        actingAs($this->user);
        $book = Book::factory()->create();

        Mail::fake();

        $response = post(route('book.sendWish', $book));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        Mail::assertSent(\App\Mail\BookWishMail::class, function ($mail) use ($book) {
            return $mail->hasTo($this->user->email) &&
                   $mail->book->id === $book->id;
        });
    });
});
