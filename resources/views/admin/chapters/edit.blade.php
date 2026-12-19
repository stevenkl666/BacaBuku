<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Chapter - BacaBuku</title>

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

        .container {
            width: 92%;
            max-width: 750px;
            margin: 40px auto;
        }

        .form-box {
            background: white;
            padding: 30px;
            border-radius: 12px;

            box-shadow:
                0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .form-header {
            margin-bottom: 30px;
        }

        .form-header h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #777;
            font-size: 14px;
        }

        .errors {
            background: #f8d7da;
            color: #842029;

            padding: 15px 18px;
            border-radius: 7px;

            margin-bottom: 25px;

            font-size: 14px;
        }

        .errors ul {
            margin-left: 20px;
            margin-top: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;

            font-size: 14px;
            font-weight: bold;

            margin-bottom: 8px;
        }

        input,
        textarea,
        select {
            width: 100%;

            padding: 11px 13px;

            border: 1px solid #d5d5d5;
            border-radius: 7px;

            font-family: Arial, sans-serif;
            font-size: 14px;

            background: white;
            outline: none;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #777;
        }

        textarea {
            min-height: 300px;
            resize: vertical;
            line-height: 1.7;
        }

        .help-text {
            color: #777;
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;

            margin-top: 10px;
        }

        .save-button {
            background: #222;
            color: white;

            border: none;

            padding: 11px 18px;

            border-radius: 7px;

            cursor: pointer;

            font-size: 14px;
            font-weight: bold;
        }

        .save-button:hover {
            background: #444;
        }

        .back-button {
            background: #eee;
            color: #222;

            padding: 11px 18px;

            border-radius: 7px;

            text-decoration: none;

            font-size: 14px;
        }

        .back-button:hover {
            background: #ddd;
        }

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

            .form-box {
                padding: 22px;
            }

            .form-header h1 {
                font-size: 26px;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .save-button,
            .back-button {
                width: 100%;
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

        <div class="form-box">

            <div class="form-header">

                <h1>
                    ✏️ Edit Chapter
                </h1>

                <p>
                    Perbarui informasi dan isi chapter.
                </p>

            </div>


            {{-- ERROR VALIDASI --}}

            @if ($errors->any())

                <div class="errors">

                    <strong>
                        Terdapat kesalahan:
                    </strong>

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <form
                action="{{ route('admin.chapters.update', $chapter->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')


                <!-- BUKU -->

                <div class="form-group">

                    <label for="book_id">
                        Pilih Buku
                    </label>

                    <select
                        name="book_id"
                        id="book_id"
                        required
                    >

                        @foreach ($books as $book)

                            <option
                                value="{{ $book->id }}"
                                {{ old('book_id', $chapter->book_id) == $book->id ? 'selected' : '' }}
                            >
                                {{ $book->title }}
                            </option>

                        @endforeach

                    </select>

                    <p class="help-text">
                        Buku yang memiliki chapter ini.
                    </p>

                </div>


                <!-- NOMOR CHAPTER -->

                <div class="form-group">

                    <label for="chapter_number">
                        Nomor Chapter
                    </label>

                    <input
                        type="number"
                        name="chapter_number"
                        id="chapter_number"
                        min="1"
                        value="{{ old('chapter_number', $chapter->chapter_number) }}"
                        required
                    >

                    <p class="help-text">
                        Nomor urut chapter, misalnya 1, 2, 3, dan seterusnya.
                    </p>

                </div>


                <!-- JUDUL -->

                <div class="form-group">

                    <label for="title">
                        Judul Chapter
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $chapter->title) }}"
                        placeholder="Masukkan judul chapter"
                        required
                    >

                </div>


                <!-- CONTENT -->

                <div class="form-group">

                    <label for="content">
                        Isi Chapter
                    </label>

                    <textarea
                        name="content"
                        id="content"
                        placeholder="Tulis isi chapter di sini..."
                        required
                    >{{ old('content', $chapter->content) }}</textarea>

                    <p class="help-text">
                        Untuk novel atau buku berbasis teks, isi chapter ditulis di sini.
                        Gambar komik atau novel bergambar dikelola melalui menu Halaman.
                    </p>

                </div>


                <!-- BUTTON -->

                <div class="form-actions">

                    <button
                        type="submit"
                        class="save-button"
                    >
                        💾 Simpan Perubahan
                    </button>

                    <a
                        href="{{ route('admin.chapters.index') }}"
                        class="back-button"
                    >
                        ← Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>
</html>