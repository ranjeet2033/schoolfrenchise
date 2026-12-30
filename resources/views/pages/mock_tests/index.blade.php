@extends($layout ?? 'layouts.app')

@section('title', 'Online Mock Tests & Practice Exams | ' . ($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE'))
@section('meta_description', 'Take free and premium online computer mock tests with real-time countdown timer, instant grading, and detailed explanations. No student login required!')

@section('content')
<!-- Header Banner -->
<section class="dce-page-banner text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-1.5 fw-bold text-uppercase mb-2 font-monospace" style="font-size: 0.75rem;">
                    <i class="fa-solid fa-stopwatch-20 me-1"></i> Exam Simulation Series
                </span>
                <h1 class="display-6 fw-bold mb-2">Online Mock Tests &amp; Practice Exams</h1>
                <p class="lead opacity-85 mb-0 fs-6 fs-md-5">
                    Prepare for computer certifications and board examinations with timed multiple-choice questions, instant scorecards, and verified reviews. <strong>Open to everyone — No login required!</strong>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <div class="d-inline-flex flex-column gap-2 text-start p-3 rounded-3 border border-warning border-opacity-50 shadow-lg" style="background: rgba(0, 14, 48, 0.82); backdrop-filter: blur(8px);">
                    <div class="small text-warning text-uppercase fw-bold" style="font-size: 0.70rem; letter-spacing: 0.8px;">Exam Platform Stats</div>
                    <div class="d-flex gap-3">
                        <div>
                            <div class="fs-4 fw-bold text-warning">{{ $stats['total_available'] }}</div>
                            <div class="small opacity-75" style="font-size: 0.72rem;">Total Tests</div>
                        </div>
                        <div class="border-start border-white border-opacity-25 ps-3">
                            <div class="fs-4 fw-bold text-success">{{ $stats['free_count'] }}</div>
                            <div class="small opacity-75" style="font-size: 0.72rem;">Free Tests</div>
                        </div>
                        <div class="border-start border-white border-opacity-25 ps-3">
                            <div class="fs-4 fw-bold text-info">{{ $stats['paid_count'] }}</div>
                            <div class="small opacity-75" style="font-size: 0.72rem;">Premium</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Catalog Body -->
<section class="py-4 bg-light min-vh-100">
    <div class="container">
        <!-- Search & Filter Tabs -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <div class="row g-3 align-items-center justify-content-between">
                    <div class="col-12 col-md-auto">
                        <ul class="nav nav-pills gap-1 flex-nowrap overflow-x-auto pb-1 pb-md-0" style="white-space: nowrap;">
                            <li class="nav-item">
                                <a class="nav-link {{ $tab === 'all' ? 'active fw-bold' : 'text-dark bg-light' }} rounded-pill px-3 py-1.5" href="{{ route('mock-tests.index', ['tab' => 'all', 'q' => $search]) }}">
                                    <i class="fa-solid fa-layer-group me-1"></i> All Tests ({{ $stats['total_available'] }})
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $tab === 'free' ? 'active fw-bold' : 'text-dark bg-light' }} rounded-pill px-3 py-1.5" href="{{ route('mock-tests.index', ['tab' => 'free', 'q' => $search]) }}">
                                    <i class="fa-solid fa-gift me-1 text-success"></i> Free Tests ({{ $stats['free_count'] }})
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $tab === 'paid' ? 'active fw-bold' : 'text-dark bg-light' }} rounded-pill px-3 py-1.5" href="{{ route('mock-tests.index', ['tab' => 'paid', 'q' => $search]) }}">
                                    <i class="fa-solid fa-tags me-1 text-warning"></i> Premium Tests ({{ $stats['paid_count'] }})
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-12 col-md-5 col-lg-5 d-flex gap-2">
                        <form method="GET" action="{{ route('mock-tests.index') }}" class="flex-grow-1">
                            <input type="hidden" name="tab" value="{{ $tab }}">
                            <div class="input-group">
                                <input type="text" name="q" value="{{ $search }}" class="form-control rounded-start-pill border-end-0 ps-3" placeholder="Search mock tests..." aria-label="Search mock tests">
                                <button class="btn btn-outline-secondary rounded-end-pill border-start-0 pe-3" type="submit">
                                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                                </button>
                            </div>
                        </form>
                        <a href="{{ route('mock-tests.my-purchases') }}" class="btn btn-outline-primary rounded-pill px-3 text-nowrap fw-semibold d-flex align-items-center gap-1 shadow-sm" title="Retrieve previously purchased tests">
                            <i class="fa-solid fa-receipt text-warning"></i> <span class="d-none d-sm-inline">My Purchases</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mock Tests Cards Grid -->
        <div class="row g-3 g-md-4">
            @forelse($mockTests as $test)
                @php
                    $isFree = $test->isFree();
                    $isPurchased = in_array($test->id, $purchasedTestIds);
                @endphp
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden d-flex flex-column transition-hover dce-mock-card" style="border: 1px solid #e2e8f0 !important; background: #ffffff;">
                        <!-- Thumbnail Cover Image (Always shown with Skill Bharat dummy fallback) -->
                        @php
                            $fallbackMockImg = $instituteSettings['default_mocktest_url'] ?? asset('images/default-mocktest.jpg');
                            $mockThumb = $test->thumbnail_url ?: $fallbackMockImg;
                        @endphp
                        <a href="{{ route('mock-tests.show', $test->id) }}" class="d-block overflow-hidden border-bottom position-relative" style="aspect-ratio: 16 / 10; background: #001448;">
                            <img src="{{ $mockThumb }}"
                                 alt="{{ $test->title }}"
                                 class="w-100 h-100 object-fit-cover"
                                 onerror="this.onerror=null; this.src='{{ $fallbackMockImg }}';">
                            <span class="position-absolute top-0 start-0 m-2 badge {{ $isFree ? 'bg-success' : 'bg-warning text-dark' }} px-2.5 py-1.5 fw-bold shadow-sm">
                                <i class="fa-solid {{ $isFree ? 'fa-gift' : 'fa-lock' }} me-1"></i>
                                {{ $isFree ? 'FREE TEST' : 'PREMIUM (₹' . number_format($test->price, 0) . ')' }}
                            </span>
                            <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75 text-white px-2 py-1 font-monospace">
                                <i class="fa-regular fa-clock me-1 text-warning"></i>{{ $test->duration_minutes }} Mins
                            </span>
                        </a>

                        <!-- Card Body -->
                        <div class="card-body p-3 p-md-4 d-flex flex-column flex-grow-1">
                            <div class="mb-2 d-flex align-items-center gap-1 flex-wrap">
                                @if($test->chapters_count > 0)
                                    <span class="badge bg-primary text-white px-2 py-1 font-monospace" style="font-size: 0.68rem;">
                                        <i class="fa-solid fa-layer-group me-1"></i>{{ $test->chapters_count }} Chapters
                                    </span>
                                @endif
                                @if($test->course)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 font-monospace" style="font-size: 0.68rem;">
                                        <i class="fa-solid fa-graduation-cap me-1"></i>{{ $test->course->course_name }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 font-monospace" style="font-size: 0.68rem;">
                                        <i class="fa-solid fa-users me-1"></i>Open to All Candidates
                                    </span>
                                @endif
                            </div>

                            <h5 class="fw-bold text-dark mb-2 fs-6 fs-md-5 line-clamp-2" title="{{ $test->title }}">
                                <a href="{{ route('mock-tests.show', $test->id) }}" class="text-dark text-decoration-none hover-primary">
                                    {{ $test->title }}
                                </a>
                            </h5>

                            <p class="text-muted small mb-3 flex-grow-1 line-clamp-2" style="min-height: 2.6em;">
                                {{ $test->description ?: 'Comprehensive multiple choice mock assessment test with real-time countdown timer.' }}
                            </p>

                            <!-- Mini Metrics Box -->
                            <div class="p-2.5 rounded-3 bg-light border mb-3">
                                <div class="row text-center g-1">
                                    <div class="col-4 border-end">
                                        <div class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Questions</div>
                                        <div class="fw-bold text-dark">{{ $test->totalQuestionsCount() }}</div>
                                    </div>
                                    <div class="col-4 border-end">
                                        <div class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Marks</div>
                                        <div class="fw-bold text-primary">{{ $test->total_marks }}</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Passing</div>
                                        <div class="fw-bold text-success">{{ $test->passing_percentage }}%</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <div class="mt-auto">
                                <a href="{{ route('mock-tests.show', $test->id) }}" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2">
                                    <i class="fa-solid fa-play"></i>
                                    @if($test->chapters_count > 0)
                                        {{ $isFree ? 'Open Chapter Series' : 'Buy Series (₹' . number_format($test->price, 2) . ')' }}
                                    @else
                                        {{ $isFree ? 'Start Free Mock Test' : 'Buy & Start Test — ₹' . number_format($test->price, 2) }}
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                        <i class="fa-solid fa-clipboard-question fa-3x text-secondary opacity-50 mb-3"></i>
                        <h4 class="fw-bold text-dark mb-1">No Mock Tests Found</h4>
                        <p class="text-muted small mb-3">There are no mock tests matching your selected criteria right now.</p>
                        <div>
                            <a href="{{ route('mock-tests.index') }}" class="btn btn-outline-primary px-4 rounded-pill">
                                Reset Filters
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($mockTests->hasPages())
            <div class="d-flex justify-content-center mt-4 pt-2">
                {{ $mockTests->links() }}
            </div>
        @endif
    </div>
</section>
@endsection

@push('styles')
<style>
.transition-hover {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.transition-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12) !important;
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endpush
