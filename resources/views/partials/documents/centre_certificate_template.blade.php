{{-- SHARED MASTER AUTHORIZED STUDY CENTRE AFFILIATION CERTIFICATE (A4 LANDSCAPE) --}}
@php
    $instName = strtoupper($instituteSettings['institute_name'] ?? 'TECH ERA COMPUTER');
    $parentFoundation = 'TECH ERA COMPUTER (OPC) PVT. LTD.';
    $cinNumber = 'U85499BR2026OPC090202';
    $regOffice = $instituteSettings['corporate_address'] ?? 'Sasbahana, Sheikhpura, Bihar - 801105';
    $helplinePhone = $instituteSettings['contact_phone'] ?? '9162384660';
    $officialEmail = $instituteSettings['official_email'] ?? 'info@techeracomputer.in';
    $websiteUrl = $instituteSettings['website'] ?? 'www.techeracomputer.in';

    $techEraLogo = $instituteSettings['logo_url'] ?? asset('images/tech-era-logo.png');
    $centreLogo = $centre->centre_logo_url ?? null;
    $masterSeal = asset('images/tech-era-seal.png');
    $masterSignature = asset('images/deepak-kumar-signature.png');
    $examControllerSignature = asset('images/exam-controller-signature.png');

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
        <img src="{{ asset('images/certificate-bg-design.png') }}" alt="" class="ccert-bg-design-img">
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
                    <!-- Left: Tech Era Transparent Logo -->
                    <div class="ccert-logo-box">
                        <img src="{{ $techEraLogo }}"
                             alt="{{ $instName }}"
                             class="ccert-main-logo"
                             onerror="this.onerror=null;this.src='{{ asset('images/tech-era-logo.png') }}';">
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
                                <img src="{{ $masterSeal }}" alt="Tech Era Official Mohar" class="ccert-verified-seal-img">
                            </div>
                            <div class="ccert-sign-label">Official Mohar</div>
                            <div class="ccert-sign-org">H.O. SEAL</div>
                        </div>

                        <!-- Center: 8 Accreditation Badges & Corporate Contact -->
                        <div class="ccert-accreditation-cell">
                            @include('partials.documents.accreditation_badges', [
                                'height' => '24px',
                                'gap' => '8px',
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
    width: 285mm;
    max-width: 100%;
    margin: 0 auto;
    background: #ffffff;
    padding: 5px;
    box-shadow: 0 12px 38px rgba(15, 36, 71, 0.16);
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #0f172a;
    box-sizing: border-box;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
}

.ccert-gold-frame {
    border: none;
    padding: 0;
    background: #ffffff;
    position: relative;
    overflow: hidden;
    box-sizing: border-box;
}

.ccert-bg-design-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: fill;
    z-index: 0;
    pointer-events: none;
}

.ccert-inner-frame {
    border: none;
    padding: 34px 52px 24px 52px;
    position: relative;
    z-index: 1;
    background: transparent;
    overflow: hidden;
    box-sizing: border-box;
}

.ccert-corner {
    display: none;
}
.ccert-corner-tl { top: 4px; left: 4px; border-width: 3px 0 0 3px; }
.ccert-corner-tr { top: 4px; right: 4px; border-width: 3px 3px 0 0; }
.ccert-corner-bl { bottom: 4px; left: 4px; border-width: 0 0 3px 3px; }
.ccert-corner-br { bottom: 4px; right: 4px; border-width: 0 3px 3px 0; }

.ccert-content {
    position: relative;
    z-index: 2;
}

.ccert-header-layout {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 6px;
    padding-left: 116px;
}

.ccert-logo-box {
    width: 112px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.ccert-main-logo {
    max-width: 108px;
    max-height: 78px;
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
    gap: 10px;
    flex-wrap: wrap;
}

.ccert-title-inst {
    font-family: 'Cinzel', serif;
    font-size: 1.85rem;
    font-weight: 900;
    color: #0f2447;
    margin: 0;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    line-height: 1.05;
}

.ccert-tagline-script {
    font-family: 'Great Vibes', cursive;
    font-size: 1.45rem;
    color: #b48528;
    font-weight: 600;
}

.ccert-legal-text {
    font-size: 0.72rem;
    color: #334155;
    margin-top: 2px;
    line-height: 1.3;
}

.ccert-cin-line {
    font-size: 0.74rem;
    color: #0f172a;
}

.ccert-auth-badge {
    display: inline-block;
    margin-top: 4px;
    padding: 2.5px 16px;
    background: linear-gradient(90deg, #0f2447 0%, #1e3a8a 50%, #0f2447 100%);
    color: #ffffff;
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 1px;
    border-radius: 3px;
    border: 1px solid #d4af37;
    text-transform: uppercase;
}

.ccert-right-box {
    width: 112px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.ccert-centre-logo {
    max-width: 96px;
    max-height: 76px;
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
    font-size: 1.25rem;
    font-weight: 800;
    color: #92400e;
    letter-spacing: 1.5px;
    margin: 0;
    text-transform: uppercase;
    white-space: nowrap;
}

.ccert-body {
    text-align: center;
    padding: 0 18px;
}

.ccert-lead {
    font-size: 0.88rem;
    color: #475569;
    font-weight: 500;
    margin-bottom: 4px;
}

.ccert-centre-name {
    font-family: 'Cinzel', serif;
    font-size: 1.55rem;
    font-weight: 900;
    color: #0f2447;
    border-bottom: 2px solid #b48528;
    display: inline-block;
    padding: 0 18px 3px 18px;
    margin-bottom: 8px;
    letter-spacing: 0.6px;
}

.ccert-prose {
    font-size: 0.85rem;
    line-height: 1.55;
    color: #1e293b;
    max-width: 860px;
    margin: 0 auto 10px auto;
}

.ccert-meta-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    max-width: 860px;
    margin: 0 auto 10px auto;
}

.ccert-meta-card {
    background: #fdfbf4;
    border: 1px solid #d4af37;
    border-radius: 5px;
    padding: 5px 8px;
    text-align: center;
}
.ccert-meta-lbl {
    display: block;
    font-size: 0.58rem;
    font-weight: 800;
    text-transform: uppercase;
    color: #92400e;
    letter-spacing: 0.6px;
}
.ccert-meta-val {
    display: block;
    font-size: 0.82rem;
    font-weight: 800;
    color: #0f172a;
}

.ccert-footer-wrap {
    margin-top: 6px;
    border-top: 1px dashed #d4af37;
    padding-top: 6px;
}

.ccert-bottom-action-grid {
    display: grid;
    grid-template-columns: 76px 82px 1fr 116px 116px;
    align-items: end;
    gap: 8px;
    padding-right: 116px;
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
    width: 60px;
    height: 60px;
}
.ccert-qr-caption {
    font-size: 0.55rem;
    font-weight: 800;
    color: #0f2447;
    margin-top: 2px;
    text-transform: uppercase;
}

.ccert-verified-cell { text-align: center; }
.ccert-seal-wrap {
    width: 64px;
    height: 64px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ccert-verified-seal-img {
    width: 62px;
    height: 62px;
    object-fit: contain;
}

.ccert-accreditation-cell {
    text-align: center;
    align-self: center;
}
.ccert-corporate-address {
    font-size: 0.62rem;
    font-weight: 700;
    color: #334155;
    margin-top: 2px;
}
.ccert-contact-strip {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
    font-size: 0.6rem;
    font-weight: 700;
    color: #0f2447;
}

.ccert-signature-cell { text-align: center; }
.ccert-sig-box {
    height: 44px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    margin-bottom: 2px;
}
.ccert-sig-img {
    max-height: 40px;
    max-width: 112px;
    object-fit: contain;
}
.ccert-sign-rule {
    border-top: 1.5px solid #0f2447;
    margin: 0 6px;
}
.ccert-sign-label {
    font-size: 0.64rem;
    font-weight: 800;
    color: #0f172a;
    margin-top: 2px;
}
.ccert-sign-org {
    font-size: 0.54rem;
    font-weight: 700;
    color: #64748b;
}

@media screen and (max-width: 991px) {
    .ccert-outer-sheet {
        width: 100% !important;
        padding: 3px !important;
    }
    .ccert-inner-frame {
        padding: 22px 16px !important;
    }
    .ccert-header-layout,
    .ccert-bottom-action-grid {
        padding-left: 0 !important;
        padding-right: 0 !important;
        background: rgba(255, 255, 255, 0.92);
        border-radius: 10px;
        padding: 10px !important;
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
        padding: 2mm !important;
        width: 100% !important;
        max-width: 288mm !important;
        height: auto !important;
        page-break-inside: avoid !important;
        page-break-after: avoid !important;
    }
    .ccert-inner-frame {
        padding: 26px 46px 20px 46px !important;
    }
}
</style>
