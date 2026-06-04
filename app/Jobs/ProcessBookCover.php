<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessBookCover implements ShouldQueue
{
    use Queueable;

    public \App\Models\Book $book;

    /**
     * Create a new job instance.
     */
    public function __construct(\App\Models\Book $book)
    {
        $this->book = $book;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
    }
}
