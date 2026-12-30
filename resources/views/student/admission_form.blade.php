@extends('layouts.student')

@section('title', 'My Admission Form - ' . ($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE'))

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-4 gap-2 no-print">
        <div>
            <h4 class="fw-bold mb-1 text-dark fs-5 fs-md-4">
                <i class="fa-solid fa-file-contract text-primary me-2"></i> Official Admission Form
            </h4>
            <div class="text-muted small">STUDENT ADMISSION ENROLMENT FORM &bull; Verified enrolment dossier</div>
        </div>
        <div class="d-flex gap-2 align-self-start align-self-sm-auto">
            <button onclick="window.print()" class="btn btn-primary rounded-2 px-3 py-2 btn-sm fw-bold">
                <i class="fa-solid fa-print me-1"></i> Print / PDF
            </button>
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary rounded-2 px-3 py-2 btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <!-- EMBEDDED ADMISSION FORM TEMPLATE WITH RESPONSIVE OVERFLOW PROTECTION -->
    <div class="admission-doc-scroll-wrapper w-100 overflow-x-auto pb-4" style="-webkit-overflow-scrolling: touch;">
        @include('partials.documents.admission_form_template', [
            'student'   => $student,
            'admission' => $admission ?? $student->admissions->first(),
            'centre'    => $student->centre,
            'course'    => $admission?->course ?? $student->course,
            'batch'     => $admission?->batch,
        ])
    </div>
</div>

<style>
@media screen and (max-width: 820px) {
    .admission-doc-scroll-wrapper {
        overflow-x: hidden !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
}
</style>
@endsection
