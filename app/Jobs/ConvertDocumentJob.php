<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Book;
use Illuminate\Support\Facades\Log;

class ConvertDocumentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $bookId;
    protected $filePath;

    public function __construct(int $bookId, string $filePath)
    {
        $this->bookId = $bookId;
        $this->filePath = $filePath;
    }

    public function handle(): void
    {
        $book = Book::find($this->bookId);
        if (!$book) return;

        // Mock conversion logic
        Log::info("Converting document for Book {$this->bookId} from {$this->filePath}");
        
        // Let's create a mock chapter and page
        $chapter = $book->chapters()->create([
            'title' => 'Imported Chapter',
            'order' => 1
        ]);
        
        $chapter->pages()->create([
            'page_number' => 1,
            'content' => '<p>This is mock converted content from the uploaded document.</p>'
        ]);
        
        Log::info("Document conversion completed for Book {$this->bookId}");
    }
}
