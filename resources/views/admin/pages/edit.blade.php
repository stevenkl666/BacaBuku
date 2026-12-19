<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Halaman - BacaBuku</title>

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

    .container {
        width: 84%;
        max-width: 700px;
        margin: 40px auto;
    }

    .form-box {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
    }

    h1 {
        margin-bottom: 25px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
    }

    select,
    input {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }

    button {
        background: #222;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    button:hover {
        background: #444;
    }

    .back {
        display: inline-block;
        margin-top: 15px;
        color: #222;
        text-decoration: none;
    }

    .current-image {
        max-width: 300px;
        max-height: 400px;
        display: block;
        margin: 10px 0 20px;
        border-radius: 8px;
        background: #111;
    }

    .error-box {
        background: #ffe5e5;
        color: #b00020;
        border: 1px solid #ffb3b3;
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .error-box div {
        margin-bottom: 5px;
    }

    .error-box div:last-child {
        margin-bottom: 0;
    }

    .help {
        display: block;
        color: #777;
        font-size: 13px;
        margin-top: -15px;
        margin-bottom: 20px;
    }
</style>


</head>

<body>

<div class="container">


<div class="form-box">

    <h1>
        ✏️ Edit Halaman
    </h1>


    <!-- VALIDATION ERROR -->

    @if ($errors->any())

        <div class="error-box">

            @foreach ($errors->all() as $error)

                <div>
                    {{ $error }}
                </div>

            @endforeach

        </div>

    @endif


    <form
        action="{{ route('admin.pages.update', $page->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')


        <!-- CHAPTER -->

        <label for="chapter_id">
            Pilih Chapter
        </label>

        <select
            name="chapter_id"
            id="chapter_id"
            required
        >

            @foreach ($chapters as $chapter)

                <option
                    value="{{ $chapter->id }}"
                    {{ old('chapter_id', $page->chapter_id) == $chapter->id ? 'selected' : '' }}
                >

                    {{ $chapter->book->title }}
                    - Chapter {{ $chapter->chapter_number }}
                    - {{ $chapter->title }}

                </option>

            @endforeach

        </select>


        <!-- PAGE NUMBER -->

        <label for="page_number">
            Nomor Halaman
        </label>

        <input
            type="number"
            name="page_number"
            id="page_number"
            min="1"
            value="{{ old('page_number', $page->page_number) }}"
            required
        >


        <!-- CURRENT IMAGE -->

        <label>
            Gambar Saat Ini
        </label>

        <img
            src="{{ asset('storage/' . $page->image) }}"
            alt="Halaman {{ $page->page_number }}"
            class="current-image"
        >


        <!-- NEW IMAGE -->

        <label for="image">
            Ganti Gambar
        </label>

        <input
            type="file"
            name="image"
            id="image"
            accept="image/jpeg,image/png,image/webp"
        >

        <small class="help">
            Kosongkan jika tidak ingin mengganti gambar.
            Format: JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
        </small>


        <!-- SUBMIT -->

        <button type="submit">
            💾 Simpan Perubahan
        </button>

    </form>


    <a
        href="{{ route('admin.pages.index') }}"
        class="back"
    >
        ← Kembali ke Kelola Halaman
    </a>

</div>


</div>

</body>
</html>
