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
        <div class="d-flex gap-2 flex-wrap">
            <button type="button" class="btn btn-success rounded-2 shadow-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#bulkImportModal">
                <i class="fa-solid fa-file-import me-1"></i> Bulk Import (CSV / Excel / Text)
            </button>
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

    @if(isset($errors) && $errors->has('bulk_import'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Bulk Import Error:</div>
            <div class="small">{{ $errors->first('bulk_import') }}</div>
        </div>
    @endif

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
                    <p class="small text-muted mb-3">Start adding questions manually or import hundreds of MCQs in one click.</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <button type="button" class="btn btn-success btn-sm rounded-2 px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#bulkImportModal">
                            <i class="fa-solid fa-file-import me-1"></i> Bulk Import Questions
                        </button>
                        <button type="button" class="btn btn-primary btn-sm rounded-2 px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                            <i class="fa-solid fa-plus me-1"></i> Add First Question
                        </button>
                    </div>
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

<!-- Modal: Bulk Import Questions (CSV / XLSX / Paste Text) -->
<div class="modal fade" id="bulkImportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form id="bulkImportForm" action="{{ route('admin.mock-tests.questions.bulk-import', $mockTest->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="import_mode" id="bulkImportMode" value="file">

                <div class="modal-header border-bottom py-3 bg-light">
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">
                            <i class="fa-solid fa-file-import text-success me-2"></i>Bulk Import Questions &amp; Answers
                        </h5>
                        <div class="small text-muted">Import 10 to 500+ MCQs together via Excel (.xlsx), CSV, or Copy-Paste Text</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <!-- Import Mode Tabs -->
                    <ul class="nav nav-pills mb-3 gap-2" id="bulkImportTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold px-3 py-2 rounded-3" id="tab-file-btn" data-bs-toggle="pill" data-bs-target="#tab-file-pane" type="button" role="tab" onclick="setBulkMode('file')">
                                <i class="fa-solid fa-file-excel me-1"></i> Upload Excel / CSV File
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold px-3 py-2 rounded-3" id="tab-text-btn" data-bs-toggle="pill" data-bs-target="#tab-text-pane" type="button" role="tab" onclick="setBulkMode('text')">
                                <i class="fa-solid fa-paste me-1"></i> Paste Questions Text (Word / ChatGPT)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content border rounded-3 p-3 bg-light bg-opacity-50">
                        <!-- Tab 1: File Upload -->
                        <div class="tab-pane fade show active" id="tab-file-pane" role="tabpanel">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3 border-bottom">
                                <div>
                                    <div class="fw-bold text-dark small">Step 1: Download Sample Template &amp; Fill Questions</div>
                                    <div class="text-muted small">Supports Hindi &amp; English (UTF-8). Columns: <code>question, option_a, option_b, option_c, option_d, correct_option, marks, explanation</code></div>
                                </div>
                                <a href="{{ route('admin.mock-tests.questions.sample-csv') }}" class="btn btn-sm btn-outline-success fw-semibold rounded-2">
                                    <i class="fa-solid fa-download me-1"></i> Download Sample CSV
                                </a>
                            </div>

                            <div class="mb-2">
                                <label class="form-label fw-semibold small">Step 2: Select <code>.csv</code> or <code>.xlsx</code> (Excel) File</label>
                                <input type="file" name="import_file" id="bulkImportFile" class="form-control" accept=".csv,.xlsx,.txt">
                                <small class="text-muted d-block mt-1">Max file size: 5MB. Valid values for <code>correct_option</code>: <code>A</code>, <code>B</code>, <code>C</code>, <code>D</code> (or <code>1/2/3/4</code>).</small>
                            </div>
                        </div>

                        <!-- Tab 2: Copy-Paste Text -->
                        <div class="tab-pane fade" id="tab-text-pane" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-lg-7">
                                    <label class="form-label fw-semibold small">Paste Questions Here (separate each question with a blank line)</label>
                                    <textarea name="raw_text" id="bulkRawText" rows="10" class="form-control font-monospace small" placeholder="1. What does CPU stand for?&#10;A) Central Power Unit&#10;B) Central Processing Unit&#10;C) Computer Personal Unit&#10;D) Control Processing Unit&#10;Answer: B&#10;Marks: 1&#10;Explanation: CPU is the brain of the computer."></textarea>
                                </div>
                                <div class="col-lg-5">
                                    <div class="p-3 bg-white border rounded-3 h-100 small">
                                        <div class="fw-bold text-primary mb-2"><i class="fa-solid fa-lightbulb me-1"></i>Supported Text Format</div>
                                        <pre class="bg-light p-2 rounded border mb-2 small text-dark" style="white-space: pre-wrap;">1. What does CPU stand for?
A) Central Power Unit
B) Central Processing Unit
C) Computer Personal Unit
D) Control Processing Unit
Answer: B
Marks: 1
Explanation: Brain of computer.</pre>
                                        <ul class="mb-0 ps-3 text-muted small">
                                            <li>Prefixes like <code>1.</code>, <code>Q1:</code>, <code>A)</code>, <code>A.</code>, <code>Answer:</code>, <code>Ans:</code> work automatically.</li>
                                            <li><code>Marks:</code> and <code>Explanation:</code> lines are optional.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Import Options -->
                    <div class="mt-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="replaceExistingSwitch" name="replace_existing" value="1">
                            <label class="form-check-label small fw-semibold text-dark" for="replaceExistingSwitch">
                                Replace existing questions in this test <span class="text-muted fw-normal">(off = append to existing questions)</span>
                            </label>
                        </div>

                        <button type="button" class="btn btn-outline-primary btn-sm fw-semibold rounded-2" onclick="previewBulkImport()">
                            <i class="fa-solid fa-eye me-1"></i> Preview &amp; Check Rows
                        </button>
                    </div>

                    <!-- Live Preview Output -->
                    <div id="bulkPreviewContainer" class="mt-3 d-none">
                        <div id="bulkPreviewStatus" class="alert py-2 px-3 small mb-2"></div>
                        <div id="bulkPreviewTableWrap" class="table-responsive border rounded-3 d-none" style="max-height: 260px;">
                            <table class="table table-sm table-bordered mb-0 small bg-white">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>#</th>
                                        <th>Question</th>
                                        <th>Options (A / B / C / D)</th>
                                        <th>Ans</th>
                                        <th>Marks</th>
                                    </tr>
                                </thead>
                                <tbody id="bulkPreviewTbody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top py-2.5 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-sm rounded-2 fw-bold px-3">
                        <i class="fa-solid fa-upload me-1"></i> Import Questions Now
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function setBulkMode(mode) {
    document.getElementById('bulkImportMode').value = mode;
    document.getElementById('bulkPreviewContainer').classList.add('d-none');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

async function previewBulkImport() {
    const mode = document.getElementById('bulkImportMode').value;
    const container = document.getElementById('bulkPreviewContainer');
    const statusBox = document.getElementById('bulkPreviewStatus');
    const tableWrap = document.getElementById('bulkPreviewTableWrap');
    const tbody = document.getElementById('bulkPreviewTbody');

    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('import_mode', mode);

    if (mode === 'file') {
        const fileInput = document.getElementById('bulkImportFile');
        if (!fileInput.files || !fileInput.files[0]) {
            container.classList.remove('d-none');
            tableWrap.classList.add('d-none');
            statusBox.className = 'alert alert-warning py-2 px-3 small mb-2';
            statusBox.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-1"></i> Please select a .csv or .xlsx file first.';
            return;
        }
        formData.append('import_file', fileInput.files[0]);
    } else {
        const rawText = document.getElementById('bulkRawText').value.trim();
        if (!rawText) {
            container.classList.remove('d-none');
            tableWrap.classList.add('d-none');
            statusBox.className = 'alert alert-warning py-2 px-3 small mb-2';
            statusBox.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-1"></i> Please paste questions text first.';
            return;
        }
        formData.append('raw_text', rawText);
    }

    container.classList.remove('d-none');
    tableWrap.classList.add('d-none');
    statusBox.className = 'alert alert-info py-2 px-3 small mb-2';
    statusBox.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Validating rows...';

    try {
        const response = await fetch('{{ route("admin.mock-tests.questions.bulk-preview", $mockTest->id) }}', {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: formData
        });
        const data = await response.json();

        if (data.errors && data.errors.length > 0) {
            statusBox.className = 'alert alert-danger py-2 px-3 small mb-2';
            statusBox.innerHTML = '<strong>Validation Errors Found:</strong><ul class="mb-0 mt-1 ps-3">'
                + data.errors.map(err => '<li>' + escapeHtml(err) + '</li>').join('')
                + '</ul>';
            return;
        }

        statusBox.className = 'alert alert-success py-2 px-3 small mb-2';
        statusBox.innerHTML = `<i class="fa-solid fa-circle-check me-1"></i> Ready to import <strong>${data.total_valid}</strong> valid question(s)! Click <strong>Import Questions Now</strong> to save.`;

        tbody.innerHTML = (data.preview_rows || []).map((q, idx) => `
            <tr>
                <td class="fw-bold">${idx + 1}</td>
                <td>${escapeHtml(q.question)}</td>
                <td>
                    <div><strong>A:</strong> ${escapeHtml(q.option_a)}</div>
                    <div><strong>B:</strong> ${escapeHtml(q.option_b)}</div>
                    <div><strong>C:</strong> ${escapeHtml(q.option_c)}</div>
                    <div><strong>D:</strong> ${escapeHtml(q.option_d)}</div>
                </td>
                <td><span class="badge bg-success">${escapeHtml(q.correct_option)}</span></td>
                <td>${escapeHtml(String(q.marks))}</td>
            </tr>
        `).join('');
        tableWrap.classList.remove('d-none');
    } catch (e) {
        statusBox.className = 'alert alert-danger py-2 px-3 small mb-2';
        statusBox.textContent = 'Preview failed. Please check your file format and try again.';
    }
}
</script>
@endsection
