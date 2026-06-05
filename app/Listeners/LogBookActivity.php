<?php

namespace App\Listeners;

use App\Events\BookCreated;
use App\Events\BookUpdated;
use App\Events\BookDeleted;
use App\Models\Journal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LogBookActivity
{
    public function handleCreated(BookCreated $event): void
    {
        Journal::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'book_id' => $event->book->id,
            'details' => json_encode($event->book->toArray()),
        ]);
        Log::info('Book created', ['book_id' => $event->book->id]);
    }

    public function handleUpdated(BookUpdated $event): void
    {
        Journal::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'book_id' => $event->book->id,
            'details' => json_encode($event->book->getChanges()),
        ]);
        Log::info('Book updated', ['book_id' => $event->book->id]);
    }

    public function handleDeleted(BookDeleted $event): void
    {
        Journal::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'book_id' => $event->book->id,
            'details' => json_encode($event->book->toArray()),
        ]);
        Log::info('Book deleted', ['book_id' => $event->book->id]);
    }
}
