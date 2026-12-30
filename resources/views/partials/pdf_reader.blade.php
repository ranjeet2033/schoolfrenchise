<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PDF Reader' }} — {{ $instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE' }}</title>
    <link rel="icon" href="{{ $instituteSettings['favicon_url'] ?? asset('favicon.ico') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --sb-navy: {{ $instituteSettings['primary_color'] ?? '#001f6b' }};
            --sb-blue: {{ $instituteSettings['secondary_color'] ?? '#0047ab' }};
            --sb-gold: {{ $instituteSettings['accent_color'] ?? '#d98a00' }};
            --sb-dark-bg: #1e2430;
            --sb-panel-bg: #141923;
            --sb-border: rgba(255, 255, 255, 0.12);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body {
            height: 100%;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--sb-dark-bg);
            color: #f1f5f9;
            overflow: hidden;
        }

        .reader-shell {
            display: flex;
            flex-direction: column;
            height: 100vh;
            width: 100vw;
        }

        /* Top Toolbar */
        .reader-toolbar {
            height: 58px;
            background: var(--sb-navy);
            border-bottom: 2px solid var(--sb-gold);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 14px;
            gap: 10px;
            flex-shrink: 0;
            z-index: 30;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.35);
        }

        .toolbar-group {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .brand-logo {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid var(--sb-gold);
            background: #fff;
            object-fit: cover;
            flex-shrink: 0;
        }

        .doc-title-wrap {
            min-width: 0;
            max-width: 310px;
        }
        .doc-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .doc-subtitle {
            font-size: 0.7rem;
            color: #ffd166;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .tb-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #fff;
            height: 34px;
            min-width: 34px;
            padding: 0 10px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease, transform 0.1s ease;
        }
        .tb-btn:hover { background: rgba(255, 255, 255, 0.22); }
        .tb-btn:disabled { opacity: 0.4; cursor: not-allowed; }
        .tb-btn-gold {
            background: var(--sb-gold);
            border-color: var(--sb-gold);
            color: #0b1736;
        }
        .tb-btn-gold:hover { background: #f0a500; }

        .page-indicator {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            color: #e2e8f0;
            background: rgba(0, 0, 0, 0.28);
            padding: 3px 9px;
            border-radius: 6px;
            border: 1px solid var(--sb-border);
        }
        .page-input {
            width: 46px;
            height: 26px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            font-weight: 700;
            font-size: 0.82rem;
        }
        .page-input:focus { outline: 1px solid var(--sb-gold); }

        .zoom-label {
            min-width: 48px;
            text-align: center;
            font-size: 0.8rem;
            font-weight: 700;
            color: #ffd166;
        }

        /* Progress Bar */
        .progress-track {
            height: 3px;
            width: 100%;
            background: rgba(255, 255, 255, 0.08);
            flex-shrink: 0;
        }
        .progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--sb-gold), #ffd166);
            transition: width 0.25s ease;
        }

        /* Workspace */
        .reader-body {
            flex: 1;
            display: flex;
            overflow: hidden;
            position: relative;
        }

        /* Thumbnails Sidebar */
        .thumb-sidebar {
            width: 185px;
            background: var(--sb-panel-bg);
            border-right: 1px solid var(--sb-border);
            overflow-y: auto;
            padding: 12px 10px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex-shrink: 0;
            transition: margin-left 0.22s ease;
        }
        .thumb-sidebar.collapsed {
            margin-left: -185px;
        }
        .thumb-item {
            background: rgba(255, 255, 255, 0.04);
            border: 2px solid transparent;
            border-radius: 6px;
            padding: 6px;
            cursor: pointer;
            text-align: center;
            transition: border-color 0.15s ease, background 0.15s ease;
        }
        .thumb-item:hover {
            background: rgba(255, 255, 255, 0.09);
        }
        .thumb-item.active {
            border-color: var(--sb-gold);
            background: rgba(217, 138, 0, 0.14);
        }
        .thumb-item canvas {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 3px;
            background: #fff;
        }
        .thumb-num {
            margin-top: 4px;
            font-size: 0.72rem;
            color: #cbd5e1;
            font-weight: 600;
        }

        /* Canvas Viewport */
        .canvas-viewport {
            flex: 1;
            overflow: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 16px 36px;
            background: radial-gradient(circle at top, #273042 0%, #171c26 100%);
        }

        .pdf-page-card {
            background: #fff;
            border-radius: 4px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.55);
            overflow: hidden;
            max-width: 100%;
        }

        #pdfCanvas {
            display: block;
            max-width: none;
        }

        /* Status / Loader */
        .reader-status {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
            padding: 50px 20px;
            text-align: center;
            color: #e2e8f0;
        }
        .spinner {
            width: 44px;
            height: 44px;
            border: 4px solid rgba(255, 255, 255, 0.18);
            border-top-color: var(--sb-gold);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Fallback Iframe */
        .fallback-frame {
            width: 100%;
            height: 100%;
            border: none;
            background: #fff;
        }

        /* Mobile Responsive */
        @media (max-width: 900px) {
            .doc-title-wrap { max-width: 140px; }
            .doc-subtitle { display: none; }
            .hide-sm { display: none !important; }
            .thumb-sidebar {
                position: absolute;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 25;
                box-shadow: 4px 0 20px rgba(0, 0, 0, 0.5);
            }
            .thumb-sidebar.collapsed { margin-left: -195px; }
        }
    </style>
</head>
<body>
<div class="reader-shell">
    <!-- Top Reader Toolbar -->
    <header class="reader-toolbar">
        <div class="toolbar-group">
            <a href="{{ $backUrl ?? url()->previous() }}" class="tb-btn" title="Back">
                <i class="fa-solid fa-arrow-left"></i>
                <span class="hide-sm">Back</span>
            </a>
            <button type="button" class="tb-btn" id="toggleSidebarBtn" title="Toggle Page Thumbnails">
                <i class="fa-solid fa-table-columns"></i>
            </button>
            <img src="{{ $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png') }}" alt="Logo" class="brand-logo hide-sm">
            <div class="doc-title-wrap">
                <div class="doc-title" title="{{ $title ?? 'Study Material PDF' }}">{{ $title ?? 'Study Material PDF' }}</div>
                <div class="doc-subtitle">{{ $subtitle ?? ($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE') }}</div>
            </div>
        </div>

        <!-- Center Navigation Controls -->
        <div class="toolbar-group" id="pdfControls">
            <button type="button" class="tb-btn" id="prevPageBtn" title="Previous Page (Left Arrow)">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <div class="page-indicator">
                <span class="hide-sm">Page</span>
                <input type="number" id="pageInput" class="page-input" min="1" value="1">
                <span>/ <strong id="pageCount">--</strong></span>
            </div>
            <button type="button" class="tb-btn" id="nextPageBtn" title="Next Page (Right Arrow)">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>

        <!-- Right Zoom & Actions -->
        <div class="toolbar-group">
            <button type="button" class="tb-btn hide-sm" id="zoomOutBtn" title="Zoom Out (-)">
                <i class="fa-solid fa-magnifying-glass-minus"></i>
            </button>
            <span class="zoom-label hide-sm" id="zoomLabel">100%</span>
            <button type="button" class="tb-btn hide-sm" id="zoomInBtn" title="Zoom In (+)">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
            </button>
            <button type="button" class="tb-btn hide-sm" id="fitWidthBtn" title="Fit to Width">
                <i class="fa-solid fa-arrows-left-right-to-line"></i>
            </button>
            <button type="button" class="tb-btn" id="fullscreenBtn" title="Fullscreen">
                <i class="fa-solid fa-expand"></i>
            </button>
            @if(!empty($downloadUrl))
                <a href="{{ $downloadUrl }}" class="tb-btn tb-btn-gold" title="Download PDF">
                    <i class="fa-solid fa-download"></i>
                    <span class="hide-sm">Download</span>
                </a>
            @endif
        </div>
    </header>

    <div class="progress-track">
        <div class="progress-fill" id="progressFill"></div>
    </div>

    <!-- Main Reader Body -->
    <div class="reader-body">
        @if(!empty($isExternalEmbed) && !empty($embedUrl))
            <iframe src="{{ $embedUrl }}" class="fallback-frame" allow="autoplay" allowfullscreen></iframe>
        @else
            <!-- Thumbnails Sidebar -->
            <aside class="thumb-sidebar collapsed" id="thumbSidebar"></aside>

            <!-- Scrollable PDF Canvas -->
            <main class="canvas-viewport" id="canvasViewport">
                <div class="reader-status" id="readerLoader">
                    <div class="spinner"></div>
                    <div>Loading PDF document… Please wait.</div>
                </div>
                <div class="pdf-page-card" id="pageCard" style="display: none;">
                    <canvas id="pdfCanvas"></canvas>
                </div>
            </main>
        @endif
    </div>
</div>

@if(empty($isExternalEmbed))
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
(function() {
    const pdfUrl = @json($streamUrl);
    const canvas = document.getElementById('pdfCanvas');
    const ctx = canvas.getContext('2d');
    const pageCard = document.getElementById('pageCard');
    const loader = document.getElementById('readerLoader');
    const viewport = document.getElementById('canvasViewport');
    const sidebar = document.getElementById('thumbSidebar');
    const pageInput = document.getElementById('pageInput');
    const pageCountEl = document.getElementById('pageCount');
    const zoomLabel = document.getElementById('zoomLabel');
    const progressFill = document.getElementById('progressFill');
    const prevBtn = document.getElementById('prevPageBtn');
    const nextBtn = document.getElementById('nextPageBtn');

    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    let pdfDoc = null;
    let currentPage = 1;
    let scale = 1.25;
    let rendering = false;
    let pendingPage = null;

    function updateProgress() {
        if (!pdfDoc) return;
        const pct = Math.min(100, Math.round((currentPage / pdfDoc.numPages) * 100));
        progressFill.style.width = pct + '%';
        prevBtn.disabled = currentPage <= 1;
        nextBtn.disabled = currentPage >= pdfDoc.numPages;
        pageInput.value = currentPage;
        document.querySelectorAll('.thumb-item').forEach(el => {
            el.classList.toggle('active', parseInt(el.dataset.page, 10) === currentPage);
        });
    }

    function renderPage(num) {
        rendering = true;
        pdfDoc.getPage(num).then(page => {
            const dpr = window.devicePixelRatio || 1;
            const vp = page.getViewport({ scale: scale });
            canvas.width = Math.floor(vp.width * dpr);
            canvas.height = Math.floor(vp.height * dpr);
            canvas.style.width = Math.floor(vp.width) + 'px';
            canvas.style.height = Math.floor(vp.height) + 'px';
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            page.render({ canvasContext: ctx, viewport: vp }).promise.then(() => {
                rendering = false;
                loader.style.display = 'none';
                pageCard.style.display = 'block';
                zoomLabel.textContent = Math.round(scale * 100) + '%';
                updateProgress();
                viewport.scrollTop = 0;

                if (pendingPage !== null) {
                    const next = pendingPage;
                    pendingPage = null;
                    renderPage(next);
                }
            });
        });
    }

    function queueRender(num) {
        if (!pdfDoc) return;
        num = Math.max(1, Math.min(pdfDoc.numPages, num));
        currentPage = num;
        if (rendering) {
            pendingPage = num;
        } else {
            renderPage(num);
        }
    }

    function fitToWidth() {
        if (!pdfDoc) return;
        pdfDoc.getPage(currentPage).then(page => {
            const unscaled = page.getViewport({ scale: 1 });
            const available = Math.max(300, viewport.clientWidth - 40);
            scale = Math.max(0.5, Math.min(2.4, available / unscaled.width));
            queueRender(currentPage);
        });
    }

    function buildThumbnails() {
        const maxThumbs = Math.min(pdfDoc.numPages, 60);
        for (let i = 1; i <= maxThumbs; i++) {
            const item = document.createElement('div');
            item.className = 'thumb-item' + (i === 1 ? ' active' : '');
            item.dataset.page = i;
            const c = document.createElement('canvas');
            const lbl = document.createElement('div');
            lbl.className = 'thumb-num';
            lbl.textContent = 'Page ' + i;
            item.appendChild(c);
            item.appendChild(lbl);
            item.addEventListener('click', () => {
                queueRender(i);
                if (window.innerWidth <= 900) sidebar.classList.add('collapsed');
            });
            sidebar.appendChild(item);

            pdfDoc.getPage(i).then(page => {
                const tvp = page.getViewport({ scale: 0.22 });
                c.width = tvp.width;
                c.height = tvp.height;
                page.render({ canvasContext: c.getContext('2d'), viewport: tvp });
            });
        }
    }

    // Load PDF
    pdfjsLib.getDocument({ url: pdfUrl, withCredentials: true }).promise.then(doc => {
        pdfDoc = doc;
        pageCountEl.textContent = doc.numPages;
        pageInput.max = doc.numPages;
        fitToWidth();
        buildThumbnails();
    }).catch(err => {
        console.error('PDF.js render error:', err);
        // Graceful fallback to native browser PDF viewer iframe
        viewport.style.padding = '0';
        viewport.innerHTML = `<iframe src="${pdfUrl}" class="fallback-frame" allowfullscreen></iframe>`;
    });

    // Event bindings
    prevBtn.addEventListener('click', () => queueRender(currentPage - 1));
    nextBtn.addEventListener('click', () => queueRender(currentPage + 1));
    pageInput.addEventListener('change', () => {
        const n = parseInt(pageInput.value, 10);
        if (!isNaN(n)) queueRender(n);
    });
    document.getElementById('zoomInBtn').addEventListener('click', () => {
        scale = Math.min(3.0, +(scale + 0.2).toFixed(2));
        queueRender(currentPage);
    });
    document.getElementById('zoomOutBtn').addEventListener('click', () => {
        scale = Math.max(0.5, +(scale - 0.2).toFixed(2));
        queueRender(currentPage);
    });
    document.getElementById('fitWidthBtn').addEventListener('click', fitToWidth);
    document.getElementById('toggleSidebarBtn').addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
    });
    document.getElementById('fullscreenBtn').addEventListener('click', () => {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen?.();
        } else {
            document.exitFullscreen?.();
        }
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', e => {
        if (document.activeElement === pageInput) return;
        if (e.key === 'ArrowLeft') queueRender(currentPage - 1);
        else if (e.key === 'ArrowRight') queueRender(currentPage + 1);
        else if (e.key === '+' || e.key === '=') {
            scale = Math.min(3.0, +(scale + 0.2).toFixed(2));
            queueRender(currentPage);
        } else if (e.key === '-') {
            scale = Math.max(0.5, +(scale - 0.2).toFixed(2));
            queueRender(currentPage);
        }
    });
})();
</script>
@endif
</body>
</html>
