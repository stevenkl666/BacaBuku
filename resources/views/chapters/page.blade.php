<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ $chapter->book->title }} - Chapter {{ $chapter->chapter_number }}
    </title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #111;
            color: white;
        }

        /* =========================
           NAVBAR
        ========================= */

        nav {
            height: 60px;
            background: #181818;

            display: flex;
            align-items: center;

            padding: 0 5%;

            border-bottom: 1px solid #292929;
        }

        nav a {
            color: white;
            text-decoration: none;

            font-size: 20px;
            font-weight: bold;
        }

        /* =========================
           READER
        ========================= */

        .reader {
            width: 100%;
            max-width: 950px;

            margin: 0 auto;

            padding-bottom: 60px;
        }

        /* =========================
           HEADER
        ========================= */

        .reader-header {
            text-align: center;

            padding: 35px 20px 25px;
        }

        .book-title {
            color: #999;

            font-size: 14px;

            margin-bottom: 8px;
        }

        .chapter-title {
            color: white;

            font-size: 26px;
            font-weight: bold;

            line-height: 1.4;
        }

        /* =========================
           GAMBAR
        ========================= */

        .page-container {
            width: 100%;

            background: #000;

            border-radius: 6px;

            overflow: hidden;

            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.4);
        }

        .page-image {
            width: 100%;
            height: auto;

            display: block;
        }

        /* =========================
           INFO HALAMAN
        ========================= */

        .page-info {
            text-align: center;

            color: #999;

            font-size: 13px;

            padding: 18px 0;
        }

        /* =========================
           NAVIGASI HALAMAN
        ========================= */

        .page-navigation {
            display: flex;

            justify-content: space-between;
            align-items: center;

            gap: 15px;

            padding: 0 20px;

            margin-top: 5px;
        }

        .nav-button {
            display: inline-block;

            min-width: 130px;

            text-align: center;

            background: #222;

            color: white;

            text-decoration: none;

            padding: 12px 18px;

            border-radius: 7px;

            border: 1px solid #333;

            font-size: 14px;

            transition: 0.2s;
        }

        .nav-button:hover {
            background: #333;

            border-color: #444;
        }

        .empty-button {
            width: 130px;
        }

        /* =========================
           NAVIGASI CHAPTER
        ========================= */

        .chapter-navigation {
            margin: 40px 20px 0;

            padding-top: 25px;

            border-top: 1px solid #292929;

            display: flex;

            justify-content: space-between;

            gap: 15px;
        }

        .chapter-button {
            flex: 1;

            text-align: center;

            background: #181818;

            color: white;

            text-decoration: none;

            padding: 13px 15px;

            border-radius: 7px;

            border: 1px solid #333;

            font-size: 14px;

            transition: 0.2s;
        }

        .chapter-button:hover {
            background: #292929;

            border-color: #444;
        }

        /* =========================
           KEMBALI
        ========================= */

        .back {
            display: block;

            text-align: center;

            margin-top: 25px;

            color: #999;

            text-decoration: none;

            font-size: 14px;
        }

        .back:hover {
            color: white;
        }

        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 600px) {

            nav {
                padding: 0 20px;
            }

            nav a {
                font-size: 18px;
            }

            .reader-header {
                padding: 28px 15px 22px;
            }

            .book-title {
                font-size: 13px;
            }

            .chapter-title {
                font-size: 21px;
            }

            .page-container {
                border-radius: 0;
            }

            .page-navigation {
                padding: 0 10px;

                gap: 10px;
            }

            .nav-button {
                min-width: 0;

                flex: 1;

                padding: 11px 8px;

                font-size: 13px;
            }

            .empty-button {
                width: auto;

                flex: 1;
            }

            .chapter-navigation {
                margin-left: 10px;
                margin-right: 10px;

                gap: 10px;
            }

            .chapter-button {
                padding: 11px 8px;

                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <nav>
        <a href="{{ route('home') }}">
            📚 BacaBuku
        </a>
    </nav>


    <!-- READER -->

    <div class="reader">

        <!-- JUDUL -->

        <div class="reader-header">

            <div class="book-title">
                {{ $chapter->book->title }}
            </div>

            <div class="chapter-title">
                Chapter {{ $chapter->chapter_number }}:
                {{ $chapter->title }}
            </div>

        </div>


        <!-- GAMBAR HALAMAN -->

        <div class="page-container">

            <img
                src="{{ asset('storage/' . $page->image) }}"
                alt="Halaman {{ $page->page_number }}"
                class="page-image"
            >

        </div>


        <!-- INFO HALAMAN -->

        <div class="page-info">
            Halaman {{ $page->page_number }} dari {{ $totalPages }}
        </div>


        <!-- NAVIGASI HALAMAN -->

        <div class="page-navigation">

            @if ($previousPage)

                <a
                    href="{{ route('chapters.pages.show', [
                        'chapter' => $chapter->id,
                        'page' => $previousPage->id
                    ]) }}"
                    class="nav-button"
                >
                    ← Sebelumnya
                </a>

            @else

                <div class="empty-button"></div>

            @endif


            @if ($nextPage)

                <a
                    href="{{ route('chapters.pages.show', [
                        'chapter' => $chapter->id,
                        'page' => $nextPage->id
                    ]) }}"
                    class="nav-button"
                >
                    Berikutnya →
                </a>

            @else

                <div class="empty-button"></div>

            @endif

        </div>


        <!-- NAVIGASI CHAPTER -->

        <div class="chapter-navigation">

            @if ($previousChapter)

                <a
                    href="{{ route('chapters.show', $previousChapter->id) }}"
                    class="chapter-button"
                >
                    ← Chapter Sebelumnya
                </a>

            @else

                <div></div>

            @endif


            @if ($nextChapter)

                <a
                    href="{{ route('chapters.show', $nextChapter->id) }}"
                    class="chapter-button"
                >
                    Chapter Berikutnya →
                </a>

            @else

                <div></div>

            @endif

        </div>


        <!-- KEMBALI KE BUKU -->

        <a
            href="{{ route('books.show', $chapter->book->id) }}"
            class="back"
        >
            ← Kembali ke Buku
        </a>

    </div>

</body>
</html>