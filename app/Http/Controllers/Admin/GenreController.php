<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::all();

        return view('admin.genres.index', compact('genres'));
    }

    public function create()
    {
        return view('admin.genres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable',
        ]);

        Genre::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.genres.index');
    }

    public function edit(Genre $genre)
    {
        return view('admin.genres.edit', compact('genre'));
    }

    public function update(Request $request, Genre $genre)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable',
        ]);

        $genre->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.genres.index');
    }

    public function destroy(Genre $genre)
{
    if ($genre->books()->exists()) {
        return redirect()
            ->route('admin.genres.index')
            ->with('error', 'Genre tidak bisa dihapus karena masih digunakan oleh buku.');
    }

    $genre->delete();

    return redirect()
        ->route('admin.genres.index')
        ->with('success', 'Genre berhasil dihapus.');
}}