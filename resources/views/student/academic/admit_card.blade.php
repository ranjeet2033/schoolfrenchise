@extends('layouts.student')

@section('title', 'Examination Hall Ticket - ' . ($student->full_name ?? 'Student'))

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('student.exams') }}" class="text-decoration-none">Exams</a></li>
                <li class="breadcrumb-item active" aria-current="page">Hall Ticket</li>
            </ol>
        </nav>
        <h2 class="h4 fw-bold mb-0 text-dark">
            <i class="fa-solid fa-id-card-clip text-primary me-2"></i>Official Examination Admit Card
        </h2>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('student.exams') }}" class="btn btn-outline-secondary btn-sm rounded-2 fw-semibold">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Exams
        </a>
        <button onclick="window.print()" class="btn btn-primary btn-sm rounded-2 fw-semibold">
            <i class="fa-solid fa-print me-1"></i> Print / Save A4 PDF
        </button>
    </div>
</div>

<div class="print-card-container pb-3">
    @include('partials.documents.admit_card_template', [
        'student'   => $student,
        'exam'      => $exam,
        'centre'    => $admitCard?->centre ?? $student->centre,
        'admitCard' => $admitCard ?? null,
        'admission' => $admission ?? null,
        'subjects'  => $exam?->course?->subjects ?? collect(),
        'isBatch'   => false,
    ])
</div>
@endsection
