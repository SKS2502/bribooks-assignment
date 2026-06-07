<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ChapterService;

class ChapterController extends Controller
{
    protected $chapterService;

    public function __construct(ChapterService $chapterService)
    {
        $this->chapterService = $chapterService;
    }

    public function index($bookId)
    {
        return response()->json($this->chapterService->getChaptersForBook($bookId));
    }

    public function store(Request $request, $bookId)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order' => 'integer',
        ]);
        
        $chapter = $this->chapterService->createChapter($bookId, $validated);
        return response()->json($chapter, 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'order' => 'integer',
        ]);
        
        $chapter = $this->chapterService->updateChapter($id, $validated);
        return response()->json($chapter);
    }

    public function destroy($id)
    {
        $this->chapterService->deleteChapter($id);
        return response()->json(['message' => 'Chapter deleted successfully']);
    }
}
