<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Genre - BacaBuku</title>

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
            padding: 30px;
            border-radius: 12px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 20px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 150px;
        }

        button {
            background: #222;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        a {
            color: #222;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="form-box">

        <h1>Tambah Genre</h1>

        <br>

        <form action="{{ route('admin.genres.store') }}" method="POST">

            @csrf

            <label>Nama Genre</label>

            <input
                type="text"
                name="name"
                placeholder="Contoh: Romance"
                required
            >

            <label>Deskripsi</label>

            <textarea
                name="description"
                placeholder="Deskripsi genre..."
            ></textarea>

            <button type="submit">
                Simpan Genre
            </button>

        </form>

        <br>

        <a href="{{ route('admin.genres.index') }}">
            ← Kembali ke Daftar Genre
        </a>

    </div>

</div>

</body>
</html>