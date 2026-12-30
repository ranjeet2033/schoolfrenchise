@extends('layouts.student')

@section('title', $mockTest->title . ' - Mock Test Details')

@section('content')
<div class="container-fluid px-2 px-md-3 py-3 py-md-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-3 mb-md-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark fs-5 fs-md-4">
                <i class="fa-solid fa-clipboard-check text-primary me-2"></i>{{ $mockTest->title }}
            </h4>
            <div class="text-muted small">
                @if($mockTest->course)
                    <span>Course: <strong>{{ $mockTest->course->course_name }}</strong></span>
                    <span class="mx-1">•</span>
                @endif
                <span>Duration: <strong>{{ $mockTest->duration_minutes }} Mins</strong></span>
                <span class="mx-1">•</span>
                <span>Pricing: <strong class="{{ $mockTest->isFree() ? 'text-success' : 'text-primary' }}">{{ $mockTest->isFree() ? 'Free (₹0)' : '₹' . number_format($mockTest->price, 2) }}</strong></span>
            </div>
        </div>
        <div class="align-self-start align-self-sm-auto">
            <a href="{{ route('student.mock-tests.index') }}" class="btn btn-outline-secondary btn-sm py-2 px-3 rounded-2">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to All Tests
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 p-3 rounded-3 mb-3 mb-md-4 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check text-success fs-4"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center gap-2 p-3 rounded-3 mb-3 mb-md-4 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-exclamation text-danger fs-4"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <div class="row g-3 g-md-4">
        <!-- Left Column: Details & Instructions -->
        <div class="col-12 col-lg-8 order-2 order-lg-1">
            <!-- Test Parameters Card -->
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-3 mb-md-4 bg-white">
                <h5 class="fw-bold text-dark mb-3 fs-6 fs-md-5"><i class="fa-solid fa-circle-info text-primary me-2"></i>Test Overview</h5>
                <p class="text-muted small mb-3">{{ $mockTest->description ?: 'This online mock test helps prepare for official examinations with timed multiple-choice questions.' }}</p>

                <div class="row g-2 g-md-3 text-center my-1">
                    <div class="col-6 col-sm-3">
                        <div class="p-2.5 p-md-3 rounded-3 bg-light border">
                            <i class="fa-regular fa-clock fa-2x text-primary mb-1 d-block"></i>
                            <div class="small text-muted" style="font-size: 0.75rem;">Time Limit</div>
                            <strong class="fs-6 fs-md-5 text-dark">{{ $mockTest->duration_minutes }} Mins</strong>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-2.5 p-md-3 rounded-3 bg-light border">
                            <i class="fa-solid fa-list-ol fa-2x text-info mb-1 d-block"></i>
                            <div class="small text-muted" style="font-size: 0.75rem;">Questions</div>
                            <strong class="fs-6 fs-md-5 text-dark">{{ $mockTest->questions->count() }} MCQs</strong>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-2.5 p-md-3 rounded-3 bg-light border">
                            <i class="fa-solid fa-star fa-2x text-warning mb-1 d-block"></i>
                            <div class="small text-muted" style="font-size: 0.75rem;">Total Marks</div>
                            <strong class="fs-6 fs-md-5 text-dark">{{ $mockTest->total_marks }}</strong>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-2.5 p-md-3 rounded-3 bg-light border">
                            <i class="fa-solid fa-trophy fa-2x text-success mb-1 d-block"></i>
                            <div class="small text-muted" style="font-size: 0.75rem;">Passing</div>
                            <strong class="fs-6 fs-md-5 text-success">{{ $mockTest->passing_percentage }}%</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instructions Card -->
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-3 mb-md-4 bg-white">
                <h5 class="fw-bold text-dark mb-3 fs-6 fs-md-5"><i class="fa-solid fa-list-check text-warning me-2"></i>Exam Instructions</h5>
                <div class="alert alert-light border rounded-3 text-dark small p-3 mb-0" style="white-space: pre-line; line-height: 1.7;">
                    {{ $mockTest->instructions ?: "1. All questions are multiple choice (MCQs).\n2. Each question has 4 options with only one correct answer.\n3. The test will auto-submit when the countdown timer reaches zero.\n4. Do not refresh or close the browser window during the test." }}
                </div>
            </div>

            <!-- Past Attempts History (If any) -->
            @if($attempts->count() > 0)
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-3 mb-md-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-history text-primary me-2"></i>Your Previous Attempts ({{ $attempts->count() }})</h6>
                    </div>
                    <div class="table-responsive" style="-webkit-overflow-scrolling: touch;">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light small">
                                <tr>
                                    <th class="ps-3">Attempt #</th>
                                    <th>Score</th>
                                    <th>Percentage</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th class="text-end pe-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attempts as $att)
                                <tr>
                                    <td class="ps-3 fw-bold">#{{ $att->attempt_number }}</td>
                                    <td>
                                        <strong class="text-dark">{{ $att->score }}</strong> / {{ $mockTest->total_marks }}
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ number_format($att->percentage, 1) }}%</span>
                                    </td>
                                    <td>
                                        @if($att->is_passed)
                                            <span class="badge bg-success">Passed</span>
                                        @else
                                            <span class="badge bg-danger">Failed</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">
                                        {{ $att->completed_at ? $att->completed_at->format('d M Y, h:i A') : '—' }}
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('student.mock-tests.result', $att->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2.5">
                                            <i class="fa-solid fa-eye me-1"></i> Review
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

        <!-- Right Column: Action Box / Purchase / Start -->
        <div class="col-12 col-lg-4 order-1 order-lg-2">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 20px; z-index: 10;">
                <div class="p-3 p-md-4 text-center {{ $isPurchased ? 'bg-primary' : 'bg-dark' }} text-white">
                    <div class="mb-2">
                        <i class="fa-solid {{ $isPurchased ? 'fa-circle-check' : 'fa-lock' }} fa-3x"></i>
                    </div>
                    <h5 class="fw-bold mb-1 fs-6 fs-md-5">{{ $isPurchased ? 'Test Unlocked & Ready' : 'Access Required' }}</h5>
                    <div class="small opacity-75">
                        {{ $isPurchased ? 'You have full access to take this mock test.' : 'Unlock this assessment test to start practicing.' }}
                    </div>
                </div>

                <div class="card-body p-3 p-md-4 text-center">
                    @if($mockTest->isFree())
                        <div class="badge bg-success-subtle text-success fs-5 px-3 py-2 rounded-pill mb-3">
                            <i class="fa-solid fa-gift me-1"></i> 100% Free Test
                        </div>
                    @else
                        <div class="mb-3">
                            <span class="text-muted small d-block">Test Enrollment Fee:</span>
                            <span class="fs-2 fw-bold text-dark">₹{{ number_format($mockTest->price, 2) }}</span>
                            @if($isPurchased)
                                <div class="badge bg-success text-white mt-1"><i class="fa-solid fa-check me-1"></i>Purchased & Active</div>
                            @endif
                        </div>
                    @endif

                    @if($isPurchased)
                        <!-- Ready to Start Test -->
                        <a href="{{ route('student.mock-tests.start', $mockTest->id) }}" class="btn btn-primary w-100 py-3 fw-bold fs-6 rounded-3 shadow">
                            <i class="fa-solid fa-play me-2"></i> {{ $attempts->count() > 0 ? 'Start Another Attempt' : 'Start Test Now' }}
                        </a>
                        <small class="text-muted d-block mt-2">
                            <i class="fa-solid fa-clock me-1"></i> Timer begins immediately upon clicking.
                        </small>
                    @else
                        <!-- Need to Purchase via Razorpay -->
                        <button type="button" id="btnBuyMockTest" class="btn btn-warning w-100 py-3 fw-bold fs-6 rounded-3 shadow text-dark" style="background-color: #f59e0b; border-color: #f59e0b;">
                            <i class="fa-solid fa-lock me-1"></i> Pay ₹{{ number_format($mockTest->price, 2) }} to Unlock
                        </button>

                        <small class="text-muted d-block mt-3">
                            <i class="fa-solid fa-shield-halved text-success me-1"></i> 100% Secure Checkout via Razorpay UPI & Cards.
                        </small>

                        <!-- Hidden Razorpay Verification Form -->
                        <form id="rzpMockVerifyForm" action="{{ route('student.mock-tests.purchase.verify', $mockTest->id) }}" method="POST" class="d-none">
                            @csrf
                            <input type="hidden" name="order_id" id="rzp_order_id">
                            <input type="hidden" name="gateway_payment_id" id="rzp_payment_id">
                            <input type="hidden" name="gateway_signature" id="rzp_signature">
                        </form>

                        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
                        <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const btnBuy = document.getElementById('btnBuyMockTest');
                            if (!btnBuy) return;

                            btnBuy.addEventListener('click', async function () {
                                const originalHtml = btnBuy.innerHTML;
                                btnBuy.disabled = true;
                                btnBuy.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Preparing Checkout...';

                                try {
                                    const res = await fetch("{{ route('student.mock-tests.purchase.initiate', $mockTest->id) }}", {
                                        method: 'POST',
                                        headers: {
                                             'Content-Type': 'application/json',
                                             'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                             'Accept': 'application/json'
                                        }
                                    });

                                    const data = await res.json();

                                    if (data.redirect_url) {
                                        window.location.href = data.redirect_url;
                                        return;
                                    }

                                    if (!data.success || !data.order_id) {
                                        throw new Error(data.message || 'Failed to initialize payment gateway.');
                                    }

                                    // Open Razorpay Checkout
                                    const options = {
                                        key: data.key_id,
                                        amount: data.amount_paise,
                                        currency: data.currency || 'INR',
                                        name: "{{ addslashes($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE') }}",
                                        description: "Mock Test: {{ addslashes($mockTest->title) }}",
                                        image: "{{ $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png') }}",
                                        order_id: data.order_id,
                                        prefill: {
                                            name: "{{ addslashes($student->full_name) }}",
                                            contact: "{{ $student->mobile }}",
                                            email: "{{ $student->email ?? '' }}"
                                        },
                                        theme: {
                                            color: "#0284c7"
                                        },
                                        handler: function (response) {
                                            btnBuy.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Verifying Payment...';
                                            document.getElementById('rzp_order_id').value = response.razorpay_order_id || data.order_id;
                                            document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
                                            document.getElementById('rzp_signature').value = response.razorpay_signature;
                                            document.getElementById('rzpMockVerifyForm').submit();
                                        },
                                        modal: {
                                            ondismiss: function () {
                                                btnBuy.disabled = false;
                                                btnBuy.innerHTML = originalHtml;
                                            }
                                        }
                                    };

                                    const rzp = new Razorpay(options);
                                    rzp.open();
                                } catch (err) {
                                    alert('Error: ' + err.message);
                                    btnBuy.disabled = false;
                                    btnBuy.innerHTML = originalHtml;
                                }
                            });
                        });
                        </script>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
