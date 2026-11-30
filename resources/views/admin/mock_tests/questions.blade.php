@extends('layouts.admin')

@section('title', 'Manage Questions - ' . $mockTest->title)

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-list-check text-primary me-2"></i>Question Bank for: {{ $mockTest->title }}
            </h4>
            <div class="text-muted small">
                <span>Duration: <strong>{{ $mockTest->duration_minutes }} Mins</strong></span>
                <span class="mx-2">•</span>
                <span>Pricing: <strong class="{{ $mockTest->isFree() ? 'text-success' : 'text-primary' }}">{{ $mockTest->isFree() ? 'Free' : '₹' . number_format($mockTest->price, 2) }}</strong></span>
                <span class="mx-2">•</span>
                <span>Total Questions: <strong>{{ $mockTest->questions->count() }}</strong></span>
                <span class="mx-2">•</span>
                <span>Total Marks: <strong>{{ $mockTest->total_marks }}</strong></span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary rounded-2 shadow-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                <i class="fa-solid fa-plus-circle me-1"></i> Add Question
            </button>
            @if($mockTest->parent_id)
                <a href="{{ route('admin.mock-tests.chapters', $mockTest->parent_id) }}" class="btn btn-outline-secondary rounded-2">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back to Chapters
                </a>
            @else
                <a href="{{ route('admin.mock-tests.index') }}" class="btn btn-outline-secondary rounded-2">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back to Mock Tests
                </a>
            @endif
        </div>
    </div>

    <!-- Questions List -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-circle-question text-info me-2"></i>Questions ({{ $mockTest->questions->count() }})
            </h6>
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                <i class="fa-solid fa-plus me-1"></i> New Question
            </button>
        </div>
        <div class="card-body p-0">
            @forelse($mockTest->questions as $index => $q)
                <div class="p-3 border-bottom {{ $loop->last ? 'border-0' : '' }} question-row">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="d-flex gap-2 align-items-baseline">
                            <span class="badge bg-primary rounded-pill font-monospace">Q{{ $index + 1 }}</span>
                            <h6 class="fw-bold mb-0 text-dark lh-base">{{ $q->question }}</h6>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <span class="badge bg-light text-dark border font-monospace">{{ $q->marks }} Mark{{ $q->marks > 1 ? 's' : '' }}</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" data-bs-toggle="modal" data-bs-target="#editQuestionModal{{ $q->id }}" title="Edit Question">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ route('admin.mock-tests.questions.destroy', [$mockTest->id, $q->id]) }}" method="POST" onsubmit="return confirm('Delete this question?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete Question">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- 4 Options Grid -->
                    <div class="row g-2 mt-1 ps-2 ps-sm-4">
                        <div class="col-md-6">
                            <div class="p-2 rounded border small {{ $q->correct_option === 'A' ? 'bg-success-subtle border-success text-success fw-bold' : 'bg-light text-dark' }}">
                                <span class="badge {{ $q->correct_option === 'A' ? 'bg-success' : 'bg-secondary' }} me-1">A</span>
                                {{ $q->option_a }}
                                @if($q->correct_option === 'A')
                                    <i class="fa-solid fa-check float-end mt-0.5"></i>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 rounded border small {{ $q->correct_option === 'B' ? 'bg-success-subtle border-success text-success fw-bold' : 'bg-light text-dark' }}">
                                <span class="badge {{ $q->correct_option === 'B' ? 'bg-success' : 'bg-secondary' }} me-1">B</span>
                                {{ $q->option_b }}
                                @if($q->correct_option === 'B')
                                    <i class="fa-solid fa-check float-end mt-0.5"></i>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 rounded border small {{ $q->correct_option === 'C' ? 'bg-success-subtle border-success text-success fw-bold' : 'bg-light text-dark' }}">
                                <span class="badge {{ $q->correct_option === 'C' ? 'bg-success' : 'bg-secondary' }} me-1">C</span>
                                {{ $q->option_c }}
                                @if($q->correct_option === 'C')
                                    <i class="fa-solid fa-check float-end mt-0.5"></i>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 rounded border small {{ $q->correct_option === 'D' ? 'bg-success-subtle border-success text-success fw-bold' : 'bg-light text-dark' }}">
                                <span class="badge {{ $q->correct_option === 'D' ? 'bg-success' : 'bg-secondary' }} me-1">D</span>
                                {{ $q->option_d }}
                                @if($q->correct_option === 'D')
                                    <i class="fa-solid fa-check float-end mt-0.5"></i>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($q->explanation)
                        <div class="mt-2 ps-4 small text-muted fst-italic">
                            <i class="fa-solid fa-circle-info text-info me-1"></i>Explanation: {{ $q->explanation }}
                        </div>
                    @endif
                </div>

                <!-- Modal: Edit Question -->
                <div class="modal fade" id="editQuestionModal{{ $q->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <form action="{{ route('admin.mock-tests.questions.update', [$mockTest->id, $q->id]) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header border-bottom py-3">
                                    <h5 class="modal-title fw-bold text-dark">
                                        <i class="fa-solid fa-pen text-primary me-2"></i>Edit Question #{{ $index + 1 }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Question Text <span class="text-danger">*</span></label>
                                        <textarea name="question" rows="3" class="form-control" required>{{ $q->question }}</textarea>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Option A <span class="text-danger">*</span></label>
                                            <input type="text" name="option_a" class="form-control" value="{{ $q->option_a }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Option B <span class="text-danger">*</span></label>
                                            <input type="text" name="option_b" class="form-control" value="{{ $q->option_b }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Option C <span class="text-danger">*</span></label>
                                            <input type="text" name="option_c" class="form-control" value="{{ $q->option_c }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Option D <span class="text-danger">*</span></label>
                                            <input type="text" name="option_d" class="form-control" value="{{ $q->option_d }}" required>
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Correct Answer <span class="text-danger">*</span></label>
                                            <select name="correct_option" class="form-select fw-bold text-success" required>
                                                <option value="A" {{ $q->correct_option === 'A' ? 'selected' : '' }}>Option A</option>
                                                <option value="B" {{ $q->correct_option === 'B' ? 'selected' : '' }}>Option B</option>
                                                <option value="C" {{ $q->correct_option === 'C' ? 'selected' : '' }}>Option C</option>
                                                <option value="D" {{ $q->correct_option === 'D' ? 'selected' : '' }}>Option D</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Marks Allocated <span class="text-danger">*</span></label>
                                            <input type="number" name="marks" class="form-control" value="{{ $q->marks }}" min="1" max="100" required>
                                        </div>
                                    </div>

                                    <div class="mb-0">
                                        <label class="form-label small fw-semibold">Answer Explanation (Optional)</label>
                                        <textarea name="explanation" rows="2" class="form-control" placeholder="Explain why the chosen option is correct...">{{ $q->explanation }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer border-top py-2.5">
                                    <button type="button" class="btn btn-secondary btn-sm rounded-2" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary btn-sm rounded-2 fw-bold">Update Question</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-circle-question fa-3x text-secondary opacity-50 mb-3 d-block"></i>
                    <h6 class="fw-bold">No questions added yet.</h6>
                    <p class="small text-muted mb-3">Start adding questions to this mock test using the button below.</p>
                    <button type="button" class="btn btn-primary btn-sm rounded-2 px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                        <i class="fa-solid fa-plus me-1"></i> Add First Question
                    </button>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal: Add New Question -->
<div class="modal fade" id="addQuestionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('admin.mock-tests.questions.store', $mockTest->id) }}" method="POST">
                @csrf
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-plus-circle text-primary me-2"></i>Add Question to Mock Test
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Question Text <span class="text-danger">*</span></label>
                        <textarea name="question" rows="3" class="form-control" placeholder="Type question here, e.g. What is the full form of CPU?" required></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Option A <span class="text-danger">*</span></label>
                            <input type="text" name="option_a" class="form-control" placeholder="First option" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Option B <span class="text-danger">*</span></label>
                            <input type="text" name="option_b" class="form-control" placeholder="Second option" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Option C <span class="text-danger">*</span></label>
                            <input type="text" name="option_c" class="form-control" placeholder="Third option" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Option D <span class="text-danger">*</span></label>
                            <input type="text" name="option_d" class="form-control" placeholder="Fourth option" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Correct Answer <span class="text-danger">*</span></label>
                            <select name="correct_option" class="form-select fw-bold text-success" required>
                                <option value="">-- Choose Correct Option --</option>
                                <option value="A">Option A</option>
                                <option value="B">Option B</option>
                                <option value="C">Option C</option>
                                <option value="D">Option D</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Marks Allocated <span class="text-danger">*</span></label>
                            <input type="number" name="marks" class="form-control" value="1" min="1" max="100" required>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Answer Explanation (Optional)</label>
                        <textarea name="explanation" rows="2" class="form-control" placeholder="Optional explanation of the answer shown to students after test completion..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top py-2.5">
                    <button type="button" class="btn btn-secondary btn-sm rounded-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-2 fw-bold">
                        <i class="fa-solid fa-check me-1"></i> Save Question
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
