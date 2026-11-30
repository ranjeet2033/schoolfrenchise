<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $mockTest->title }} - Online Examination</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0b1530 0%, #0284c7 100%);
            --topbar-height: 64px;
            --mobile-bottom-height: 68px;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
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
            max-width: 180px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        @media (min-width: 768px) {
            .test-title-truncate {
                max-width: 400px;
            }
        }

        .timer-badge {
            background: #fef2f2;
            color: #dc2626;
            border: 1.5px solid #fecaca;
            font-weight: 700;
            font-size: 1.05rem;
            padding: 5px 14px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: monospace;
            box-shadow: 0 1px 3px rgba(220, 38, 38, 0.1);
        }
        .timer-warning {
            animation: pulse-danger 1s infinite alternate;
        }
        @keyframes pulse-danger {
            from { background-color: #fee2e2; transform: scale(1); }
            to { background-color: #fca5a5; transform: scale(1.03); }
        }

        /* Question Canvas */
        .quiz-container {
            padding-top: 1rem;
            padding-bottom: calc(var(--mobile-bottom-height) + 1.5rem);
        }
        @media (min-width: 992px) {
            .quiz-container {
                padding-top: 1.5rem;
                padding-bottom: 3rem;
            }
        }

        .question-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            overflow: hidden;
        }

        .question-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 16px;
        }

        .question-body {
            padding: 18px;
        }
        @media (min-width: 768px) {
            .question-body {
                padding: 24px;
            }
        }

        .question-text {
            font-size: 1.02rem;
            font-weight: 600;
            line-height: 1.6;
            color: #1e293b;
            margin-bottom: 1.25rem;
        }

        /* Options */
        .option-item {
            position: relative;
            margin-bottom: 12px;
        }

        .option-radio {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .option-label {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.18s ease;
            font-size: 0.95rem;
        }

        .option-label:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        .option-key {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #475569;
            font-weight: 700;
            margin-right: 14px;
            flex-shrink: 0;
            transition: all 0.18s ease;
        }

        .option-radio:checked + .option-label {
            border-color: #0284c7;
            background: #f0f9ff;
            box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
        }

        .option-radio:checked + .option-label .option-key {
            background: #0284c7;
            color: #ffffff;
        }

        /* Palette Grid */
        .palette-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
            max-height: 320px;
            overflow-y: auto;
            padding-right: 4px;
        }
        @media (min-width: 1200px) {
            .palette-grid {
                grid-template-columns: repeat(5, 1fr);
            }
        }

        .palette-btn {
            aspect-ratio: 1;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.88rem;
            font-weight: 700;
            border: 1.5px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
            padding: 0;
        }
        .palette-btn.unanswered {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #475569;
        }
        .palette-btn.answered {
            background: #10b981;
            border-color: #059669;
            color: #ffffff;
        }
        .palette-btn.current {
            box-shadow: 0 0 0 2.5px #0284c7;
            border-color: #0284c7;
            font-weight: 800;
        }

        /* Mobile Fixed Bottom Bar */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: var(--mobile-bottom-height);
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            box-shadow: 0 -4px 15px rgba(0,0,0,0.06);
            z-index: 1025;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .test-progress {
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
        }
        .test-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #0284c7, #10b981);
            transition: width 0.3s ease;
        }
    </style>
</head>
<body>

    <!-- Top Navigation Bar -->
    <header class="quiz-top-bar d-flex align-items-center">
        <div class="container-fluid px-3 px-md-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-2.5 py-1 d-none d-sm-inline-block font-monospace" style="font-size: 0.70rem;">
                    MOCK TEST
                </span>
                <h1 class="h6 mb-0 fw-bold test-title-truncate text-dark" title="{{ $mockTest->title }}">
                    {{ $mockTest->title }}
                </h1>
            </div>

            <!-- Candidate Badge -->
            <div class="d-none d-md-flex align-items-center gap-2">
                <span class="badge bg-light text-dark border px-3 py-1.5 rounded-pill font-monospace" style="font-size: 0.75rem;">
                    <i class="fa-solid fa-user-graduate text-primary me-1"></i>{{ $candidateName }}
                </span>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <!-- Countdown Timer -->
                <div class="timer-badge" id="timerBadge">
                    <i class="fa-regular fa-clock"></i>
                    <span id="timerDisplay">00:00</span>
                </div>

                <!-- Desktop Submit button -->
                <button type="button" class="btn btn-danger btn-sm px-3 py-1.5 fw-bold d-none d-lg-inline-flex align-items-center gap-1 shadow-sm" onclick="confirmFinishQuiz()">
                    <i class="fa-solid fa-check-circle"></i> Submit Test
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="quiz-container">
        <div class="container-fluid px-3 px-md-4">
            <form id="quizForm" action="{{ route('mock-tests.submit', $mockTest->id) }}" method="POST">
                @csrf
                <input type="hidden" name="time_taken_seconds" id="timeTakenInput" value="0">
                <input type="hidden" name="started_at" value="{{ now()->toISOString() }}">

                <div class="row g-3 g-lg-4">
                    <!-- Left: Questions Area (col-lg-8) -->
                    <div class="col-12 col-lg-8">
                        @foreach($questions as $index => $q)
                            <div class="question-pane" id="questionPane{{ $index }}" style="{{ $index === 0 ? '' : 'display: none;' }}" data-q-index="{{ $index }}">
                                <div class="question-card">
                                    <!-- Question Header Bar -->
                                    <div class="question-header d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-primary px-2.5 py-1 fw-bold font-monospace">Q. {{ $index + 1 }}</span>
                                            <span class="small text-muted">of {{ $questions->count() }} Questions</span>
                                        </div>
                                        <div>
                                            <span class="badge bg-light text-dark border font-monospace">Marks: +{{ $q->marks }}</span>
                                        </div>
                                    </div>

                                    <!-- Question Body -->
                                    <div class="question-body">
                                        <div class="question-text">
                                            {{ $q->question }}
                                        </div>

                                        <div class="options-container">
                                            @php
                                                $opts = [
                                                    'A' => $q->option_a,
                                                    'B' => $q->option_b,
                                                    'C' => $q->option_c,
                                                    'D' => $q->option_d,
                                                ];
                                            @endphp

                                            @foreach($opts as $optKey => $optVal)
                                                @if(!empty($optVal))
                                                    <div class="option-item">
                                                        <input type="radio" 
                                                               class="option-radio" 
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

                                        <div class="mt-3 text-end">
                                            <button type="button" class="btn btn-link btn-sm text-secondary text-decoration-none py-0" onclick="clearAnswer({{ $index }}, {{ $q->id }})">
                                                <i class="fa-solid fa-xmark"></i> Clear Selection
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Question Footer Controls (Desktop / Tablet) -->
                                    <div class="p-3 bg-light border-top rounded-bottom-4 d-none d-lg-flex align-items-center justify-content-between">
                                        <button type="button" class="btn btn-outline-secondary" onclick="navigateQuestion({{ $index - 1 }})" {{ $index === 0 ? 'disabled' : '' }}>
                                            <i class="fa-solid fa-chevron-left me-1"></i> Previous
                                        </button>

                                        <div class="d-flex align-items-center gap-2">
                                            @if($index < $questions->count() - 1)
                                                <button type="button" class="btn btn-primary px-4" onclick="navigateQuestion({{ $index + 1 }})">
                                                    Save &amp; Next <i class="fa-solid fa-chevron-right ms-1"></i>
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-success px-4" onclick="confirmFinishQuiz()">
                                                    Submit Test <i class="fa-solid fa-check-circle ms-1"></i>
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
                                    <span class="badge bg-secondary rounded-pill" id="answeredCountBadge">0 / {{ $questions->count() }} Answered</span>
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
                                </div>

                                <!-- Desktop Palette Grid -->
                                <div class="palette-grid">
                                    @foreach($questions as $i => $q)
                                        <button type="button" 
                                                class="palette-btn {{ $i === 0 ? 'current' : 'unanswered' }}" 
                                                id="desktopPaletteBtn{{ $i }}" 
                                                onclick="navigateQuestion({{ $i }})">
                                            {{ $i + 1 }}
                                        </button>
                                    @endforeach
                                </div>

                                <div class="mt-4 pt-3 border-top text-center">
                                    <button type="button" class="btn btn-danger w-100 py-2.5 fw-bold shadow-sm" onclick="confirmFinishQuiz()">
                                        <i class="fa-solid fa-check-circle me-1"></i> Submit &amp; Finish Test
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
            <i class="fa-solid fa-chevron-left"></i> Prev
        </button>

        <button type="button" class="btn btn-outline-primary btn-sm px-3" data-bs-toggle="offcanvas" data-bs-target="#mobilePaletteDrawer">
            <i class="fa-solid fa-table-cells me-1"></i> Palette (<span id="mobileAnsweredCount">0</span>/{{ $questions->count() }})
        </button>

        <button type="button" class="btn btn-primary btn-sm px-3" id="mobileNextBtn" onclick="nextQuestionMobile()">
            Next <i class="fa-solid fa-chevron-right"></i>
        </button>

        <button type="button" class="btn btn-danger btn-sm px-3 d-none" id="mobileSubmitBtn" onclick="confirmFinishQuiz()">
            Submit
        </button>
    </div>

    <!-- Mobile Offcanvas Palette Drawer -->
    <div class="offcanvas offcanvas-bottom rounded-top-4" tabindex="-1" id="mobilePaletteDrawer" style="height: 60vh;">
        <div class="offcanvas-header border-bottom py-3">
            <h6 class="offcanvas-title fw-bold">Questions Palette</h6>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-3">
            <div class="palette-grid" style="grid-template-columns: repeat(5, 1fr); max-height: none;">
                @foreach($questions as $i => $q)
                    <button type="button" 
                            class="palette-btn {{ $i === 0 ? 'current' : 'unanswered' }}" 
                            id="mobilePaletteBtn{{ $i }}" 
                            onclick="navigateQuestion({{ $i }}); bootstrap.Offcanvas.getInstance(document.getElementById('mobilePaletteDrawer')).hide();">
                        {{ $i + 1 }}
                    </button>
                @endforeach
            </div>
            <div class="mt-4 pt-3 border-top">
                <button type="button" class="btn btn-danger w-100 py-2.5 fw-bold" onclick="confirmFinishQuiz()">
                    <i class="fa-solid fa-check-circle me-1"></i> Submit Examination
                </button>
            </div>
        </div>
    </div>

    <!-- Confirm Submit Modal -->
    <div class="modal fade" id="submitConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4 p-4 text-center">
                <i class="fa-solid fa-triangle-exclamation fa-3x text-warning mb-3"></i>
                <h5 class="fw-bold mb-2">Submit Mock Test?</h5>
                <p class="text-muted small mb-3">
                    You have answered <strong id="modalAnsweredSpan">0</strong> out of <strong>{{ $questions->count() }}</strong> questions. Once submitted, answers cannot be modified.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" data-bs-dismiss="modal">Resume</button>
                    <button type="button" class="btn btn-danger px-4 rounded-pill fw-bold" onclick="forceSubmitQuiz()">Yes, Submit</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    const totalQuestions = {{ $questions->count() }};
    const durationMinutes = {{ $mockTest->duration_minutes }};
    let totalSeconds = durationMinutes * 60;
    let secondsElapsed = 0;
    let currentQuestionIndex = 0;
    let timerInterval = null;

    document.addEventListener('DOMContentLoaded', function() {
        startTimer();
        updateNavigationButtons();
    });

    function startTimer() {
        const display = document.getElementById('timerDisplay');
        const badge = document.getElementById('timerBadge');

        timerInterval = setInterval(function() {
            secondsElapsed++;
            const remaining = totalSeconds - secondsElapsed;

            if (remaining <= 0) {
                clearInterval(timerInterval);
                display.textContent = '00:00';
                alert('Time has expired! Submitting your examination answers.');
                forceSubmitQuiz();
                return;
            }

            const m = Math.floor(remaining / 60);
            const s = remaining % 60;
            display.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;

            if (remaining <= 180) { // last 3 mins
                badge.classList.add('timer-warning');
            }

            document.getElementById('timeTakenInput').value = secondsElapsed;
        }, 1000);
    }

    function navigateQuestion(newIndex) {
        if (newIndex < 0 || newIndex >= totalQuestions) return;

        // Hide current pane
        document.getElementById('questionPane' + currentQuestionIndex).style.display = 'none';

        // Update palette button classes
        updatePaletteState(currentQuestionIndex, false);

        currentQuestionIndex = newIndex;

        // Show new pane
        document.getElementById('questionPane' + currentQuestionIndex).style.display = 'block';
        updatePaletteState(currentQuestionIndex, true);

        updateNavigationButtons();
    }

    function onAnswerSelected(qIndex) {
        updatePaletteState(qIndex, qIndex === currentQuestionIndex);
        updateProgress();
    }

    function clearAnswer(qIndex, qId) {
        const radios = document.getElementsByName('answers[' + qId + ']');
        for (let r of radios) {
            r.checked = false;
        }
        updatePaletteState(qIndex, qIndex === currentQuestionIndex);
        updateProgress();
    }

    function isQuestionAnswered(qIndex) {
        const pane = document.getElementById('questionPane' + qIndex);
        const checked = pane.querySelector('input.option-radio:checked');
        return checked !== null;
    }

    function updatePaletteState(qIndex, isCurrent) {
        const answered = isQuestionAnswered(qIndex);
        const btns = [
            document.getElementById('desktopPaletteBtn' + qIndex),
            document.getElementById('mobilePaletteBtn' + qIndex)
        ];

        btns.forEach(btn => {
            if (!btn) return;
            btn.className = 'palette-btn';
            if (isCurrent) {
                btn.classList.add('current');
            }
            if (answered) {
                btn.classList.add('answered');
            } else {
                btn.classList.add('unanswered');
            }
        });
    }

    function updateProgress() {
        let count = 0;
        for (let i = 0; i < totalQuestions; i++) {
            if (isQuestionAnswered(i)) count++;
        }

        const pct = Math.round((count / totalQuestions) * 100);
        document.getElementById('progressBar').style.width = pct + '%';
        document.getElementById('answeredCountBadge').textContent = count + ' / ' + totalQuestions + ' Answered';
        document.getElementById('mobileAnsweredCount').textContent = count;
        document.getElementById('modalAnsweredSpan').textContent = count;
    }

    function updateNavigationButtons() {
        const prevBtn = document.getElementById('mobilePrevBtn');
        const nextBtn = document.getElementById('mobileNextBtn');
        const submitBtn = document.getElementById('mobileSubmitBtn');

        if (prevBtn) prevBtn.disabled = currentQuestionIndex === 0;

        if (currentQuestionIndex === totalQuestions - 1) {
            if (nextBtn) nextBtn.classList.add('d-none');
            if (submitBtn) submitBtn.classList.remove('d-none');
        } else {
            if (nextBtn) nextBtn.classList.remove('d-none');
            if (submitBtn) submitBtn.classList.add('d-none');
        }
    }

    function nextQuestionMobile() {
        navigateQuestion(currentQuestionIndex + 1);
    }

    function prevQuestionMobile() {
        navigateQuestion(currentQuestionIndex - 1);
    }

    function confirmFinishQuiz() {
        updateProgress();
        const modal = new bootstrap.Modal(document.getElementById('submitConfirmModal'));
        modal.show();
    }

    function forceSubmitQuiz() {
        clearInterval(timerInterval);
        document.getElementById('quizForm').submit();
    }
    </script>
</body>
</html>
