<nav x-data="{ open: false, openUser: false }"
     style="background:#111827; border-bottom:1px solid #374151; width:100%;">

    <div style="
        max-width:1280px;
        margin:0 auto;
        padding:0 24px;
        height:64px;
        display:flex;
        align-items:center;
        justify-content:space-between;
    ">

        <!-- LOGO -->
        <div>
            <a href="{{ route('dashboard') }}"
               style="
                    color:white;
                    text-decoration:none;
                    font-size:20px;
                    font-weight:bold;
               ">
                BacaBuku
            </a>
        </div>


        <!-- DESKTOP MENU -->
        <div style="
            display:flex;
            align-items:center;
            gap:24px;
        " class="desktop-menu">

            <a href="{{ route('dashboard') }}"
               style="color:white; text-decoration:none; font-size:14px;">
                Dashboard
            </a>

            <a href="{{ route('home') }}"
               style="color:white; text-decoration:none; font-size:14px;">
                Jelajahi Buku
            </a>

            <a href="{{ route('bookmarks.index') }}"
               style="color:white; text-decoration:none; font-size:14px;">
                Bookmark
            </a>

            <a href="{{ route('reading-history.index') }}"
               style="color:white; text-decoration:none; font-size:14px;">
                Riwayat Membaca
            </a>


            <!-- USER -->
            <div style="position:relative;">

                <button
                    type="button"
                    @click="openUser = !openUser"
                    style="
                        display:flex;
                        align-items:center;
                        gap:8px;
                        background:#1f2937;
                        color:white;
                        border:none;
                        border-radius:6px;
                        padding:9px 12px;
                        cursor:pointer;
                        font-size:14px;
                    ">

                    👤 {{ Auth::user()->name }}

                    <span style="font-size:10px;">
                        ▼
                    </span>

                </button>


                <!-- DROPDOWN -->
                <div
                    x-show="openUser"
                    @click.outside="openUser = false"
                    x-transition
                    style="
                        position:absolute;
                        right:0;
                        top:100%;
                        margin-top:8px;
                        width:190px;
                        background:white;
                        border:1px solid #e5e7eb;
                        border-radius:6px;
                        box-shadow:0 10px 25px rgba(0,0,0,0.15);
                        overflow:hidden;
                        z-index:9999;
                    ">

                    <a href="{{ route('profile.edit') }}"
                       style="
                            display:block;
                            padding:12px 16px;
                            color:#374151;
                            text-decoration:none;
                            font-size:14px;
                       ">
                        Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            style="
                                display:block;
                                width:100%;
                                text-align:left;
                                padding:12px 16px;
                                background:white;
                                border:none;
                                color:#374151;
                                font-size:14px;
                                cursor:pointer;
                            ">
                            Logout
                        </button>
                    </form>

                </div>

            </div>

        </div>


        <!-- MOBILE BUTTON -->
        <button
            type="button"
            @click="open = !open"
            class="mobile-button"
            style="
                display:none;
                background:none;
                border:none;
                color:white;
                font-size:24px;
                cursor:pointer;
            ">
            ☰
        </button>

    </div>


    <!-- MOBILE MENU -->
    <div
        x-show="open"
        class="mobile-menu"
        style="
            display:none;
            padding:10px 24px 20px;
            border-top:1px solid #374151;
        ">

        <a href="{{ route('dashboard') }}"
           style="
                display:block;
                color:white;
                text-decoration:none;
                padding:10px;
           ">
            Dashboard
        </a>

        <a href="{{ route('home') }}"
           style="
                display:block;
                color:white;
                text-decoration:none;
                padding:10px;
           ">
            Jelajahi Buku
        </a>

        <a href="{{ route('bookmarks.index') }}"
           style="
                display:block;
                color:white;
                text-decoration:none;
                padding:10px;
           ">
            Bookmark
        </a>

        <a href="{{ route('reading-history.index') }}"
           style="
                display:block;
                color:white;
                text-decoration:none;
                padding:10px;
           ">
            Riwayat Membaca
        </a>

        <a href="{{ route('profile.edit') }}"
           style="
                display:block;
                color:white;
                text-decoration:none;
                padding:10px;
           ">
            Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                style="
                    display:block;
                    width:100%;
                    text-align:left;
                    padding:10px;
                    background:none;
                    border:none;
                    color:white;
                    cursor:pointer;
                ">
                Logout
            </button>
        </form>

    </div>

</nav>


<style>
    @media (max-width: 640px) {

        .desktop-menu {
            display: none !important;
        }

        .mobile-button {
            display: block !important;
        }

        .mobile-menu {
            display: block;
        }

    }
</style>