@extends('layouts.admin')

@section('title', 'Manage Chapters - ' . $mockTest->title)

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-layer-group text-primary me-2"></i>Chapters & Sub-Tests
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.mock-tests.index') }}">Mock Tests</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($mockTest->title, 35) }}</li>
                    <li class="breadcrumb-item active" aria-current="page">Chapters</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.mock-tests.index') }}" class="btn btn-outline-secondary rounded-2">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to All Mock Tests
            </a>
            <a href="{{ route('mock-tests.show', $mockTest->id) }}" target="_blank" class="btn btn-outline-primary rounded-2">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Page
            </a>
        </div>
    </div>

    <!-- Parent Mock Test Overview Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light bg-opacity-50">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    @if($mockTest->thumbnail_url)
                        <img src="{{ $mockTest->thumbnail_url }}" alt="Cover" class="rounded-3 border shadow-sm" style="width: 100px; height: 65px; object-fit: cover;">
                    @else
                        <div class="rounded-3 border bg-white d-flex align-items-center justify-content-center text-primary shadow-sm" style="width: 100px; height: 65px;">
                            <i class="fa-solid fa-clipboard-question fa-2x"></i>
                        </div>
                    @endif
                </div>
                <div class="col">
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <h5 class="fw-bold text-dark mb-0">{{ $mockTest->title }}</h5>
                        @if($mockTest->isFree())
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2">Free Series</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2">₹{{ number_format($mockTest->price, 2) }}</span>
                        @endif
                        @if($mockTest->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Draft</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-0">
                        @if($mockTest->course) Course: <strong>{{ $mockTest->course->course_name }}</strong> &bull; @endif
                        Total Chapters: <strong>{{ $chapters->count() }}</strong> &bull;
                        Total Questions: <strong>{{ $mockTest->totalQuestionsCount() }}</strong>
                    </p>
                </div>
                <div class="col-12 col-md-auto text-md-end">
                    <button type="button" class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#addChapterModal">
                        <i class="fa-solid fa-plus-circle me-1"></i> Add New Chapter Test
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Chapters Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-list-ol text-primary me-2"></i>Chapters / Multiple Tests in this Package
            </h6>
            <span class="text-muted small">Candidates unlock all chapters when purchasing this package</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th class="ps-3" style="width: 90px;">Chapter #</th>
                        <th>Chapter / Test Title</th>
                        <th>Duration</th>
                        <th>Passing %</th>
                        <th>Questions</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($chapters as $ch)
                    <tr>
                        <td class="ps-3">
                            <span class="badge bg-primary text-white rounded-pill px-3 py-1 fs-6">
                                Ch. {{ $ch->chapter_no }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($ch->thumbnail_image)
                                    <img src="{{ asset($ch->thumbnail_image) }}" alt="Thumbnail" class="rounded border" style="width: 48px; height: 32px; object-fit: cover;">
                                @endif
                                <div>
                                    <div class="fw-bold text-dark fs-6">{{ $ch->title }}</div>
                                    @if($ch->description)
                                        <div class="small text-muted">{{ Str::limit($ch->description, 60) }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="fw-semibold text-dark"><i class="fa-regular fa-clock text-primary me-1"></i>{{ $ch->duration_minutes }} Mins</span>
                        </td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $ch->passing_percentage }}%</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border px-2 py-1">
                                <i class="fa-solid fa-circle-question text-info me-1"></i>{{ $ch->questions_count }} Questions
                            </span>
                        </td>
                        <td>
                            @if($ch->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.mock-tests.questions', $ch->id) }}" class="btn btn-sm btn-outline-primary" title="Manage MCQs">
                                    <i class="fa-solid fa-list-check me-1"></i> Questions ({{ $ch->questions_count }})
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editChapterModal{{ $ch->id }}" title="Edit Chapter">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="{{ route('admin.mock-tests.chapters.destroy', [$mockTest->id, $ch->id]) }}" method="POST" onsubmit="return confirm('Delete Chapter {{ $ch->chapter_no }}: {{ $ch->title }}?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Chapter">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Edit Chapter Modal -->
                            <div class="modal fade text-start" id="editChapterModal{{ $ch->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <form action="{{ route('admin.mock-tests.chapters.update', [$mockTest->id, $ch->id]) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header border-bottom">
                                                <h6 class="modal-title fw-bold text-dark">
                                                    <i class="fa-solid fa-pen text-primary me-2"></i>Edit Chapter #{{ $ch->chapter_no }}
                                                </h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Chapter Number <span class="text-danger">*</span></label>
                                                    <input type="number" name="chapter_no" class="form-control" value="{{ old('chapter_no', $ch->chapter_no) }}" min="1" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Chapter / Test Title <span class="text-danger">*</span></label>
                                                    <input type="text" name="title" class="form-control" value="{{ old('title', $ch->title) }}" required>
                                                </div>
                                                <div class="row g-2 mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label fw-semibold">Duration (Mins) <span class="text-danger">*</span></label>
                                                        <input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $ch->duration_minutes) }}" min="1" max="300" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label fw-semibold">Passing % <span class="text-danger">*</span></label>
                                                        <input type="number" name="passing_percentage" class="form-control" value="{{ old('passing_percentage', $ch->passing_percentage) }}" min="1" max="100" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="1" {{ old('status', $ch->status) ? 'selected' : '' }}>Active</option>
                                                        <option value="0" {{ !old('status', $ch->status) ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Cover / Thumbnail (Optional)</label>
                                                    <input type="file" name="thumbnail" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                                                    @if($ch->thumbnail_image)
                                                        <div class="small text-muted mt-1">Current: <a href="{{ asset($ch->thumbnail_image) }}" target="_blank">View image</a></div>
                                                    @endif
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label fw-semibold">Brief Topic Summary</label>
                                                    <textarea name="description" rows="2" class="form-control" placeholder="What concepts are covered in this chapter test...">{{ old('description', $ch->description) }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-top bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary fw-bold">Update Chapter</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-layer-group fa-3x mb-3 text-secondary opacity-50 d-block"></i>
                            <h6 class="fw-bold text-dark">No Chapters Added Yet</h6>
                            <p class="small text-muted mb-3">You can divide this mock test into multiple chapter-wise tests (e.g. Chapter 1, Chapter 2, Final Practice).</p>
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addChapterModal">
                                <i class="fa-solid fa-plus-circle me-1"></i> Add First Chapter
                            </button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Chapter Modal -->
<div class="modal fade" id="addChapterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.mock-tests.chapters.store', $mockTest->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom">
                    <h6 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-plus-circle text-primary me-2"></i>Add Chapter / Sub-Test
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Chapter Number <span class="text-danger">*</span></label>
                        <input type="number" name="chapter_no" class="form-control" value="{{ old('chapter_no', $chapters->count() + 1) }}" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Chapter / Test Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Chapter 1: Fundamentals & Hardware" value="{{ old('title') }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Duration (Mins) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $mockTest->duration_minutes) }}" min="1" max="300" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Passing % <span class="text-danger">*</span></label>
                            <input type="number" name="passing_percentage" class="form-control" value="{{ old('passing_percentage', $mockTest->passing_percentage) }}" min="1" max="100" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive / Draft</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cover / Thumbnail (Optional)</label>
                        <input type="file" name="thumbnail" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                        <small class="text-muted">If left blank, inherits parent cover image.</small>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Brief Topic Summary (Optional)</label>
                        <textarea name="description" rows="2" class="form-control" placeholder="e.g. Covers CPU, Memory, Storage devices and I/O components..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold">
                        <i class="fa-solid fa-check me-1"></i> Save & Continue
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
