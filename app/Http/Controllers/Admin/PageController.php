<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Chapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index()
    {
        $chapters = Chapter::with(['book', 'pages'])
            ->orderBy('book_id')
            ->orderBy('chapter_number')
            ->get();

        return view('admin.pages.index', compact('chapters'));
    }

    public function create()
    {
        $chapters = Chapter::with('book')
            ->orderBy('book_id')
            ->orderBy('chapter_number')
            ->get();

        return view('admin.pages.create', compact('chapters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'chapter_id' => 'required|exists:chapters,id',
            'page_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('pages')->where(function ($query) use ($request) {
                    return $query->where('chapter_id', $request->chapter_id);
                }),
            ],
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'page_number.unique' => 'Nomor halaman tersebut sudah digunakan di chapter ini.',
        ]);

        $imagePath = $request->file('image')
            ->store('pages', 'public');

        Page::create([
            'chapter_id' => $request->chapter_id,
            'page_number' => $request->page_number,
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil ditambahkan.');
    }

    public function edit(Page $page)
    {
        $chapters = Chapter::with('book')
            ->orderBy('book_id')
            ->orderBy('chapter_number')
            ->get();

        return view('admin.pages.edit', compact(
            'page',
            'chapters'
        ));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'chapter_id' => 'required|exists:chapters,id',
            'page_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('pages')
                    ->where(function ($query) use ($request) {
                        return $query->where('chapter_id', $request->chapter_id);
                    })
                    ->ignore($page->id),
            ],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'page_number.unique' => 'Nomor halaman tersebut sudah digunakan di chapter ini.',
        ]);

        $data = [
            'chapter_id' => $request->chapter_id,
            'page_number' => $request->page_number,
        ];

        if ($request->hasFile('image')) {

            if ($page->image) {
                Storage::disk('public')->delete($page->image);
            }

            $data['image'] = $request->file('image')
                ->store('pages', 'public');
        }

        $page->update($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page)
    {
        if ($page->image) {
            Storage::disk('public')->delete($page->image);
        }

        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil dihapus.');
    }
}