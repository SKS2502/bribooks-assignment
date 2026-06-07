<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Jobs\ConvertDocumentJob;

class BookUploadController extends Controller
{
    public function upload(Request $request, $id)
    {
        $request->validate([
            'document' => 'required|file|mimes:doc,docx|max:10240'
        ]);

        $book = Book::findOrFail($id);

        if ($book->user_id !== auth('api')->id()) {
            abort(403, 'Unauthorized');
        }

        $path = $request->file('document')->store('documents');

        ConvertDocumentJob::dispatch($book->id, $path);

        return response()->json(['message' => 'Document uploaded and conversion queued', 'path' => $path]);
    }
}
