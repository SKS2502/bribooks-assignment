<?php

namespace App\Services;

use App\Models\Chapter;
use App\Models\Page;

class PageService
{
    protected $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

    public function getPagesForChapter(int $chapterId)
    {
        $chapter = Chapter::findOrFail($chapterId);
        $this->bookService->authorizeAccess($chapter->book);
        return $chapter->pages;
    }

    public function createPage(int $chapterId, array $data)
    {
        $chapter = Chapter::findOrFail($chapterId);
        $this->bookService->authorizeModification($chapter->book);
        
        $data['chapter_id'] = $chapter->id;
        return Page::create($data);
    }

    public function updatePage(int $id, array $data)
    {
        $page = Page::findOrFail($id);
        $this->bookService->authorizeModification($page->chapter->book);
        
        $page->update($data);
        return $page;
    }

    public function deletePage(int $id)
    {
        $page = Page::findOrFail($id);
        $this->bookService->authorizeModification($page->chapter->book);
        $page->delete();
    }
}
