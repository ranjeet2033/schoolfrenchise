@extends('layouts.student')

@section('title', 'Mock Test Result - ' . $mockTest->title)

@section('content')
<div class="container-fluid px-2 px-md-3 py-3 py-md-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-3 mb-md-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark fs-5 fs-md-4">
                <i class="fa-solid fa-square-poll-vertical text-primary me-2"></i>Performance Report
            </h4>
            <div class="text-muted small">
                <span>Test: <strong>{{ $mockTest->title }}</strong></span>
                <span class="mx-1">•</span>
                <span>Attempt #{{ $attempt->attempt_number }}</span>
                <span class="mx-1">•</span>
                <span>{{ $attempt->completed_at ? $attempt->completed_at->format('d M Y, h:i A') : 'Just now' }}</span>
            </div>
        </div>
        <div class="d-flex gap-2 align-self-start align-self-sm-auto">
            <a href="{{ route('student.mock-tests.show', $mockTest->id) }}" class="btn btn-primary btn-sm py-2 px-3 rounded-2 fw-semibold">
                <i class="fa-solid fa-rotate-right me-1"></i> Retake
            </a>
            <a href="{{ route('student.mock-tests.index') }}" class="btn btn-outline-secondary btn-sm py-2 px-3 rounded-2">
                <i class="fa-solid fa-arrow-left me-1"></i> All Tests
            </a>
        </div>
    </div>

    <!-- Main Scorecard Hero -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3 mb-md-4 bg-white">
        <div class="p-4 p-md-5 text-center text-white" 
             style="background: {{ $attempt->is_passed ? 'linear-gradient(135deg, #10b981 0%, #059669 100%)' : 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)' }};">
            <div class="mb-2">
                <i class="fa-solid {{ $attempt->is_passed ? 'fa-circle-check' : 'fa-circle-xmark' }} fa-3x fa-md-4x text-white opacity-90"></i>
            </div>
            <h2 class="fw-extrabold mb-1 fs-4 fs-md-2">
                {{ $attempt->is_passed ? 'Congratulations! You Passed' : 'Test Completed - Keep Practicing' }}
            </h2>
            <div class="opacity-90 small fs-md-6">
                Passing: {{ $mockTest->passing_percentage }}% • Your Score: <strong>{{ number_format($attempt->percentage, 1) }}%</strong>
            </div>

            <!-- Score Pill -->
            <div class="d-inline-flex align-items-center gap-2 gap-sm-3 bg-white text-dark px-3 px-sm-4 py-2 rounded-pill shadow mt-3 mt-md-4">
                <div>
                    <span class="text-muted small d-block" style="font-size: 0.75rem;">Score:</span>
                    <strong class="fs-5 fs-md-4 text-primary">{{ $attempt->score }}</strong> / <span class="small text-muted">{{ $mockTest->total_marks }}</span>
                </div>
                <div class="border-start ps-2 ps-sm-3">
                    <span class="text-muted small d-block" style="font-size: 0.75rem;">Percentage:</span>
                    <strong class="fs-5 fs-md-4 {{ $attempt->is_passed ? 'text-success' : 'text-danger' }}">{{ number_format($attempt->percentage, 1) }}%</strong>
                </div>
            </div>
        </div>

        <!-- 4 Metrics Bar -->
        <div class="p-2 p-md-3 bg-light border-top">
            <div class="row text-center g-2">
                <div class="col-6 col-md-3 border-end">
                    <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Total Questions</div>
                    <div class="fs-6 fs-md-5 fw-bold text-dark mt-0.5">{{ $attempt->total_questions }}</div>
                </div>
                <div class="col-6 col-md-3 border-end-md">
                    <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Attempted</div>
                    <div class="fs-6 fs-md-5 fw-bold text-info mt-0.5">{{ $attempt->attempted_questions }}</div>
                </div>
                <div class="col-6 col-md-3 border-end">
                    <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Correct</div>
                    <div class="fs-6 fs-md-5 fw-bold text-success mt-0.5">{{ $attempt->correct_answers }}</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Wrong</div>
                    <div class="fs-6 fs-md-5 fw-bold text-danger mt-0.5">{{ $attempt->wrong_answers }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Question-by-Question Review -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">
                <i class="fa-solid fa-list-check text-primary me-2"></i>Detailed Question & Answer Review
            </h5>
            <span class="badge bg-light text-dark border">
                Total Review Items: {{ count($attempt->answers_payload ?? []) }}
            </span>
        </div>

        <div class="card-body p-0">
            @php $reviewItems = $attempt->answers_payload ?? []; @endphp

            @foreach($reviewItems as $idx => $item)
                @php
                    $isCorrect = $item['is_correct'] ?? false;
                    $userAns = $item['selected_option'] ?? null;
                    $correctAns = $item['correct_option'] ?? 'A';
                @endphp
                <div class="p-3 p-md-4 border-bottom {{ $loop->last ? 'border-0' : '' }}">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-2 mb-3">
                        <div class="d-flex gap-2 align-items-baseline">
                            <span class="badge {{ $isCorrect ? 'bg-success' : ($userAns ? 'bg-danger' : 'bg-secondary') }} rounded-pill font-monospace flex-shrink-0">
                                Q{{ $idx + 1 }}
                            </span>
                            <h6 class="fw-bold mb-0 text-dark lh-base" style="font-size: 0.98rem; word-break: break-word;">
                                {{ $item['question'] ?? 'Question' }}
                            </h6>
                        </div>
                        <div class="align-self-start align-self-sm-auto flex-shrink-0">
                            @if($isCorrect)
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                    <i class="fa-solid fa-check me-1"></i> Correct (+{{ $item['marks'] ?? 1 }})
                                </span>
                            @elseif($userAns)
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                    <i class="fa-solid fa-xmark me-1"></i> Incorrect (0)
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">
                                    <i class="fa-solid fa-minus me-1"></i> Unanswered (0)
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- 4 Options Grid -->
                    <div class="row g-2">
                        @foreach(['A', 'B', 'C', 'D'] as $opt)
                            @php
                                $optKey = 'option_' . strtolower($opt);
                                $optText = $item[$optKey] ?? '';
                                $isThisSelected = ($userAns === $opt);
                                $isThisCorrect = ($correctAns === $opt);

                                $boxStyle = 'bg-light text-dark border';
                                if ($isThisCorrect) {
                                    $boxStyle = 'bg-success-subtle border-success text-success fw-bold';
                                } elseif ($isThisSelected && !$isThisCorrect) {
                                    $boxStyle = 'bg-danger-subtle border-danger text-danger fw-bold';
                                }
                            @endphp
                            <div class="col-12 col-md-6">
                                <div class="p-2.5 rounded-3 {{ $boxStyle }} d-flex justify-content-between align-items-center small" style="min-height: 44px; word-break: break-word;">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge {{ $isThisCorrect ? 'bg-success' : ($isThisSelected ? 'bg-danger' : 'bg-secondary') }}">
                                            {{ $opt }}
                                        </span>
                                        <span>{{ $optText }}</span>
                                    </div>
                                    @if($isThisCorrect)
                                        <span class="badge bg-success ms-2 flex-shrink-0"><i class="fa-solid fa-check"></i> Correct</span>
                                    @elseif($isThisSelected)
                                        <span class="badge bg-danger ms-2 flex-shrink-0"><i class="fa-solid fa-xmark"></i> Your Ans</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if(!empty($item['explanation']))
                        <div class="alert alert-info py-2 px-3 rounded-3 small mt-3 mb-0">
                            <i class="fa-solid fa-circle-info me-1"></i><strong>Explanation:</strong> {{ $item['explanation'] }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Bottom Actions -->
    <div class="d-flex flex-column flex-sm-row justify-content-center gap-2 gap-sm-3 mb-4">
        <a href="{{ route('student.mock-tests.show', $mockTest->id) }}" class="btn btn-primary py-2.5 px-4 rounded-3 fw-bold shadow-sm">
            <i class="fa-solid fa-rotate-right me-1"></i> Retake This Test
        </a>
        <a href="{{ route('student.mock-tests.index') }}" class="btn btn-outline-secondary py-2.5 px-4 rounded-3 fw-semibold">
            <i class="fa-solid fa-list me-1"></i> View All Mock Tests
        </a>
    </div>
</div>
@endsection
