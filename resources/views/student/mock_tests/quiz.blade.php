<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $mockTest->title }} - Mock Test</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            --topbar-height: 64px;
            --mobile-bottom-height: 68px;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
            user-select: none;
            -webkit-user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        /* Top Header */
        .quiz-top-bar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            position: sticky;
            top: 0;
            z-index: 1020;
            height: var(--topbar-height);
        }

        .test-title-truncate {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        @media (min-width: 768px) {
            .test-title-truncate {
                max-width: 450px;
            }
        }

        .timer-badge {
            background: #fef2f2;
            color: #dc2626;
            border: 1.5px solid #fecaca;
            font-weight: 700;
            font-size: 1.05rem;
            padding: 6px 14px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        .timer-badge.warning {
            animation: pulse-red 1s infinite alternate;
        }
        @keyframes pulse-red {
            from { background-color: #fee2e2; transform: scale(1); }
            to { background-color: #fecaca; transform: scale(1.03); }
        }

        /* Main Quiz Layout */
        .quiz-container {
            padding-top: 18px;
            padding-bottom: 24px;
        }
        @media (max-width: 991.98px) {
            .quiz-container {
                padding-bottom: calc(var(--mobile-bottom-height) + 24px);
            }
        }

        /* Question Card */
        .question-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.03);
            background: #ffffff;
        }
        .question-header {
            padding: 14px 18px;
            background: #f8fafc;
            border-bottom: 1px solid #f1f5f9;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }
        .question-body {
            padding: 18px;
        }
        @media (min-width: 768px) {
            .question-body {
                padding: 26px;
            }
            .question-header {
                padding: 16px 26px;
            }
        }

        .question-text {
            font-size: 1.1rem;
            font-weight: 600;
            line-height: 1.6;
            color: #0f172a;
            margin-bottom: 20px;
        }
        @media (min-width: 768px) {
            .question-text {
                font-size: 1.25rem;
            }
        }

        /* Option items (Touch Friendly) */
        .option-label {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            min-height: 54px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            margin-bottom: 12px;
            font-size: 0.98rem;
            font-weight: 500;
        }
        .option-label:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }
        .option-input:checked + .option-label {
            border-color: #6366f1;
            background: #eef2ff;
            color: #3730a3;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.15);
        }
        .option-key {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #475569;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.88rem;
            transition: all 0.15s ease;
        }
        .option-input:checked + .option-label .option-key {
            background: #6366f1;
            color: #ffffff;
        }

        /* Palette grid */
        .palette-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
            max-height: 380px;
            overflow-y: auto;
            padding: 4px;
        }
        @media (min-width: 1200px) {
            .palette-grid {
                grid-template-columns: repeat(6, 1fr);
            }
        }
        .palette-btn {
            aspect-ratio: 1;
            min-height: 42px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            padding: 0;
            transition: all 0.15s;
        }
        .palette-btn:hover {
            border-color: #94a3b8;
        }
        .palette-btn.current {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
            font-weight: 800;
        }
        .palette-btn.answered {
            background: #10b981;
            border-color: #059669;
            color: #ffffff;
        }
        .palette-btn.marked {
            background: #8b5cf6;
            border-color: #7c3aed;
            color: #ffffff;
        }
        .palette-btn.unanswered {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #475569;
        }

        /* Mobile Bottom Sticky Bar */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: var(--mobile-bottom-height);
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 14px;
            z-index: 1025;
        }
        .mobile-bottom-nav .btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            border-radius: 10px;
        }

        /* Offcanvas Drawer for Question Palette on Mobile */
        .offcanvas-bottom {
            height: 70vh !important;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }
        .drawer-handle {
            width: 44px;
            height: 5px;
            background: #cbd5e1;
            border-radius: 3px;
            margin: 8px auto 14px auto;
        }

        /* Progress Bar */
        .test-progress {
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
        }
        .test-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #6366f1, #10b981);
            transition: width 0.3s ease;
        }
    </style>
</head>
<body>

    <!-- Top Navigation Bar -->
    <header class="quiz-top-bar d-flex align-items-center">
        <div class="container-fluid px-3 px-md-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1 d-none d-sm-inline-block">
                    MOCK TEST
                </span>
                <h1 class="h6 mb-0 fw-bold test-title-truncate text-dark" title="{{ $mockTest->title }}">
                    {{ $mockTest->title }}
                </h1>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <!-- Countdown Timer -->
                <div class="timer-badge" id="timerBadge">
                    <i class="bi bi-stopwatch-fill"></i>
                    <span id="timerDisplay">00:00</span>
                </div>

                <!-- Desktop Submit button -->
                <button type="button" class="btn btn-danger btn-sm px-3 fw-bold d-none d-lg-inline-flex align-items-center gap-1 shadow-sm" onclick="confirmFinishQuiz()">
                    <i class="bi bi-check2-circle"></i> Submit Test
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="quiz-container">
        <div class="container-fluid px-3 px-md-4">
            <form id="quizForm" action="{{ route('student.mock-tests.submit', $mockTest->id) }}" method="POST">
                @csrf
                <input type="hidden" name="time_taken_seconds" id="timeTakenInput" value="0">

                <div class="row g-3 g-lg-4">
                    <!-- Left: Questions Area (col-lg-8) -->
                    <div class="col-12 col-lg-8">
                        @foreach($mockTest->questions as $index => $q)
                            <div class="question-pane" id="questionPane{{ $index }}" style="{{ $index === 0 ? '' : 'display: none;' }}" data-q-index="{{ $index }}">
                                <div class="question-card">
                                    <!-- Question Header Bar -->
                                    <div class="question-header d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-dark px-2 py-1 rounded-pill">
                                                Q {{ $index + 1 }} / {{ $mockTest->questions->count() }}
                                            </span>
                                            <span class="badge bg-light text-secondary border">
                                                Marks: +{{ $q->marks }}
                                                @if($mockTest->negative_marks > 0)
                                                    <span class="text-danger ms-1">-{{ $mockTest->negative_marks }}</span>
                                                @endif
                                            </span>
                                        </div>
                                        <button type="button" class="btn btn-outline-warning btn-sm d-inline-flex align-items-center gap-1 border-0" onclick="toggleMarkReview({{ $index }})" id="markBtn{{ $index }}">
                                            <i class="bi bi-bookmark"></i>
                                            <span class="d-none d-sm-inline">Mark for Review</span>
                                        </button>
                                    </div>

                                    <!-- Question Body -->
                                    <div class="question-body">
                                        <div class="question-text">
                                            {{ $q->question }}
                                        </div>

                                        <!-- Options -->
                                        <div class="options-group">
                                            @foreach(['A' => $q->option_a, 'B' => $q->option_b, 'C' => $q->option_c, 'D' => $q->option_d] as $optKey => $optVal)
                                                @if(!empty($optVal))
                                                    <div class="position-relative">
                                                        <input type="radio" 
                                                               class="option-input d-none" 
                                                               name="answers[{{ $q->id }}]" 
                                                               id="opt_{{ $q->id }}_{{ $optKey }}" 
                                                               value="{{ $optKey }}"
                                                               onchange="onAnswerSelected({{ $index }})">
                                                        <label class="option-label" for="opt_{{ $q->id }}_{{ $optKey }}">
                                                            <span class="option-key">{{ $optKey }}</span>
                                                            <span class="flex-grow-1">{{ $optVal }}</span>
                                                        </label>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>

                                        <div class="mt-2 text-end">
                                            <button type="button" class="btn btn-link btn-sm text-secondary text-decoration-none py-0" onclick="clearAnswer({{ $index }}, {{ $q->id }})">
                                                <i class="bi bi-x-circle"></i> Clear Selection
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Question Footer Controls (Desktop / Tablet) -->
                                    <div class="p-3 bg-light border-top rounded-bottom-4 d-none d-lg-flex align-items-center justify-content-between">
                                        <button type="button" class="btn btn-outline-secondary" onclick="navigateQuestion({{ $index - 1 }})" {{ $index === 0 ? 'disabled' : '' }}>
                                            <i class="bi bi-chevron-left me-1"></i> Previous
                                        </button>

                                        <div class="d-flex align-items-center gap-2">
                                            @if($index < $mockTest->questions->count() - 1)
                                                <button type="button" class="btn btn-primary px-4" onclick="navigateQuestion({{ $index + 1 }})">
                                                    Save & Next <i class="bi bi-chevron-right ms-1"></i>
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-success px-4" onclick="confirmFinishQuiz()">
                                                    Submit Test <i class="bi bi-check-circle ms-1"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Right: Question Palette Area (col-lg-4) Desktop -->
                    <div class="col-12 col-lg-4 d-none d-lg-block">
                        <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 80px;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h6 class="fw-bold mb-0 text-dark">Question Palette</h6>
                                    <span class="badge bg-secondary rounded-pill" id="answeredCountBadge">0 / {{ $mockTest->questions->count() }} Answered</span>
                                </div>
                                <div class="test-progress mb-3">
                                    <div class="test-progress-bar" id="progressBar" style="width: 0%;"></div>
                                </div>

                                <!-- Legend -->
                                <div class="d-flex flex-wrap gap-2 small text-muted mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="d-inline-block rounded-circle bg-success" style="width:10px;height:10px;"></span> Answered
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="d-inline-block rounded-circle bg-white border" style="width:10px;height:10px;"></span> Unanswered
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="d-inline-block rounded-circle" style="width:10px;height:10px;background:#8b5cf6;"></span> Marked
                                    </div>
                                </div>

                                <!-- Desktop Palette Grid -->
                                <div class="palette-grid">
                                    @foreach($mockTest->questions as $i => $q)
                                        <button type="button" 
                                                class="palette-btn {{ $i === 0 ? 'current' : 'unanswered' }}" 
                                                id="desktopPaletteBtn{{ $i }}" 
                                                onclick="navigateQuestion({{ $i }})">
                                            {{ $i + 1 }}
                                        </button>
                                    @endforeach
                                </div>

                                <div class="mt-4 pt-3 border-top text-center">
                                    <button type="button" class="btn btn-danger w-100 py-2 fw-bold shadow-sm" onclick="confirmFinishQuiz()">
                                        <i class="bi bi-send-check me-1"></i> Submit & Finish Test
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <!-- Mobile Sticky Bottom Navigation -->
    <div class="mobile-bottom-nav d-flex d-lg-none">
        <button type="button" class="btn btn-outline-secondary btn-sm px-3" id="mobilePrevBtn" onclick="prevQuestionMobile()">
            <i class="bi bi-chevron-left"></i> Prev
        </button>

        <button type="button" class="btn btn-outline-primary btn-sm px-3" data-bs-toggle="offcanvas" data-bs-target="#mobilePaletteDrawer">
            <i class="bi bi-grid-3x3-gap-fill me-1"></i> Palette (<span id="mobileAnsweredCount">0</span>/{{ $mockTest->questions->count() }})
        </button>

        <button type="button" class="btn btn-primary btn-sm px-3" id="mobileNextBtn" onclick="nextQuestionMobile()">
            Next <i class="bi bi-chevron-right"></i>
        </button>
    </div>

    <!-- Mobile Palette Drawer (Offcanvas Bottom Sheet) -->
    <div class="offcanvas offcanvas-bottom d-lg-none" tabindex="-1" id="mobilePaletteDrawer">
        <div class="drawer-handle"></div>
        <div class="offcanvas-header pt-0 px-3 pb-2 border-bottom">
            <div>
                <h6 class="offcanvas-title fw-bold">Question Palette</h6>
                <div class="small text-muted" id="mobileProgressText">0 of {{ $mockTest->questions->count() }} questions answered</div>
            </div>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-3">
            <!-- Legend -->
            <div class="d-flex flex-wrap gap-3 small text-muted mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-1">
                    <span class="d-inline-block rounded-circle bg-success" style="width:10px;height:10px;"></span> Answered
                </div>
                <div class="d-flex align-items-center gap-1">
                    <span class="d-inline-block rounded-circle bg-white border" style="width:10px;height:10px;"></span> Unanswered
                </div>
                <div class="d-flex align-items-center gap-1">
                    <span class="d-inline-block rounded-circle" style="width:10px;height:10px;background:#8b5cf6;"></span> Marked
                </div>
            </div>

            <!-- Mobile Grid -->
            <div class="palette-grid" style="grid-template-columns: repeat(5, 1fr);">
                @foreach($mockTest->questions as $i => $q)
                    <button type="button" 
                            class="palette-btn {{ $i === 0 ? 'current' : 'unanswered' }}" 
                            id="mobilePaletteBtn{{ $i }}" 
                            onclick="navigateQuestionMobile({{ $i }})">
                        {{ $i + 1 }}
                    </button>
                @endforeach
            </div>

            <div class="mt-4 pt-2">
                <button type="button" class="btn btn-danger w-100 py-2 fw-bold" onclick="confirmFinishQuiz()">
                    <i class="bi bi-check2-circle me-1"></i> Submit Test Now
                </button>
            </div>
        </div>
    </div>

    <!-- Submit Confirmation Modal -->
    <div class="modal fade" id="submitModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3 text-warning">
                        <i class="bi bi-question-circle" style="font-size: 3.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Ready to Submit?</h5>
                    <p class="text-secondary small mb-4">
                        You have answered <span class="fw-bold text-dark" id="modalAnsweredCount">0</span> out of <span class="fw-bold text-dark">{{ $mockTest->questions->count() }}</span> questions.
                        Once submitted, you will receive your score immediately.
                    </p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Keep Working</button>
                        <button type="button" class="btn btn-danger px-4 fw-bold" onclick="doSubmitQuiz()">Yes, Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const totalQuestions = {{ $mockTest->questions->count() }};
        const durationMinutes = {{ $mockTest->duration_minutes }};
        let totalSeconds = durationMinutes * 60;
        let timeRemaining = totalSeconds;
        let currentQuestionIndex = 0;
        let markedForReview = new Set();
        let timerInterval = null;

        // Initialize Quiz
        document.addEventListener('DOMContentLoaded', function () {
            startTimer();
            updatePaletteStatus();
            updateMobileControls();
        });

        function startTimer() {
            const timerDisplay = document.getElementById('timerDisplay');
            const timerBadge = document.getElementById('timerBadge');

            function tick() {
                if (timeRemaining <= 0) {
                    clearInterval(timerInterval);
                    timerDisplay.textContent = "00:00";
                    alert("Time is up! Your test will now be submitted automatically.");
                    doSubmitQuiz();
                    return;
                }

                timeRemaining--;
                document.getElementById('timeTakenInput').value = totalSeconds - timeRemaining;

                const minutes = Math.floor(timeRemaining / 60);
                const seconds = timeRemaining % 60;
                timerDisplay.textContent = 
                    (minutes < 10 ? '0' : '') + minutes + ':' + 
                    (seconds < 10 ? '0' : '') + seconds;

                if (timeRemaining <= 180) { // 3 minutes warning
                    timerBadge.classList.add('warning');
                }
            }

            tick();
            timerInterval = setInterval(tick, 1000);
        }

        function navigateQuestion(newIndex) {
            if (newIndex < 0 || newIndex >= totalQuestions) return;

            // Hide old pane
            const oldPane = document.getElementById('questionPane' + currentQuestionIndex);
            if (oldPane) oldPane.style.display = 'none';

            // Show new pane
            currentQuestionIndex = newIndex;
            const newPane = document.getElementById('questionPane' + currentQuestionIndex);
            if (newPane) newPane.style.display = 'block';

            // Scroll to top on mobile
            window.scrollTo({ top: 0, behavior: 'smooth' });

            updatePaletteStatus();
            updateMobileControls();
        }

        function navigateQuestionMobile(newIndex) {
            navigateQuestion(newIndex);
            const drawerEl = document.getElementById('mobilePaletteDrawer');
            const drawerInstance = bootstrap.Offcanvas.getInstance(drawerEl);
            if (drawerInstance) drawerInstance.hide();
        }

        function prevQuestionMobile() {
            if (currentQuestionIndex > 0) {
                navigateQuestion(currentQuestionIndex - 1);
            }
        }

        function nextQuestionMobile() {
            if (currentQuestionIndex < totalQuestions - 1) {
                navigateQuestion(currentQuestionIndex + 1);
            } else {
                confirmFinishQuiz();
            }
        }

        function updateMobileControls() {
            const prevBtn = document.getElementById('mobilePrevBtn');
            const nextBtn = document.getElementById('mobileNextBtn');
            if (prevBtn) prevBtn.disabled = (currentQuestionIndex === 0);
            if (nextBtn) {
                if (currentQuestionIndex === totalQuestions - 1) {
                    nextBtn.className = 'btn btn-success btn-sm px-3';
                    nextBtn.innerHTML = 'Submit <i class="bi bi-check2"></i>';
                } else {
                    nextBtn.className = 'btn btn-primary btn-sm px-3';
                    nextBtn.innerHTML = 'Next <i class="bi bi-chevron-right"></i>';
                }
            }
        }

        function onAnswerSelected(qIndex) {
            updatePaletteStatus();
        }

        function clearAnswer(qIndex, qId) {
            const radios = document.querySelectorAll(`input[name="answers[${qId}]"]`);
            radios.forEach(r => r.checked = false);
            updatePaletteStatus();
        }

        function toggleMarkReview(qIndex) {
            const markBtn = document.getElementById('markBtn' + qIndex);
            if (markedForReview.has(qIndex)) {
                markedForReview.delete(qIndex);
                markBtn.classList.remove('btn-warning');
                markBtn.classList.add('btn-outline-warning');
            } else {
                markedForReview.add(qIndex);
                markBtn.classList.remove('btn-outline-warning');
                markBtn.classList.add('btn-warning');
            }
            updatePaletteStatus();
        }

        function updatePaletteStatus() {
            let answeredCount = 0;

            for (let i = 0; i < totalQuestions; i++) {
                const pane = document.getElementById('questionPane' + i);
                const isAnswered = pane && pane.querySelector('input[type="radio"]:checked') !== null;
                const isMarked = markedForReview.has(i);
                const isCurrent = (i === currentQuestionIndex);

                if (isAnswered) answeredCount++;

                ['desktopPaletteBtn', 'mobilePaletteBtn'].forEach(prefix => {
                    const btn = document.getElementById(prefix + i);
                    if (!btn) return;

                    btn.className = 'palette-btn';
                    if (isCurrent) btn.classList.add('current');

                    if (isMarked) {
                        btn.classList.add('marked');
                    } else if (isAnswered) {
                        btn.classList.add('answered');
                    } else {
                        btn.classList.add('unanswered');
                    }
                });
            }

            const pct = Math.round((answeredCount / totalQuestions) * 100);
            const progressBar = document.getElementById('progressBar');
            if (progressBar) progressBar.style.width = pct + '%';

            const countBadge = document.getElementById('answeredCountBadge');
            if (countBadge) countBadge.textContent = `${answeredCount} / ${totalQuestions} Answered`;

            const mobileCount = document.getElementById('mobileAnsweredCount');
            if (mobileCount) mobileCount.textContent = answeredCount;

            const mobileProgressText = document.getElementById('mobileProgressText');
            if (mobileProgressText) mobileProgressText.textContent = `${answeredCount} of ${totalQuestions} questions answered`;

            const modalCount = document.getElementById('modalAnsweredCount');
            if (modalCount) modalCount.textContent = answeredCount;
        }

        function confirmFinishQuiz() {
            const modal = new bootstrap.Modal(document.getElementById('submitModal'));
            modal.show();
        }

        function doSubmitQuiz() {
            clearInterval(timerInterval);
            document.getElementById('quizForm').submit();
        }
    </script>
</body>
</html>
