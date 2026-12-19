<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('genre')->get();

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $genres = Genre::all();

        return view('admin.books.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'genre_id' => 'required|exists:genres,id',
            'title' => 'required',
            'author' => 'required',
            'description' => 'nullable',
            'type' => 'required|in:novel,book,illustrated,comic',
            'status' => 'required',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:20480',
        ]);

        $coverPath = null;
        $pdfPath = null;

        // Upload cover
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')
                ->store('covers', 'public');
        }

        // Upload PDF
        if ($request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')
                ->store('pdfs', 'public');
        }

        Book::create([
            'genre_id' => $request->genre_id,
            'title' => $request->title,
            'author' => $request->author,
            'cover' => $coverPath,
            'pdf' => $pdfPath,
            'description' => $request->description,
            'type' => $request->type,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        $genres = Genre::all();

        return view('admin.books.edit', compact('book', 'genres'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'genre_id' => 'required|exists:genres,id',
            'title' => 'required',
            'author' => 'required',
            'description' => 'nullable',
            'type' => 'required|in:novel,book,illustrated,comic',
            'status' => 'required',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:20480',
        ]);

        $data = [
            'genre_id' => $request->genre_id,
            'title' => $request->title,
            'author' => $request->author,
            'description' => $request->description,
            'type' => $request->type,
            'status' => $request->status,
        ];

        // Ganti cover jika upload cover baru
        if ($request->hasFile('cover')) {

            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }

            $data['cover'] = $request->file('cover')
                ->store('covers', 'public');
        }

        // Ganti PDF jika upload PDF baru
        if ($request->hasFile('pdf')) {

            if ($book->pdf) {
                Storage::disk('public')->delete($book->pdf);
            }

            $data['pdf'] = $request->file('pdf')
                ->store('pdfs', 'public');
        }

        $book->update($data);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->chapters()->exists()) {
            return redirect()
                ->route('admin.books.index')
                ->with(
                    'error',
                    'Buku tidak bisa dihapus karena masih memiliki chapter.'
                );
        }

        // Hapus cover
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        // Hapus PDF
        if ($book->pdf) {
            Storage::disk('public')->delete($book->pdf);
        }

        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}