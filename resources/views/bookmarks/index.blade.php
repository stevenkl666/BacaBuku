<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bookmark Saya - BacaBuku</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #222;
        }

        /* NAVBAR */

        nav {
            background: #222;
            color: white;
            padding: 18px 7%;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 20px;
        }

        /* CONTAINER */

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        h1 {
            margin-bottom: 25px;
        }

        /* BOOK GRID */

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .book-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        .book-card img,
        .cover-empty {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cover-empty {
            background: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
        }

        .book-card h2 {
            font-size: 18px;
            margin: 15px 0 8px;
        }

        .book-card h2 a {
            color: #222;
            text-decoration: none;
        }

        .author {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .genre {
            display: inline-block;
            background: #eee;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .read-button {
            display: block;
            text-align: center;
            background: #222;
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 6px;
            font-weight: bold;
            margin-top: 5px;
        }

        .read-button:hover {
            background: #444;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 10px;
            color: #777;
            text-align: center;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            background: #eee;
            color: #222;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        .back:hover {
            background: #ddd;
        }

        /* MOBILE */

        @media (max-width: 600px) {

            .container {
                width: 94%;
                margin: 25px auto;
            }

            .book-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .book-card {
                padding: 10px;
            }

            .book-card img,
            .cover-empty {
                height: 220px;
            }

            .book-card h2 {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}

    <nav>
        <a href="{{ route('home') }}">
            📚 BacaBuku
        </a>
    </nav>


    <div class="container">

        <h1>🔖 Bookmark Saya</h1>


        @if ($bookmarks->count() > 0)

            <div class="book-grid">

                @foreach ($bookmarks as $bookmark)

                    @php
                        $book = $bookmark->book;
                    @endphp

                    <div class="book-card">

                        {{-- COVER --}}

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


                        {{-- INFORMASI BUKU --}}

                        <h2>
                            <a href="{{ route('books.show', $book->id) }}">
                                {{ $book->title }}
                            </a>
                        </h2>

                        <p class="author">
                            {{ $book->author }}
                        </p>

                        <span class="genre">
                            {{ $book->genre->name }}
                        </span>


                        {{-- BACA --}}

                        <a
                            href="{{ route('books.show', $book->id) }}"
                            class="read-button"
                        >
                            📖 Lihat Buku
                        </a>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                Belum ada buku yang kamu bookmark.
            </div>

        @endif


        <a
            href="{{ route('home') }}"
            class="back"
        >
            ← Kembali ke Daftar Buku
        </a>

    </div>

</body>
</html>