@extends($layout ?? 'layouts.app')

@section('title', $mockTest->title . ' - Online Mock Test | ' . ($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE'))
@section('meta_description', 'Take ' . $mockTest->title . '. Timed online test with instant results and certificate. No login required.')

@section('content')
<div class="py-4 py-md-5 bg-light min-vh-100">
    <div class="container">
        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('mock-tests.index') }}" class="text-decoration-none">Mock Tests</a></li>
                <li class="breadcrumb-item active text-truncate" style="max-width: 250px;" aria-current="page">{{ $mockTest->title }}</li>
            </ol>
        </nav>

        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 p-3 rounded-3 mb-4 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check text-success fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 p-3 rounded-3 mb-4 shadow-sm" role="alert">
                <i class="fa-solid fa-triangle-exclamation text-danger fs-5"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <div class="row g-4">
            <!-- Left Column: Details & Instructions -->
            <div class="col-12 col-lg-8 order-2 order-lg-1">
                <!-- Cover Banner Image (Clickable) -->
                @if($mockTest->thumbnail_url)
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                        <a href="{{ $mockTest->thumbnail_url }}" target="_blank" title="View Full Cover Image" class="d-flex align-items-center justify-content-center" style="background-color: #f8fafc; max-height: 420px;">
                            <img src="{{ $mockTest->thumbnail_url }}" alt="{{ $mockTest->title }}" class="img-fluid" style="max-height: 420px; width: auto; max-width: 100%; object-fit: contain;">
                        </a>
                    </div>
                @endif

                <!-- Test Card -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge {{ $mockTest->isFree() ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-1.5 fw-bold rounded-pill">
                            <i class="fa-solid {{ $mockTest->isFree() ? 'fa-gift' : 'fa-lock' }} me-1"></i>
                            {{ $mockTest->isFree() ? 'FREE MOCK TEST' : 'PREMIUM TEST — ₹' . number_format($mockTest->price, 2) }}
                        </span>
                        @if($mockTest->chapters->isNotEmpty())
                            <span class="badge bg-primary text-white px-2.5 py-1.5 rounded-pill font-monospace">
                                <i class="fa-solid fa-layer-group me-1"></i>Series: {{ $mockTest->chapters->count() }} Chapter Tests
                            </span>
                        @endif
                        @if($mockTest->course)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 rounded-pill font-monospace">
                                <i class="fa-solid fa-graduation-cap me-1"></i>{{ $mockTest->course->course_name }}
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border px-2.5 py-1.5 rounded-pill font-monospace">
                                <i class="fa-solid fa-users me-1"></i>Open to All Candidates
                            </span>
                        @endif
                    </div>

                    <h2 class="fw-bold text-dark mb-3 fs-4 fs-md-3">
                        {{ $mockTest->title }}
                    </h2>

                    <p class="text-muted lh-base mb-4">
                        {{ $mockTest->description ?: 'This online assessment test helps prepare for official computer examinations with real-time countdown timer, comprehensive questions, and automated instant grading.' }}
                    </p>

                    <!-- Key Metrics Grid -->
                    <div class="row g-2 g-md-3 text-center my-2">
                        <div class="col-6 col-sm-3">
                            <div class="p-3 rounded-3 bg-light border">
                                <i class="fa-regular fa-clock fa-2x text-primary mb-1 d-block"></i>
                                <div class="text-muted small" style="font-size: 0.72rem; text-transform: uppercase;">Duration</div>
                                <strong class="fs-6 text-dark">{{ $mockTest->duration_minutes }} Mins</strong>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-3 rounded-3 bg-light border">
                                <i class="fa-solid fa-list-ol fa-2x text-info mb-1 d-block"></i>
                                <div class="text-muted small" style="font-size: 0.72rem; text-transform: uppercase;">Questions</div>
                                <strong class="fs-6 text-dark">{{ $mockTest->totalQuestionsCount() }} MCQs</strong>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-3 rounded-3 bg-light border">
                                <i class="fa-solid fa-star fa-2x text-warning mb-1 d-block"></i>
                                <div class="text-muted small" style="font-size: 0.72rem; text-transform: uppercase;">Total Marks</div>
                                <strong class="fs-6 text-dark">{{ $mockTest->total_marks }}</strong>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-3 rounded-3 bg-light border">
                                <i class="fa-solid fa-trophy fa-2x text-success mb-1 d-block"></i>
                                <div class="text-muted small" style="font-size: 0.72rem; text-transform: uppercase;">Passing</div>
                                <strong class="fs-6 text-success">{{ $mockTest->passing_percentage }}%</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chapter-wise Multiple Tests in this Package (Point 1 from handwritten note) -->
                @if($mockTest->chapters->isNotEmpty())
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white" id="chaptersSection">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5">
                                    <i class="fa-solid fa-layer-group text-primary me-2"></i>Included Chapter Tests ({{ $mockTest->chapters->count() }})
                                </h5>
                                <div class="text-muted small">Purchasing this series unlocks all chapter tests below:</div>
                            </div>
                            <span class="badge {{ $isUnlocked ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' }} px-2.5 py-1.5 rounded-pill small">
                                <i class="fa-solid {{ $isUnlocked ? 'fa-lock-open' : 'fa-lock' }} me-1"></i>
                                {{ $isUnlocked ? 'All Chapters Unlocked' : 'Package Unlocks All Tests' }}
                            </span>
                        </div>

                        <div class="list-group list-group-flush border rounded-3 overflow-hidden">
                            @foreach($mockTest->chapters as $ch)
                                <div class="list-group-item p-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge bg-primary text-white rounded-pill px-2.5 py-2 fs-6 fw-bold">
                                            Ch. {{ $ch->chapter_no }}
                                        </span>
                                        <div>
                                            <div class="fw-bold text-dark fs-6">{{ $ch->title }}</div>
                                            <div class="small text-muted d-flex align-items-center gap-2 flex-wrap">
                                                <span><i class="fa-regular fa-clock text-primary me-1"></i>{{ $ch->duration_minutes }} Mins</span>
                                                <span>&bull;</span>
                                                <span><i class="fa-solid fa-clipboard-question text-info me-1"></i>{{ $ch->questions->count() }} MCQs</span>
                                                <span>&bull;</span>
                                                <span>Pass: {{ $ch->passing_percentage }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        @if($isUnlocked)
                                            <a href="{{ route('mock-tests.start', $ch->id) }}" class="btn btn-success btn-sm rounded-pill px-3 fw-bold shadow-sm text-nowrap">
                                                <i class="fa-solid fa-play me-1"></i> Start Chapter {{ $ch->chapter_no }}
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold text-nowrap" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                                                <i class="fa-solid fa-lock me-1 text-warning"></i> Locked
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Rules & Instructions -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h5 class="fw-bold text-dark mb-3 fs-6 fs-md-5">
                        <i class="fa-solid fa-shield-halved text-primary me-2"></i>Test Guidelines &amp; Instructions
                    </h5>
                    
                    @if($mockTest->instructions)
                        <div class="p-3 rounded-3 bg-light border mb-3 small text-muted">
                            {!! nl2br(e($mockTest->instructions)) !!}
                        </div>
                    @endif

                    <div class="row g-3 small">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-2.5">
                                <i class="fa-solid fa-circle-check text-success mt-1"></i>
                                <div>
                                    <strong class="text-dark">No Login Required:</strong> Anyone can take free and unlocked tests instantly without registration.
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-2.5">
                                <i class="fa-solid fa-stopwatch text-danger mt-1"></i>
                                <div>
                                    <strong class="text-dark">Automated Timer:</strong> The countdown timer starts automatically and will submit responses when time expires.
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-2.5">
                                <i class="fa-solid fa-square-poll-vertical text-info mt-1"></i>
                                <div>
                                    <strong class="text-dark">Instant Scorecard:</strong> Immediate result breakdown with correct answers and explanations after submission.
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-2.5">
                                <i class="fa-solid fa-mobile-screen-button text-warning mt-1"></i>
                                <div>
                                    <strong class="text-dark">Mobile Responsive:</strong> Fully optimized for smartphones, tablets, laptops, and desktop browsers.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Previous Attempts (if logged in student) -->
                @if(isset($attempts) && $attempts->isNotEmpty())
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <h5 class="fw-bold text-dark mb-3 fs-6 fs-md-5">
                            <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Your Previous Attempts
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Attempt #</th>
                                        <th>Score</th>
                                        <th>Percentage</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attempts as $att)
                                        <tr>
                                            <td class="fw-bold">#{{ $att->attempt_number }}</td>
                                            <td class="font-monospace fw-bold">{{ $att->score }} / {{ $mockTest->total_marks }}</td>
                                            <td class="font-monospace">{{ $att->percentage }}%</td>
                                            <td>
                                                <span class="badge {{ $att->is_passed ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $att->is_passed ? 'PASSED' : 'FAILED' }}
                                                </span>
                                            </td>
                                            <td class="text-muted">{{ $att->created_at->format('d M Y, h:i A') }}</td>
                                            <td>
                                                <a href="{{ route('mock-tests.result', $att->id) }}" class="btn btn-outline-primary btn-sm py-1 px-2.5 rounded-pill">
                                                    View Result
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Pricing & Action Card -->
            <div class="col-12 col-lg-4 order-1 order-lg-2">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white position-sticky" style="top: 90px; border: 1.5px solid #e2e8f0 !important;">
                    <div class="text-center pb-3 border-bottom mb-3">
                        <span class="small text-muted text-uppercase fw-bold" style="font-size: 0.70rem;">Exam Pricing</span>
                        <div class="mt-2">
                            @if($mockTest->isFree())
                                <h2 class="display-6 fw-bold text-success mb-0">FREE</h2>
                                <div class="text-muted small">No payment required &bull; Open for all</div>
                            @else
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <h2 class="display-6 fw-bold text-primary mb-0">₹{{ number_format($mockTest->price, 2) }}</h2>
                                </div>
                                <div class="text-muted small">One-time payment &bull; Instant full access</div>
                            @endif
                        </div>
                    </div>

                    <!-- Unlocked status or CTA -->
                    @if($isUnlocked)
                        <div class="alert alert-success d-flex align-items-center gap-2 py-2 px-3 small border-0 mb-3 rounded-3">
                            <i class="fa-solid fa-circle-check text-success fs-5"></i>
                            <div><strong>Access Granted!</strong> This mock test is unlocked and ready.</div>
                        </div>

                        @if($mockTest->chapters->isNotEmpty())
                            <a href="#chaptersSection" class="btn btn-success btn-lg w-100 py-3 rounded-3 fw-bold shadow d-flex align-items-center justify-content-center gap-2">
                                <i class="fa-solid fa-list-ol"></i> Select Chapter to Start
                            </a>
                        @else
                            <a href="{{ route('mock-tests.start', $mockTest->id) }}" class="btn btn-success btn-lg w-100 py-3 rounded-3 fw-bold shadow d-flex align-items-center justify-content-center gap-2">
                                <i class="fa-solid fa-play"></i> Start Mock Test Now
                            </a>
                        @endif
                    @else
                        <!-- Paid Test Checkout CTA -->
                        <div class="alert alert-primary py-2 px-3 small border-0 mb-3 rounded-3">
                            <i class="fa-solid fa-bolt me-1"></i> <strong>Instant Test Access:</strong> Pay securely with UPI, QR, or Card and start your test immediately.
                        </div>

                        <button type="button" class="btn btn-primary btn-lg w-100 py-3 rounded-3 fw-bold shadow d-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                            <i class="fa-solid fa-cart-shopping"></i> Buy &amp; Start Test — ₹{{ number_format($mockTest->price, 2) }}
                        </button>
                    @endif

                    <!-- Free Test Guest Start Form (if free & not logged in) -->
                    @if($mockTest->isFree() && !auth()->check())
                        <div class="mt-3">
                            <button type="button" class="btn btn-outline-success w-100 py-2 rounded-3 fw-semibold small" data-bs-toggle="modal" data-bs-target="#guestStartModal">
                                <i class="fa-solid fa-user-pen me-1"></i> Enter Your Name for Scorecard
                            </button>
                        </div>
                    @endif

                    <!-- Security Badge -->
                    <div class="mt-3 text-center">
                        <span class="text-muted small" style="font-size: 0.72rem;">
                            <i class="fa-solid fa-lock text-success me-1"></i> 100% Safe 256-bit Secure Exam Engine
                        </span>
                    </div>

                    <hr class="my-3">

                    <!-- Quick Highlights -->
                    <div class="small">
                        <div class="d-flex justify-content-between py-1 border-bottom border-light">
                            <span class="text-muted">Questions</span>
                            <strong class="text-dark">{{ $mockTest->questions->count() }} MCQs</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-light">
                            <span class="text-muted">Duration</span>
                            <strong class="text-dark">{{ $mockTest->duration_minutes }} Minutes</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-light">
                            <span class="text-muted">Total Marks</span>
                            <strong class="text-dark">{{ $mockTest->total_marks }}</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Pass Criteria</span>
                            <strong class="text-success">{{ $mockTest->passing_percentage }}% Score</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 1. RAZORPAY CHECKOUT MODAL (For Paid Mock Test) -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white border-0 py-3 px-4">
                <h5 class="modal-title fw-bold" id="checkoutModalLabel">
                    <i class="fa-solid fa-stopwatch-20 me-2 text-warning"></i> Unlock Mock Test
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Order Summary Mini Card -->
                <div class="p-3 bg-light rounded-3 border mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold text-dark text-truncate pe-2">{{ $mockTest->title }}</span>
                        <span class="fs-5 fw-bold text-primary font-monospace">₹{{ number_format($mockTest->price, 2) }}</span>
                    </div>
                    <div class="text-muted small">
                        <i class="fa-regular fa-clock me-1 text-primary"></i>{{ $mockTest->duration_minutes }} Mins &bull; {{ $mockTest->questions->count() }} MCQs
                    </div>
                </div>

                <div id="checkoutAlert" class="alert alert-danger d-none py-2 px-3 small rounded-3"></div>

                <form id="checkoutForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Your Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control rounded-3" 
                               value="{{ auth()->check() ? auth()->user()->name : '' }}" 
                               placeholder="e.g. Rahul Kumar" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-bold text-dark">Mobile Number <span class="text-danger">*</span></label>
                            <input type="tel" name="customer_mobile" class="form-control rounded-3" 
                                   value="{{ $student?->mobile ?? '' }}" 
                                   placeholder="10-digit mobile" maxlength="10" pattern="[0-9]{10}" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-bold text-dark">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="customer_email" class="form-control rounded-3" 
                                   value="{{ auth()->check() ? auth()->user()->email : '' }}" 
                                   placeholder="name@example.com" required>
                        </div>
                    </div>

                    <div class="p-2.5 rounded-3 bg-primary-subtle text-primary small mb-3">
                        <i class="fa-solid fa-circle-info me-1"></i> Instant access will unlock immediately upon successful payment.
                    </div>

                    <button type="submit" id="payBtn" class="btn btn-primary btn-lg w-100 py-2.5 rounded-3 fw-bold shadow">
                        <span id="payBtnText">Pay ₹{{ number_format($mockTest->price, 2) }} &amp; Start Test</span>
                        <span id="paySpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status"></span>
                    </button>
                </form>
            </div>
            <div class="modal-footer bg-light border-0 py-2 px-4 justify-content-center">
                <span class="text-muted small" style="font-size: 0.72rem;">
                    <i class="fa-solid fa-shield-halved text-success me-1"></i> Secured by Razorpay UPI &bull; QR Code &bull; Cards &bull; NetBanking
                </span>
            </div>
        </div>
    </div>
</div>

<!-- 2. GUEST START MODAL (For Free Mock Test) -->
<div class="modal fade" id="guestStartModal" tabindex="-1" aria-labelledby="guestStartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-success text-white border-0 py-3 px-4">
                <h5 class="modal-title fw-bold" id="guestStartModalLabel">
                    <i class="fa-solid fa-graduation-cap me-2"></i> Candidate Details for Scorecard
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-3">Please enter your name so it appears accurately on your performance scorecard and certificate.</p>
                
                <form method="POST" action="{{ route('mock-tests.guest-start', $mockTest->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Candidate Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control rounded-3" placeholder="e.g. Rahul Sharma" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-bold text-dark">Mobile Number <span class="text-danger">*</span></label>
                            <input type="tel" name="customer_mobile" class="form-control rounded-3" placeholder="10-digit mobile" maxlength="10" pattern="[0-9]{10}" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-bold text-dark">Email (Optional)</label>
                            <input type="email" name="customer_email" class="form-control rounded-3" placeholder="name@example.com">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 py-2.5 rounded-3 fw-bold shadow">
                        <i class="fa-solid fa-play me-1"></i> Begin Test Now
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Razorpay Checkout Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('checkoutForm');
    const payBtn = document.getElementById('payBtn');
    const payBtnText = document.getElementById('payBtnText');
    const paySpinner = document.getElementById('paySpinner');
    const alertBox = document.getElementById('checkoutAlert');

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            alertBox.classList.add('d-none');
            payBtn.disabled = true;
            payBtnText.textContent = 'Processing Order...';
            paySpinner.classList.remove('d-none');

            const formData = new FormData(form);

            fetch("{{ route('mock-tests.checkout.initiate', $mockTest->id) }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Unable to initiate checkout.');
                }

                if (data.is_free && data.redirect_url) {
                    window.location.href = data.redirect_url;
                    return;
                }

                // If Sandbox auto-verify
                if (data.is_sandbox && (!data.key_id || data.key_id.includes('sandbox'))) {
                    handlePaymentSuccess({
                        purchase_id: data.purchase_id,
                        razorpay_order_id: data.order_id,
                        razorpay_payment_id: 'pay_sandbox_' + Math.random().toString(36).substring(7),
                        razorpay_signature: 'sandbox_bypass_signature'
                    });
                    return;
                }

                // Launch Real Razorpay Modal
                const options = {
                    key: data.key_id,
                    amount: data.amount_paise,
                    currency: data.currency,
                    name: "{{ $instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE' }}",
                    description: "Mock Test: " + data.test_title,
                    order_id: data.order_id,
                    prefill: {
                        name: data.customer_name,
                        email: data.customer_email,
                        contact: data.customer_mobile
                    },
                    theme: {
                        color: "#0b1530"
                    },
                    handler: function(response) {
                        handlePaymentSuccess({
                            purchase_id: data.purchase_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_signature: response.razorpay_signature
                        });
                    },
                    modal: {
                        ondismiss: function() {
                            resetPayBtn();
                        }
                    }
                };

                const rzp = new Razorpay(options);
                rzp.open();
            })
            .catch(err => {
                alertBox.textContent = err.message || 'An error occurred during checkout.';
                alertBox.classList.remove('d-none');
                resetPayBtn();
            });
        });
    }

    function handlePaymentSuccess(payload) {
        payBtnText.textContent = 'Verifying & Unlocking Test...';

        fetch("{{ route('mock-tests.checkout.verify', $mockTest->id) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(resData => {
            if (resData.success && resData.redirect_url) {
                window.location.href = resData.redirect_url;
            } else {
                throw new Error(resData.message || 'Verification failed.');
            }
        })
        .catch(err => {
            alertBox.textContent = err.message || 'Payment verification failed.';
            alertBox.classList.remove('d-none');
            resetPayBtn();
        });
    }

    function resetPayBtn() {
        if (payBtn) {
            payBtn.disabled = false;
            payBtnText.textContent = "Pay ₹{{ number_format($mockTest->price, 2) }} & Start Test";
            paySpinner.classList.add('d-none');
        }
    }
});
</script>
@endsection
