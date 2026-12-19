<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Page;
use App\Models\ReadingHistory;

class ChapterController extends Controller
{
    public function show(Chapter $chapter)
    {
        $chapter->load('book');

        $firstPage = Page::where('chapter_id', $chapter->id)
            ->orderBy('page_number')
            ->first();

        if ($firstPage) {

            if (auth()->check()) {
                ReadingHistory::updateOrCreate(
                    [
                        'user_id' => auth()->id(),
                        'book_id' => $chapter->book_id,
                    ],
                    [
                        'reading_type' => 'page',
                        'chapter_id' => $chapter->id,
                        'page_id' => $firstPage->id,
                    ]
                );
            }

            return redirect()->route('chapters.pages.show', [
                'chapter' => $chapter->id,
                'page' => $firstPage->id,
            ]);
        }

        if (auth()->check()) {
            ReadingHistory::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'book_id' => $chapter->book_id,
                ],
                [
                    'reading_type' => 'chapter',
                    'chapter_id' => $chapter->id,
                    'page_id' => null,
                ]
            );
        }

        $previousChapter = Chapter::where('book_id', $chapter->book_id)
            ->where('chapter_number', '<', $chapter->chapter_number)
            ->orderBy('chapter_number', 'desc')
            ->first();

        $nextChapter = Chapter::where('book_id', $chapter->book_id)
            ->where('chapter_number', '>', $chapter->chapter_number)
            ->orderBy('chapter_number')
            ->first();

        return view('chapters.show', compact(
            'chapter',
            'previousChapter',
            'nextChapter'
        ));
    }

    public function page(Chapter $chapter, Page $page)
    {
        if ($page->chapter_id !== $chapter->id) {
            abort(404);
        }

        if (auth()->check()) {
            ReadingHistory::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'book_id' => $chapter->book_id,
                ],
                [
                    'reading_type' => 'page',
                    'chapter_id' => $chapter->id,
                    'page_id' => $page->id,
                ]
            );
        }

        $previousPage = Page::where('chapter_id', $chapter->id)
            ->where('page_number', '<', $page->page_number)
            ->orderBy('page_number', 'desc')
            ->first();

        $nextPage = Page::where('chapter_id', $chapter->id)
            ->where('page_number', '>', $page->page_number)
            ->orderBy('page_number')
            ->first();

        $totalPages = Page::where('chapter_id', $chapter->id)->count();

        $previousChapter = Chapter::where('book_id', $chapter->book_id)
            ->where('chapter_number', '<', $chapter->chapter_number)
            ->orderBy('chapter_number', 'desc')
            ->first();

        $nextChapter = Chapter::where('book_id', $chapter->book_id)
            ->where('chapter_number', '>', $chapter->chapter_number)
            ->orderBy('chapter_number')
            ->first();

        return view('chapters.page', compact(
            'chapter',
            'page',
            'previousPage',
            'nextPage',
            'totalPages',
            'previousChapter',
            'nextChapter'
        ));
    }
}