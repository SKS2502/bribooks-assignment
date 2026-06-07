<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WorkflowService;

class WorkflowController extends Controller
{
    protected $workflowService;

    public function __construct(WorkflowService $workflowService)
    {
        $this->workflowService = $workflowService;
    }

    public function submit($bookId)
    {
        $book = $this->workflowService->submit($bookId);
        return response()->json(['message' => 'Book submitted successfully', 'book' => $book]);
    }

    public function approve($bookId)
    {
        $book = $this->workflowService->approve($bookId);
        return response()->json(['message' => 'Book approved successfully', 'book' => $book]);
    }

    public function reject($bookId)
    {
        $book = $this->workflowService->reject($bookId);
        return response()->json(['message' => 'Book rejected successfully', 'book' => $book]);
    }

    public function publish($bookId)
    {
        $book = $this->workflowService->publish($bookId);
        return response()->json(['message' => 'Book published successfully', 'book' => $book]);
    }
}
