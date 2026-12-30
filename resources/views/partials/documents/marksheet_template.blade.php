@php
    $cert = $certificate ?? ($result->certificate ?? null);
    $res = $result ?? ($cert?->result ?? ($cert?->examResult ?? null));
    $ms = $marksheet ?? ($res?->marksheet ?? ($cert?->marksheet ?? null));
    $stu = $student ?? ($cert?->student ?? ($res?->student ?? null));
    $crs = $course ?? ($cert?->course ?? ($res?->course ?? ($stu?->course ?? null)));
    $cnt = $centre ?? ($cert?->centre ?? ($res?->centre ?? ($stu?->centre ?? null)));

    // Fallback student admission date
    $adm = $stu?->admissions?->first();
    $admDate = $adm?->admission_date 
        ? $adm->admission_date->format('d-m-Y') 
        : ($stu?->created_at ? $stu->created_at->format('d-m-Y') : date('d-m-Y'));

    $issueDate = $ms?->issue_date 
        ? $ms->issue_date->format('d-m-Y') 
        : ($cert?->issue_date ? $cert->issue_date->format('d-m-Y') : date('d-m-Y'));

    // Unique Verification URL and Real Vector SVG QR Code
    $qrUrl = $ms ? $ms->verification_url : ($cert ? $cert->verification_url : route('verify.certificate'));
    $qrSvg = \App\Services\QrCodeService::generateSvg($qrUrl, 120);

    // Dynamic Franchise Branding
    $franchiseName = $cnt?->centre_name ?? 'SKILL BHARAT COMPUTER INSTITUTE INSTITUTE';
    $franchiseAddress = $cnt?->address ?? (($cnt?->city ?? 'Sasbahana, Sheikhpura') . ', ' . ($cnt?->state?->name ?? 'Bihar'));
    $franchiseLogo = $cnt?->centre_logo_url ?? asset('images/skill-bharat-logo.png');
    $techEraLogo = $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png');
    $masterSeal = asset('images/skill-bharat-seal.png') . '?v=' . @filemtime(public_path('images/skill-bharat-seal.png'));
    $masterSignature = asset('images/deepak-kumar-signature.png') . '?v=' . @filemtime(public_path('images/deepak-kumar-signature.png'));
    $examControllerSignature = asset('images/exam-controller-signature.png') . '?v=' . @filemtime(public_path('images/exam-controller-signature.png'));
    $parentFoundation = 'SKILL BHARAT COMPUTER INSTITUTE';
    $cinNumber = 'U85499BR2026OPC090202';
    $regOffice = $instituteSettings['corporate_address'] ?? 'Sasbahana, Sheikhpura, Bihar - 801105';
    $helplinePhone = $instituteSettings['contact_phone'] ?? '9162384660';
    $officialEmail = $instituteSettings['official_email'] ?? 'info@skillbharatcomputer.com';
    $websiteUrl = $instituteSettings['website'] ?? 'www.skillbharatcomputer.com';

    // Subject Breakdown Collection
    $subjectsList = [];
    if ($res && $res->subjectResults && $res->subjectResults->isNotEmpty()) {
        foreach ($res->subjectResults as $idx => $sr) {
            $subjectsList[] = [
                'sl'       => $idx + 1,
                'name'     => $sr->subject->subject_name ?? ('Module ' . ($idx + 1)),
                'max'      => (int) ($sr->max_marks ?: 100),
                'obtained' => (float) $sr->total_obtained,
            ];
        }
    } elseif ($crs && $crs->subjects && $crs->subjects->isNotEmpty()) {
        foreach ($crs->subjects as $idx => $cs) {
            $subjectsList[] = [
                'sl'       => $idx + 1,
                'name'     => $cs->subject_name,
                'max'      => (int) ($cs->total_max ?: 100),
                'obtained' => (float) round((($cs->total_max ?: 100) * ($res->percentage ?? 75)) / 100),
            ];
        }
    } else {
        // Standard Course Modules Fallback for preview
        $defaultModules = [
            'Computer Fundamentals & Basic Hardware Concepts' => 50,
            'MS Office Tools Windows File & Folder Management' => 50,
            'Internet, Email & HTML-Based Web Designing' => 50,
            'Tally ERP with GST & Inventory Management' => 50,
            'Manual Accounting, Payroll & Basic Taxation' => 50,
            'Graphic- Photoshop, CorelDRAW & PageMaker' => 50,
            'Database Management MySQL, MS Access & PHP' => 50,
            'Software Installation, Antivirus & System Utilities' => 50,
            'Final Practical Exam, Viva & Internal Assessment' => 100,
        ];
        $i = 1;
        $pct = $res->percentage ?? 77.4;
        foreach ($defaultModules as $modName => $modMax) {
            $subjectsList[] = [
                'sl'       => $i++,
                'name'     => $modName,
                'max'      => $modMax,
                'obtained' => round(($modMax * $pct) / 100),
            ];
        }
    }

    $calcTotalMax = 0;
    $calcTotalObt = 0;
    foreach ($subjectsList as $s) {
        $calcTotalMax += $s['max'];
        $calcTotalObt += $s['obtained'];
    }

    $displayTotalMax = $res?->total_max_marks ?: $calcTotalMax;
    $displayTotalObt = $res?->total_marks_obtained ?: $calcTotalObt;
    $displayPct = $res?->percentage ?: ($displayTotalMax > 0 ? round(($displayTotalObt / $displayTotalMax) * 100, 1) : 0);
    $displayGrade = $res?->grade ?: 'A';
@endphp

<div class="ms-outer-sheet">
    <!-- MASTER ORNATE FRAME -->
    <div class="ms-gold-frame">
        <div class="ms-inner-frame">

            <!-- CORNER ORNAMENTS -->
            <div class="ms-corner ms-corner-tl"></div>
            <div class="ms-corner ms-corner-tr"></div>
            <div class="ms-corner ms-corner-bl"></div>
            <div class="ms-corner ms-corner-br"></div>

            <!-- WATERMARK EMBLEM -->
            <div class="ms-watermark-bg">
                <img src="{{ $techEraLogo }}" alt="Skill Bharat Watermark" class="ms-watermark-img">
            </div>

            <div class="ms-main-content">

                <!-- 1. HEADER SECTION -->
                <div class="ms-header-grid">
                    <!-- Left: Franchise Logo -->
                    <div class="ms-logo-box">
                        <img src="{{ $franchiseLogo }}" 
                             alt="{{ $franchiseName }}" 
                             class="ms-franchise-logo" 
                             onerror="this.onerror=null;this.src='{{ asset('images/skill-bharat-logo.png') }}';">
                    </div>

                    <!-- Center: Franchise Name & Accreditations -->
                    <div class="ms-brand-box">
                        <div class="ms-brand-title-row">
                            <h1 class="ms-title-franchise">{{ $franchiseName }}</h1>
                            <span class="ms-tagline-script">Learn &amp; Grow</span>
                        </div>

                        <div class="ms-legal-text">
                            <div class="fw-bold">Run under: {{ $parentFoundation }}</div>
                            <div class="ms-cin-line">
                                <strong>CIN :- {{ $cinNumber }}</strong> &nbsp;&bull;&nbsp; 
                                <span class="text-danger fw-bold">(AN ISO 9001:2015 Certified)</span>
                            </div>
                        </div>

                        <!-- Fixed Non-Editable Main Admin Authorization Banner -->
                        <div class="ms-auth-badge">
                            <i class="fa-solid fa-shield-halved me-1 text-warning"></i>
                            AUTHORIZED BY: SKILL BHARAT COMPUTER INSTITUTE
                        </div>
                    </div>

                    <!-- Right: Symmetry Spacer -->
                    <div class="ms-header-spacer"></div>
                </div>

                <!-- 2. STATEMENT OF MARKS BANNER -->
                <div class="ms-title-banner-wrap">
                    <div class="ms-title-badge">
                        STATEMENT OF MARKS
                    </div>
                </div>

                <!-- 3. STUDENT METADATA & PHOTO GRID -->
                <div class="ms-particulars-grid">
                    <div class="ms-details-col">
                        <div class="ms-meta-row">
                            <span class="ms-lbl">MS. No.</span>
                            <span class="ms-sep">:</span>
                            <strong class="ms-val text-danger">{{ $ms->marksheet_no ?? ($ms->serial_no ?? '25081345') }}</strong>
                        </div>
                        <div class="ms-meta-row">
                            <span class="ms-lbl">Roll No.</span>
                            <span class="ms-sep">:</span>
                            <strong class="ms-val text-primary">{{ $stu->roll_no ?? '0800002' }}</strong>
                        </div>
                        <div class="ms-meta-row">
                            <span class="ms-lbl">Registration No.</span>
                            <span class="ms-sep">:</span>
                            <strong class="ms-val">{{ $stu->registration_no ?? 'DCE/24/8430002' }}</strong>
                        </div>
                        <div class="ms-meta-row">
                            <span class="ms-lbl">Name of Student</span>
                            <span class="ms-sep">:</span>
                            <strong class="ms-val text-uppercase">{{ $stu->full_name ?? 'CANDIDATE NAME' }}</strong>
                        </div>
                        <div class="ms-meta-row">
                            <span class="ms-lbl">Father's Name</span>
                            <span class="ms-sep">:</span>
                            <strong class="ms-val text-uppercase">{{ $stu->father_name ?? 'GUARDIAN NAME' }}</strong>
                        </div>
                        <div class="ms-meta-row">
                            <span class="ms-lbl">On successful completion of</span>
                            <span class="ms-sep">:</span>
                            <strong class="ms-val text-primary text-uppercase">{{ $crs->course_name ?? 'ADVANCE DIPLOMA IN COMPUTER APPLICATION' }}</strong>
                        </div>
                        <div class="ms-meta-row d-flex justify-content-between flex-wrap">
                            <div>
                                <span class="ms-lbl">Course Duration</span>
                                <span class="ms-sep">:</span>
                                <strong class="ms-val">{{ $crs->duration ?? '12 Months' }}</strong>
                            </div>
                            <div class="pe-3">
                                <span class="ms-sub-lbl">Date of admission:</span>
                                <strong class="ms-val">{{ $admDate }}</strong>
                            </div>
                        </div>
                        <div class="ms-meta-row">
                            <span class="ms-lbl">Center</span>
                            <span class="ms-sep">:</span>
                            <strong class="ms-val text-danger text-uppercase">{{ $franchiseName }}, {{ $franchiseAddress }}</strong>
                        </div>
                    </div>

                    <!-- Student Passport Photo -->
                    <div class="ms-photo-col">
                        <div class="ms-photo-frame">
                            @if(!empty($stu?->photo_url))
                                <img src="{{ $stu->photo_url }}" alt="{{ $stu->full_name }}" class="ms-student-photo" onerror="this.onerror=null;this.src='https://placehold.co/110x140?text=Photo';">
                            @elseif(!empty($stu?->photo_path) && file_exists(public_path('uploads/' . $stu->photo_path)))
                                <img src="{{ asset('uploads/' . $stu->photo_path) }}" alt="{{ $stu->full_name }}" class="ms-student-photo">
                            @else
                                <div class="ms-photo-placeholder">
                                    <i class="fa-solid fa-user-graduate"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 4. SUBJECTS & MARKS EVALUATION TABLE -->
                <div class="ms-table-container">
                    <table class="ms-marks-table">
                        <thead>
                            <tr>
                                <th class="ms-th-sl">Sl. No.</th>
                                <th class="ms-th-sub">Subject / Modules</th>
                                <th class="ms-th-max">Max. Marks</th>
                                <th class="ms-th-obt">Obtain</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalRowsNeeded = 9; // fixed standard rows for consistent A4 marksheet height
                                $currentCount = count($subjectsList);
                            @endphp
                            @foreach($subjectsList as $subj)
                                <tr>
                                    <td class="text-center font-monospace">{{ $subj['sl'] }}</td>
                                    <td class="text-start fw-semibold">{{ $subj['name'] }}</td>
                                    <td class="text-center font-monospace">{{ $subj['max'] }}</td>
                                    <td class="text-center font-monospace fw-bold">{{ $subj['obtained'] }}</td>
                                </tr>
                            @endforeach
                            @for($emptyIdx = $currentCount + 1; $emptyIdx <= $totalRowsNeeded; $emptyIdx++)
                                <tr class="ms-tr-empty">
                                    <td class="text-center text-muted font-monospace" style="color: #94a3b8 !important;">{{ $emptyIdx }}</td>
                                    <td class="text-start text-muted" style="color: #cbd5e1 !important;">&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;</td>
                                    <td class="text-center text-muted" style="color: #cbd5e1 !important;">&mdash;</td>
                                    <td class="text-center text-muted" style="color: #cbd5e1 !important;">&mdash;</td>
                                </tr>
                            @endfor
                        </tbody>
                        <tfoot>
                            <tr class="ms-tr-total">
                                <td colspan="2" class="text-end fw-bold text-uppercase pe-3">Total Marks</td>
                                <td class="text-center font-monospace fw-bold">{{ $displayTotalMax }}</td>
                                <td class="text-center font-monospace fw-extrabold text-primary">{{ $displayTotalObt }}</td>
                            </tr>
                        </tfoot>
                    </table>

                    <!-- Percentage & Grade Banner Row -->
                    <div class="ms-grade-summary-box">
                        <div class="ms-summary-item border-end">
                            <span class="ms-summary-lbl">Percentage:</span>
                            <span class="ms-summary-val font-monospace">{{ number_format($displayPct, 2) }}%</span>
                        </div>
                        <div class="ms-summary-item">
                            <span class="ms-summary-lbl">Grade:</span>
                            <span class="ms-summary-val font-monospace text-primary">{{ $displayGrade }}</span>
                        </div>
                    </div>
                </div>

                <!-- 5. SECURITY, SIGNATURES & ACCREDITATION FOOTER -->
                <div class="ms-footer-section">

                    <div class="ms-bottom-action-grid">
                        
                        <!-- Left: Real Dynamic Vector QR Code -->
                        <div class="ms-qr-cell">
                            <div class="ms-qr-box">
                                {!! $qrSvg !!}
                            </div>
                            <div class="ms-qr-caption">Scan to Verify</div>
                            <div class="ms-issue-date-box">
                                Issue Date: <strong>{{ $issueDate }}</strong>
                            </div>
                        </div>

                        <!-- Center-Left: Official Mohar / Seal -->
                        <div class="ms-verified-cell">
                            <div class="ms-seal-wrap">
                                <img src="{{ $masterSeal }}" alt="Skill Bharat Official Seal" class="ms-verified-seal-img">
                                <div class="ms-verified-handwrite">Verified</div>
                            </div>
                            <div class="ms-sign-label">Official Seal (Mohar)</div>
                        </div>

                        <!-- Center-Right: Exam Controller (Centre Director Signature) -->
                        <div class="ms-signature-cell">
                            <div class="ms-sig-box">
                                <img src="{{ $cnt?->director_signature_url ?: $examControllerSignature }}" alt="Exam Controller Signature" class="ms-sig-img ms-sig-blend">
                            </div>
                            <div class="ms-sign-rule"></div>
                            <div class="ms-sign-label">Exam Controller</div>
                            <div class="ms-sign-org">{{ Str::limit(strtoupper($franchiseName), 28) }}</div>
                        </div>

                        <!-- Right: Authorised Signature (Deepak) -->
                        <div class="ms-signature-cell">
                            <div class="ms-sig-box">
                                <img src="{{ $masterSignature }}" alt="Deepak Authorised Signature" class="ms-sig-img">
                            </div>
                            <div class="ms-sign-rule"></div>
                            <div class="ms-sign-label">Authorised Signature</div>
                            <div class="ms-sign-org">SKILL BHARAT COMPUTER INSTITUTE</div>
                        </div>

                    </div>

                    <!-- Assessment Grading Scale Banner -->
                    <div class="ms-grading-strip">
                        Assessment Grading-A-Excellent (75% Above), B-Good (75%&gt;50%) C-Satisfactory (50%&gt;30&), D%&gt;below)
                    </div>

                    <!-- 8 Government & International Accreditation Badges -->
                    <div class="ms-accred-strip" style="margin: 4px 0;">
                        @include('partials.documents.accreditation_badges', [
                            'height' => '26px',
                            'gap' => '11px',
                        ])
                    </div>

                    <div class="ms-corporate-address">
                        Regional Office : {{ $regOffice }}
                    </div>
                    <div class="ms-contact-strip">
                        <span><i class="fa-solid fa-globe me-1"></i> {{ $websiteUrl }}</span>
                        <span><i class="fa-solid fa-envelope me-1"></i> {{ $officialEmail }}</span>
                        <span><i class="fa-solid fa-phone me-1"></i> {{ $helplinePhone }}</span>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<style>
/* FONT IMPORTS */
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Great+Vibes&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Montserrat:wght@500;600;700;800&display=swap');

/* MARKSHEET A4 PORTRAIT SHEET (210mm x 297mm) */
.ms-outer-sheet {
    width: 210mm;
    min-height: 292mm;
    margin: 0 auto;
    padding: 4mm;
    background: #ffffff;
    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.16);
    box-sizing: border-box;
    position: relative;
    display: flex;
    flex-direction: column;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #0f172a;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
}

.ms-gold-frame {
    width: 100%;
    flex: 1;
    border: 4px solid #a16207;
    padding: 3px;
    box-sizing: border-box;
    position: relative;
    background: #ffffff;
    display: flex;
    flex-direction: column;
}

.ms-inner-frame {
    width: 100%;
    flex: 1;
    border: 2px solid #b45309;
    padding: 14px 18px 12px 18px;
    box-sizing: border-box;
    position: relative;
    background: radial-gradient(circle at center, #ffffff 65%, #fdfbf7 100%);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 6px;
}

/* CORNER GEOMETRIC ORNAMENTS */
.ms-corner {
    position: absolute;
    width: 24px;
    height: 24px;
    border: 3px solid #78350f;
    z-index: 3;
    pointer-events: none;
}
.ms-corner::after {
    content: '';
    position: absolute;
    width: 15px;
    height: 15px;
    border: 2px solid #ca8a04;
}
.ms-corner-tl { top: -2px; left: -2px; border-right: none; border-bottom: none; }
.ms-corner-tl::after { top: 2px; left: 2px; border-right: none; border-bottom: none; }
.ms-corner-tr { top: -2px; right: -2px; border-left: none; border-bottom: none; }
.ms-corner-tr::after { top: 2px; right: 2px; border-left: none; border-bottom: none; }
.ms-corner-bl { bottom: -2px; left: -2px; border-right: none; border-top: none; }
.ms-corner-bl::after { bottom: 2px; left: 2px; border-right: none; border-top: none; }
.ms-corner-br { bottom: -2px; right: -2px; border-left: none; border-top: none; }
.ms-corner-br::after { bottom: 2px; right: 2px; border-left: none; border-top: none; }

/* WATERMARK BACKGROUND */
.ms-watermark-bg {
    position: absolute;
    top: 54%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 280px;
    opacity: 0.04;
    pointer-events: none;
    z-index: 0;
}
.ms-watermark-img {
    width: 100%;
    height: auto;
    mix-blend-mode: multiply;
    filter: grayscale(20%);
}

.ms-main-content {
    position: relative;
    z-index: 1;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 6px;
}

/* 1. HEADER */
.ms-header-grid {
    display: grid;
    grid-template-columns: 94px 1fr 94px;
    align-items: center;
    gap: 10px;
}
.ms-franchise-logo {
    max-height: 78px;
    max-width: 92px;
    object-fit: contain;
}
.ms-brand-box {
    text-align: center;
    min-width: 0;
}
.ms-brand-title-row {
    display: flex;
    align-items: baseline;
    justify-content: center;
    flex-wrap: wrap;
    gap: 8px;
}
.ms-title-franchise {
    font-family: 'Cinzel', 'Playfair Display', serif;
    font-size: 1.58rem;
    font-weight: 900;
    color: #b91c1c;
    letter-spacing: 0.4px;
    margin: 0;
    text-transform: uppercase;
    line-height: 1.1;
}
.ms-tagline-script {
    font-family: 'Great Vibes', cursive;
    font-size: 1.38rem;
    color: #1d4ed8;
    line-height: 1;
    white-space: nowrap;
}
.ms-legal-text {
    font-size: 0.66rem;
    color: #334155;
    line-height: 1.25;
    margin-top: 2px;
}
.ms-cin-line {
    font-size: 0.68rem;
    color: #0f172a;
    margin-top: 1px;
}
.ms-auth-badge {
    display: inline-flex;
    align-items: center;
    background: #0f172a;
    color: #f8fafc;
    font-family: 'Montserrat', sans-serif;
    font-weight: 800;
    font-size: 0.66rem;
    letter-spacing: 1.1px;
    padding: 3px 16px;
    border-radius: 4px;
    margin-top: 3px;
    text-transform: uppercase;
}

/* 2. TITLE BANNER */
.ms-title-banner-wrap {
    text-align: center;
    margin: 4px 0;
}
.ms-title-badge {
    display: inline-block;
    background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
    color: #ffffff;
    font-family: 'Montserrat', sans-serif;
    font-size: 1.12rem;
    font-weight: 800;
    letter-spacing: 2.2px;
    padding: 5px 38px;
    border-radius: 6px;
    text-transform: uppercase;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
}

/* 3. METADATA & PHOTO */
.ms-particulars-grid {
    display: grid;
    grid-template-columns: 1fr 106px;
    gap: 14px;
    align-items: start;
    margin-bottom: 4px;
}
.ms-meta-row {
    font-size: 0.80rem;
    line-height: 1.48;
    margin-bottom: 2.5px;
}
.ms-lbl {
    font-weight: 700;
    color: #0f172a;
    display: inline-block;
    width: 168px;
}
.ms-sub-lbl {
    font-weight: 700;
    color: #0f172a;
    margin-right: 4px;
}
.ms-sep {
    font-weight: 700;
    margin-right: 4px;
}
.ms-val {
    color: #0f172a;
}
.ms-photo-col {
    text-align: right;
}
.ms-photo-frame {
    display: inline-block;
    width: 98px;
    height: 122px;
    border: 1.5px solid #334155;
    padding: 2px;
    background: #ffffff;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
}
.ms-student-photo {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.ms-photo-placeholder {
    width: 100%;
    height: 100%;
    background: #e2e8f0;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
}

/* 4. MARKS TABLE */
.ms-table-container {
    margin: 3px 0;
}
.ms-marks-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.78rem;
    background: #ffffff;
}
.ms-marks-table th, .ms-marks-table td {
    border: 1px solid #1e3a8a;
    padding: 5px 8px;
    height: 30px;
}
.ms-marks-table thead {
    background: #1e3a8a;
    color: #ffffff;
}
.ms-th-sl { width: 54px; text-align: center; }
.ms-th-sub { text-align: left; }
.ms-th-max { width: 95px; text-align: center; }
.ms-th-obt { width: 95px; text-align: center; }
.ms-tr-total {
    background: #f1f5f9;
}

.ms-grade-summary-box {
    display: grid;
    grid-template-columns: 1fr 1fr;
    border: 1.5px solid #1e3a8a;
    border-top: none;
    background: #ffffff;
    text-align: center;
    padding: 6px 0;
}
.ms-summary-item {
    font-size: 0.92rem;
}
.ms-summary-lbl {
    font-weight: 700;
    color: #0f172a;
    margin-right: 4px;
}
.ms-summary-val {
    font-weight: 800;
}

/* 5. FOOTER & SECURITY */
.ms-footer-section {
    margin-top: 4px;
}
.ms-bottom-action-grid {
    display: grid;
    grid-template-columns: 88px 1fr 1fr 1fr;
    align-items: end;
    gap: 10px;
    margin-bottom: 4px;
}
.ms-qr-cell {
    text-align: center;
}
.ms-qr-box {
    display: inline-block;
    padding: 2.5px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    line-height: 0;
}
.ms-qr-box svg {
    width: 74px;
    height: 74px;
}
.ms-qr-caption {
    font-size: 0.62rem;
    font-weight: 700;
    color: #0f172a;
    margin-top: 2px;
}
.ms-issue-date-box {
    font-size: 0.64rem;
    color: #0f172a;
    line-height: 1.2;
    margin-top: 2px;
}

.ms-verified-cell {
    text-align: center;
}
.ms-seal-wrap {
    position: relative;
    display: inline-block;
    width: 70px;
    height: 70px;
}
.ms-verified-seal-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    mix-blend-mode: multiply;
}
.ms-verified-handwrite {
    position: absolute;
    top: 42%;
    left: 45%;
    transform: translate(-50%, -50%) rotate(-12deg);
    font-family: 'Great Vibes', cursive;
    color: #1e3a8a;
    font-size: 1.15rem;
    font-weight: 700;
    pointer-events: none;
}
.ms-sign-label {
    font-size: 0.72rem;
    font-weight: 800;
    color: #0f172a;
    margin-top: 2px;
}
.ms-sign-org {
    font-size: 0.58rem;
    font-weight: 700;
    color: #64748b;
}

.ms-signature-cell {
    text-align: center;
}
.ms-sig-box {
    height: 46px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
}
.ms-sig-img {
    max-height: 44px;
    max-width: 128px;
    object-fit: contain;
}
.ms-sig-blend {
    filter: contrast(1.45) brightness(1.2);
}
.ms-sign-rule {
    border-top: 1.5px solid #334155;
    width: 100%;
    margin-top: 2px;
    margin-bottom: 1px;
}

.ms-grading-strip {
    background: #b91c1c;
    color: #ffffff;
    font-size: 0.64rem;
    font-weight: 700;
    text-align: center;
    padding: 3px 8px;
    border-radius: 3px;
    letter-spacing: 0.25px;
    margin-bottom: 4px;
}

.ms-accred-strip {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 3px;
}
.ms-accred-badge {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 0.5rem;
    line-height: 1.1;
    color: #0f172a;
}
.ms-corporate-address {
    text-align: center;
    font-size: 0.60rem;
    color: #334155;
    margin-top: 2px;
    font-weight: 600;
}
.ms-contact-strip {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    font-size: 0.58rem;
    color: #475569;
    font-weight: 600;
}

/* MOBILE SCREEN RESPONSIVE MEDIA QUERIES (< 820px) */
@media screen and (max-width: 820px) {
    .ms-outer-sheet {
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        min-height: auto !important;
        padding: 3px !important;
        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.08) !important;
        box-sizing: border-box !important;
        overflow-x: hidden !important;
    }
    .ms-gold-frame {
        border-width: 2px !important;
        padding: 1.5px !important;
    }
    .ms-inner-frame {
        border-width: 1px !important;
        padding: 8px 6px !important;
    }
    .ms-corner {
        width: 16px !important;
        height: 16px !important;
        border-width: 2px !important;
    }
    .ms-corner::after {
        width: 10px !important;
        height: 10px !important;
        border-width: 1.5px !important;
    }
    .ms-header-grid {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 4px !important;
    }
    .ms-header-spacer {
        display: none !important;
    }
    .ms-franchise-logo {
        max-height: 48px !important;
        margin-bottom: 2px !important;
    }
    .ms-title-franchise {
        font-size: 1.05rem !important;
    }
    .ms-tagline-script {
        font-size: 0.95rem !important;
    }
    .ms-legal-text {
        font-size: 0.52rem !important;
        line-height: 1.25 !important;
    }
    .ms-title-banner-wrap {
        margin: 4px 0 !important;
    }
    .ms-title-badge {
        font-size: 0.65rem !important;
        padding: 3px 12px !important;
        letter-spacing: 1px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .ms-particulars-grid {
        grid-template-columns: 1fr 75px !important;
        gap: 6px !important;
        margin-bottom: 4px !important;
    }
    .ms-meta-row {
        font-size: 0.62rem !important;
        line-height: 1.3 !important;
        margin-bottom: 2px !important;
    }
    .ms-lbl {
        width: 95px !important;
        font-size: 0.6rem !important;
    }
    .ms-photo-frame {
        width: 70px !important;
        height: 86px !important;
    }
    .ms-marks-table {
        font-size: 0.6rem !important;
        width: 100% !important;
    }
    .ms-marks-table th, .ms-marks-table td {
        padding: 3px 2px !important;
        height: auto !important;
    }
    .ms-th-sl { width: 30px !important; }
    .ms-th-max { width: 60px !important; }
    .ms-th-obt { width: 60px !important; }
    .ms-grade-summary-box {
        padding: 3px 0 !important;
    }
    .ms-summary-item {
        font-size: 0.68rem !important;
    }
    .ms-bottom-action-grid {
        grid-template-columns: 1fr 1fr !important;
        gap: 6px !important;
        margin-bottom: 2px !important;
    }
    .ms-qr-box svg {
        width: 44px !important;
        height: 44px !important;
    }
    .ms-seal-wrap, .ms-sig-box {
        height: 28px !important;
    }
    .ms-verified-seal-img {
        max-height: 26px !important;
    }
    .ms-sig-img {
        max-height: 26px !important;
    }
    .ms-accred-strip {
        flex-wrap: wrap !important;
        gap: 4px !important;
        margin-bottom: 2px !important;
    }
    .ms-corporate-address {
        font-size: 0.48rem !important;
    }
    .ms-contact-strip {
        flex-direction: column !important;
        gap: 1px !important;
        font-size: 0.5rem !important;
    }
}

/* PRINT MEDIA QUERIES */
@media print {
    @page {
        size: A4 portrait;
        margin: 4mm;
    }
    html, body, .student-main-content, .container-fluid, .overflow-x-auto {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        background: #ffffff !important;
        overflow: visible !important;
    }
    .ms-outer-sheet {
        box-shadow: none !important;
        margin: 0 auto !important;
        padding: 0 !important;
        width: 202mm !important;
        max-width: 100% !important;
        height: 288mm !important;
        min-height: 288mm !important;
        page-break-inside: avoid !important;
        page-break-after: avoid !important;
        page-break-before: avoid !important;
    }
    .ms-gold-frame {
        height: 100% !important;
        min-height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
    }
    .ms-inner-frame {
        flex: 1 !important;
        height: 100% !important;
        min-height: 100% !important;
        padding: 12px 16px 10px 16px !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
    }
}
</style>
