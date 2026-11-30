@extends('layouts.student')

@section('title', 'Online Mock Tests & Practice Exams')

@section('content')
<div class="container-fluid px-2 px-md-3 py-3 py-md-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-3 mb-md-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark fs-5 fs-md-4">
                <i class="fa-solid fa-stopwatch-20 text-primary me-2"></i>Online Mock Tests
            </h4>
            <div class="text-muted small">
                Practice topic-wise and full-syllabus computer mock tests with real-time countdown timer & instant results.
            </div>
        </div>
        <div class="d-flex gap-2 align-self-start align-self-sm-auto">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 font-monospace fs-6">
                <i class="fa-solid fa-award me-1"></i> Passed: {{ $stats['passed_tests'] }}
            </span>
        </div>
    </div>

    <!-- Filter Tabs (Horizontally scrollable on mobile) -->
    <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4">
        <div class="card-body p-2 d-flex flex-column flex-md-row gap-2 align-items-md-center justify-content-between">
            <div class="w-100 overflow-x-auto pb-1 pb-md-0" style="-webkit-overflow-scrolling: touch;">
                <ul class="nav nav-pills flex-nowrap gap-1" id="mockTestPills" style="white-space: nowrap;">
                    <li class="nav-item">
                        <a class="nav-link {{ $tab === 'all' ? 'active fw-bold' : 'text-dark' }} rounded-pill px-3 py-1.5" href="{{ route('student.mock-tests.index', ['tab' => 'all']) }}">
                            <i class="fa-solid fa-layer-group me-1"></i> All Tests ({{ $stats['total_available'] }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $tab === 'free' ? 'active fw-bold' : 'text-dark' }} rounded-pill px-3 py-1.5" href="{{ route('student.mock-tests.index', ['tab' => 'free']) }}">
                            <i class="fa-solid fa-gift me-1 text-success"></i> Free Tests
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $tab === 'paid' ? 'active fw-bold' : 'text-dark' }} rounded-pill px-3 py-1.5" href="{{ route('student.mock-tests.index', ['tab' => 'paid']) }}">
                            <i class="fa-solid fa-tags me-1 text-warning"></i> Premium Tests
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $tab === 'my_tests' ? 'active fw-bold' : 'text-dark' }} rounded-pill px-3 py-1.5" href="{{ route('student.mock-tests.index', ['tab' => 'my_tests']) }}">
                            <i class="fa-solid fa-user-check me-1 text-info"></i> My Tests ({{ $stats['my_attempts'] }})
                        </a>
                    </li>
                </ul>
            </div>
            <div class="small text-muted pe-2 text-nowrap d-none d-md-block">
                Showing <strong>{{ $mockTests->total() }}</strong> test{{ $mockTests->total() != 1 ? 's' : '' }}
            </div>
        </div>
    </div>

    <!-- Mock Tests Cards Grid -->
    <div class="row g-3 g-md-4">
        @forelse($mockTests as $test)
            @php
                $isFree = $test->isFree();
                $isPurchased = in_array($test->id, $purchasedTestIds);
                $hasAccess = $isFree || $isPurchased;
                $attempts = $studentAttempts->get($test->id, collect());
                $bestAttempt = $attempts->sortByDesc('score')->first();
            @endphp
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden d-flex flex-column transition-hover">
                    <!-- Card Top Header -->
                    <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                        <span class="badge {{ $isFree ? 'bg-success' : 'bg-warning text-dark' }} px-2.5 py-1.5 fw-bold rounded-pill">
                            <i class="fa-solid {{ $isFree ? 'fa-gift' : 'fa-lock' }} me-1"></i>
                            {{ $isFree ? 'FREE TEST' : 'PREMIUM (₹' . number_format($test->price, 2) . ')' }}
                        </span>
                        <span class="small text-muted font-monospace">
                            <i class="fa-regular fa-clock me-1 text-primary"></i>{{ $test->duration_minutes }} Mins
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-3 p-md-4 d-flex flex-column flex-grow-1">
                        @if($test->course)
                            <div class="small text-primary fw-semibold mb-1 text-uppercase">
                                <i class="fa-solid fa-graduation-cap me-1"></i>{{ $test->course->course_name }}
                            </div>
                        @endif

                        <h5 class="fw-bold text-dark mb-2 fs-6 fs-md-5 line-clamp-2">
                            {{ $test->title }}
                        </h5>

                        <p class="text-muted small mb-3 flex-grow-1 line-clamp-2">
                            {{ $test->description ?: 'Comprehensive multiple choice mock assessment test.' }}
                        </p>

                        <!-- Key Test Stats -->
                        <div class="p-2.5 rounded-3 bg-light border mb-3">
                            <div class="row text-center g-1">
                                <div class="col-4 border-end">
                                    <div class="small text-muted" style="font-size: 0.72rem;">Questions</div>
                                    <div class="fw-bold text-dark">{{ $test->questions_count }}</div>
                                </div>
                                <div class="col-4 border-end">
                                    <div class="small text-muted" style="font-size: 0.72rem;">Total Marks</div>
                                    <div class="fw-bold text-primary">{{ $test->total_marks }}</div>
                                </div>
                                <div class="col-4">
                                    <div class="small text-muted" style="font-size: 0.72rem;">Passing</div>
                                    <div class="fw-bold text-success">{{ $test->passing_percentage }}%</div>
                                </div>
                            </div>
                        </div>

                        <!-- Previous Attempt Score (If Attempted) -->
                        @if($bestAttempt)
                            <div class="alert alert-info py-1.5 px-2.5 rounded-3 small mb-3 d-flex justify-content-between align-items-center">
                                <span><i class="fa-solid fa-star text-warning me-1"></i>Best: <strong>{{ $bestAttempt->score }}/{{ $test->total_marks }}</strong></span>
                                <span class="badge {{ $bestAttempt->is_passed ? 'bg-success' : 'bg-danger' }}">
                                    {{ $bestAttempt->is_passed ? 'Passed' : 'Failed' }} ({{ number_format($bestAttempt->percentage, 0) }}%)
                                </span>
                            </div>
                        @endif

                        <!-- Action Button -->
                        <div class="mt-auto">
                            @if($hasAccess)
                                <a href="{{ route('student.mock-tests.show', $test->id) }}" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold shadow-sm">
                                    <i class="fa-solid fa-play me-1"></i> {{ $attempts->count() > 0 ? 'Retake Test' : 'Start Mock Test' }}
                                </a>
                            @else
                                <a href="{{ route('student.mock-tests.show', $test->id) }}" class="btn btn-warning w-100 py-2.5 rounded-3 fw-bold text-dark shadow-sm" style="background-color: #f59e0b; border-color: #f59e0b;">
                                    <i class="fa-solid fa-cart-shopping me-1"></i> Unlock for ₹{{ number_format($test->price, 2) }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center text-muted">
                    <i class="fa-solid fa-clipboard-question fa-3x text-secondary opacity-50 mb-3 d-block"></i>
                    <h5 class="fw-bold text-dark">No mock tests found in this category.</h5>
                    <p class="small text-muted mb-3">Check back soon! New mock tests are published regularly by instructors.</p>
                    <div>
                        <a href="{{ route('student.mock-tests.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                            View All Mock Tests
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if($mockTests->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $mockTests->links() }}
    </div>
    @endif
</div>
@endsection
