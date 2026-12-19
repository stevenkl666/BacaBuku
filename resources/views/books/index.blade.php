<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BacaBuku</title>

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

        /* =========================
           NAVBAR
        ========================= */

        nav {
            background: #222;
            color: white;

            padding: 16px 7%;

            display: flex;
            align-items: center;

            gap: 25px;

            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .logo {
            color: white;
            text-decoration: none;

            font-size: 22px;
            font-weight: bold;

            white-space: nowrap;
        }

        .search-form {
            display: flex;

            gap: 8px;

            width: 450px;
            max-width: 100%;

            margin-left: auto;
        }

        .search-input {
            flex: 1;

            padding: 10px 14px;

            border: none;
            border-radius: 6px;

            outline: none;

            font-size: 14px;
        }

        .search-button {
            padding: 10px 17px;

            border: none;
            border-radius: 6px;

            cursor: pointer;

            background: white;
            color: #222;

            font-weight: bold;
        }

        .search-button:hover {
            background: #ddd;
        }

        .bookmark-link,
        .history-link {
            color: white;

            text-decoration: none;

            font-size: 14px;
            font-weight: bold;

            white-space: nowrap;
        }

        .bookmark-link:hover,
        .history-link:hover {
            text-decoration: underline;
        }

        .user-name {
            color: white;

            font-size: 14px;

            white-space: nowrap;
        }

        .logout-form {
            margin: 0;
        }

        .logout-button {
            background: #eee;
            color: #222;

            border: none;

            padding: 9px 14px;

            border-radius: 6px;

            cursor: pointer;

            font-weight: bold;
        }

        .logout-button:hover {
            background: #ddd;
        }

        /* =========================
           CONTAINER
        ========================= */

        .container {
            width: 86%;
            max-width: 1200px;

            margin: 40px auto;
        }

        /* =========================
           HERO
        ========================= */

        .hero {
            margin-bottom: 30px;
        }

        .hero h1 {
            font-size: 34px;

            margin-bottom: 8px;
        }

        .hero p {
            color: #666;

            font-size: 15px;
        }

        /* =========================
           BOOK GRID
        ========================= */

        .books {
            display: grid;

            grid-template-columns:
                repeat(auto-fill, minmax(210px, 1fr));

            gap: 22px;
        }

        /* =========================
           CARD
        ========================= */

        .card {
            background: white;

            border-radius: 10px;

            padding: 15px;

            box-shadow:
                0 3px 12px rgba(0, 0, 0, 0.07);

            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-3px);

            box-shadow:
                0 7px 20px rgba(0, 0, 0, 0.11);
        }

        /* =========================
           COVER
        ========================= */

        .cover {
            width: 100%;
            height: 280px;

            background: #ddd;

            border-radius: 8px;

            display: flex;
            justify-content: center;
            align-items: center;

            color: #777;

            margin-bottom: 15px;
        }

        .cover-image {
            width: 100%;
            height: 280px;

            object-fit: cover;

            border-radius: 8px;

            display: block;

            margin-bottom: 15px;
        }

        /* =========================
           INFO
        ========================= */

        .card h2 {
            font-size: 18px;

            margin-bottom: 7px;

            line-height: 1.4;
        }

        .author {
            color: #666;

            font-size: 14px;

            margin-bottom: 10px;
        }

        .badges {
            display: flex;

            flex-wrap: wrap;

            gap: 6px;

            margin-bottom: 10px;
        }

        .genre,
        .type {
            display: inline-block;

            background: #eee;

            color: #444;

            padding: 5px 10px;

            border-radius: 20px;

            font-size: 12px;

            white-space: nowrap;
        }

        .status {
            font-size: 13px;

            color: #16803c;

            margin-bottom: 14px;
        }

        /* =========================
           BUTTON
        ========================= */

        .button {
            display: block;

            text-align: center;

            background: #222;

            color: white;

            padding: 10px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

            transition: 0.2s;
        }

        .button:hover {
            background: #444;
        }

        /* =========================
           EMPTY
        ========================= */

        .empty {
            background: white;

            padding: 35px;

            border-radius: 10px;

            text-align: center;

            color: #777;

            box-shadow:
                0 3px 12px rgba(0, 0, 0, 0.05);
        }

        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 700px) {

            nav {
                flex-direction: column;

                align-items: stretch;

                gap: 12px;
            }

            .logo {
                text-align: center;
            }

            .search-form {
                width: 100%;

                max-width: none;

                margin-left: 0;
            }

            .bookmark-link,
            .history-link {
                text-align: center;
            }

            .user-name {
                text-align: center;
            }

            .logout-form {
                width: 100%;
            }

            .logout-button {
                width: 100%;
            }

            .container {
                width: 92%;

                margin: 30px auto;
            }

            .hero h1 {
                font-size: 28px;
            }

            .books {
                grid-template-columns: repeat(2, 1fr);

                gap: 15px;
            }

            .card {
                padding: 10px;
            }

            .cover,
            .cover-image {
                height: 230px;
            }

            .card h2 {
                font-size: 16px;
            }
        }

        @media (max-width: 400px) {

            .books {
                grid-template-columns: 1fr;
            }

            .cover,
            .cover-image {
                height: 300px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <nav>

        <a
            href="{{ route('home') }}"
            class="logo"
        >
            BacaBuku
        </a>


        <!-- SEARCH -->

        <form
            action="{{ route('home') }}"
            method="GET"
            class="search-form"
        >

            <input
                type="text"
                name="search"
                placeholder="Cari buku atau penulis..."
                value="{{ $search ?? '' }}"
                class="search-input"
            >

            <button
                type="submit"
                class="search-button"
            >
                Cari
            </button>

        </form>


        <!-- USER -->

        @auth

            <a
                href="{{ route('bookmarks.index') }}"
                class="bookmark-link"
            >
                 Bookmark Saya
            </a>

            <a
                href="{{ route('dashboard') }}"
                class="history-link"
            >
                 Riwayat Membaca
            </a>

            <span class="user-name">
                👤 {{ auth()->user()->name }}
            </span>

            <form
                action="{{ route('logout') }}"
                method="POST"
                class="logout-form"
            >
                @csrf

                <button
                    type="submit"
                    class="logout-button"
                >
                    Logout
                </button>
            </form>

        @else

            <a
                href="{{ route('login') }}"
                class="bookmark-link"
            >
                Login
            </a>

        @endauth

    </nav>


    <!-- CONTENT -->

    <div class="container">

        <!-- HERO -->

        <div class="hero">

            <h1>
                Daftar Buku
            </h1>

            <p>
                Temukan dan baca berbagai buku dan novel favoritmu.
            </p>

        </div>


        <!-- DAFTAR BUKU -->

        @if ($books->count() > 0)

            <div class="books">

                @foreach ($books as $book)

                    <div class="card">

                        <!-- COVER -->

                        @if ($book->cover)

                            <img
                                src="{{ asset('storage/' . $book->cover) }}"
                                alt="{{ $book->title }}"
                                class="cover-image"
                            >

                        @else

                            <div class="cover">
                                Cover Buku
                            </div>

                        @endif


                        <!-- JUDUL -->

                        <h2>
                            {{ $book->title }}
                        </h2>


                        <!-- PENULIS -->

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
                                    📚 Novel

                                @elseif ($book->type === 'book')
                                    📖 Buku

                                @elseif ($book->type === 'illustrated')
                                    🖼️ Novel Bergambar

                                @elseif ($book->type === 'comic')
                                    🎨 Komik / Manga
                                @endif

                            </span>

                        </div>


                        <!-- STATUS -->

                        <p class="status">
                            ● {{ ucfirst($book->status) }}
                        </p>


                        <!-- BUTTON -->

                        <a
                            href="{{ route('books.show', $book->id) }}"
                            class="button"
                        >
                            Lihat Buku
                        </a>

                    </div>

                @endforeach

            </div>

        @else

            <!-- JIKA TIDAK ADA HASIL -->

            <div class="empty">

                @if ($search)

                    Tidak ditemukan buku atau penulis
                    dengan kata kunci
                    "<strong>{{ $search }}</strong>".

                @else

                    Belum ada buku yang tersedia.

                @endif

            </div>

        @endif

    </div>

</body>
</html>