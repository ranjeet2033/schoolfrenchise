@if(isset($mockTests) && $mockTests->isNotEmpty())
<section class="py-5 bg-white border-top border-bottom" id="mockTestsSection">
    <div class="container">
        <!-- Section Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="dce-section-tag bg-warning-subtle text-dark mb-2 d-inline-flex align-items-center gap-1.5 px-3 py-1 rounded-pill font-monospace fw-bold" style="font-size: 0.75rem;">
                    <i class="fa-solid fa-stopwatch-20 text-danger"></i> Online Exam Practice Series
                </span>
                <h2 class="fw-extrabold text-dark mb-1 fs-3 fs-md-2" style="letter-spacing: -0.5px;">
                    Online Mock Tests & Assessments
                </h2>
                <p class="text-muted mb-0 small fs-md-6" style="max-width: 650px;">
                    Simulate real computer board exams with real-time countdown timer, automated grading, and instant performance analysis.
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('student.mock-tests.index') }}" class="btn btn-outline-primary fw-bold rounded-2 px-4 shadow-sm" style="min-height: 42px; display: inline-flex; align-items: center; justify-content: center;">
                    View All Mock Tests <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

        <!-- 6 Mock Tests Cards Grid -->
        <div class="row g-3 g-md-4">
            @foreach($mockTests->take(6) as $test)
                @php
                    $isFree = $test->isFree();
                @endphp
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden d-flex flex-column transition-hover" style="border: 1px solid #e2e8f0 !important; background: #ffffff;">
                        <!-- Top Header Bar -->
                        <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                            <span class="badge {{ $isFree ? 'bg-success' : 'bg-warning text-dark' }} px-2.5 py-1.5 fw-bold rounded-pill shadow-xs">
                                <i class="fa-solid {{ $isFree ? 'fa-gift' : 'fa-lock' }} me-1"></i>
                                {{ $isFree ? 'FREE TEST' : 'PREMIUM (₹' . number_format($test->price, 2) . ')' }}
                            </span>
                            <span class="small text-muted font-monospace">
                                <i class="fa-regular fa-clock me-1 text-primary"></i>{{ $test->duration_minutes }} Mins
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-3 p-md-4 d-flex flex-column flex-grow-1">
                            <div class="mb-2">
                                @if($test->course)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 font-monospace" style="font-size: 0.68rem;">
                                        <i class="fa-solid fa-graduation-cap me-1"></i>{{ $test->course->course_name }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 font-monospace" style="font-size: 0.68rem;">
                                        <i class="fa-solid fa-users me-1"></i>Open to All Students
                                    </span>
                                @endif
                            </div>

                            <h5 class="fw-bold text-dark mb-2 fs-6 fs-md-5 line-clamp-2" title="{{ $test->title }}">
                                {{ $test->title }}
                            </h5>

                            <p class="text-muted small mb-3 flex-grow-1 line-clamp-2" style="min-height: 2.6em;">
                                {{ $test->description ?: 'Comprehensive multiple choice mock assessment test with real-time countdown timer.' }}
                            </p>

                            <!-- Mini Metrics Box -->
                            <div class="p-2.5 rounded-3 bg-light border mb-3">
                                <div class="row text-center g-1">
                                    <div class="col-4 border-end">
                                        <div class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Questions</div>
                                        <div class="fw-bold text-dark">{{ $test->questions_count }}</div>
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
                                <a href="{{ route('student.mock-tests.show', $test->id) }}" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2">
                                    <i class="fa-solid fa-play"></i> Start Mock Test
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @php
            $totalCount = \App\Models\MockTest::where('status', true)->count();
        @endphp
        @if($totalCount > 6)
            <div class="text-center mt-4 pt-2">
                <a href="{{ route('student.mock-tests.index') }}" class="btn btn-outline-primary px-4 py-2.5 rounded-pill fw-bold shadow-sm">
                    View All Mock Tests ({{ $totalCount }} Tests Available) <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>
        @endif
    </div>
</section>
@endif
