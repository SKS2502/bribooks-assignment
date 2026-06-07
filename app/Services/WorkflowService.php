<?php

namespace App\Services;

use App\Models\Book;
use App\Events\BookSubmitted;
use App\Events\BookApproved;
use App\Events\BookPublished;
use Illuminate\Support\Facades\Auth;

class WorkflowService
{
    public function submit(int $bookId)
    {
        $book = Book::findOrFail($bookId);
        $this->authorizeRole('author');
        $this->ensureOwner($book);
        
        $book->update(['status' => 'submitted']);
        
        event(new BookSubmitted($book));
        
        return $book;
    }

    public function approve(int $bookId)
    {
        $book = Book::findOrFail($bookId);
        $this->authorizeRole('reviewer');
        
        $book->update(['status' => 'approved']);

        event(new BookApproved($book));

        return $book;
    }

    public function reject(int $bookId)
    {
        $book = Book::findOrFail($bookId);
        $this->authorizeRole('reviewer');
        
        $book->update(['status' => 'draft']);
        return $book;
    }

    public function publish(int $bookId)
    {
        $book = Book::findOrFail($bookId);
        $this->authorizeRole('admin');
        
        if ($book->status !== 'approved') {
            abort(400, 'Only approved books can be published.');
        }
        
        $book->update(['status' => 'published']);

        event(new BookPublished($book));

        return $book;
    }

    protected function authorizeRole(string $role)
    {
        if (Auth::user()->role !== $role) {
            abort(403, "Only {$role}s can perform this action.");
        }
    }

    protected function ensureOwner(Book $book)
    {
        if ($book->user_id !== Auth::id()) {
            abort(403, 'You do not own this book.');
        }
    }
}
