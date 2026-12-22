@if(isset($mockTests) && $mockTests->isNotEmpty())
<section class="py-4 py-md-5 bg-white border-top border-bottom" id="mockTestsSection">
    <div class="container">
        <!-- Section Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-3 mb-md-4">
            <div>
                <span class="dce-section-tag bg-warning-subtle text-dark mb-1.5 mb-md-2 d-inline-flex align-items-center gap-1.5 px-2.5 px-md-3 py-1 rounded-pill font-monospace fw-bold" style="font-size: 0.72rem;">
                    <i class="fa-solid fa-stopwatch-20 text-danger"></i> Online Exam Practice Series
                </span>
                <h2 class="fw-extrabold text-dark mb-1 fs-4 fs-md-2" style="letter-spacing: -0.5px;">
                    Online Mock Tests &amp; Assessments
                </h2>
                <p class="text-muted mb-0 small fs-md-6" style="max-width: 650px;">
                    Simulate real computer board exams with real-time countdown timer, chapter tests, automated grading, and instant performance analysis.
                </p>
            </div>
            <div class="mt-2.5 mt-md-0">
                <a href="{{ route('mock-tests.index') }}" class="btn btn-outline-primary fw-bold rounded-pill px-3 px-md-4 shadow-sm btn-sm btn-md" style="min-height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                    View All Mock Tests <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

        <!-- 6 Mock Tests Cards 2-Column Grid on Mobile (col-6), 3-Column on Desktop (col-lg-4) -->
        <div class="row g-2 g-md-4">
            @foreach($mockTests->take(6) as $test)
                @php
                    $isFree = $test->isFree();
                    $hasChapters = ($test->chapters_count ?? $test->chapters()->count()) > 0;
                @endphp
                <div class="col-6 col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-3 rounded-md-4 overflow-hidden d-flex flex-column transition-hover dce-mock-card" style="border: 1px solid #e2e8f0 !important; background: #ffffff;">
                        
                        <!-- Thumbnail Cover Image (Clickable) -->
                        @if($test->thumbnail_url)
                            <a href="{{ route('mock-tests.show', $test->id) }}" class="d-flex align-items-center justify-content-center overflow-hidden border-bottom position-relative" style="aspect-ratio: 16 / 10; background-color: #f8fafc;">
                                <img src="{{ $test->thumbnail_url }}" alt="{{ $test->title }}" class="w-100 h-100" style="object-fit: contain;">
                                <span class="position-absolute top-0 end-0 m-1.5 badge {{ $isFree ? 'bg-success' : 'bg-warning text-dark' }} px-2 py-1 fw-bold rounded-pill shadow-sm" style="font-size: 0.65rem;">
                                    {{ $isFree ? 'FREE' : '₹' . number_format($test->price, 0) }}
                                </span>
                            </a>
                        @else
                            <!-- Top Header Bar if no thumbnail -->
                            <div class="p-2 p-md-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                                <span class="badge {{ $isFree ? 'bg-success' : 'bg-warning text-dark' }} px-2 py-1 fw-bold rounded-pill shadow-xs" style="font-size: 0.68rem;">
                                    {{ $isFree ? 'FREE TEST' : '₹' . number_format($test->price, 0) }}
                                </span>
                                <span class="small text-muted font-monospace d-none d-sm-inline" style="font-size: 0.72rem;">
                                    <i class="fa-regular fa-clock me-1 text-primary"></i>{{ $test->duration_minutes }}m
                                </span>
                            </div>
                        @endif

                        <!-- Card Body -->
                        <div class="card-body p-2.5 p-md-3 p-lg-4 d-flex flex-column flex-grow-1">
                            <div class="mb-1.5 d-flex align-items-center gap-1 flex-wrap">
                                @if($hasChapters)
                                    <span class="badge bg-primary text-white px-1.5 py-0.5 rounded font-monospace" style="font-size: 0.62rem;">
                                        <i class="fa-solid fa-layer-group me-1"></i>{{ $test->chapters_count ?? $test->chapters()->count() }} Ch.
                                    </span>
                                @endif
                                @if($test->course)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-1.5 py-0.5 font-monospace text-truncate" style="font-size: 0.62rem; max-width: 140px;">
                                        {{ $test->course->course_name }}
                                    </span>
                                @endif
                            </div>

                            <h5 class="fw-bold text-dark mb-1.5 fs-6 line-clamp-2" title="{{ $test->title }}" style="font-size: clamp(0.82rem, 1.8vw, 1.05rem); min-height: 2.4em;">
                                <a href="{{ route('mock-tests.show', $test->id) }}" class="text-dark text-decoration-none hover-primary">
                                    {{ $test->title }}
                                </a>
                            </h5>

                            <p class="text-muted small mb-2 flex-grow-1 line-clamp-2 d-none d-sm-block" style="font-size: 0.75rem; min-height: 2.2em;">
                                {{ $test->description ?: 'Multiple choice practice assessment with countdown timer.' }}
                            </p>

                            <!-- Mini Metrics Box -->
                            <div class="p-1.5 p-md-2 rounded-2 bg-light border mb-2 mb-md-3">
                                <div class="row text-center g-0">
                                    <div class="col-4 border-end">
                                        <div class="text-muted" style="font-size: 0.60rem; text-transform: uppercase;">MCQs</div>
                                        <div class="fw-bold text-dark small" style="font-size: 0.75rem;">{{ $test->totalQuestionsCount() }}</div>
                                    </div>
                                    <div class="col-4 border-end">
                                        <div class="text-muted" style="font-size: 0.60rem; text-transform: uppercase;">Time</div>
                                        <div class="fw-bold text-primary small" style="font-size: 0.75rem;">{{ $test->duration_minutes }}m</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-muted" style="font-size: 0.60rem; text-transform: uppercase;">Pass</div>
                                        <div class="fw-bold text-success small" style="font-size: 0.75rem;">{{ $test->passing_percentage }}%</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <div class="mt-auto">
                                <a href="{{ route('mock-tests.show', $test->id) }}" class="btn btn-primary w-100 py-1.5 py-md-2 rounded-2 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-1.5" style="font-size: clamp(0.72rem, 1.4vw, 0.88rem);">
                                    <i class="fa-solid fa-play" style="font-size: 0.70rem;"></i>
                                    <span>{{ $hasChapters ? 'Open Series' : ($isFree ? 'Start Test' : 'Buy & Start') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @php
            $totalCount = \App\Models\MockTest::whereNull('parent_id')->where('status', true)->count();
        @endphp
        @if($totalCount > 6)
            <div class="text-center mt-3 mt-md-4 pt-1">
                <a href="{{ route('mock-tests.index') }}" class="btn btn-outline-primary px-3 px-md-4 py-2 rounded-pill fw-bold shadow-sm small">
                    View All Mock Tests ({{ $totalCount }} Tests Available) <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        @endif
    </div>
</section>
@endif
