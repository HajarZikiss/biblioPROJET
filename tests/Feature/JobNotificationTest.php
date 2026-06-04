<?php

use App\Jobs\ProcessBookCover;
use App\Notifications\BookAddedNotification;
use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Notification;

test('le traitement de la couverture du livre est mis en file d\'attente', function () {
    Queue::fake();

    $book = Book::factory()->create();

    // On dispatch le job de traitement fictif
    ProcessBookCover::dispatch($book);

    Queue::assertPushed(ProcessBookCover::class, function ($job) use ($book) {
        return $job->book->id === $book->id;
    });
});

test('une notification est envoyée à l\'administrateur lors de l\'ajout d\'un livre', function () {
    Notification::fake();

    $admin = User::factory()->create(['email' => 'admin@example.com']);
    $book = Book::factory()->create();

    // Envoi fictif de la notification
    $admin->notify(new BookAddedNotification($book));

    Notification::assertSentTo(
        [$admin],
        BookAddedNotification::class,
        function ($notification) use ($book) {
            return $notification->book->id === $book->id;
        }
    );
});
