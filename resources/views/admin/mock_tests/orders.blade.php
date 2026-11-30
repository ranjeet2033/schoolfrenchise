@extends('layouts.admin')

@section('title', 'Mock Tests Orders & Revenue - Admin Panel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-1">
            <i class="fa-solid fa-receipt text-primary me-2"></i>Mock Tests Orders &amp; Revenue
        </h3>
        <p class="text-muted small mb-0">Track candidate purchases, online Razorpay transactions, guest & student access tokens.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.mock-tests.index') }}" class="btn btn-outline-secondary rounded-3 px-3 shadow-sm fw-semibold">
            <i class="fa-solid fa-clipboard-question me-1"></i> Manage Tests
        </a>
        <a href="{{ route('mock-tests.index') }}" target="_blank" class="btn btn-outline-primary rounded-3 px-3 shadow-sm fw-semibold">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Public Catalog
        </a>
    </div>
</div>

<!-- Revenue & Orders KPI Metrics -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 rounded-4 shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="p-3 bg-success bg-opacity-10 text-success rounded-3 fs-3">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </div>
                <div>
                    <span class="text-muted small">Total Revenue</span>
                    <h4 class="fw-bold mb-0 text-success">₹{{ number_format($totalRevenue, 2) }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 rounded-4 shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3 fs-3">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <span class="text-muted small">Completed Orders</span>
                    <h4 class="fw-bold mb-0 text-primary">{{ number_format($totalOrders) }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 rounded-4 shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="p-3 bg-info bg-opacity-10 text-info rounded-3 fs-3">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>
                <div>
                    <span class="text-muted small">Today's Revenue</span>
                    <h4 class="fw-bold mb-0 text-info">₹{{ number_format($todayRevenue, 2) }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 rounded-4 shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="p-3 bg-warning bg-opacity-10 text-warning-emphasis rounded-3 fs-3">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <span class="text-muted small">Today's Orders</span>
                    <h4 class="fw-bold mb-0 text-dark">{{ number_format($todayOrders) }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card border-0 rounded-4 shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.mock-tests.orders') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-search"></i></span>
                    <input type="text" name="q" value="{{ $search }}" class="form-control border-start-0 ps-0" placeholder="Search by customer name, mobile, email, order ID, Razorpay ID...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed (Paid)</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100 fw-semibold">Filter</button>
                @if(!empty($search) || !empty($status))
                    <a href="{{ route('admin.mock-tests.orders') }}" class="btn btn-outline-secondary" title="Reset Filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="card border-0 rounded-4 shadow-sm overflow-hidden">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="fa-solid fa-table-list text-primary me-2"></i>Orders Listing
        </h6>
        <span class="text-muted small">Total: <strong>{{ $orders->total() }}</strong> records</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th class="ps-3">ID & Date</th>
                    <th>Candidate / Customer</th>
                    <th>Mock Test / Series</th>
                    <th>Amount</th>
                    <th>Payment Details</th>
                    <th>Status</th>
                    <th class="pe-3">Access Token</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="ps-3">
                        <div class="fw-bold text-dark font-monospace">#{{ $order->id }}</div>
                        <div class="small text-muted">{{ $order->created_at->format('d M Y, h:i A') }}</div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark">{{ $order->customer_name ?: ($order->student?->full_name ?? 'Guest User') }}</div>
                        <div class="small text-muted">
                            <i class="fa-solid fa-phone me-1"></i>{{ $order->customer_mobile ?: ($order->student?->mobile_number ?? 'N/A') }}
                        </div>
                        @if($order->customer_email || $order->student?->email)
                            <div class="small text-muted">
                                <i class="fa-regular fa-envelope me-1"></i>{{ $order->customer_email ?: $order->student?->email }}
                            </div>
                        @endif
                        @if($order->student)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle mt-1 small">
                                Enrolled Student (Roll: {{ $order->student->roll_no }})
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border mt-1 small">Guest Candidate</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($order->mockTest && $order->mockTest->thumbnail_url)
                                <img src="{{ $order->mockTest->thumbnail_url }}" alt="Cover" class="rounded border" style="width: 48px; height: 32px; object-fit: cover;">
                            @endif
                            <div>
                                <div class="fw-bold text-dark">
                                    {{ $order->mockTest?->title ?? 'Test #' . $order->mock_test_id }}
                                </div>
                                @if($order->mockTest && $order->mockTest->chapters()->count() > 0)
                                    <span class="badge bg-info-subtle text-info border border-info-subtle small">
                                        <i class="fa-solid fa-layer-group me-1"></i>Series ({{ $order->mockTest->chapters()->count() }} Ch.)
                                    </span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="fw-bold text-success fs-6">
                            ₹{{ number_format($order->amount_paid, 2) }}
                        </div>
                    </td>
                    <td>
                        @if($order->payment_id)
                            <div class="small font-monospace text-dark fw-semibold">
                                <i class="fa-solid fa-hashtag text-muted me-1"></i>{{ $order->payment_id }}
                            </div>
                        @endif
                        @if($order->order_id)
                            <div class="small text-muted font-monospace">Order: {{ $order->order_id }}</div>
                        @endif
                    </td>
                    <td>
                        @if($order->status === 'completed')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                <i class="fa-solid fa-check-circle me-1"></i>Completed
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                <i class="fa-solid fa-clock me-1"></i>Pending
                            </span>
                        @endif
                    </td>
                    <td class="pe-3">
                        @if($order->access_token)
                            <span class="badge bg-light text-dark border font-monospace" title="{{ $order->access_token }}">
                                {{ Str::limit($order->access_token, 16) }}
                            </span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="fa-solid fa-receipt fa-3x mb-3 text-secondary opacity-50 d-block"></i>
                        <h6 class="fw-bold text-dark">No Orders Found</h6>
                        <p class="small text-muted mb-0">No mock test purchases match your search or filter criteria.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
