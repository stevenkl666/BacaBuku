<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Buku - BacaBuku</title>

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

        .container {
            width: 92%;
            max-width: 750px;
            margin: 40px auto;
        }

        .form-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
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
            resize: vertical;
            min-height: 120px;
            line-height: 1.6;
        }

        .file-info {
            color: #777;
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.5;
        }

        /* =========================
           CURRENT COVER
        ========================= */

        .current-cover-title {
            font-size: 13px;
            color: #666;
            margin-bottom: 10px;
        }

        .current-cover {
            margin-bottom: 15px;
        }

        .current-cover img {
            width: 150px;
            height: 210px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .no-cover {
            background: #eee;
            color: #777;
            width: 150px;
            height: 210px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 13px;
            margin-bottom: 15px;
        }

        /* =========================
           NEW COVER PREVIEW
        ========================= */

        .new-cover-preview {
            display: none;
            margin-top: 15px;
        }

        .new-cover-preview-title {
            color: #666;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .new-cover-preview img {
            width: 150px;
            height: 210px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        /* =========================
           CURRENT PDF
        ========================= */

        .current-pdf {
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .current-pdf-title {
            font-size: 13px;
            color: #666;
            margin-bottom: 8px;
        }

        .pdf-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            word-break: break-all;
        }

        .pdf-button {
            display: inline-block;
            background: #222;
            color: white;
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 6px;
            font-size: 13px;
        }

        .pdf-button:hover {
            background: #444;
        }

        .no-pdf {
            background: #eee;
            color: #777;
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        /* =========================
           BUTTON
        ========================= */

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

        </div>

    </nav>


    <!-- CONTENT -->

    <div class="container">

        <div class="form-box">

            <div class="form-header">

                <h1>
                    ✏️ Edit Buku
                </h1>

                <p>
                    Perbarui informasi buku di BacaBuku.
                </p>

            </div>


            <!-- ERROR -->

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
                action="{{ route('admin.books.update', $book->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')


                <!-- JUDUL -->

                <div class="form-group">

                    <label for="title">
                        Judul Buku
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $book->title) }}"
                        placeholder="Masukkan judul buku"
                        required
                    >

                </div>


                <!-- PENULIS -->

                <div class="form-group">

                    <label for="author">
                        Penulis
                    </label>

                    <input
                        type="text"
                        id="author"
                        name="author"
                        value="{{ old('author', $book->author) }}"
                        placeholder="Masukkan nama penulis"
                        required
                    >

                </div>


                <!-- GENRE -->

                <div class="form-group">

                    <label for="genre_id">
                        Genre
                    </label>

                    <select
                        name="genre_id"
                        id="genre_id"
                        required
                    >

                        @foreach ($genres as $genre)

                            <option
                                value="{{ $genre->id }}"
                                {{ old('genre_id', $book->genre_id) == $genre->id ? 'selected' : '' }}
                            >
                                {{ $genre->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                <!-- TIPE -->

                <div class="form-group">

                    <label for="type">
                        Tipe Buku
                    </label>

                    <select
                        name="type"
                        id="type"
                        required
                    >

                        <option
                            value="novel"
                            {{ old('type', $book->type) === 'novel' ? 'selected' : '' }}
                        >
                            📚 Novel
                        </option>

                        <option
                            value="book"
                            {{ old('type', $book->type) === 'book' ? 'selected' : '' }}
                        >
                            📖 Buku
                        </option>

                        <option
                            value="illustrated"
                            {{ old('type', $book->type) === 'illustrated' ? 'selected' : '' }}
                        >
                            🖼️ Novel Bergambar
                        </option>

                        <option
                            value="comic"
                            {{ old('type', $book->type) === 'comic' ? 'selected' : '' }}
                        >
                            🎨 Komik / Manga
                        </option>

                    </select>

                </div>


                <!-- COVER -->

                <div class="form-group">

                    <label>
                        Cover Buku
                    </label>


                    @if ($book->cover)

                        <p class="current-cover-title">
                            Cover saat ini:
                        </p>

                        <div class="current-cover">

                            <img
                                src="{{ asset('storage/' . $book->cover) }}"
                                alt="Cover {{ $book->title }}"
                            >

                        </div>

                    @else

                        <div class="no-cover">
                            Belum ada cover
                        </div>

                    @endif


                    <label for="cover">
                        Ganti Cover
                    </label>

                    <input
                        type="file"
                        name="cover"
                        id="cover"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <p class="file-info">
                        Kosongkan jika tidak ingin mengganti cover.
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </p>


                    <!-- PREVIEW COVER BARU -->

                    <div
                        id="newCoverPreview"
                        class="new-cover-preview"
                    >

                        <p class="new-cover-preview-title">
                            Preview cover baru:
                        </p>

                        <img
                            id="newPreviewImage"
                            src=""
                            alt="Preview Cover Baru"
                        >

                    </div>

                </div>


                <!-- PDF -->

                <div class="form-group">

                    <label>
                        📄 File PDF Buku
                    </label>


                    @if ($book->pdf)

                        <div class="current-pdf">

                            <div class="current-pdf-title">
                                PDF saat ini:
                            </div>

                            <div class="pdf-name">
                                {{ basename($book->pdf) }}
                            </div>

                            <a
                                href="{{ asset('storage/' . $book->pdf) }}"
                                target="_blank"
                                class="pdf-button"
                            >
                                📄 Lihat PDF
                            </a>

                        </div>

                    @else

                        <div class="no-pdf">
                            Belum ada file PDF.
                        </div>

                    @endif


                    <label for="pdf">
                        Ganti File PDF
                    </label>

                    <input
                        type="file"
                        name="pdf"
                        id="pdf"
                        accept="application/pdf"
                    >

                    <p class="file-info">
                        Kosongkan jika tidak ingin mengganti PDF.
                        Format PDF. Maksimal 20 MB.
                    </p>

                </div>


                <!-- DESKRIPSI -->

                <div class="form-group">

                    <label for="description">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        placeholder="Masukkan deskripsi buku..."
                    >{{ old('description', $book->description) }}</textarea>

                </div>


                <!-- STATUS -->

                <div class="form-group">

                    <label for="status">
                        Status
                    </label>

                    <select
                        name="status"
                        id="status"
                        required
                    >

                        <option
                            value="ongoing"
                            {{ old('status', $book->status) === 'ongoing' ? 'selected' : '' }}
                        >
                            Ongoing
                        </option>

                        <option
                            value="completed"
                            {{ old('status', $book->status) === 'completed' ? 'selected' : '' }}
                        >
                            Completed
                        </option>

                    </select>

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
                        href="{{ route('admin.books.index') }}"
                        class="back-button"
                    >
                        ← Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>


    <!-- PREVIEW COVER -->

    <script>

        const coverInput =
            document.getElementById('cover');

        const newCoverPreview =
            document.getElementById('newCoverPreview');

        const newPreviewImage =
            document.getElementById('newPreviewImage');


        coverInput.addEventListener('change', function () {

            const file = this.files[0];


            if (file) {

                const reader =
                    new FileReader();


                reader.onload = function (event) {

                    newPreviewImage.src =
                        event.target.result;

                    newCoverPreview.style.display =
                        'block';

                };


                reader.readAsDataURL(file);

            } else {

                newPreviewImage.src = '';

                newCoverPreview.style.display =
                    'none';

            }

        });

    </script>

</body>
</html>