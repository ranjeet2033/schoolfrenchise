@extends('layouts.admin')

@section('title', 'Online Mock Tests Management')

@section('content')
<div class="container-fluid p-0">
    <!-- Header with Action Buttons -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-clipboard-question text-primary me-2"></i>Online Mock Tests
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mock Tests</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.mock-tests.orders') }}" class="btn btn-outline-success rounded-2 shadow-sm fw-semibold">
                <i class="fa-solid fa-receipt me-1"></i> Orders & Revenue
            </a>
            <a href="{{ route('admin.mock-tests.create') }}" class="btn btn-primary rounded-2 shadow-sm fw-semibold">
                <i class="fa-solid fa-plus-circle me-1"></i> Create Mock Test / Series
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Total Mock Tests</div>
                        <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($stats['total']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary fs-4">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Free (Unpaid) Tests</div>
                        <div class="fs-4 fw-bold text-success mt-1">{{ number_format($stats['free']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-success-subtle text-success fs-4">
                        <i class="fa-solid fa-gift"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Paid Mock Tests</div>
                        <div class="fs-4 fw-bold text-warning-emphasis mt-1">{{ number_format($stats['paid']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-warning-subtle text-warning-emphasis fs-4">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Total Questions</div>
                        <div class="fs-4 fw-bold text-info mt-1">{{ number_format($stats['questions']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-info-subtle text-info fs-4">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.mock-tests.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by mock test title..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="course_id" class="form-select">
                        <option value="">All Courses</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->course_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select">
                        <option value="">All Types (Free & Paid)</option>
                        <option value="free" {{ request('type') == 'free' ? 'selected' : '' }}>Free (₹0)</option>
                        <option value="paid" {{ request('type') == 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100 fw-semibold">Filter</button>
                    @if(request()->anyFilled(['search', 'course_id', 'type']))
                        <a href="{{ route('admin.mock-tests.index') }}" class="btn btn-outline-secondary" title="Clear Filters"><i class="fa-solid fa-rotate-left"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Mock Tests Table -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-table-list text-primary me-2"></i>Mock Tests Listing
            </h6>
            <span class="text-muted small">Total: <strong>{{ $mockTests->total() }}</strong></span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th class="ps-3">Test Title</th>
                        <th>Associated Course</th>
                        <th>Duration</th>
                        <th>Questions & Marks</th>
                        <th>Pricing Type</th>
                        <th>Passing %</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mockTests as $test)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-3">
                                @if($test->thumbnail_url)
                                    <a href="{{ route('mock-tests.show', $test->id) }}" target="_blank" title="Click to view">
                                        <img src="{{ $test->thumbnail_url }}" alt="{{ $test->title }}" class="rounded border shadow-sm" style="width: 58px; height: 40px; object-fit: cover;">
                                    </a>
                                @else
                                    <div class="rounded border bg-light d-flex align-items-center justify-content-center text-secondary shadow-sm" style="width: 58px; height: 40px;">
                                        <i class="fa-solid fa-file-lines fa-lg"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-bold text-dark fs-6 d-flex align-items-center flex-wrap gap-1">
                                        <a href="{{ route('mock-tests.show', $test->id) }}" target="_blank" class="text-dark text-decoration-none hover-primary">
                                            {{ $test->title }}
                                        </a>
                                        @if($test->chapters_count > 0)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle small px-2">
                                                <i class="fa-solid fa-layer-group me-1"></i>{{ $test->chapters_count }} Chapters
                                            </span>
                                        @endif
                                    </div>
                                    <div class="small text-muted font-monospace">Slug: {{ $test->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($test->course)
                                <span class="badge bg-light text-dark border">{{ $test->course->course_name }}</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">General (All Courses)</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">
                                <i class="fa-regular fa-clock text-primary me-1"></i>{{ $test->duration_minutes }} Mins
                            </div>
                        </td>
                        <td>
                            <div>
                                <strong class="text-primary">{{ $test->totalQuestionsCount() }}</strong> Questions
                            </div>
                            <div class="small text-muted">Total: {{ $test->total_marks }} Marks</div>
                        </td>
                        <td>
                            @if($test->isFree())
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                    <i class="fa-solid fa-gift me-1"></i>Free / Unpaid
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 fs-6">
                                    ₹{{ number_format($test->price, 2) }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $test->passing_percentage }}%</span>
                        </td>
                        <td>
                            @if($test->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-flex justify-content-end gap-1 flex-wrap">
                                <a href="{{ route('admin.mock-tests.chapters', $test->id) }}" class="btn btn-sm btn-outline-info" title="Manage Chapters ({{ $test->chapters_count }})">
                                    <i class="fa-solid fa-layer-group me-1"></i> Chapters ({{ $test->chapters_count }})
                                </a>
                                <a href="{{ route('admin.mock-tests.questions', $test->id) }}" class="btn btn-sm btn-outline-primary" title="Manage Questions ({{ $test->questions_count }})">
                                    <i class="fa-solid fa-list-check me-1"></i> Questions ({{ $test->questions_count }})
                                </a>
                                <a href="{{ route('admin.mock-tests.attempts', $test->id) }}" class="btn btn-sm btn-outline-secondary" title="View Student Results">
                                    <i class="fa-solid fa-square-poll-vertical"></i>
                                </a>
                                <a href="{{ route('admin.mock-tests.edit', $test->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit Mock Test">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.mock-tests.destroy', $test->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this mock test, its chapters, and all questions?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-clipboard-question fa-3x mb-3 text-secondary opacity-50 d-block"></i>
                            <div class="fw-semibold">No mock tests found matching your criteria.</div>
                            <div class="small mt-1">Click "Create Mock Test" above to add your first test.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($mockTests->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $mockTests->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
