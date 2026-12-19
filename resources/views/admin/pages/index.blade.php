<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Kelola Halaman - BacaBuku</title>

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
        width: 90%;
        max-width: 1150px;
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
       MESSAGE
    ========================= */

    .message {
        padding: 14px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .success {
        background: #d1e7dd;
        color: #0f5132;
    }

    .error {
        background: #f8d7da;
        color: #842029;
    }

    /* =========================
       BOOK
    ========================= */

    .book-section {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
    }

    .book-title {
        font-size: 23px;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    /* =========================
       CHAPTER
    ========================= */

    .chapter {
        border: 1px solid #e5e5e5;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 18px;
    }

    .chapter:last-child {
        margin-bottom: 0;
    }

    .chapter-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 15px;
    }

    .chapter-title {
        font-size: 18px;
    }

    .page-count {
        display: inline-block;
        background: #eee;
        color: #444;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        white-space: nowrap;
    }

    /* =========================
       PAGE LIST
    ========================= */

    .page-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
        gap: 15px;
    }

    .page-card {
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        overflow: hidden;
        background: #fafafa;
    }

    .image-wrapper {
        width: 100%;
        height: 230px;
        background: #111;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .page-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .page-info {
        padding: 12px;
    }

    .page-number {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    /* =========================
       ACTION
    ========================= */

    .actions {
        display: flex;
        gap: 7px;
    }

    .edit-button {
        flex: 1;
        text-align: center;
        background: #222;
        color: white;
        padding: 8px 5px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 12px;
    }

    .edit-button:hover {
        background: #444;
    }

    .delete-button {
        flex: 1;
        background: #eee;
        color: #222;
        border: none;
        padding: 8px 5px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 12px;
    }

    .delete-button:hover {
        background: #ddd;
    }

    /* =========================
       ADD PAGE
    ========================= */

    .chapter-actions {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }

    .add-page-button {
        display: inline-block;
        background: #eee;
        color: #222;
        padding: 9px 13px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
    }

    .add-page-button:hover {
        background: #ddd;
    }

    /* =========================
       EMPTY PAGE
    ========================= */

    .no-pages {
        background: #fafafa;
        border: 1px dashed #ccc;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        color: #777;
        font-size: 14px;
    }

    /* =========================
       EMPTY CHAPTER
    ========================= */

    .empty {
        background: white;
        padding: 40px;
        border-radius: 10px;
        text-align: center;
        color: #777;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
    }

    .empty p {
        margin-bottom: 20px;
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
            width: 94%;
            margin: 25px auto;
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

        .chapter-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .page-list {
            grid-template-columns: repeat(2, 1fr);
        }

        .image-wrapper {
            height: 220px;
        }
    }

    @media (max-width: 450px) {

        .page-list {
            grid-template-columns: 1fr;
        }

        .image-wrapper {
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
            🖼️ Kelola Halaman
        </h1>

        <a
            href="{{ route('admin.pages.create') }}"
            class="add-button"
        >
            + Tambah Halaman
        </a>

    </div>


    <!-- MESSAGE -->

    @if (session('success'))

        <div class="message success">
            {{ session('success') }}
        </div>

    @endif


    @if (session('error'))

        <div class="message error">
            {{ session('error') }}
        </div>

    @endif


    @if ($chapters->count() > 0)

        @php
            $currentBook = null;
        @endphp


        @foreach ($chapters as $chapter)

            @if ($currentBook !== $chapter->book_id)

                @if ($currentBook !== null)
                    </div>
                @endif

                @php
                    $currentBook = $chapter->book_id;
                @endphp

                <div class="book-section">

                    <h2 class="book-title">
                        📚 {{ $chapter->book->title }}
                    </h2>

            @endif


            <!-- CHAPTER -->

            <div class="chapter">

                <div class="chapter-header">

                    <h3 class="chapter-title">
                        Chapter {{ $chapter->chapter_number }}:
                        {{ $chapter->title }}
                    </h3>

                    <span class="page-count">
                        🖼️ {{ $chapter->pages->count() }} Halaman
                    </span>

                </div>


                <!-- PAGE -->

                @if ($chapter->pages->count() > 0)

                    <div class="page-list">

                        @foreach ($chapter->pages as $page)

                            <div class="page-card">

                                <div class="image-wrapper">

                                    <img
                                        src="{{ asset('storage/' . $page->image) }}"
                                        alt="Halaman {{ $page->page_number }}"
                                        class="page-image"
                                    >

                                </div>


                                <div class="page-info">

                                    <div class="page-number">
                                        Halaman {{ $page->page_number }}
                                    </div>


                                    <!-- EDIT & DELETE -->

                                    <div class="actions">

                                        <a
                                            href="{{ route('admin.pages.edit', $page->id) }}"
                                            class="edit-button"
                                        >
                                            ✏️ Edit
                                        </a>


                                        <form
                                            action="{{ route('admin.pages.destroy', $page->id) }}"
                                            method="POST"
                                            style="flex: 1; margin: 0;"
                                            onsubmit="return confirm('Yakin ingin menghapus halaman ini?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="delete-button"
                                                style="width: 100%;"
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

                    <div class="no-pages">
                        📖 Chapter ini belum memiliki halaman gambar.
                    </div>

                @endif


                <!-- ADD PAGE -->

                <div class="chapter-actions">

                    <a
                        href="{{ route('admin.pages.create') }}?chapter_id={{ $chapter->id }}"
                        class="add-page-button"
                    >
                        + Tambah Halaman ke Chapter Ini
                    </a>

                </div>

            </div>


        @endforeach


        @if ($currentBook !== null)
            </div>
        @endif


    @else

        <div class="empty">

            <p>
                Belum ada chapter yang tersedia.
            </p>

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
