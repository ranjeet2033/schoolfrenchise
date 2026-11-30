@extends('layouts.admin')

@section('title', 'Edit Mock Test: ' . $mockTest->title)

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit Mock Test
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.mock-tests.index') }}">Mock Tests</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit #{{ $mockTest->id }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.mock-tests.questions', $mockTest->id) }}" class="btn btn-outline-primary rounded-2 fw-semibold">
                <i class="fa-solid fa-list-check me-1"></i> Manage Questions ({{ $mockTest->questions()->count() }})
            </a>
            <a href="{{ route('admin.mock-tests.index') }}" class="btn btn-outline-secondary rounded-2">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to List
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="fa-solid fa-sliders text-primary me-2"></i>Edit Mock Test Parameters
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.mock-tests.update', $mockTest->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <!-- Title -->
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Mock Test Title / Package Name <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $mockTest->title) }}" required>
                            </div>

                            <!-- Course -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Course Tag (Optional - For Reference Only)</label>
                                <select name="course_id" class="form-select">
                                    <option value="">-- Open to All Students (No Course Restriction) --</option>
                                    @foreach($courses as $c)
                                        <option value="{{ $c->id }}" {{ old('course_id', $mockTest->course_id) == $c->id ? 'selected' : '' }}>
                                            {{ $c->course_name }} ({{ $c->course_code }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-1"><i class="fa-solid fa-circle-check text-success me-1"></i>Open to all students across all courses (Course tag is optional & purely informational).</small>
                            </div>

                            <!-- Thumbnail / Cover Image -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Cover / Thumbnail Image (Clickable)</label>
                                <input type="file" name="thumbnail" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                                @if($mockTest->thumbnail_url)
                                    <div class="mt-2 d-flex align-items-center gap-2">
                                        <img src="{{ $mockTest->thumbnail_url }}" alt="Cover" class="rounded border" style="width: 80px; height: 50px; object-fit: cover;">
                                        <span class="small text-muted">Current cover preview</span>
                                    </div>
                                @endif
                                <small class="text-muted">Upload to replace existing image. Recommended 16:9 or 4:3 (JPEG, PNG, WebP up to 3MB).</small>
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Test Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="1" {{ old('status', $mockTest->status) ? 'selected' : '' }}>Active (Visible to Students)</option>
                                    <option value="0" {{ !old('status', $mockTest->status) ? 'selected' : '' }}>Inactive / Draft</option>
                                </select>
                            </div>

                            <!-- Duration -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Duration (in Minutes) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $mockTest->duration_minutes) }}" min="1" max="300" required>
                                    <span class="input-group-text bg-light text-muted">Minutes</span>
                                </div>
                            </div>

                            <!-- Passing % -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Passing Percentage (%) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="passing_percentage" class="form-control" value="{{ old('passing_percentage', $mockTest->passing_percentage) }}" min="1" max="100" required>
                                    <span class="input-group-text bg-light text-muted">%</span>
                                </div>
                            </div>

                            <!-- Price (Free or Paid) -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Pricing / Fee (₹) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold">₹</span>
                                    <input type="number" step="0.01" name="price" class="form-control fw-bold" value="{{ old('price', $mockTest->price) }}" required>
                                </div>
                                <small class="text-success fw-semibold">Set <strong>0</strong> for Free / Unpaid test</small>
                            </div>

                            <!-- Initial Total Marks -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Total Marks</label>
                                <input type="number" name="total_marks" class="form-control" value="{{ old('total_marks', $mockTest->total_marks) }}" min="0">
                            </div>

                            <!-- Total Marks -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Total Marks (Recalculated automatically on question changes)</label>
                                <input type="number" name="total_marks" class="form-control" value="{{ old('total_marks', $mockTest->total_marks) }}" min="0">
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Short Description</label>
                                <textarea name="description" rows="2" class="form-control">{{ old('description', $mockTest->description) }}</textarea>
                            </div>

                            <!-- Instructions -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Exam Instructions</label>
                                <textarea name="instructions" rows="3" class="form-control">{{ old('instructions', $mockTest->instructions) }}</textarea>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.mock-tests.index') }}" class="btn btn-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold">
                                <i class="fa-solid fa-save me-1"></i> Update Mock Test
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
