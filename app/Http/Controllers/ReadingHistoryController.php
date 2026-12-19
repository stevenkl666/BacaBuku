<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;

class ReadingHistoryController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $request->validate([
            'reading_type' => 'required|in:chapter,page,pdf',
            'chapter_id' => 'nullable|exists:chapters,id',
            'page_id' => 'nullable|exists:pages,id',
            'pdf_page' => 'nullable|integer|min:1',
        ]);

        ReadingHistory::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'book_id' => $book->id,
            ],
            [
                'reading_type' => $request->reading_type,
                'chapter_id' => $request->chapter_id,
                'page_id' => $request->page_id,
                'pdf_page' => $request->pdf_page,
            ]
        );

        return response()->json([
            'success' => true,
        ]);
    }

    public function index()
    {
        $histories = ReadingHistory::with([
            'book.genre',
            'chapter',
            'page',
        ])
            ->where('user_id', auth()->id())
            ->latest('updated_at')
            ->get();

        return view('reading-history.index', compact('histories'));
    }
}