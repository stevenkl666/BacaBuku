<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - Genre</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #222;
        }

        .container {
            width: 84%;
            max-width: 900px;
            margin: 40px auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .genre {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        a {
            color: #222;
            text-decoration: none;
        }

        .button {
            background: #222;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
        }

        .edit {
            display: inline-block;
            margin-top: 10px;
            background: #eee;
            padding: 8px 12px;
            border-radius: 5px;
        }

        .message {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .error {
            background: #f8d7da;
            color: #842029;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
        }
    </style>
</head>

<body>

<nav style="background: #222; color: white; padding: 18px 8%; display: flex; align-items: center; justify-content: space-between;">

    <a href="{{ route('home') }}" style="color: white; text-decoration: none; font-size: 20px;">
        📚 BacaBuku
    </a>

    <div style="display: flex; gap: 10px;">

        <a href="{{ route('admin.books.index') }}"
           style="color: white; text-decoration: none; padding: 8px 12px;">
            Buku
        </a>

        <a href="{{ route('admin.chapters.index') }}"
           style="color: white; text-decoration: none; padding: 8px 12px;">
            Chapter
        </a>

        <a href="{{ route('admin.genres.index') }}"
           style="color: white; text-decoration: none; padding: 8px 12px;">
            Genre
        </a>

    </div>

</nav>

<div class="container">

    {{-- PESAN ERROR --}}
    @if (session('error'))
        <div class="message error">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    {{-- PESAN BERHASIL --}}
    @if (session('success'))
        <div class="message success">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="header">

        <h1>Admin - Daftar Genre</h1>

        <a href="{{ route('admin.genres.create') }}" class="button">
            + Tambah Genre
        </a>

    </div>

    @foreach ($genres as $genre)

        <div class="genre">

            <h2>{{ $genre->name }}</h2>

            <p>
                {{ $genre->description ?? 'Tidak ada deskripsi.' }}
            </p>

            <a href="{{ route('admin.genres.edit', $genre->id) }}" class="edit">
                Edit Genre
            </a>

            <form
                action="{{ route('admin.genres.destroy', $genre->id) }}"
                method="POST"
                style="display: inline;"
                onsubmit="return confirm('Yakin ingin menghapus genre ini?')"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    style="background: #ddd; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer;"
                >
                    Hapus
                </button>
            </form>

        </div>

    @endforeach

</div>

</body>
</html>