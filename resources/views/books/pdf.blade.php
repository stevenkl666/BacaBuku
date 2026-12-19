<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $book->title }} - PDF Reader</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #1e1e1e;
            color: white;
            height: 100vh;
            overflow: hidden;
        }

        .toolbar {
            height: 60px;
            background: #252525;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            border-bottom: 1px solid #3a3a3a;
        }

        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .back-button {
            color: white;
            text-decoration: none;
            font-size: 14px;
            padding: 8px 12px;
            border-radius: 6px;
            background: #333;
        }

        .back-button:hover {
            background: #444;
        }

        .book-title {
            font-size: 15px;
            font-weight: bold;
            max-width: 350px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .toolbar-center {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toolbar button {
            border: none;
            background: #333;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .toolbar button:hover {
            background: #444;
        }

        .page-info {
            min-width: 90px;
            text-align: center;
            font-size: 14px;
        }

        .toolbar-right {
            display: flex;
            gap: 8px;
        }

        .pdf-container {
            height: calc(100vh - 60px);
            overflow: auto;
            background: #3a3a3a;
            padding: 30px;
        }

        .pdf-page {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .pdf-page canvas {
            background: white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.4);
            max-width: 100%;
            height: auto;
        }

        .loading {
            text-align: center;
            padding: 50px;
            color: #ccc;
            font-size: 16px;
        }

        @media (max-width: 700px) {

            .toolbar {
                padding: 0 10px;
                height: 55px;
            }

            .book-title {
                display: none;
            }

            .toolbar-center {
                gap: 4px;
            }

            .toolbar button {
                padding: 7px 9px;
            }

            .toolbar-right {
                gap: 4px;
            }

            .pdf-container {
                height: calc(100vh - 55px);
                padding: 15px 8px;
            }
        }
    </style>
</head>

<body>

    <!-- TOOLBAR -->

    <div class="toolbar">

        <div class="toolbar-left">

            <a
                href="{{ route('books.show', $book->id) }}"
                class="back-button"
            >
                ← Kembali
            </a>

            <div class="book-title">
                {{ $book->title }}
            </div>

        </div>


        <div class="toolbar-center">

            <button onclick="previousPage()">
                ←
            </button>

            <div class="page-info">
                <span id="current-page">
                    {{ $history && $history->pdf_page ? $history->pdf_page : 1 }}
                </span>
                /
                <span id="total-pages">-</span>
            </div>

            <button onclick="nextPage()">
                →
            </button>

            <button onclick="zoomOut()">
                −
            </button>

            <button onclick="zoomIn()">
                +
            </button>

        </div>


        <div class="toolbar-right">

            <button onclick="fullscreenReader()">
                ⛶
            </button>

        </div>

    </div>


    <!-- PDF -->

    <div
        id="pdf-container"
        class="pdf-container"
    >

        <div class="loading" id="loading">
            Memuat PDF...
        </div>

        <div id="pdf-pages"></div>

    </div>


    <!-- PDF.JS -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

    <script>

        const pdfUrl = "{{ asset('storage/' . $book->pdf) }}";

        const pdfPages = document.getElementById('pdf-pages');
        const loading = document.getElementById('loading');
        const pdfContainer = document.getElementById('pdf-container');

        let pdfDocument = null;

        let currentPage =
            {{ $history && $history->pdf_page ? $history->pdf_page : 1 }};

        let scale = 1.3;

        let saveTimer = null;


        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';


        /*
        |--------------------------------------------------------------------------
        | LOAD PDF
        |--------------------------------------------------------------------------
        */

        pdfjsLib.getDocument(pdfUrl).promise.then(function(pdf) {

            pdfDocument = pdf;

            document.getElementById('total-pages').textContent =
                pdf.numPages;

            if (currentPage > pdf.numPages) {
                currentPage = 1;
            }

            loading.style.display = 'none';

            renderAllPages();

        }).catch(function(error) {

            loading.textContent =
                'Gagal memuat PDF. Pastikan file PDF tersedia.';

            console.error(error);

        });


        /*
        |--------------------------------------------------------------------------
        | RENDER ALL PAGES
        |--------------------------------------------------------------------------
        */

        function renderAllPages() {

            pdfPages.innerHTML = '';

            for (
                let pageNumber = 1;
                pageNumber <= pdfDocument.numPages;
                pageNumber++
            ) {

                renderPage(pageNumber);

            }

            setTimeout(function() {

                scrollToPage(currentPage);

            }, 500);

        }


        /*
        |--------------------------------------------------------------------------
        | RENDER PAGE
        |--------------------------------------------------------------------------
        */

        function renderPage(pageNumber) {

            pdfDocument.getPage(pageNumber).then(function(page) {

                const viewport = page.getViewport({
                    scale: scale
                });

                const pageContainer =
                    document.createElement('div');

                pageContainer.className = 'pdf-page';

                pageContainer.dataset.page =
                    pageNumber;

                const canvas =
                    document.createElement('canvas');

                const context =
                    canvas.getContext('2d');

                canvas.width =
                    viewport.width;

                canvas.height =
                    viewport.height;

                pageContainer.appendChild(canvas);

                pdfPages.appendChild(pageContainer);

                page.render({
                    canvasContext: context,
                    viewport: viewport
                });

            });

        }


        /*
        |--------------------------------------------------------------------------
        | PREVIOUS PAGE
        |--------------------------------------------------------------------------
        */

        function previousPage() {

            if (currentPage > 1) {

                currentPage--;

                scrollToPage(currentPage);

                saveReadingProgress();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | NEXT PAGE
        |--------------------------------------------------------------------------
        */

        function nextPage() {

            if (
                pdfDocument &&
                currentPage < pdfDocument.numPages
            ) {

                currentPage++;

                scrollToPage(currentPage);

                saveReadingProgress();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | SCROLL TO PAGE
        |--------------------------------------------------------------------------
        */

        function scrollToPage(pageNumber) {

            const page =
                document.querySelector(
                    `[data-page="${pageNumber}"]`
                );

            if (page) {

                page.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

                document.getElementById(
                    'current-page'
                ).textContent = pageNumber;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | SAVE READING PROGRESS
        |--------------------------------------------------------------------------
        */

        function saveReadingProgress() {

            clearTimeout(saveTimer);

            saveTimer = setTimeout(function() {

                fetch(
                    "{{ route('reading-history.store', $book->id) }}",
                    {
                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN':
                                "{{ csrf_token() }}"
                        },

                        body: JSON.stringify({

                            reading_type: 'pdf',

                            pdf_page: currentPage

                        })

                    }
                )
                .then(function(response) {

                    return response.json();

                })
                .then(function(data) {

                    console.log(
                        'Progress tersimpan:',
                        currentPage
                    );

                })
                .catch(function(error) {

                    console.error(
                        'Gagal menyimpan progress:',
                        error
                    );

                });

            }, 300);

        }


        /*
        |--------------------------------------------------------------------------
        | SAVE BEFORE LEAVING
        |--------------------------------------------------------------------------
        */

        window.addEventListener(
            'beforeunload',
            function() {

                navigator.sendBeacon(
                    "{{ route('reading-history.store', $book->id) }}",
                    new Blob(
                        [
                            JSON.stringify({

                                reading_type: 'pdf',

                                pdf_page: currentPage

                            })
                        ],
                        {
                            type: 'application/json'
                        }
                    )
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | ZOOM IN
        |--------------------------------------------------------------------------
        */

        function zoomIn() {

            scale += 0.2;

            renderAllPages();

        }


        /*
        |--------------------------------------------------------------------------
        | ZOOM OUT
        |--------------------------------------------------------------------------
        */

        function zoomOut() {

            if (scale > 0.6) {

                scale -= 0.2;

                renderAllPages();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | FULLSCREEN
        |--------------------------------------------------------------------------
        */

        function fullscreenReader() {

            const container =
                document.documentElement;

            if (!document.fullscreenElement) {

                container.requestFullscreen();

            } else {

                document.exitFullscreen();

            }

        }

    </script>

</body>
</html>