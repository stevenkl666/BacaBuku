<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $book->title }} - BacaBuku</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #222;
        }

        /* =========================
           NAVBAR
        ========================= */

        nav {
            background: #222;
            color: white;
            padding: 18px 7%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 20px;
            font-weight: bold;
        }

        /* =========================
           CONTAINER
        ========================= */

        .container {
            width: 92%;
            max-width: 1100px;
            margin: 35px auto;
        }

        /* =========================
           BOOK DETAIL
        ========================= */

        .book-detail {
            background: white;
            border-radius: 14px;
            padding: 35px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        }

        .book-info {
            display: flex;
            gap: 40px;
            margin-bottom: 40px;
        }

        /* =========================
           COVER
        ========================= */

        .cover {
            width: 240px;
            flex-shrink: 0;
        }

        .cover img {
            width: 240px;
            height: 345px;
            object-fit: cover;
            display: block;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .cover-empty {
            width: 240px;
            height: 345px;
            background: #ddd;
            border-radius: 10px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #777;
            font-size: 14px;
        }

        /* =========================
           BOOK DATA
        ========================= */

        .book-data {
            flex: 1;
        }

        h1 {
            font-size: 34px;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .author {
            color: #666;
            font-size: 15px;
            margin-bottom: 18px;
        }

        .badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .genre,
        .type {
            display: inline-block;
            background: #eeeeee;
            color: #444;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .description-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .description {
            line-height: 1.7;
            color: #555;
            margin-bottom: 18px;
        }

        .status {
            display: inline-block;
            margin-bottom: 22px;
            color: #16803c;
            background: #eaf7ef;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        /* =========================
           BUTTON
        ========================= */

        .button-group {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .read-button,
        .bookmark-button {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .read-button {
            background: #222;
            color: white;
        }

        .read-button:hover {
            background: #444;
        }

        .bookmark-button {
            background: #eeeeee;
            color: #222;
            border: none;
        }

        .bookmark-button:hover {
            background: #dddddd;
        }

        /* =========================
           CHAPTER SECTION
        ========================= */

        .chapter-section {
            border-top: 1px solid #e1e1e1;
            padding-top: 30px;
        }

        .chapter-section h2 {
            font-size: 22px;
            margin-bottom: 18px;
        }

        .chapter {
            border: 1px solid #e1e1e1;
            border-radius: 9px;
            margin-bottom: 10px;
            transition: 0.2s;
            overflow: hidden;
        }

        .chapter:hover {
            background: #f8f8f8;
            border-color: #ccc;
            transform: translateX(2px);
        }

        .chapter a {
            display: block;
            padding: 16px 18px;
            color: #222;
            text-decoration: none;
        }

        .chapter-number {
            font-weight: bold;
            font-size: 15px;
            margin-bottom: 5px;
        }

        .chapter-title {
            color: #666;
            font-size: 13px;
        }

        .empty {
            color: #777;
            padding: 15px 0;
        }

        /* =========================
           BACK BUTTON
        ========================= */

        .back {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 18px;
            background: #eeeeee;
            color: #222;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
        }

        .back:hover {
            background: #dddddd;
        }

        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 700px) {

            .container {
                width: 94%;
                margin: 25px auto;
            }

            .book-detail {
                padding: 20px;
            }

            .book-info {
                flex-direction: column;
                gap: 25px;
            }

            .cover {
                width: 200px;
                margin: 0 auto;
            }

            .cover img {
                width: 200px;
                height: 290px;
            }

            .cover-empty {
                width: 200px;
                height: 290px;
            }

            h1 {
                font-size: 26px;
            }

            .button-group {
                flex-direction: column;
                align-items: stretch;
            }

            .read-button,
            .bookmark-button {
                width: 100%;
                text-align: center;
            }

            .chapter-section h2 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <nav>
        <a href="{{ route('home') }}">
            BacaBuku
        </a>
    </nav>


    <div class="container">

        <div class="book-detail">

            <!-- INFORMASI BUKU -->

            <div class="book-info">

                <!-- COVER -->

                <div class="cover">

                    @if ($book->cover)

                        <img
                            src="{{ asset('storage/' . $book->cover) }}"
                            alt="Cover {{ $book->title }}"
                        >

                    @else

                        <div class="cover-empty">
                            Cover Buku
                        </div>

                    @endif

                </div>


                <!-- DATA BUKU -->

                <div class="book-data">

                    <h1>
                        {{ $book->title }}
                    </h1>

                    <p class="author">
                        Penulis: {{ $book->author }}
                    </p>


                    <!-- BADGES -->

                    <div class="badges">

                        <span class="genre">
                            {{ $book->genre->name }}
                        </span>

                        <span class="type">

                            @if ($book->type === 'novel')
                                Novel

                            @elseif ($book->type === 'book')
                                Buku

                            @elseif ($book->type === 'illustrated')
                                Novel Bergambar

                            @elseif ($book->type === 'comic')
                                Komik / Manga

                            @endif

                        </span>

                    </div>


                    <!-- DESKRIPSI -->

                    <div class="description-title">
                        Deskripsi
                    </div>

                    <p class="description">
                        {{ $book->description ?? 'Tidak ada deskripsi.' }}
                    </p>


                    <!-- STATUS -->

                    <div class="status">
                        ● {{ ucfirst($book->status) }}
                    </div>


                    <!-- BUTTON -->

                    <div class="button-group">

                        <!-- MULAI BACA -->

                        @if ($book->pdf)

                            <a
                                href="{{ route('books.pdf', $book->id) }}"
                                class="read-button"
                            >
                                📄 Baca PDF
                            </a>

                        @elseif ($book->chapters->count() > 0)

                            @php
                                $firstChapter = $book->chapters->first();
                            @endphp

                            @if ($firstChapter->pages->count() > 0)

                                <a
                                    href="{{ route('chapters.pages.show', [
                                        'chapter' => $firstChapter->id,
                                        'page' => $firstChapter->pages->first()->id
                                    ]) }}"
                                    class="read-button"
                                >
                                    Mulai Baca
                                </a>

                            @else

                                <a
                                    href="{{ route('chapters.show', $firstChapter->id) }}"
                                    class="read-button"
                                >
                                    Mulai Baca
                                </a>

                            @endif

                        @endif


                        <!-- BOOKMARK -->

                        @auth

                            @if (auth()->user()->bookmarks()->where('book_id', $book->id)->exists())

                                <form
                                    action="{{ route('bookmarks.destroy', $book->id) }}"
                                    method="POST"
                                    style="display: inline;"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="bookmark-button"
                                    >
                                        Hapus Bookmark
                                    </button>

                                </form>

                            @else

                                <form
                                    action="{{ route('bookmarks.store', $book->id) }}"
                                    method="POST"
                                    style="display: inline;"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="bookmark-button"
                                    >
                                        Tambahkan ke Bookmark
                                    </button>

                                </form>

                            @endif

                        @else

                            <a
                                href="{{ route('login') }}"
                                class="bookmark-button"
                            >
                                Login untuk Bookmark
                            </a>

                        @endauth

                    </div>

                </div>

            </div>


           <!-- CHAPTER / PDF SECTION -->

@if ($book->pdf)

    <div class="chapter-section">

        <h2>
            📄 Buku PDF
        </h2>

        <p class="empty">
            Buku ini tersedia dalam format PDF.
            Silakan klik tombol <strong>📄 Baca PDF</strong>
            di atas untuk mulai membaca.
        </p>

    </div>

@else

    <div class="chapter-section">

        <h2>
            Daftar Chapter
        </h2>


        @if ($book->chapters->count() > 0)

            @foreach ($book->chapters as $chapter)

                <div class="chapter">

                    @if ($chapter->pages->count() > 0)

                        <a href="{{ route('chapters.pages.show', [
                            'chapter' => $chapter->id,
                            'page' => $chapter->pages->first()->id
                        ]) }}">

                    @else

                        <a href="{{ route('chapters.show', $chapter->id) }}">

                    @endif

                            <div class="chapter-number">
                                Chapter {{ $chapter->chapter_number }}
                            </div>

                            <div class="chapter-title">
                                {{ $chapter->title }}
                            </div>

                        </a>

                </div>

            @endforeach

        @else

            <p class="empty">
                Belum ada chapter untuk buku ini.
            </p>

        @endif

    </div>

@endif

            <!-- KEMBALI -->

            <a
                href="{{ route('home') }}"
                class="back"
            >
                ← Kembali ke Daftar Buku
            </a>

        </div>

    </div>

</body>
</html>