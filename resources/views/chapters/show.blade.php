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
            font-family: Georgia, "Times New Roman", serif;
            background: #111;
            color: #e8e8e8;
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
            font-family: Arial, sans-serif;
            font-size: 20px;
            font-weight: bold;
        }

        /* =========================
           READER
        ========================= */

        .reader {
            width: 92%;
            max-width: 820px;
            margin: 0 auto;
            padding-bottom: 60px;
        }

        /* =========================
           HEADER
        ========================= */

        .reader-header {
            text-align: center;
            padding: 50px 20px 35px;
        }

        .book-title {
            color: #888;
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .chapter-title {
            color: #fff;
            font-size: 30px;
            font-weight: bold;
            line-height: 1.4;
        }

        /* =========================
           CONTENT
        ========================= */

        .content {
            background: #181818;
            padding: 50px;
            border-radius: 10px;

            font-size: 18px;
            line-height: 2;

            color: #e5e5e5;

            white-space: pre-line;

            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* =========================
           NAVIGASI CHAPTER
        ========================= */

        .chapter-navigation {
            display: flex;
            justify-content: space-between;
            gap: 15px;

            margin-top: 35px;
            padding-top: 25px;

            border-top: 1px solid #292929;
        }

        .chapter-button {
            flex: 1;

            text-align: center;

            background: #181818;
            color: white;

            text-decoration: none;

            font-family: Arial, sans-serif;

            padding: 14px 15px;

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

            margin-top: 28px;

            color: #888;

            text-decoration: none;

            font-family: Arial, sans-serif;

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

            .reader {
                width: 94%;
            }

            .reader-header {
                padding: 35px 10px 25px;
            }

            .book-title {
                font-size: 13px;
            }

            .chapter-title {
                font-size: 23px;
            }

            .content {
                padding: 30px 20px;

                font-size: 17px;
                line-height: 1.9;

                border-radius: 8px;
            }

            .chapter-navigation {
                gap: 10px;
            }

            .chapter-button {
                font-size: 13px;
                padding: 12px 8px;
            }

            .back {
                margin-top: 25px;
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


        <!-- ISI CHAPTER -->

        <div class="content">
            {{ $chapter->content }}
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