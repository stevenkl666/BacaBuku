<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $books = Book::with('genre')
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                      ->orWhere('author', 'like', '%' . $search . '%');
            })
            ->get();

        return view('books.index', compact('books', 'search'));
    }

    public function show(Book $book)
    {
        $book->load(['genre', 'chapters']);

        return view('books.show', compact('book'));
    }

    public function pdf(Book $book)
    {
        if (!$book->pdf) {
            abort(404);
        }

        $history = null;

        if (auth()->check()) {
            $history = ReadingHistory::where('user_id', auth()->id())
                ->where('book_id', $book->id)
                ->where('reading_type', 'pdf')
                ->first();

            if (!$history) {
                $history = ReadingHistory::create([
                    'user_id' => auth()->id(),
                    'book_id' => $book->id,
                    'reading_type' => 'pdf',
                    'chapter_id' => null,
                    'page_id' => null,
                    'pdf_page' => 1,
                ]);
            }
        }

        return view('books.pdf', compact('book', 'history'));
    }
}