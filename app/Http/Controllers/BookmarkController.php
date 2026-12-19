<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function index(Request $request)
    {
        $bookmarks = $request->user()
            ->bookmarks()
            ->with('book.genre')
            ->latest()
            ->get();

        return view('bookmarks.index', compact('bookmarks'));
    }

    public function store(Request $request, Book $book)
    {
        $request->user()->bookmarks()->firstOrCreate([
            'book_id' => $book->id,
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan ke bookmark.');
    }

    public function destroy(Request $request, Book $book)
    {
        $request->user()
            ->bookmarks()
            ->where('book_id', $book->id)
            ->delete();

        return back()->with('success', 'Buku dihapus dari bookmark.');
    }
}