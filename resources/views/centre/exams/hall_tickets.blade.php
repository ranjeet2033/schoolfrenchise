<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admit Cards - {{ $exam->exam_title ?? $exam->title }} (Centre: {{ $centre->centre_code }})</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background-color: #0f172a;
            margin: 0;
            padding: 18px 8px;
        }
        .no-print-bar {
            max-width: 204mm;
            margin: 0 auto 14px auto;
            padding: 10px 18px;
            background: #1e293b;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }
        @media screen and (max-width: 767px) {
            .no-print-bar {
                flex-direction: column;
                gap: 10px;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <div class="no-print no-print-bar text-white">
        <div class="small fw-semibold">
            <i class="fa-solid fa-id-card-clip text-warning me-2"></i>
            Examination Admit Cards &bull; <span class="font-monospace">{{ $centre->centre_code }}</span>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('centre.exams.hall-tickets.index') }}" class="btn btn-sm btn-outline-light">
                <i class="fa-solid fa-arrow-left me-1"></i> Back
            </a>
            <button onclick="window.print()" class="btn btn-sm btn-warning fw-bold text-dark px-3">
                <i class="fa-solid fa-print me-1"></i> Print / Save A4 PDF
            </button>
            <button type="button" onclick="closeWindow('{{ route('centre.exams.hall-tickets.index') }}')" class="btn btn-sm btn-outline-secondary text-white border-secondary">
                <i class="fa-solid fa-xmark me-1"></i> Close Window
            </button>
        </div>
    </div>

    @forelse($students as $student)
        @include('partials.documents.admit_card_template', [
            'student'   => $student,
            'exam'      => $exam,
            'centre'    => $centre,
            'admitCard' => null,
            'admission' => null,
            'subjects'  => $exam->course?->subjects ?? collect(),
            'isBatch'   => true,
        ])
    @empty
        <div class="text-center py-5 text-white">
            <h5>No eligible candidates found enrolled for this examination in your study centre.</h5>
        </div>
    @endforelse

    <script>
    function closeWindow(fallbackUrl) {
        try { window.close(); } catch (e) {}
        try { window.open('', '_self', ''); window.close(); } catch (e) {}
        setTimeout(function() {
            if (!window.closed) {
                if (window.history.length > 1) {
                    window.history.back();
                } else if (fallbackUrl) {
                    window.location.href = fallbackUrl;
                }
            }
        }, 150);
    }
    </script>
</body>
</html>
