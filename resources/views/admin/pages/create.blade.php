<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Halaman - BacaBuku</title>

<style>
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
        box-sizing: border-box;
    }

    button {
        background: #222;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 6px;
        cursor: pointer;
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

    .error-box {
        background: #ffe5e5;
        color: #b00020;
        border: 1px solid #ffb3b3;
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }
</style>

</head>

<body>

<div class="container">

<div class="form-box">

    <h1 style="margin-bottom: 25px;">
        Tambah Halaman
    </h1>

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
        action="{{ route('admin.pages.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf


        <label for="chapter_id">
            Pilih Chapter
        </label>

        <select
            name="chapter_id"
            id="chapter_id"
            required
        >

            <option value="">
                -- Pilih Chapter --
            </option>


            @foreach ($chapters as $chapter)

                <option
                    value="{{ $chapter->id }}"
                    {{ old('chapter_id', request('chapter_id')) == $chapter->id ? 'selected' : '' }}
                >

                    {{ $chapter->book->title }}
                    - Chapter {{ $chapter->chapter_number }}
                    - {{ $chapter->title }}

                </option>

            @endforeach

        </select>


        <label for="page_number">
            Nomor Halaman
        </label>

        <input
            type="number"
            name="page_number"
            id="page_number"
            min="1"
            value="{{ old('page_number') }}"
            required
        >


        <label for="image">
            Gambar Halaman
        </label>

        <input
            type="file"
            name="image"
            id="image"
            accept="image/jpeg,image/png,image/webp"
            required
        >


        <button type="submit">
            Simpan Halaman
        </button>

    </form>


    <a
        href="{{ route('admin.pages.index') }}"
        class="back"
    >
        ← Kembali
    </a>

</div>

</div>

</body>
</html>
