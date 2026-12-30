@extends($layout ?? 'layouts.app')

@section('title', 'Examination Result - ' . $mockTest->title . ' | ' . ($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE'))

@section('content')
<div class="py-4 py-md-5 bg-light min-vh-100">
    <div class="container">
        <!-- Header Controls -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-3 mb-md-4 gap-2 no-print">
            <div>
                <h4 class="fw-bold mb-1 text-dark fs-5 fs-md-4">
                    <i class="fa-solid fa-square-poll-vertical text-primary me-2"></i>Performance Scorecard
                </h4>
                <div class="text-muted small">
                    <span>Candidate: <strong class="text-dark">{{ $attempt->customer_name ?? ($student?->full_name ?? 'Candidate') }}</strong></span>
                    <span class="mx-1">•</span>
                    <span>Test: <strong>{{ $mockTest->title }}</strong></span>
                    <span class="mx-1">•</span>
                    <span>{{ $attempt->completed_at ? $attempt->completed_at->format('d M Y, h:i A') : 'Just now' }}</span>
                </div>
            </div>
            <div class="d-flex gap-2 align-self-start align-self-sm-auto">
                <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-sm py-2 px-3 rounded-2 fw-semibold">
                    <i class="fa-solid fa-print me-1"></i> Print / PDF
                </button>
                <a href="{{ route('mock-tests.show', $mockTest->id) }}" class="btn btn-primary btn-sm py-2 px-3 rounded-2 fw-semibold">
                    <i class="fa-solid fa-rotate-right me-1"></i> Retake
                </a>
                <a href="{{ route('mock-tests.index') }}" class="btn btn-outline-secondary btn-sm py-2 px-3 rounded-2">
                    <i class="fa-solid fa-arrow-left me-1"></i> All Tests
                </a>
            </div>
        </div>

        <!-- Main Scorecard Hero -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white printable-scorecard">
            <div class="p-4 p-md-5 text-center text-white" 
                 style="background: {{ $attempt->is_passed ? 'linear-gradient(135deg, #059669 0%, #10b981 100%)' : 'linear-gradient(135deg, #dc2626 0%, #ef4444 100%)' }};">
                <div class="mb-2">
                    <i class="fa-solid {{ $attempt->is_passed ? 'fa-circle-check' : 'fa-circle-xmark' }} fa-3x fa-md-4x text-white opacity-90"></i>
                </div>
                <h2 class="fw-extrabold mb-1 fs-3 fs-md-2">
                    {{ $attempt->is_passed ? 'Congratulations! You Passed' : 'Test Completed — Keep Practicing!' }}
                </h2>
                <div class="opacity-90 small fs-md-6 mb-3">
                    Passing Criteria: {{ $mockTest->passing_percentage }}% &bull; Your Score: <strong>{{ number_format($attempt->percentage, 1) }}%</strong>
                </div>

                <!-- Candidate & Score Pill -->
                <div class="d-inline-flex flex-wrap align-items-center justify-content-center gap-3 bg-white text-dark px-4 py-2.5 rounded-4 shadow mt-2">
                    <div class="text-start">
                        <span class="text-muted small d-block" style="font-size: 0.72rem; text-transform: uppercase;">Candidate Name</span>
                        <strong class="fs-6 text-dark">{{ $attempt->customer_name ?? ($student?->full_name ?? 'Candidate') }}</strong>
                    </div>
                    <div class="border-start ps-3 text-start">
                        <span class="text-muted small d-block" style="font-size: 0.72rem; text-transform: uppercase;">Score</span>
                        <strong class="fs-5 text-primary font-monospace">{{ $attempt->score }}</strong> / <span class="small text-muted">{{ $mockTest->total_marks }}</span>
                    </div>
                    <div class="border-start ps-3 text-start">
                        <span class="text-muted small d-block" style="font-size: 0.72rem; text-transform: uppercase;">Percentage</span>
                        <strong class="fs-5 {{ $attempt->is_passed ? 'text-success' : 'text-danger' }} font-monospace">{{ number_format($attempt->percentage, 1) }}%</strong>
                    </div>
                    <div class="border-start ps-3">
                        <span class="badge {{ $attempt->is_passed ? 'bg-success' : 'bg-danger' }} px-3 py-1.5 rounded-pill fw-bold">
                            {{ $attempt->is_passed ? 'PASSED' : 'NEEDS PRACTICE' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- 4 Metrics Bar -->
            <div class="p-3 bg-light border-top">
                <div class="row text-center g-2">
                    <div class="col-6 col-md-3 border-end">
                        <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Total Questions</div>
                        <div class="fs-5 fw-bold text-dark mt-0.5 font-monospace">{{ $attempt->total_questions }}</div>
                    </div>
                    <div class="col-6 col-md-3 border-end-md">
                        <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Attempted</div>
                        <div class="fs-5 fw-bold text-info mt-0.5 font-monospace">{{ $attempt->attempted_questions }}</div>
                    </div>
                    <div class="col-6 col-md-3 border-end">
                        <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Correct</div>
                        <div class="fs-5 fw-bold text-success mt-0.5 font-monospace">{{ $attempt->correct_answers }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Wrong / Unattempted</div>
                        <div class="fs-5 fw-bold text-danger mt-0.5 font-monospace">{{ $attempt->wrong_answers + ($attempt->total_questions - $attempt->attempted_questions) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Question-by-Question Review Section -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark fs-6 fs-md-5">
                        <i class="fa-solid fa-list-check text-primary me-2"></i>Detailed Question Review &amp; Explanations
                    </h5>
                    <div class="text-muted small">Compare your selected options with official correct answers and notes.</div>
                </div>
            </div>

            <div class="vstack gap-3">
                @if(!empty($attempt->answers_payload) && is_array($attempt->answers_payload))
                    @foreach($attempt->answers_payload as $idx => $ans)
                        @php
                            $isAttempted = !empty($ans['selected_option']);
                            $isCorrect = $ans['is_correct'] ?? false;
                        @endphp
                        <div class="p-3.5 rounded-3 border {{ $isCorrect ? 'border-success-subtle bg-success-subtle bg-opacity-25' : ($isAttempted ? 'border-danger-subtle bg-danger-subtle bg-opacity-10' : 'bg-light') }}">
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                <span class="badge {{ $isCorrect ? 'bg-success' : ($isAttempted ? 'bg-danger' : 'bg-secondary') }} px-2.5 py-1 font-monospace">
                                    Q. {{ $idx + 1 }}
                                </span>
                                <div>
                                    @if($isCorrect)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small">
                                            <i class="fa-solid fa-check me-1"></i> Correct (+{{ $ans['marks'] ?? 1 }} Mark)
                                        </span>
                                    @elseif($isAttempted)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 small">
                                            <i class="fa-solid fa-xmark me-1"></i> Incorrect (0 Mark)
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 small">
                                            <i class="fa-solid fa-minus me-1"></i> Unattempted
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <p class="fw-semibold text-dark mb-3">
                                {{ $ans['question'] }}
                            </p>

                            <!-- Options 2x2 Grid -->
                            <div class="row g-2 mb-3 small">
                                @foreach(['A', 'B', 'C', 'D'] as $opt)
                                    @php
                                        $optVal = $ans['option_' . strtolower($opt)] ?? null;
                                        $isThisSelected = ($ans['selected_option'] ?? null) === $opt;
                                        $isThisCorrect = ($ans['correct_option'] ?? null) === $opt;
                                    @endphp
                                    @if(!empty($optVal))
                                        <div class="col-12 col-md-6">
                                            <div class="p-2 rounded-2 border d-flex align-items-center gap-2 
                                                {{ $isThisCorrect ? 'bg-success text-white border-success fw-bold' : ($isThisSelected ? 'bg-danger text-white border-danger' : 'bg-white text-dark') }}">
                                                <span class="badge {{ $isThisCorrect || $isThisSelected ? 'bg-white text-dark' : 'bg-light text-dark border' }} fw-bold" style="width: 24px;">{{ $opt }}</span>
                                                <span class="flex-grow-1">{{ $optVal }}</span>
                                                @if($isThisCorrect)
                                                    <i class="fa-solid fa-circle-check text-white ms-auto"></i>
                                                @elseif($isThisSelected)
                                                    <i class="fa-solid fa-circle-xmark text-white ms-auto"></i>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            @if(!empty($ans['explanation']))
                                <div class="p-2.5 rounded-2 bg-white border small text-muted">
                                    <strong class="text-primary"><i class="fa-solid fa-lightbulb me-1"></i> Explanation:</strong>
                                    {{ $ans['explanation'] }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p class="text-muted small">Review data not available for this attempt.</p>
                @endif
            </div>

            <div class="mt-4 pt-3 border-top text-center no-print">
                <a href="{{ route('mock-tests.index') }}" class="btn btn-outline-primary px-4 py-2 rounded-pill fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Explore More Mock Tests
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print, nav, footer, header {
        display: none !important;
    }
    body, .min-vh-100 {
        background: #ffffff !important;
        min-height: auto !important;
        padding: 0 !important;
    }
    .card {
        box-shadow: none !important;
        border: 1px solid #cbd5e1 !important;
    }
}
</style>
@endsection
