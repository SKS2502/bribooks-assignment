<?php

namespace App\Services;

use App\Models\Book;
use App\Events\BookCreated;
use Illuminate\Support\Facades\Auth;

class BookService
{
    public function getAllForUser()
    {
        $user = Auth::user();
        if ($user->role === 'admin' || $user->role === 'reviewer') {
            return Book::all();
        }
        return Book::where('user_id', $user->id)->get();
    }

    public function createBook(array $data)
    {
        $data['user_id'] = Auth::id();
        $data['status'] = 'draft';
        $book = Book::create($data);

        event(new BookCreated($book));

        return $book;
    }

    public function getBook(int $id)
    {
        $book = Book::findOrFail($id);
        $this->authorizeAccess($book);
        return $book->load('chapters.pages');
    }

    public function updateBook(int $id, array $data)
    {
        $book = Book::findOrFail($id);
        $this->authorizeModification($book);
        
        $book->update($data);
        return $book;
    }

    public function deleteBook(int $id)
    {
        $book = Book::findOrFail($id);
        $this->authorizeModification($book);
        $book->delete();
    }

    public function authorizeAccess(Book $book)
    {
        $user = Auth::user();
        if ($user->role === 'author' && $book->user_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }
    }

    public function authorizeModification(Book $book)
    {
        $this->authorizeAccess($book);
        if ($book->status === 'published') {
            abort(403, 'Published books are read-only.');
        }
    }
}
