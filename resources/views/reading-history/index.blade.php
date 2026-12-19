<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Membaca - BacaBuku</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #222;
        }

        .navbar {
            background: #111;
            color: white;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h1 {
            margin-bottom: 30px;
        }

        .history-list {
            display: grid;
            gap: 20px;
        }

        .history-card {
            background: white;
            border-radius: 14px;
            padding: 18px;
            display: flex;
            gap: 20px;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .cover {
            width: 90px;
            height: 125px;
            border-radius: 8px;
            object-fit: cover;
            background: #ddd;
            flex-shrink: 0;
        }

        .info {
            flex: 1;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .author {
            color: #666;
            margin-bottom: 10px;
        }

        .type {
            display: inline-block;
            background: #eee;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .last-read {
            color: #777;
            font-size: 13px;
        }

        .continue-button {
            display: inline-block;
            background: #111;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-top: 12px;
        }

        .continue-button:hover {
            opacity: 0.85;
        }

        .empty {
            background: white;
            padding: 50px 20px;
            text-align: center;
            border-radius: 14px;
            color: #777;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 16px 20px;
            }

            .nav-links {
                gap: 10px;
            }

            .history-card {
                align-items: flex-start;
            }

            .cover {
                width: 70px;
                height: 100px;
            }

            .title {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">

        <div class="logo">
            📚 BacaBuku
        </div>

        <div class="nav-links">
            <a href="{{ route('home') }}">
                Jelajahi
            </a>

            <a href="{{ route('dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('bookmarks.index') }}">
                Bookmark
            </a>
        </div>

    </nav>

    <main class="container">

        <h1>
            📖 Riwayat Membaca
        </h1>

        @if ($histories->count() > 0)

            <div class="history-list">

                @foreach ($histories as $history)

                    <div class="history-card">

                        @if ($history->book->cover)

                            <img
                                src="{{ asset('storage/' . $history->book->cover) }}"
                                alt="{{ $history->book->title }}"
                                class="cover"
                            >

                        @else

                            <div class="cover"></div>

                        @endif

                        <div class="info">

                            <div class="title">
                                {{ $history->book->title }}
                            </div>

                            <div class="author">
                                {{ $history->book->author }}
                            </div>

                            <div class="type">
                                {{ ucfirst($history->book->type) }}
                            </div>

                            <div class="last-read">
                                Terakhir dibaca:
                                {{ $history->updated_at->format('d M Y, H:i') }}
                            </div>

                            <a
                                href="{{ route('books.show', $history->book->id) }}"
                                class="continue-button"
                            >
                                Lanjutkan Membaca
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">

                <h2>
                    Belum ada riwayat membaca
                </h2>

                <p>
                    Buku yang kamu baca akan muncul di sini.
                </p>

                <a
                    href="{{ route('home') }}"
                    class="continue-button"
                >
                    Jelajahi Buku
                </a>

            </div>

        @endif

    </main>

</body>
</html>