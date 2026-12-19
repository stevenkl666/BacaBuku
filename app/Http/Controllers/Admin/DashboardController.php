<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Chapter;
use App\Models\Genre;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalChapters = Chapter::count();
        $totalGenres = Genre::count();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalChapters',
            'totalGenres'
        ));
    }
}