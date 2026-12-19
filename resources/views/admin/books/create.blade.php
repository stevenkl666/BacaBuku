<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Buku - BacaBuku</title>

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
        }

        .pdf-info {
            background: #f5f5f5;
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 7px;
            color: #666;
            font-size: 13px;
            margin-top: 8px;
            line-height: 1.5;
        }

        .cover-preview {
            display: none;
            margin-top: 15px;
        }

        .cover-preview img {
            width: 140px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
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
                    ➕ Tambah Buku
                </h1>

                <p>
                    Tambahkan buku baru ke dalam koleksi BacaBuku.
                </p>

            </div>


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
                action="{{ route('admin.books.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf


                <!-- JUDUL -->

                <div class="form-group">

                    <label for="title">
                        Judul Buku
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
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
                        value="{{ old('author') }}"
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

                        <option value="">
                            -- Pilih Genre --
                        </option>

                        @foreach ($genres as $genre)

                            <option
                                value="{{ $genre->id }}"
                                {{ old('genre_id') == $genre->id ? 'selected' : '' }}
                            >
                                {{ $genre->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                <!-- TIPE BUKU -->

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
                            {{ old('type', 'novel') === 'novel' ? 'selected' : '' }}
                        >
                            📚 Novel
                        </option>

                        <option
                            value="book"
                            {{ old('type') === 'book' ? 'selected' : '' }}
                        >
                            📖 Buku
                        </option>

                        <option
                            value="illustrated"
                            {{ old('type') === 'illustrated' ? 'selected' : '' }}
                        >
                            🖼️ Novel Bergambar
                        </option>

                        <option
                            value="comic"
                            {{ old('type') === 'comic' ? 'selected' : '' }}
                        >
                            🎨 Komik / Manga
                        </option>

                    </select>

                </div>


                <!-- COVER -->

                <div class="form-group">

                    <label for="cover">
                        Cover Buku
                    </label>

                    <input
                        type="file"
                        name="cover"
                        id="cover"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <p class="file-info">
                        Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </p>

                    <div
                        id="coverPreview"
                        class="cover-preview"
                    >

                        <img
                            id="previewImage"
                            src=""
                            alt="Preview Cover"
                        >

                    </div>

                </div>


                <!-- PDF -->

                <div class="form-group">

                    <label for="pdf">
                        📄 File PDF Buku
                    </label>

                    <input
                        type="file"
                        name="pdf"
                        id="pdf"
                        accept="application/pdf"
                    >

                    <div class="pdf-info">
                        Upload file PDF jika buku ingin dibaca menggunakan
                        PDF Reader. Format: PDF. Maksimal 20 MB.
                    </div>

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
                    >{{ old('description') }}</textarea>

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
                            {{ old('status', 'ongoing') === 'ongoing' ? 'selected' : '' }}
                        >
                            Ongoing
                        </option>

                        <option
                            value="completed"
                            {{ old('status') === 'completed' ? 'selected' : '' }}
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
                        💾 Simpan Buku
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

        const coverPreview =
            document.getElementById('coverPreview');

        const previewImage =
            document.getElementById('previewImage');


        coverInput.addEventListener('change', function () {

            const file = this.files[0];

            if (file) {

                const reader =
                    new FileReader();

                reader.onload = function (event) {

                    previewImage.src =
                        event.target.result;

                    coverPreview.style.display =
                        'block';

                };

                reader.readAsDataURL(file);

            } else {

                previewImage.src = '';

                coverPreview.style.display =
                    'none';

            }

        });

    </script>

</body>
</html>