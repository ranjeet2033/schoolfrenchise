<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Franchise Affiliation Certificate - {{ $centre->centre_code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background-color: #0f172a;
            margin: 0;
            padding: 18px 8px;
        }
        .no-print-bar {
            max-width: 285mm;
            margin: 0 auto 14px auto;
            padding: 10px 18px;
            background: #1e293b;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }
        @media screen and (max-width: 991px) {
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
            <i class="fa-solid fa-certificate text-warning me-2"></i>
            Authorized Study Centre Certificate &bull; <span class="font-monospace">{{ $centre->centre_code }}</span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.centres.show', $centre) }}" class="btn btn-sm btn-outline-light">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Dossier
            </a>
            <button onclick="window.print()" class="btn btn-sm btn-warning fw-bold text-dark px-3">
                <i class="fa-solid fa-print me-1"></i> Print / Save A4 PDF
            </button>
        </div>
    </div>

    @include('partials.documents.centre_certificate_template', ['centre' => $centre])
</body>
</html>
