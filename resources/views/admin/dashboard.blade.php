<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - BacaBuku</title>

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
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .header p {
            color: #666;
            font-size: 15px;
        }

        /* =========================
           STAT CARDS
        ========================= */

        .cards {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;
        }

        .card {
            background: white;

            padding: 25px;

            border-radius: 12px;

            box-shadow:
                0 3px 12px rgba(0, 0, 0, 0.06);

            text-align: center;
        }

        .card-label {
            color: #666;

            font-size: 14px;

            margin-bottom: 8px;
        }

        .card-number {
            font-size: 38px;

            font-weight: bold;

            margin-bottom: 8px;
        }

        .card-link {
            color: #666;

            text-decoration: none;

            font-size: 13px;
        }

        .card-link:hover {
            color: #222;

            text-decoration: underline;
        }

        /* =========================
           MENU
        ========================= */

        .menu-section {
            margin-top: 35px;
        }

        .menu-section h2 {
            font-size: 21px;

            margin-bottom: 15px;
        }

        .menu {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 15px;
        }

        .menu-card {
            background: white;

            color: #222;

            text-decoration: none;

            padding: 20px;

            border-radius: 10px;

            border: 1px solid #e5e5e5;

            transition: 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-2px);

            border-color: #ccc;

            box-shadow:
                0 5px 15px rgba(0, 0, 0, 0.07);
        }

        .menu-card-title {
            font-weight: bold;

            font-size: 16px;

            margin-bottom: 6px;
        }

        .menu-card-description {
            color: #777;

            font-size: 13px;

            line-height: 1.5;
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
                width: 92%;

                margin: 30px auto;
            }

            .header h1 {
                font-size: 27px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .menu {
                grid-template-columns: 1fr;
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
             BacaBuku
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
                Dashboard Admin
            </h1>

            <p>
                Kelola buku, chapter, halaman, dan genre BacaBuku.
            </p>

        </div>


        <!-- STATISTIK -->

        <div class="cards">

            <div class="card">

                <div class="card-label">
                    Total Buku
                </div>

                <div class="card-number">
                    {{ $totalBooks }}
                </div>

                <a
                    href="{{ route('admin.books.index') }}"
                    class="card-link"
                >
                    Lihat Buku →
                </a>

            </div>


            <div class="card">

                <div class="card-label">
                    Total Chapter
                </div>

                <div class="card-number">
                    {{ $totalChapters }}
                </div>

                <a
                    href="{{ route('admin.chapters.index') }}"
                    class="card-link"
                >
                    Lihat Chapter →
                </a>

            </div>


            <div class="card">

                <div class="card-label">
                    Total Genre
                </div>

                <div class="card-number">
                    {{ $totalGenres }}
                </div>

                <a
                    href="{{ route('admin.genres.index') }}"
                    class="card-link"
                >
                    Lihat Genre →
                </a>

            </div>

        </div>


        <!-- MENU ADMIN -->

        <div class="menu-section">

            <h2>
                Kelola BacaBuku
            </h2>

            <div class="menu">

                <a
                    href="{{ route('admin.books.index') }}"
                    class="menu-card"
                >

                    <div class="menu-card-title">
                         Kelola Buku
                    </div>

                    <div class="menu-card-description">
                        Tambah, edit, dan hapus data buku.
                    </div>

                </a>


                <a
                    href="{{ route('admin.chapters.index') }}"
                    class="menu-card"
                >

                    <div class="menu-card-title">
                         Kelola Chapter
                    </div>

                    <div class="menu-card-description">
                        Kelola chapter dan isi bacaan setiap buku.
                    </div>

                </a>


                <a
                    href="{{ route('admin.pages.index') }}"
                    class="menu-card"
                >

                    <div class="menu-card-title">
                         Kelola Halaman
                    </div>

                    <div class="menu-card-description">
                        Kelola gambar halaman untuk komik dan novel bergambar.
                    </div>

                </a>


                <a
                    href="{{ route('admin.genres.index') }}"
                    class="menu-card"
                >

                    <div class="menu-card-title">
                         Kelola Genre
                    </div>

                    <div class="menu-card-description">
                        Tambah dan kelola kategori genre buku.
                    </div>

                </a>

            </div>

        </div>

    </div>

</body>
</html>