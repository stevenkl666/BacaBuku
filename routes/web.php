<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\ReadingHistoryController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\ChapterController as AdminChapterController;
use App\Http\Controllers\Admin\GenreController as AdminGenreController;
use App\Http\Controllers\Admin\DashboardController;

// HOME
Route::get('/', [BookController::class, 'index'])->name('home');

// DASHBOARD
Route::get('/dashboard', function () {
    $user = auth()->user();

    $bookmarkCount = $user->bookmarks()->count();

    $bookmarks = $user->bookmarks()
        ->with('book.genre')
        ->latest()
        ->get();

    $histories = $user->readingHistories()
        ->with([
            'book.genre',
            'chapter',
            'page',
        ])
        ->latest('updated_at')
        ->get();

    return view('dashboard', compact(
        'bookmarkCount',
        'bookmarks',
        'histories'
    ));
})->middleware('auth')->name('dashboard');

// BUKU
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

Route::get('/books/{book}/pdf', [BookController::class, 'pdf'])
    ->name('books.pdf');

// CHAPTER
Route::get('/chapters/{chapter}', [ChapterController::class, 'show'])->name('chapters.show');

Route::get('/chapters/{chapter}/pages/{page}', [ChapterController::class, 'page'])
    ->name('chapters.pages.show');

// BOOKMARK

Route::get('/bookmarks', [BookmarkController::class, 'index'])
    ->middleware('auth')
    ->name('bookmarks.index');

Route::post('/books/{book}/bookmark', [BookmarkController::class, 'store'])
    ->middleware('auth')
    ->name('bookmarks.store');

Route::delete('/books/{book}/bookmark', [BookmarkController::class, 'destroy'])
    ->middleware('auth')
    ->name('bookmarks.destroy');

// READING HISTORY

Route::middleware('auth')->group(function () {

    Route::get('/reading-history', [ReadingHistoryController::class, 'index'])
        ->name('reading-history.index');

    Route::post('/books/{book}/reading-history', [ReadingHistoryController::class, 'store'])
        ->name('reading-history.store');

});

// ADMIN
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('/admin/pages', PageController::class)
        ->except(['show'])
        ->names('admin.pages');

    Route::get('/admin/books', [AdminBookController::class, 'index'])
        ->name('admin.books.index');

    Route::get('/admin/books/create', [AdminBookController::class, 'create'])
        ->name('admin.books.create');

    Route::post('/admin/books', [AdminBookController::class, 'store'])
        ->name('admin.books.store');

    Route::get('/admin/books/{book}/edit', [AdminBookController::class, 'edit'])
        ->name('admin.books.edit');

    Route::delete('/admin/books/{book}', [AdminBookController::class, 'destroy'])
        ->name('admin.books.destroy');

    Route::put('/admin/books/{book}', [AdminBookController::class, 'update'])
        ->name('admin.books.update');

    Route::resource('/admin/chapters', AdminChapterController::class)
        ->except(['show'])
        ->names('admin.chapters');

    Route::resource('/admin/genres', AdminGenreController::class)
        ->except(['show'])
        ->names('admin.genres');
});

// PROFILE
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';