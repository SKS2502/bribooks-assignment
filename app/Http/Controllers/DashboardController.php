<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth('api')->user();

        // Bonus: Dashboard Caching
        $stats = Cache::remember("dashboard_stats_{$user->id}", 60, function () use ($user) {
            $query = Book::query();
            
            if ($user->role === 'author') {
                $query->where('user_id', $user->id);
            }

            return [
                'total_books' => (clone $query)->count(),
                'published_books' => (clone $query)->where('status', 'published')->count(),
                'draft_books' => (clone $query)->where('status', 'draft')->count(),
                'under_review_books' => (clone $query)->whereIn('status', ['submitted', 'under_review'])->count(),
            ];
        });

        return response()->json([
            'user' => $user,
            'statistics' => $stats
        ]);
    }
}
