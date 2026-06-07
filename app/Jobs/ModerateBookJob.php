<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Book;
use App\Services\ModerationService;
use Illuminate\Support\Facades\Log;

class ModerateBookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $bookId;

    public function __construct(int $bookId)
    {
        $this->bookId = $bookId;
    }

    public function handle(ModerationService $moderationService): void
    {
        $book = Book::find($this->bookId);
        if (!$book) {
            return;
        }

        $result = $moderationService->moderateBook($book);

        if (!$result['passed']) {
            $book->update(['status' => 'draft']);
            Log::warning("Moderation FAILED for Book #{$this->bookId}. Flagged issues found.", [
                'issues' => $result['issues'],
            ]);
        } else {
            Log::info("Moderation PASSED for Book #{$this->bookId}. Status remains submitted.");
        }
    }
}
