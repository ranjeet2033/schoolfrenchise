@extends('layouts.admin')

@section('title', 'Create New Mock Test')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-plus-circle text-primary me-2"></i>Create New Mock Test
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.mock-tests.index') }}">Mock Tests</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create</li>
                </ol>
            </nav>
        </div>
        <div>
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
                        <i class="fa-solid fa-sliders text-primary me-2"></i>Mock Test Parameters & Settings
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.mock-tests.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3">
                            <!-- Title -->
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Mock Test Title / Package Name <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. CCC Full Syllabus Practice Mock Test #1 or Complete CCC Test Series" value="{{ old('title') }}" required>
                            </div>

                            <!-- Course -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Course Tag (Optional - For Reference Only)</label>
                                <select name="course_id" class="form-select">
                                    <option value="">-- Open to All Students (No Course Restriction) --</option>
                                    @foreach($courses as $c)
                                        <option value="{{ $c->id }}" {{ old('course_id') == $c->id ? 'selected' : '' }}>
                                             {{ $c->course_name }} ({{ $c->course_code }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-1"><i class="fa-solid fa-circle-check text-success me-1"></i>Open to all students across all courses (Course tag is optional & purely informational).</small>
                            </div>

                            <!-- Thumbnail / Cover Image -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Thumbnail / Cover Image (Clickable)</label>
                                <input type="file" name="thumbnail" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                                <small class="text-muted">Upload high-quality banner/cover image (JPEG, PNG, WebP up to 3MB). Displayed on cards & landing page.</small>
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Test Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active (Visible in Store & Portal)</option>
                                    <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Inactive / Draft</option>
                                </select>
                            </div>

                            <!-- Duration -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Duration (in Minutes) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="duration_minutes" class="form-control" placeholder="30" value="{{ old('duration_minutes', 30) }}" min="1" max="300" required>
                                    <span class="input-group-text bg-light text-muted">Minutes</span>
                                </div>
                                <small class="text-muted">Countdown timer will run for this duration</small>
                            </div>

                            <!-- Passing % -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Passing Percentage (%) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="passing_percentage" class="form-control" placeholder="40" value="{{ old('passing_percentage', 40) }}" min="1" max="100" required>
                                    <span class="input-group-text bg-light text-muted">%</span>
                                </div>
                            </div>

                            <!-- Price (Free or Paid) -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Pricing / Fee (₹) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold">₹</span>
                                    <input type="number" step="0.01" name="price" class="form-control fw-bold" placeholder="0.00" value="{{ old('price', '0.00') }}" required>
                                </div>
                                <small class="text-success fw-semibold">Set <strong>0</strong> for Free / Unpaid test</small>
                            </div>

                            <!-- Initial Total Marks -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Initial Total Marks (Auto-updates with questions)</label>
                                <input type="number" name="total_marks" class="form-control" value="{{ old('total_marks', 0) }}" min="0">
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Short Description</label>
                                <textarea name="description" rows="2" class="form-control" placeholder="Brief summary of what topics or modules are covered in this mock test...">{{ old('description') }}</textarea>
                            </div>

                            <!-- Instructions -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Exam Instructions (Displayed before student starts test)</label>
                                <textarea name="instructions" rows="3" class="form-control" placeholder="e.g. 1. All questions are mandatory.&#10;2. Each question carries 1 mark.&#10;3. No negative marking.">{{ old('instructions', "1. All questions are multiple choice (MCQs).\n2. Each question has 4 options with only one correct answer.\n3. The test will auto-submit when the countdown timer reaches zero.\n4. Do not refresh or close the browser window during the test.") }}</textarea>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.mock-tests.index') }}" class="btn btn-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold">
                                <i class="fa-solid fa-arrow-right me-1"></i> Save & Add Questions
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
