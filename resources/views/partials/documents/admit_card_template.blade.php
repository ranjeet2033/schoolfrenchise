{{-- SHARED ORNATE GOLD & NAVY ADMIT CARD / HALL TICKET TEMPLATE (A4 PORTRAIT) --}}
@php
    $cnt = $centre ?? $student?->centre;
    $instName = strtoupper($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE');
    $franchiseName = $cnt?->centre_name ?? $instName;
    $franchiseAddr = $cnt?->address ?: trim(collect([$cnt?->city, $cnt?->district?->name, $cnt?->state?->name])->filter()->implode(', '));
    $franchiseLogo = $cnt?->centre_logo_url ?? ($instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png'));
    $techEraLogo = $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png');
    $masterSeal = asset('images/skill-bharat-seal.png') . '?v=' . @filemtime(public_path('images/skill-bharat-seal.png'));
    $masterSignature = asset('images/deepak-kumar-signature.png') . '?v=' . @filemtime(public_path('images/deepak-kumar-signature.png'));
    $examControllerSign = asset('images/exam-controller-signature.png') . '?v=' . @filemtime(public_path('images/exam-controller-signature.png'));
    $subjectsCount = is_countable($subjects ?? ($exam?->course?->subjects ?? [])) ? count($subjects ?? ($exam?->course?->subjects ?? [])) : 0;

    $parentFoundation = 'SKILL BHARAT COMPUTER INSTITUTE';
    $cinNumber = 'U85499BR2026OPC090202';
    $regOffice = $instituteSettings['corporate_address'] ?? 'Sasbahana, Sheikhpura, Bihar - 801105';
    $helplinePhone = $instituteSettings['contact_phone'] ?? '9162384660';
    $officialEmail = $instituteSettings['official_email'] ?? 'info@skillbharatcomputer.com';
    $websiteUrl = $instituteSettings['website'] ?? 'www.skillbharatcomputer.com';

    $admitNo = $admitCard?->admit_card_no ?? ('AC-' . str_pad($exam->id ?? 0, 4, '0', STR_PAD_LEFT) . '-' . str_pad($student->id ?? 0, 4, '0', STR_PAD_LEFT));
    $qrUrl = $student?->verification_url ?? route('verify.certificate');
    $qrSvg = \App\Services\QrCodeService::generateSvg($qrUrl, 100);

    $courseTitle = $exam?->course?->course_name ?? ($admission?->course?->course_name ?? 'Computer Course');
    $courseCode = $exam?->course?->course_code ?? ($admission?->course?->course_code ?? '');
    $examTitle = $exam->title ?? ($exam->exam_title ?? 'Term Examination');
    $examDateStr = $exam?->exam_date ? \Carbon\Carbon::parse($exam->exam_date)->format('d-m-Y') : 'Announced';
    $reportingTimeStr = !empty($exam?->start_time) ? \Carbon\Carbon::parse($exam->start_time)->format('h:i A') : '09:30 AM';
    $venueStr = $admitCard?->exam_venue ?? trim(($cnt?->centre_name ?? 'Authorized Campus') . (!empty($franchiseAddr) ? ', ' . $franchiseAddr : ''), ', ');
    $subjectsList = $subjects ?? ($exam?->course?->subjects ?? collect());
    $photoUrl = $student?->photo_url ?: (!empty($student?->photo_path) ? asset('storage/' . $student->photo_path) : null);
@endphp

<div class="adm-card-sheet {{ !empty($isBatch) ? 'adm-card-batch-item' : '' }} {{ ($subjectsCount ?? 0) > 6 ? 'adm-card-dense' : '' }}">
    <div class="adm-card-gold-frame">
        <div class="adm-card-inner-frame">
            <!-- CORNER ORNAMENTS -->
            <div class="adm-card-corner adm-card-tl"></div>
            <div class="adm-card-corner adm-card-tr"></div>
            <div class="adm-card-corner adm-card-bl"></div>
            <div class="adm-card-corner adm-card-br"></div>

            <!-- SUBTLE WATERMARK -->
            @include('partials.documents.watermark', ['width' => '250px', 'opacity' => '0.045'])

            <div class="adm-card-content">
                <!-- 1. TOP INSTITUTIONAL HEADER -->
                <div class="adm-card-header">
                    <div class="adm-card-logo-box">
                        <img src="{{ $franchiseLogo }}"
                             alt="{{ $franchiseName }}"
                             class="adm-card-logo"
                             onerror="this.onerror=null;this.src='{{ asset('images/skill-bharat-logo.png') }}';">
                    </div>

                    <div class="adm-card-brand">
                        <div class="adm-card-title-row">
                            <h1 class="adm-card-inst">{{ $franchiseName }}</h1>
                            <span class="adm-card-script">Learn &amp; Grow</span>
                        </div>
                        <div class="adm-card-legal">
                            <div class="fw-bold">Run under: {{ $parentFoundation }}</div>
                            <div class="adm-card-cin">
                                <strong>CIN :- {{ $cinNumber }}</strong> &nbsp;&bull;&nbsp;
                                <span class="text-danger fw-bold">(AN ISO 9001:2015 Certified)</span>
                            </div>
                            @if(!empty($cnt?->centre_code) || !empty($franchiseAddr))
                                <div class="text-muted" style="font-size: 0.62rem;">
                                    @if(!empty($cnt?->centre_code)) Code: <strong>{{ $cnt->centre_code }}</strong> @endif
                                    @if(!empty($cnt?->centre_code) && !empty($franchiseAddr)) &bull; @endif
                                    {{ $franchiseAddr }}
                                </div>
                            @endif
                        </div>
                        <div class="adm-card-auth-pill">
                            <i class="fa-solid fa-shield-halved me-1 text-warning"></i>
                            AUTHORIZED BY: {{ $instName }}
                        </div>
                    </div>

                    <div class="adm-card-photo-box">
                        @if(!empty($photoUrl))
                            <img src="{{ $photoUrl }}" alt="{{ $student->full_name }}" class="adm-card-photo" onerror="this.onerror=null;this.src='https://placehold.co/110x135?text=Photo';">
                        @else
                            <div class="adm-card-photo-ph">
                                <i class="fa-solid fa-user-graduate"></i>
                                <span>Photo</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 2. TITLE RIBBON -->
                <div class="adm-card-banner-wrap">
                    <div class="adm-card-banner">EXAMINATION ADMIT CARD / HALL TICKET</div>
                </div>

                <!-- 3. ADMIT META BAR -->
                <div class="adm-card-meta-bar">
                    <div class="adm-card-meta-item">
                        <span class="lbl">Admit Card No</span>
                        <span class="val text-primary font-monospace">{{ $admitNo }}</span>
                    </div>
                    <div class="adm-card-meta-item">
                        <span class="lbl">Roll Number</span>
                        <span class="val font-monospace">{{ $student->roll_no }}</span>
                    </div>
                    <div class="adm-card-meta-item">
                        <span class="lbl">Registration No</span>
                        <span class="val font-monospace">{{ $student->registration_no }}</span>
                    </div>
                    <div class="adm-card-meta-item">
                        <span class="lbl">Exam Code / Session</span>
                        <span class="val font-monospace">{{ $exam->exam_code ?? ($exam->session_name ?? ('EXAM-' . ($exam->id ?? 1))) }}</span>
                    </div>
                </div>

                <!-- 4. CANDIDATE PARTICULARS -->
                <div class="adm-card-sec-hdr">
                    <i class="fa-solid fa-user-check me-1"></i> CANDIDATE PARTICULARS
                </div>
                <table class="adm-card-table">
                    <tbody>
                        <tr>
                            <th>Candidate Name</th>
                            <td class="fw-bold text-uppercase">{{ $student->full_name }}</td>
                            <th>Father's Name</th>
                            <td>{{ $student->father_name }}</td>
                        </tr>
                        <tr>
                            <th>Date of Birth / Gender</th>
                            <td>{{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('d-m-Y') : 'N/A' }} ({{ ucfirst($student->gender ?? 'N/A') }})</td>
                            <th>Exam Date</th>
                            <td class="fw-bold text-primary">{{ $examDateStr }}</td>
                        </tr>
                        <tr>
                            <th>Enrolled Course</th>
                            <td colspan="3" class="fw-bold" style="color: #0f2447;">
                                {{ $courseTitle }} @if(!empty($courseCode)) ({{ $courseCode }}) @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Examination Venue / Centre</th>
                            <td colspan="3">{{ $venueStr }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- 5. EXAMINATION SCHEDULE & SUBJECTS -->
                <div class="adm-card-sec-hdr mt-2">
                    <i class="fa-solid fa-clock me-1"></i> EXAMINATION SCHEDULE &amp; SUBJECTS
                </div>
                <div class="table-responsive">
                    <table class="adm-card-sched-table">
                        <thead>
                            <tr>
                                <th class="text-start">Exam Title</th>
                                <th>Date</th>
                                <th>Reporting Time</th>
                                <th>Duration</th>
                                <th>Max Marks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-start fw-bold">{{ $examTitle }}</td>
                                <td class="fw-bold text-primary">{{ $examDateStr }}</td>
                                <td>{{ $reportingTimeStr }}</td>
                                <td>{{ $exam->duration_minutes ?? 90 }} Mins</td>
                                <td class="fw-bold">{{ $exam->total_marks ?? 100 }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if($subjectsList && $subjectsList->count() > 0)
                    <div class="table-responsive mt-1">
                        <table class="adm-card-sched-table">
                            <thead>
                                <tr>
                                    <th style="width: 72px;">Code</th>
                                    <th class="text-start">Subject Title</th>
                                    <th>Theory</th>
                                    <th>Practical</th>
                                    <th>Viva</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subjectsList as $sub)
                                    <tr>
                                        <td class="font-monospace">{{ $sub->subject_code }}</td>
                                        <td class="text-start fw-semibold">{{ $sub->subject_name }}</td>
                                        <td>{{ $sub->theory_max }}</td>
                                        <td>{{ $sub->practical_max }}</td>
                                        <td>{{ $sub->viva_max }}</td>
                                        <td class="fw-bold">{{ $sub->total_max }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <!-- 6. IMPORTANT INSTRUCTIONS -->
                <div class="adm-card-instructions">
                    <div class="adm-card-inst-title">IMPORTANT INSTRUCTIONS FOR CANDIDATES</div>
                    <ol>
                        <li>Preserve this Admit Card safely and present it at the examination centre along with a valid photo ID card.</li>
                        <li>Report at the examination hall at least 15 minutes prior to the scheduled reporting time.</li>
                        <li>Mobile phones, calculators, smartwatches, and unauthorized study material are strictly prohibited inside the exam lab.</li>
                        <li>Any unfair means or impersonation will lead to immediate disqualification and cancellation of candidature.</li>
                    </ol>
                </div>

                <!-- 7. SIGNATURES, MOHAR, QR & 8 ACCREDITATION BADGES -->
                <div class="adm-card-footer">
                    <div class="adm-card-sign-grid">
                        <div class="adm-card-qr-cell">
                            <div class="adm-card-qr-box">{!! $qrSvg !!}</div>
                            <div class="adm-card-qr-lbl">Scan to Verify</div>
                        </div>

                        <div class="adm-card-sign-cell">
                            <div class="adm-card-sign-img-box">
                                @if(!empty($student->signature_url))
                                    <img src="{{ $student->signature_url }}" alt="Candidate Signature" class="adm-card-sign-img adm-card-sig-blend">
                                @endif
                            </div>
                            <div class="adm-card-sign-rule"></div>
                            <div class="adm-card-sign-lbl">Candidate Signature</div>
                            <div class="adm-card-sign-sub">{{ $student->full_name }}</div>
                        </div>

                        <div class="adm-card-seal-cell">
                            <img src="{{ $masterSeal }}" alt="Official Mohar" class="adm-card-seal-img">
                            <div class="adm-card-sign-lbl">Official Mohar</div>
                        </div>

                        <div class="adm-card-sign-cell">
                            <div class="adm-card-sign-img-box">
                                <img src="{{ $cnt?->director_signature_url ?: $examControllerSign }}" alt="Exam Controller Sign" class="adm-card-sign-img adm-card-sig-blend">
                            </div>
                            <div class="adm-card-sign-rule"></div>
                            <div class="adm-card-sign-lbl">Exam Controller</div>
                            <div class="adm-card-sign-sub">{{ Str::limit(strtoupper($franchiseName), 22) }}</div>
                        </div>

                        <div class="adm-card-sign-cell">
                            <div class="adm-card-sign-img-box">
                                <img src="{{ $masterSignature }}" alt="Authorised Signature Deepak" class="adm-card-sign-img">
                            </div>
                            <div class="adm-card-sign-rule"></div>
                            <div class="adm-card-sign-lbl">Authorised Signature</div>
                            <div class="adm-card-sign-sub">{{ $instName }}</div>
                        </div>
                    </div>

                    <div class="adm-card-accred-wrap">
                        @include('partials.documents.accreditation_badges', [
                            'height' => '24px',
                            'gap' => '10px',
                        ])
                        <div class="adm-card-contact-line">
                            <span>Regional Office: {{ $regOffice }}</span>
                            &nbsp;&bull;&nbsp;
                            <span><i class="fa-solid fa-globe me-1"></i>{{ $websiteUrl }}</span>
                            &nbsp;&bull;&nbsp;
                            <span><i class="fa-solid fa-phone me-1"></i>{{ $helplinePhone }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@once
<style>
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.adm-card-sheet {
    width: 210mm;
    min-height: 292mm;
    max-width: 100%;
    margin: 0 auto 22px auto;
    background: #ffffff;
    padding: 4px;
    box-shadow: 0 10px 30px rgba(15, 36, 71, 0.14);
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #0f172a;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
}

.adm-card-gold-frame {
    border: 4px solid #b48528;
    padding: 3px;
    background: linear-gradient(135deg, #fffcf5 0%, #ffffff 50%, #fffdf7 100%);
    flex: 1;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
}

.adm-card-inner-frame {
    border: 1.8px solid #0f2447;
    padding: 12px 16px 10px 16px;
    position: relative;
    overflow: hidden;
    flex: 1;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
}

.adm-card-corner {
    position: absolute;
    width: 24px;
    height: 24px;
    border-color: #b48528;
    border-style: solid;
    z-index: 3;
    pointer-events: none;
}
.adm-card-tl { top: 4px; left: 4px; border-width: 3px 0 0 3px; }
.adm-card-tr { top: 4px; right: 4px; border-width: 3px 3px 0 0; }
.adm-card-bl { bottom: 4px; left: 4px; border-width: 0 0 3px 3px; }
.adm-card-br { bottom: 4px; right: 4px; border-width: 0 3px 3px 0; }

.adm-card-content {
    position: relative;
    z-index: 2;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.adm-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 6px;
}

.adm-card-logo-box {
    width: 92px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.adm-card-logo {
    max-width: 90px;
    max-height: 76px;
    object-fit: contain;
}

.adm-card-brand { flex-grow: 1; text-align: center; }
.adm-card-title-row {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
}
.adm-card-inst {
    font-family: 'Cinzel', serif;
    font-size: 1.52rem;
    font-weight: 900;
    color: #0f2447;
    margin: 0;
    text-transform: uppercase;
    line-height: 1.1;
}
.adm-card-script {
    font-family: 'Great Vibes', cursive;
    font-size: 1.32rem;
    color: #b48528;
    font-weight: 600;
}
.adm-card-legal {
    font-size: 0.72rem;
    color: #334155;
    line-height: 1.3;
    margin-top: 2px;
}
.adm-card-cin { font-size: 0.74rem; color: #0f172a; }
.adm-card-auth-pill {
    display: inline-block;
    margin-top: 3px;
    padding: 2.5px 14px;
    background: linear-gradient(90deg, #0f2447 0%, #1e3a8a 50%, #0f2447 100%);
    color: #ffffff;
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.9px;
    border-radius: 3px;
    border: 1px solid #d4af37;
    text-transform: uppercase;
}

.adm-card-photo-box {
    width: 92px;
    height: 110px;
    border: 1.5px solid #0f2447;
    background: #ffffff;
    padding: 2px;
    border-radius: 4px;
    flex-shrink: 0;
    overflow: hidden;
}
.adm-card-photo { width: 100%; height: 100%; object-fit: cover; border-radius: 2px; }
.adm-card-photo-ph {
    width: 100%; height: 100%; background: #f1f5f9;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    color: #64748b; font-size: 0.65rem;
}

.adm-card-banner-wrap { text-align: center; margin: 4px 0 8px 0; }
.adm-card-banner {
    display: inline-block;
    background: #0f2447;
    color: #fef3c7;
    font-family: 'Cinzel', serif;
    font-size: 1.02rem;
    font-weight: 800;
    letter-spacing: 1.6px;
    padding: 4.5px 28px;
    border-radius: 4px;
    border: 1.5px solid #b48528;
    text-transform: uppercase;
}

.adm-card-meta-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    margin-bottom: 8px;
}
.adm-card-meta-item {
    background: #fdfbf4;
    border: 1px solid #d4af37;
    border-radius: 4px;
    padding: 5px 7px;
    text-align: center;
}
.adm-card-meta-item .lbl {
    display: block;
    font-size: 0.62rem;
    font-weight: 800;
    text-transform: uppercase;
    color: #92400e;
}
.adm-card-meta-item .val {
    display: block;
    font-size: 0.82rem;
    font-weight: 800;
    color: #0f172a;
}

.adm-card-sec-hdr {
    font-size: 0.78rem;
    font-weight: 800;
    color: #0f2447;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    border-left: 4px solid #b48528;
    padding-left: 8px;
    margin-bottom: 5px;
}

.adm-card-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.82rem;
    margin-bottom: 6px;
}
.adm-card-table th, .adm-card-table td {
    border: 1px solid #cbd5e1;
    padding: 5px 8px;
}
.adm-card-table th {
    background: #f8fafc;
    color: #475569;
    font-weight: 700;
    width: 19%;
    white-space: nowrap;
}
.adm-card-table td {
    color: #0f172a;
    width: 31%;
}

.adm-card-sched-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.80rem;
    text-align: center;
}
.adm-card-sched-table thead th {
    background: #0f2447;
    color: #ffffff;
    font-weight: 700;
    padding: 5px 7px;
    border: 1px solid #0f2447;
}
.adm-card-sched-table tbody td {
    border: 1px solid #cbd5e1;
    padding: 4.5px 7px;
}

.adm-card-dense .adm-card-sched-table {
    font-size: 0.73rem;
}
.adm-card-dense .adm-card-sched-table thead th,
.adm-card-dense .adm-card-sched-table tbody td {
    padding: 3.5px 6px;
}

.adm-card-instructions {
    margin-top: 6px;
    background: #fffdf7;
    border: 1px solid #e5d5a8;
    border-radius: 4px;
    padding: 6px 10px;
}
.adm-card-inst-title {
    font-size: 0.70rem;
    font-weight: 800;
    color: #92400e;
    margin-bottom: 2px;
    letter-spacing: 0.4px;
}
.adm-card-instructions ol {
    margin: 0;
    padding-left: 18px;
    font-size: 0.72rem;
    line-height: 1.42;
    color: #334155;
}
.adm-card-dense .adm-card-instructions ol {
    font-size: 0.67rem;
    line-height: 1.32;
}

.adm-card-footer {
    margin-top: 6px;
    border-top: 1px dashed #cbd5e1;
    padding-top: 6px;
}
.adm-card-sign-grid {
    display: grid;
    grid-template-columns: 74px 1fr 74px 1fr 1fr;
    align-items: end;
    gap: 10px;
    text-align: center;
}
.adm-card-qr-box {
    display: inline-block;
    padding: 2.5px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 3px;
    line-height: 0;
}
.adm-card-qr-box svg { width: 64px; height: 64px; }
.adm-card-qr-lbl { font-size: 0.56rem; font-weight: 800; color: #0f2447; margin-top: 2px; text-transform: uppercase; }

.adm-card-seal-cell { text-align: center; }
.adm-card-seal-img { width: 64px; height: 64px; object-fit: contain; display: block; margin: 0 auto 2px auto; mix-blend-mode: multiply; }

.adm-card-sign-img-box {
    height: 40px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    margin-bottom: 2px;
}
.adm-card-sign-img { max-height: 38px; max-width: 112px; object-fit: contain; mix-blend-mode: multiply; }
.adm-card-sig-blend { filter: contrast(1.45) brightness(1.2); }
.adm-card-sign-rule { border-top: 1.3px solid #0f2447; margin: 0 6px; }
.adm-card-sign-lbl { font-size: 0.68rem; font-weight: 800; color: #0f172a; margin-top: 2px; }
.adm-card-sign-sub { font-size: 0.56rem; font-weight: 600; color: #64748b; }

.adm-card-accred-wrap {
    margin-top: 5px;
    padding-top: 5px;
    border-top: 1px dashed #e2e8f0;
    text-align: center;
}
.adm-card-contact-line {
    font-size: 0.62rem;
    font-weight: 700;
    color: #334155;
    margin-top: 3px;
}

@media screen and (max-width: 767px) {
    .adm-card-sheet { width: 100% !important; padding: 3px !important; }
    .adm-card-inner-frame { padding: 8px 6px !important; }
    .adm-card-header { flex-direction: column !important; text-align: center !important; gap: 6px !important; }
    .adm-card-inst { font-size: 1rem !important; }
    .adm-card-meta-bar { grid-template-columns: 1fr 1fr !important; }
    .adm-card-table th, .adm-card-table td { display: block !important; width: 100% !important; }
    .adm-card-sign-grid { grid-template-columns: 1fr 1fr !important; gap: 8px !important; }
}

@media print {
    @page {
        size: A4 portrait;
        margin: 4mm;
    }
    .student-header,
    .student-subnav,
    .mobile-bottom-nav,
    .sidebar,
    .no-print,
    .no-print-bar,
    header,
    nav,
    aside,
    footer {
        display: none !important;
    }
    html, body, .student-main-content, .student-main-content > .container, .main-content, .container, .container-fluid, .print-card-container {
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: visible !important;
    }
    .adm-card-sheet {
        box-shadow: none !important;
        margin: 0 auto !important;
        padding: 0 !important;
        width: 202mm !important;
        max-width: 100% !important;
        height: 288mm !important;
        min-height: 288mm !important;
        max-height: 289mm !important;
        overflow: hidden !important;
        page-break-inside: avoid !important;
    }
    .adm-card-gold-frame {
        height: 100% !important;
        min-height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
    }
    .adm-card-batch-item {
        page-break-after: always !important;
    }
    .adm-card-batch-item:last-of-type {
        page-break-after: auto !important;
    }
    .adm-card-inner-frame {
        flex: 1 !important;
        height: 100% !important;
        min-height: 100% !important;
        padding: 10px 14px 8px 14px !important;
        display: flex !important;
        flex-direction: column !important;
    }
    .adm-card-dense .adm-card-inner-frame {
        padding: 8px 12px 7px 12px !important;
    }
}
</style>
@endonce
