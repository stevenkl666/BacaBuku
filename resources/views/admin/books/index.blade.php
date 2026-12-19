<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Buku - BacaBuku</title>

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
            justify-content: space-between;

            gap: 20px;
        }

        .logo {
            color: white;
            text-decoration: none;

            font-size: 22px;
            font-weight: bold;

            white-space: nowrap;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link {
            color: white;
            text-decoration: none;

            padding: 9px 12px;

            border-radius: 6px;

            font-size: 14px;
        }

        .nav-link:hover {
            background: #333;
        }

        .logout-button {
            background: white;
            color: #222;

            border: none;

            padding: 9px 15px;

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
            max-width: 1100px;

            margin: 40px auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 20px;

            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 30px;
        }

        .add-button {
            background: #222;
            color: white;

            padding: 11px 17px;

            border-radius: 7px;

            text-decoration: none;

            font-size: 14px;
            font-weight: bold;

            white-space: nowrap;
        }

        .add-button:hover {
            background: #444;
        }

        /* =========================
           MESSAGE
        ========================= */

        .message {
            padding: 13px 16px;

            margin-bottom: 20px;

            border-radius: 7px;

            font-size: 14px;
        }

        .error {
            background: #f8d7da;
            color: #842029;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
        }

        /* =========================
           BOOK LIST
        ========================= */

        .book-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .book {
            background: white;

            border-radius: 10px;

            padding: 18px;

            display: flex;
            align-items: center;

            gap: 20px;

            box-shadow:
                0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .cover {
            width: 90px;
            height: 125px;

            flex-shrink: 0;

            border-radius: 7px;

            object-fit: cover;

            background: #ddd;
        }

        .cover-empty {
            width: 90px;
            height: 125px;

            flex-shrink: 0;

            border-radius: 7px;

            background: #ddd;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #777;

            font-size: 12px;

            text-align: center;
        }

        .book-info {
            flex: 1;
        }

        .book-title {
            font-size: 20px;

            margin-bottom: 7px;
        }

        .author {
            color: #555;

            font-size: 14px;

            margin-bottom: 10px;
        }

        .badges {
            display: flex;

            flex-wrap: wrap;

            gap: 7px;

            margin-bottom: 10px;
        }

        .badge {
            display: inline-block;

            background: #eee;

            color: #444;

            padding: 5px 10px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;
        }

        .pdf-badge {
            display: inline-block;

            padding: 5px 10px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;
        }

        .pdf-available {
            background: #e8f5e9;
            color: #16803c;
        }

        .pdf-none {
            background: #eee;
            color: #777;
        }

        .status {
            color: #16803c;

            font-size: 13px;

            margin-bottom: 12px;
        }

        /* =========================
           ACTION
        ========================= */

        .actions {
            display: flex;

            align-items: center;

            gap: 8px;

            flex-wrap: wrap;
        }

        .edit-button {
            background: #222;

            color: white;

            padding: 8px 13px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 13px;
        }

        .edit-button:hover {
            background: #444;
        }

        .delete-button {
            background: #eee;

            color: #222;

            border: none;

            padding: 8px 13px;

            border-radius: 6px;

            cursor: pointer;

            font-size: 13px;
        }

        .delete-button:hover {
            background: #ddd;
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
        }

        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 700px) {

            nav {
                flex-direction: column;

                align-items: stretch;
            }

            .logo {
                text-align: center;
            }

            .nav-menu {
                justify-content: center;

                flex-wrap: wrap;
            }

            .container {
                width: 92%;

                margin: 30px auto;
            }

            .header {
                flex-direction: column;

                align-items: stretch;
            }

            .header h1 {
                font-size: 26px;
            }

            .add-button {
                text-align: center;
            }

            .book {
                align-items: flex-start;

                padding: 15px;

                gap: 15px;
            }

            .cover,
            .cover-empty {
                width: 75px;
                height: 105px;
            }

            .book-title {
                font-size: 17px;
            }

            .actions {
                margin-top: 5px;
            }
        }

        @media (max-width: 450px) {

            .book {
                flex-direction: column;
            }

            .cover,
            .cover-empty {
                width: 110px;
                height: 150px;
            }

            .book-info {
                width: 100%;
            }

            .actions {
                width: 100%;
            }

            .edit-button,
            .delete-button {
                flex: 1;

                text-align: center;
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
            📚 BacaBuku
        </a>

        <div class="nav-menu">

            <a
                href="{{ route('admin.dashboard') }}"
                class="nav-link"
            >
                Dashboard
            </a>

            <a
                href="{{ route('admin.books.index') }}"
                class="nav-link"
            >
                Buku
            </a>

            <a
                href="{{ route('admin.chapters.index') }}"
                class="nav-link"
            >
                Chapter
            </a>

            <a
                href="{{ route('admin.pages.index') }}"
                class="nav-link"
            >
                Halaman
            </a>

            <a
                href="{{ route('admin.genres.index') }}"
                class="nav-link"
            >
                Genre
            </a>

            <form
                method="POST"
                action="{{ route('logout') }}"
                style="margin: 0;"
            >

                @csrf

                <button
                    type="submit"
                    class="logout-button"
                >
                    Logout
                </button>

            </form>

        </div>

    </nav>


    <!-- CONTENT -->

    <div class="container">

        @if (session('error'))

            <div class="message error">
                ⚠️ {{ session('error') }}
            </div>

        @endif


        @if (session('success'))

            <div class="message success">
                ✅ {{ session('success') }}
            </div>

        @endif


        <div class="header">

            <h1>
                📚 Daftar Buku
            </h1>

            <a
                href="{{ route('admin.books.create') }}"
                class="add-button"
            >
                + Tambah Buku
            </a>

        </div>


        @if ($books->count() > 0)

            <div class="book-list">

                @foreach ($books as $book)

                    <div class="book">

                        {{-- COVER --}}

                        @if ($book->cover)

                            <img
                                src="{{ asset('storage/' . $book->cover) }}"
                                alt="Cover {{ $book->title }}"
                                class="cover"
                            >

                        @else

                            <div class="cover-empty">
                                Tidak ada cover
                            </div>

                        @endif


                        {{-- INFORMASI BUKU --}}

                        <div class="book-info">

                            <h2 class="book-title">
                                {{ $book->title }}
                            </h2>

                            <p class="author">
                                Penulis: {{ $book->author }}
                            </p>


                            <div class="badges">

                                <span class="badge">
                                    🏷️ {{ $book->genre->name }}
                                </span>


                                <span class="badge">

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


                                {{-- PDF STATUS --}}

                                @if ($book->pdf)

                                    <span class="pdf-badge pdf-available">
                                        📄 PDF tersedia
                                    </span>

                                @else

                                    <span class="pdf-badge pdf-none">
                                        📄 Tidak ada PDF
                                    </span>

                                @endif

                            </div>


                            <p class="status">
                                ● {{ ucfirst($book->status) }}
                            </p>


                            {{-- ACTION --}}

                            <div class="actions">

                                <a
                                    href="{{ route('admin.books.edit', $book->id) }}"
                                    class="edit-button"
                                >
                                    ✏️ Edit
                                </a>


                                <form
                                    action="{{ route('admin.books.destroy', $book->id) }}"
                                    method="POST"
                                    style="margin: 0;"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="delete-button"
                                        onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                    >
                                        🗑️ Hapus
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">

                <p>
                    Belum ada buku yang tersedia.
                </p>

                <br>

                <a
                    href="{{ route('admin.books.create') }}"
                    class="add-button"
                >
                    + Tambah Buku
                </a>

            </div>

        @endif

    </div>

</body>
</html>