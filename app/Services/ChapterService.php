<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Chapter;

class ChapterService
{
    protected $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

    public function getChaptersForBook(int $bookId)
    {
        $book = Book::findOrFail($bookId);
        $this->bookService->authorizeAccess($book);
        return $book->chapters;
    }

    public function createChapter(int $bookId, array $data)
    {
        $book = Book::findOrFail($bookId);
        $this->bookService->authorizeModification($book);
        
        $data['book_id'] = $book->id;
        return Chapter::create($data);
    }

    public function updateChapter(int $id, array $data)
    {
        $chapter = Chapter::findOrFail($id);
        $this->bookService->authorizeModification($chapter->book);
        
        $chapter->update($data);
        return $chapter;
    }

    public function deleteChapter(int $id)
    {
        $chapter = Chapter::findOrFail($id);
        $this->bookService->authorizeModification($chapter->book);
        $chapter->delete();
    }
}
