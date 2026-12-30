{{-- SHARED MASTER AUTHORIZED STUDY CENTRE AFFILIATION CERTIFICATE (A4 LANDSCAPE) --}}
@php
    $instName = strtoupper($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE');
    $parentFoundation = 'SKILL BHARAT COMPUTER INSTITUTE';
    $cinNumber = 'U85499BR2026OPC090202';
    $regOffice = $instituteSettings['corporate_address'] ?? 'Sasbahana, Sheikhpura, Bihar - 801105';
    $helplinePhone = $instituteSettings['contact_phone'] ?? '9162384660';
    $officialEmail = $instituteSettings['official_email'] ?? 'info@skillbharatcomputer.com';
    $websiteUrl = $instituteSettings['website'] ?? 'www.skillbharatcomputer.com';

    $techEraLogo = $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png');
    $centreLogo = $centre->centre_logo_url ?? null;
    $masterSeal = asset('images/skill-bharat-seal.png') . '?v=' . @filemtime(public_path('images/skill-bharat-seal.png'));
    $masterSignature = asset('images/deepak-kumar-signature.png') . '?v=' . @filemtime(public_path('images/deepak-kumar-signature.png'));
    $examControllerSignature = asset('images/exam-controller-signature.png') . '?v=' . @filemtime(public_path('images/exam-controller-signature.png'));

    $verifyUrl = route('franchise.search', ['centre_code' => $centre->centre_code]);
    $qrSvg = \App\Services\QrCodeService::generateSvg($verifyUrl, 120);

    $fullLocation = collect([
        $centre->address ?? null,
        $centre->city ?? null,
        $centre->district?->name ?? null,
        $centre->state?->name ?? null,
    ])->filter()->implode(', ');
    if (!empty($centre->pincode)) {
        $fullLocation .= ($fullLocation ? ' - ' : '') . $centre->pincode;
    }
@endphp

<div class="ccert-outer-sheet">
    <div class="ccert-gold-frame">
        <div class="ccert-inner-frame">
            <!-- CORNER ORNAMENTS -->
            <div class="ccert-corner ccert-corner-tl"></div>
            <div class="ccert-corner ccert-corner-tr"></div>
            <div class="ccert-corner ccert-corner-bl"></div>
            <div class="ccert-corner ccert-corner-br"></div>

            <!-- SUBTLE WATERMARK -->
            @include('partials.documents.watermark', ['width' => '290px', 'opacity' => '0.045'])

            <div class="ccert-content">
                <!-- 1. HEADER SECTION -->
                <div class="ccert-header-layout">
                    <!-- Left: Skill Bharat Transparent Logo -->
                    <div class="ccert-logo-box">
                        <img src="{{ $techEraLogo }}"
                             alt="{{ $instName }}"
                             class="ccert-main-logo"
                             onerror="this.onerror=null;this.src='{{ asset('images/skill-bharat-logo.png') }}';">
                    </div>

                    <!-- Center: Institute Legal & Brand Info -->
                    <div class="ccert-brand-box">
                        <div class="ccert-brand-title-row">
                            <h1 class="ccert-title-inst">{{ $instName }}</h1>
                            <span class="ccert-tagline-script">Learn &amp; Grow</span>
                        </div>

                        <div class="ccert-legal-text">
                            <div class="fw-bold">Run under: {{ $parentFoundation }}</div>
                            <div class="ccert-cin-line">
                                <strong>CIN :- {{ $cinNumber }}</strong> &nbsp;&bull;&nbsp;
                                <span class="text-danger fw-bold">(AN ISO 9001:2015 Certified)</span>
                            </div>
                        </div>

                        <div class="ccert-auth-badge">
                            <i class="fa-solid fa-shield-halved me-1 text-warning"></i>
                            NATIONAL FRANCHISE ACCREDITATION BOARD
                        </div>
                    </div>

                    <!-- Right: Centre Logo (or Centre Code Seal Box) -->
                    <div class="ccert-right-box">
                        @if(!empty($centreLogo))
                            <img src="{{ $centreLogo }}" alt="{{ $centre->centre_name }}" class="ccert-centre-logo">
                        @else
                            <div class="ccert-code-badge">
                                <span class="ccert-code-lbl">CENTRE CODE</span>
                                <span class="ccert-code-val">{{ $centre->centre_code }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 2. TITLE BANNER -->
                <div class="ccert-title-wrap">
                    <div class="ccert-title-divider"></div>
                    <h2 class="ccert-award-title">CERTIFICATE OF AUTHORIZED STUDY CENTRE</h2>
                    <div class="ccert-title-divider"></div>
                </div>

                <!-- 3. PROSE BODY -->
                <div class="ccert-body">
                    <div class="ccert-lead">This is to officially certify that Central Directorate of Examinations &amp; Academic Accreditation has approved the affiliation of</div>

                    <div class="ccert-centre-name">{{ strtoupper($centre->centre_name) }}</div>

                    <p class="ccert-prose">
                        Under the Directorship of <strong class="text-primary">{{ strtoupper($centre->director_name) }}</strong>, located at <strong>{{ $fullLocation ?: 'Authorized Campus' }}</strong>, having fulfilled the prescribed standards of computer laboratory infrastructure, qualified faculty, and institutional ethics, is hereby formally accredited and recognized as an <strong class="text-dark">Authorized Study Centre (ASC)</strong> to conduct approved Computer Software, Hardware, Accounting &amp; Vocational Courses.
                    </p>

                    <!-- 4. META GRID -->
                    <div class="ccert-meta-grid">
                        <div class="ccert-meta-card">
                            <span class="ccert-meta-lbl">Affiliation Code</span>
                            <span class="ccert-meta-val text-primary font-monospace">{{ $centre->centre_code }}</span>
                        </div>
                        <div class="ccert-meta-card">
                            <span class="ccert-meta-lbl">Grant Date</span>
                            <span class="ccert-meta-val">{{ $centre->affiliation_date?->format('d M, Y') ?? now()->format('d M, Y') }}</span>
                        </div>
                        <div class="ccert-meta-card">
                            <span class="ccert-meta-lbl">Valid Upto</span>
                            <span class="ccert-meta-val">{{ $centre->valid_upto?->format('d M, Y') ?? 'Permanent / Active' }}</span>
                        </div>
                        <div class="ccert-meta-card">
                            <span class="ccert-meta-lbl">Lab Workstations</span>
                            <span class="ccert-meta-val">{{ $centre->lab_capacity ?? 15 }} Terminals (Active)</span>
                        </div>
                    </div>
                </div>

                <!-- 5. FOOTER: QR, MOHAR, BADGES & SIGNATURES -->
                <div class="ccert-footer-wrap">
                    <div class="ccert-bottom-action-grid">
                        <!-- QR Verification -->
                        <div class="ccert-qr-cell">
                            <div class="ccert-qr-box">{!! $qrSvg !!}</div>
                            <div class="ccert-qr-caption">Scan to Verify</div>
                        </div>

                        <!-- Transparent Mohar -->
                        <div class="ccert-verified-cell">
                            <div class="ccert-seal-wrap">
                                <img src="{{ $masterSeal }}" alt="Skill Bharat Official Mohar" class="ccert-verified-seal-img">
                            </div>
                            <div class="ccert-sign-label">Official Mohar</div>
                            <div class="ccert-sign-org">H.O. SEAL</div>
                        </div>

                        <!-- Center: 8 Accreditation Badges & Corporate Contact -->
                        <div class="ccert-accreditation-cell">
                            @include('partials.documents.accreditation_badges', [
                                'height' => '27px',
                                'gap' => '10px',
                                'class' => 'mb-1',
                            ])
                            <div class="ccert-corporate-address">
                                Regional Office : {{ $regOffice }}
                            </div>
                            <div class="ccert-contact-strip">
                                <span><i class="fa-solid fa-globe me-1"></i> {{ $websiteUrl }}</span>
                                <span><i class="fa-solid fa-envelope me-1"></i> {{ $officialEmail }}</span>
                                <span><i class="fa-solid fa-phone me-1"></i> {{ $helplinePhone }}</span>
                            </div>
                        </div>

                        <!-- Director of Affiliations -->
                        <div class="ccert-signature-cell">
                            <div class="ccert-sig-box">
                                <img src="{{ $examControllerSignature }}" alt="Director of Affiliations Sign" class="ccert-sig-img">
                            </div>
                            <div class="ccert-sign-rule"></div>
                            <div class="ccert-sign-label">Director of Affiliations</div>
                            <div class="ccert-sign-org">CENTRAL BOARD</div>
                        </div>

                        <!-- Authorized Signatory (CMD) -->
                        <div class="ccert-signature-cell">
                            <div class="ccert-sig-box">
                                <img src="{{ $masterSignature }}" alt="Authorised Signatory" class="ccert-sig-img">
                            </div>
                            <div class="ccert-sign-rule"></div>
                            <div class="ccert-sign-label">Authorised Signatory</div>
                            <div class="ccert-sign-org">{{ $instName }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.ccert-outer-sheet {
    width: 297mm;
    max-width: 100%;
    min-height: 204mm;
    margin: 0 auto;
    background: #ffffff;
    padding: 4mm;
    box-shadow: 0 12px 38px rgba(15, 36, 71, 0.16);
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #0f172a;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
}

.ccert-gold-frame {
    border: 4.5px solid #b48528;
    padding: 3px;
    background: linear-gradient(135deg, #fffcf5 0%, #ffffff 50%, #fffdf7 100%);
    flex: 1;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
}

.ccert-inner-frame {
    border: 2px solid #0f2447;
    padding: 16px 26px 14px 26px;
    position: relative;
    overflow: hidden;
    flex: 1;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
}

.ccert-corner {
    position: absolute;
    width: 30px;
    height: 30px;
    border-color: #b48528;
    border-style: solid;
    z-index: 3;
    pointer-events: none;
}
.ccert-corner-tl { top: 5px; left: 5px; border-width: 3.5px 0 0 3.5px; }
.ccert-corner-tr { top: 5px; right: 5px; border-width: 3.5px 3.5px 0 0; }
.ccert-corner-bl { bottom: 5px; left: 5px; border-width: 0 0 3.5px 3.5px; }
.ccert-corner-br { bottom: 5px; right: 5px; border-width: 0 3.5px 3.5px 0; }

.ccert-content {
    position: relative;
    z-index: 2;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.ccert-header-layout {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 6px;
}

.ccert-logo-box {
    width: 120px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.ccert-main-logo {
    max-width: 116px;
    max-height: 88px;
    object-fit: contain;
}

.ccert-brand-box {
    flex-grow: 1;
    text-align: center;
}

.ccert-brand-title-row {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}

.ccert-title-inst {
    font-family: 'Cinzel', serif;
    font-size: 2.05rem;
    font-weight: 900;
    color: #0f2447;
    margin: 0;
    letter-spacing: 0.9px;
    text-transform: uppercase;
    line-height: 1.05;
}

.ccert-tagline-script {
    font-family: 'Great Vibes', cursive;
    font-size: 1.65rem;
    color: #b48528;
    font-weight: 600;
}

.ccert-legal-text {
    font-size: 0.78rem;
    color: #334155;
    margin-top: 3px;
    line-height: 1.35;
}

.ccert-cin-line {
    font-size: 0.80rem;
    color: #0f172a;
}

.ccert-auth-badge {
    display: inline-block;
    margin-top: 5px;
    padding: 3.5px 18px;
    background: linear-gradient(90deg, #0f2447 0%, #1e3a8a 50%, #0f2447 100%);
    color: #ffffff;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 1.1px;
    border-radius: 3px;
    border: 1px solid #d4af37;
    text-transform: uppercase;
}

.ccert-right-box {
    width: 120px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.ccert-centre-logo {
    max-width: 108px;
    max-height: 84px;
    object-fit: contain;
}

.ccert-code-badge {
    border: 1.5px solid #b48528;
    background: #fffbeb;
    border-radius: 6px;
    padding: 6px 10px;
    text-align: center;
}
.ccert-code-lbl {
    display: block;
    font-size: 0.56rem;
    font-weight: 800;
    color: #92400e;
    letter-spacing: 0.6px;
}
.ccert-code-val {
    display: block;
    font-size: 0.85rem;
    font-weight: 900;
    color: #0f2447;
    font-family: monospace;
}

.ccert-title-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin: 4px 0 8px 0;
}

.ccert-title-divider {
    flex-grow: 1;
    height: 2px;
    background: linear-gradient(90deg, transparent, #b48528, transparent);
}

.ccert-award-title {
    font-family: 'Cinzel', serif;
    font-size: 1.45rem;
    font-weight: 800;
    color: #92400e;
    letter-spacing: 1.8px;
    margin: 0;
    text-transform: uppercase;
    white-space: nowrap;
}

.ccert-body {
    text-align: center;
    padding: 0 22px;
}

.ccert-lead {
    font-size: 0.98rem;
    color: #475569;
    font-weight: 500;
    margin-bottom: 6px;
}

.ccert-centre-name {
    font-family: 'Cinzel', serif;
    font-size: 1.85rem;
    font-weight: 900;
    color: #0f2447;
    border-bottom: 2.5px solid #b48528;
    display: inline-block;
    padding: 0 22px 4px 22px;
    margin-bottom: 10px;
    letter-spacing: 0.7px;
}

.ccert-prose {
    font-size: 0.96rem;
    line-height: 1.65;
    color: #1e293b;
    max-width: 920px;
    margin: 0 auto 14px auto;
}

.ccert-meta-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    max-width: 920px;
    margin: 0 auto 10px auto;
}

.ccert-meta-card {
    background: #fdfbf4;
    border: 1.5px solid #d4af37;
    border-radius: 6px;
    padding: 7px 10px;
    text-align: center;
}
.ccert-meta-lbl {
    display: block;
    font-size: 0.66rem;
    font-weight: 800;
    text-transform: uppercase;
    color: #92400e;
    letter-spacing: 0.6px;
}
.ccert-meta-val {
    display: block;
    font-size: 0.92rem;
    font-weight: 800;
    color: #0f172a;
}

.ccert-footer-wrap {
    margin-top: 8px;
    border-top: 1px dashed #d4af37;
    padding-top: 8px;
}

.ccert-bottom-action-grid {
    display: grid;
    grid-template-columns: 88px 94px 1fr 136px 136px;
    align-items: end;
    gap: 10px;
}

.ccert-qr-cell { text-align: center; }
.ccert-qr-box {
    display: inline-block;
    padding: 3px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    line-height: 0;
}
.ccert-qr-box svg {
    width: 74px;
    height: 74px;
}
.ccert-qr-caption {
    font-size: 0.62rem;
    font-weight: 800;
    color: #0f2447;
    margin-top: 2px;
    text-transform: uppercase;
}

.ccert-verified-cell { text-align: center; }
.ccert-seal-wrap {
    width: 74px;
    height: 74px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ccert-verified-seal-img {
    width: 72px;
    height: 72px;
    object-fit: contain;
    mix-blend-mode: multiply;
}

.ccert-accreditation-cell {
    text-align: center;
    align-self: center;
}
.ccert-corporate-address {
    font-size: 0.68rem;
    font-weight: 700;
    color: #334155;
    margin-top: 3px;
}
.ccert-contact-strip {
    display: flex;
    justify-content: center;
    gap: 14px;
    flex-wrap: wrap;
    font-size: 0.65rem;
    font-weight: 700;
    color: #0f2447;
}

.ccert-signature-cell { text-align: center; }
.ccert-sig-box {
    height: 50px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    margin-bottom: 2px;
}
.ccert-sig-img {
    max-height: 46px;
    max-width: 128px;
    object-fit: contain;
    mix-blend-mode: multiply;
}
.ccert-sign-rule {
    border-top: 1.5px solid #0f2447;
    margin: 0 6px;
}
.ccert-sign-label {
    font-size: 0.72rem;
    font-weight: 800;
    color: #0f172a;
    margin-top: 2px;
}
.ccert-sign-org {
    font-size: 0.60rem;
    font-weight: 700;
    color: #64748b;
}

@media screen and (max-width: 991px) {
    .ccert-outer-sheet {
        width: 100% !important;
        min-height: auto !important;
        padding: 3px !important;
    }
    .ccert-inner-frame {
        padding: 12px 10px !important;
    }
    .ccert-header-layout {
        flex-direction: column !important;
        gap: 6px !important;
    }
    .ccert-title-inst {
        font-size: 1.15rem !important;
    }
    .ccert-award-title {
        font-size: 0.9rem !important;
        white-space: normal !important;
        text-align: center !important;
    }
    .ccert-centre-name {
        font-size: 1.1rem !important;
    }
    .ccert-meta-grid {
        grid-template-columns: 1fr 1fr !important;
    }
    .ccert-bottom-action-grid {
        grid-template-columns: 1fr 1fr !important;
        gap: 10px !important;
    }
    .ccert-accreditation-cell {
        grid-column: 1 / -1 !important;
    }
}

@media print {
    @page {
        size: A4 landscape;
        margin: 4mm;
    }
    html, body, .container-fluid {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        background: #ffffff !important;
        overflow: visible !important;
    }
    .no-print, .no-print-bar {
        display: none !important;
    }
    .ccert-outer-sheet {
        box-shadow: none !important;
        margin: 0 auto !important;
        padding: 0 !important;
        width: 289mm !important;
        max-width: 100% !important;
        height: 200mm !important;
        min-height: 200mm !important;
        page-break-inside: avoid !important;
        page-break-after: avoid !important;
    }
    .ccert-gold-frame {
        height: 100% !important;
        min-height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
    }
    .ccert-inner-frame {
        flex: 1 !important;
        height: 100% !important;
        min-height: 100% !important;
        padding: 12px 22px 10px 22px !important;
        display: flex !important;
        flex-direction: column !important;
    }
}
</style>
