<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard BacaBuku
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h1 class="text-2xl font-bold mb-2">
                        Halo, {{ auth()->user()->name }}! 👋
                    </h1>

                    <p class="text-gray-600 mb-6">
                        Selamat datang di BacaBuku.
                    </p>

                    <!-- BOOKMARK COUNT -->

                    <div class="mb-6">
                        <p class="text-gray-500">
                            🔖 Bookmark Saya
                        </p>

                        <p class="text-2xl font-bold">
                            {{ $bookmarkCount }} buku tersimpan
                        </p>
                    </div>


                    <!-- BUTTON -->

                    <a
                        href="{{ route('home') }}"
                        class="inline-block bg-gray-800 text-white px-5 py-2 rounded-md mr-2"
                    >
                        📚 Jelajahi Buku
                    </a>

                    <a
                        href="{{ route('bookmarks.index') }}"
                        class="inline-block bg-gray-200 text-gray-800 px-5 py-2 rounded-md"
                    >
                        🔖 Bookmark Saya
                    </a>


                    <!-- RIWAYAT MEMBACA -->

                    @if ($histories->count() > 0)

                        <div class="mt-8">

                            <h2 class="text-xl font-bold mb-4">
                                📖 Riwayat Membaca
                            </h2>

                            <div class="space-y-4">

                                @foreach ($histories as $history)

                                    @php
                                        $book = $history->book;
                                    @endphp

                                    <div class="flex items-center gap-4 border rounded-lg p-4">

                                        <!-- COVER -->

                                        @if ($book->cover)

                                            <img
                                                src="{{ asset('storage/' . $book->cover) }}"
                                                alt="Cover {{ $book->title }}"
                                                style="
                                                    width: 60px;
                                                    height: 85px;
                                                    object-fit: cover;
                                                    border-radius: 6px;
                                                    flex-shrink: 0;
                                                "
                                            >

                                        @else

                                            <div
                                                style="
                                                    width: 60px;
                                                    height: 85px;
                                                    background: #e5e7eb;
                                                    border-radius: 6px;
                                                    flex-shrink: 0;
                                                    display: flex;
                                                    align-items: center;
                                                    justify-content: center;
                                                    font-size: 24px;
                                                "
                                            >
                                                📚
                                            </div>

                                        @endif


                                        <!-- INFO -->

                                        <div class="flex-1">

                                            <h3 class="font-bold text-lg">
                                                {{ $book->title }}
                                            </h3>

                                            <p class="text-gray-500 text-sm">
                                                {{ $book->author }}
                                            </p>

                                            <p class="text-gray-400 text-sm mt-1">
                                                Terakhir dibaca:
                                                {{ $history->updated_at->format('d M Y, H:i') }}
                                            </p>


                                            <!-- READING TYPE -->

                                            <p class="text-gray-500 text-sm mt-2">

                                                @if ($history->reading_type === 'pdf')

                                                    📄 PDF

                                                @elseif ($history->reading_type === 'page')

                                                    🖼️ Halaman

                                                @else

                                                    📖 Chapter

                                                @endif

                                            </p>


                                            <!-- CONTINUE BUTTON -->

                                            @if ($history->reading_type === 'pdf')

                                                <a
                                                    href="{{ route('books.pdf', $book->id) }}"
                                                    class="inline-block bg-gray-800 text-white px-4 py-2 rounded-md mt-3"
                                                >
                                                    📄 Lanjutkan Membaca
                                                </a>

                                            @elseif ($history->reading_type === 'page' && $history->page_id)

                                                <a
                                                    href="{{ route('chapters.pages.show', [
                                                        'chapter' => $history->chapter_id,
                                                        'page' => $history->page_id
                                                    ]) }}"
                                                    class="inline-block bg-gray-800 text-white px-4 py-2 rounded-md mt-3"
                                                >
                                                    📖 Lanjutkan Membaca
                                                </a>

                                            @elseif ($history->chapter_id)

                                                <a
                                                    href="{{ route('chapters.show', $history->chapter_id) }}"
                                                    class="inline-block bg-gray-800 text-white px-4 py-2 rounded-md mt-3"
                                                >
                                                    📖 Lanjutkan Membaca
                                                </a>

                                            @else

                                                <a
                                                    href="{{ route('books.show', $book->id) }}"
                                                    class="inline-block bg-gray-800 text-white px-4 py-2 rounded-md mt-3"
                                                >
                                                    📖 Lihat Buku
                                                </a>

                                            @endif

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    @else

                        <div class="mt-8 border rounded-lg p-6 text-center">

                            <h2 class="text-lg font-bold mb-2">
                                📖 Belum Ada Riwayat Membaca
                            </h2>

                            <p class="text-gray-500">
                                Buku yang kamu baca akan muncul di sini.
                            </p>

                        </div>

                    @endif


                    <!-- BOOKMARK LIST -->

                    @if ($bookmarks->count() > 0)

                        <div class="mt-8">

                            <h2 class="text-xl font-bold mb-4">
                                🔖 Buku yang Kamu Simpan
                            </h2>

                            <div class="space-y-4">

                                @foreach ($bookmarks as $bookmark)

                                    @php
                                        $book = $bookmark->book;
                                    @endphp

                                    <div class="flex items-center gap-4 border rounded-lg p-4">

                                        @if ($book->cover)

                                            <img
                                                src="{{ asset('storage/' . $book->cover) }}"
                                                alt="Cover {{ $book->title }}"
                                                style="
                                                    width: 60px;
                                                    height: 85px;
                                                    object-fit: cover;
                                                    border-radius: 6px;
                                                    flex-shrink: 0;
                                                "
                                            >

                                        @endif

                                        <div class="flex-1">

                                            <h3 class="font-bold text-lg">
                                                {{ $book->title }}
                                            </h3>

                                            <p class="text-gray-500 text-sm mb-3">
                                                {{ $book->author }}
                                            </p>

                                            <a
                                                href="{{ route('books.show', $book->id) }}"
                                                class="inline-block bg-gray-800 text-white px-4 py-2 rounded-md"
                                            >
                                                📖 Lihat Buku
                                            </a>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>