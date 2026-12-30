@extends($layout ?? 'layouts.app')

@section('title', 'My Mock Tests & Series Purchases | ' . ($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE'))

@section('content')
<section class="py-5 bg-light">
    <div class="container py-3 py-md-4">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <!-- Navigation Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb small">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('mock-tests.index') }}">Mock Tests</a></li>
                        <li class="breadcrumb-item active" aria-current="page">My Purchases</li>
                    </ol>
                </nav>

                <!-- Search Card -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header text-white py-4 px-4 text-center" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white bg-opacity-20 rounded-circle p-3 mb-2">
                            <i class="fa-solid fa-clipboard-check fa-2x text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-1">Find Your Purchased Mock Tests</h3>
                        <p class="mb-0 opacity-85 small">Enter the Mobile Number, Email, or Order ID used during checkout to retrieve your tests instantly without logging in.</p>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <form action="{{ route('mock-tests.my-purchases') }}" method="GET">
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                                <input type="text" name="query" value="{{ $query }}" class="form-control" required placeholder="Enter Mobile Number, Email, or Token...">
                                <button type="submit" class="btn btn-primary px-4 fw-bold">
                                    <i class="fa-solid fa-arrow-right me-1"></i> Retrieve Tests
                                </button>
                            </div>
                        </form>

                        @if(session('not_found'))
                            <div class="alert alert-warning mt-3 mb-0 small rounded-3">
                                <i class="fa-solid fa-circle-exclamation me-1"></i> {{ session('not_found') }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Purchases Result List -->
                @if($purchases->isNotEmpty())
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="fa-solid fa-circle-check text-success me-2"></i>Found {{ $purchases->count() }} Purchased Item(s)
                        </h5>
                        <span class="text-muted small">Access unlocked and ready to attempt</span>
                    </div>

                    @foreach($purchases as $item)
                        @php $test = $item->mockTest; @endphp
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                            <div class="card-header bg-light py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <span class="badge bg-success me-2 px-2.5 py-1.5"><i class="fa-solid fa-check me-1"></i>PAID &amp; ACTIVE</span>
                                    <span class="font-monospace text-muted small">Order: {{ $item->order_id }}</span>
                                </div>
                                <span class="text-muted small">
                                    <i class="fa-regular fa-calendar-check me-1"></i>{{ $item->created_at->format('d M Y, h:i A') }}
                                </span>
                            </div>
                            <div class="card-body p-3 p-md-4 bg-white">
                                <div class="row align-items-center g-3">
                                    <!-- Thumbnail -->
                                    <div class="col-auto">
                                        @if($test && $test->thumbnail_url)
                                            <a href="{{ route('mock-tests.show', [$test->id, 'token' => $item->access_token]) }}">
                                                <img src="{{ $test->thumbnail_url }}" alt="Cover" class="rounded-3 border shadow-sm" style="width: 100px; height: 68px; object-fit: cover;">
                                            </a>
                                        @else
                                            <div class="rounded-3 border bg-light d-flex align-items-center justify-content-center text-primary shadow-sm" style="width: 100px; height: 68px;">
                                                <i class="fa-solid fa-clipboard-question fa-2x"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <!-- Info -->
                                    <div class="col">
                                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                            @if($test && $test->chapters->isNotEmpty())
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle small px-2">
                                                    <i class="fa-solid fa-layer-group me-1"></i>Series ({{ $test->chapters->count() }} Chapters)
                                                </span>
                                            @endif
                                            @if($test && $test->course)
                                                <span class="badge bg-light text-dark border small">{{ $test->course->course_name }}</span>
                                            @endif
                                        </div>
                                        <h5 class="fw-bold mb-1">
                                            <a href="{{ route('mock-tests.show', [$test->id, 'token' => $item->access_token]) }}" class="text-dark text-decoration-none hover-primary">
                                                {{ $test?->title ?? 'Mock Test Series' }}
                                            </a>
                                        </h5>
                                        <div class="small text-muted d-flex align-items-center gap-3 flex-wrap">
                                            <span><i class="fa-regular fa-clock me-1 text-primary"></i>{{ $test?->duration_minutes }} Mins</span>
                                            <span><i class="fa-solid fa-clipboard-list me-1 text-primary"></i>{{ $test?->totalQuestionsCount() }} Questions</span>
                                            <span><i class="fa-solid fa-wallet me-1 text-success"></i>Paid: ₹{{ number_format($item->amount_paid, 2) }}</span>
                                        </div>
                                    </div>
                                    <!-- Actions -->
                                    <div class="col-12 col-md-auto text-md-end pt-2 pt-md-0 border-top border-md-0">
                                        <a href="{{ route('mock-tests.show', [$test->id, 'token' => $item->access_token]) }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm w-100 w-md-auto">
                                            <i class="fa-solid fa-play me-1"></i> Open &amp; Take Test
                                        </a>
                                    </div>
                                </div>

                                <!-- If Chapters exist, show child chapters quick links -->
                                @if($test && $test->chapters->isNotEmpty())
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="small fw-bold text-dark mb-2">
                                            <i class="fa-solid fa-list-ol text-primary me-1"></i>Included Chapter Tests (All Unlocked):
                                        </div>
                                        <div class="row g-2">
                                            @foreach($test->chapters as $chap)
                                                <div class="col-sm-6">
                                                    <div class="p-2 border rounded-3 bg-light d-flex justify-content-between align-items-center gap-2">
                                                        <div class="text-truncate">
                                                            <span class="badge bg-secondary small me-1">Ch.{{ $chap->chapter_no }}</span>
                                                            <span class="fw-semibold small text-dark">{{ $chap->title }}</span>
                                                        </div>
                                                        <a href="{{ route('mock-tests.start', [$chap->id, 'token' => $item->access_token]) }}" class="btn btn-xs btn-outline-primary rounded-pill px-2.5 py-1 text-nowrap fw-semibold" style="font-size: 0.75rem;">
                                                            Start <i class="fa-solid fa-arrow-right ms-1"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @elseif(!empty($query))
                    <!-- Not found guidance -->
                    <div class="card border-0 shadow-sm rounded-4 text-center p-5 bg-white">
                        <i class="fa-solid fa-receipt fa-3x text-muted opacity-50 mb-3"></i>
                        <h5 class="fw-bold text-dark">No Mock Test Purchases Found</h5>
                        <p class="text-muted small mb-3">We couldn't find any completed purchases associated with "<strong>{{ $query }}</strong>".</p>
                        <div>
                            <a href="{{ route('mock-tests.index') }}" class="btn btn-outline-primary rounded-pill px-4">
                                <i class="fa-solid fa-compass me-1"></i> Explore Available Mock Tests
                            </a>
                        </div>
                    </div>
                @else
                    <!-- Helpful guidance when first opening the page -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 text-center bg-white">
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <h6 class="fw-bold text-dark mb-2">Why use My Purchases?</h6>
                                <p class="text-muted small mb-3">
                                    Candidates can purchase mock tests and full chapter series without mandatory portal registration.
                                    Whenever you need to take tests, revisit your questions, or check results, simply enter your Mobile number above to access all your purchased content anytime.
                                </p>
                                <a href="{{ route('mock-tests.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                    <i class="fa-solid fa-list me-1"></i> Browse Mock Test Catalog
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
