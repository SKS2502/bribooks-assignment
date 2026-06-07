<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookVersion;
use App\Events\BookVersionCreated;

class VersionService
{
    public function createVersion(int $bookId)
    {
        $book = Book::with(['chapters.pages'])->findOrFail($bookId);
        
        $lastVersion = BookVersion::where('book_id', $bookId)->max('version_number') ?? 0;

        $snapshotData = [
            'title' => $book->title,
            'description' => $book->description,
            'chapters' => $book->chapters->toArray()
        ];

        $version = BookVersion::create([
            'book_id' => $book->id,
            'version_number' => $lastVersion + 1,
            'snapshot_data' => $snapshotData,
        ]);

        event(new BookVersionCreated($version));

        return $version;
    }

    public function getVersions(int $bookId)
    {
        return BookVersion::where('book_id', $bookId)->orderBy('version_number', 'desc')->get();
    }

    public function getVersion(int $bookId, int $versionId)
    {
        return BookVersion::where('book_id', $bookId)->where('id', $versionId)->firstOrFail();
    }
}
