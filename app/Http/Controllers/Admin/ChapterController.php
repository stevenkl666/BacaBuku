<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Chapter;
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    public function index()
    {
        $chapters = Chapter::with('book')
            ->orderBy('book_id')
            ->orderBy('chapter_number')
            ->get();

        return view('admin.chapters.index', compact('chapters'));
    }

    public function create()
    {
        $books = Book::all();

        return view('admin.chapters.create', compact('books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'chapter_number' => 'required|integer',
            'title' => 'required',
            'content' => 'required',
        ]);

        Chapter::create([
            'book_id' => $request->book_id,
            'chapter_number' => $request->chapter_number,
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.chapters.index');
    }

    public function edit(Chapter $chapter)
    {
        $books = Book::all();

        return view('admin.chapters.edit', compact('chapter', 'books'));
    }

    public function update(Request $request, Chapter $chapter)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'chapter_number' => 'required|integer',
            'title' => 'required',
            'content' => 'required',
        ]);

        $chapter->update([
            'book_id' => $request->book_id,
            'chapter_number' => $request->chapter_number,
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.chapters.index');
    }

    public function destroy(Chapter $chapter)
    {
        $chapter->delete();

        return redirect()->route('admin.chapters.index');
    }
}