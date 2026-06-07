<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PageService;

class PageController extends Controller
{
    protected $pageService;

    public function __construct(PageService $pageService)
    {
        $this->pageService = $pageService;
    }

    public function index($chapterId)
    {
        return response()->json($this->pageService->getPagesForChapter($chapterId));
    }

    public function store(Request $request, $chapterId)
    {
        $validated = $request->validate([
            'page_number' => 'required|integer',
            'content' => 'required|string',
        ]);
        
        $page = $this->pageService->createPage($chapterId, $validated);
        return response()->json($page, 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'page_number' => 'sometimes|integer',
            'content' => 'sometimes|string',
        ]);
        
        $page = $this->pageService->updatePage($id, $validated);
        return response()->json($page);
    }

    public function destroy($id)
    {
        $this->pageService->deletePage($id);
        return response()->json(['message' => 'Page deleted successfully']);
    }
}
