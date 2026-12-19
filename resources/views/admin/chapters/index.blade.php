<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Chapter - BacaBuku</title>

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

            flex-wrap: wrap;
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

            align-items: center;

            justify-content: space-between;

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
           CHAPTER LIST
        ========================= */

        .chapter-list {
            display: flex;

            flex-direction: column;

            gap: 15px;
        }

        .chapter {
            background: white;

            padding: 20px;

            border-radius: 10px;

            box-shadow:
                0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .book-title {
            font-size: 18px;

            margin-bottom: 7px;
        }

        .chapter-title {
            color: #555;

            font-size: 14px;

            margin-bottom: 12px;
        }

        .badges {
            display: flex;

            flex-wrap: wrap;

            gap: 7px;

            margin-bottom: 15px;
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

        <div class="header">

            <h1>
                📖 Daftar Chapter
            </h1>

            <a
                href="{{ route('admin.chapters.create') }}"
                class="add-button"
            >
                + Tambah Chapter
            </a>

        </div>


        @if ($chapters->count() > 0)

            <div class="chapter-list">

                @foreach ($chapters as $chapter)

                    <div class="chapter">

                        <h2 class="book-title">
                            📚 {{ $chapter->book->title }}
                        </h2>

                        <p class="chapter-title">
                            Chapter {{ $chapter->chapter_number }}:
                            {{ $chapter->title }}
                        </p>


                        <div class="badges">

                            <span class="badge">
                                Chapter {{ $chapter->chapter_number }}
                            </span>

                            @if ($chapter->pages->count() > 0)

                                <span class="badge">
                                    🖼️ {{ $chapter->pages->count() }} Halaman Gambar
                                </span>

                            @else

                                <span class="badge">
                                    📖 Teks
                                </span>

                            @endif

                        </div>


                        <!-- ACTION -->

                        <div class="actions">

                            <a
                                href="{{ route('admin.chapters.edit', $chapter->id) }}"
                                class="edit-button"
                            >
                                ✏️ Edit
                            </a>


                            <form
                                action="{{ route('admin.chapters.destroy', $chapter->id) }}"
                                method="POST"
                                style="margin: 0;"
                                onsubmit="return confirm('Yakin ingin menghapus chapter ini?')"
                            >

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="delete-button"
                                >
                                    🗑️ Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">

                <p>
                    Belum ada chapter yang tersedia.
                </p>

                <br>

                <a
                    href="{{ route('admin.chapters.create') }}"
                    class="add-button"
                >
                    + Tambah Chapter
                </a>

            </div>

        @endif

    </div>

</body>
</html>