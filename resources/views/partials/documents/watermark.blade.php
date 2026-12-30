@php
    $wmWidth = $width ?? '260px';
    $wmOpacity = $opacity ?? '0.045';
    $wmLogo = $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png');
@endphp
<div class="doc-brand-watermark" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: {{ $wmWidth }}; max-width: 65%; opacity: {{ $wmOpacity }}; pointer-events: none; z-index: 0; text-align: center;">
    <img src="{{ $wmLogo }}" alt="Watermark" style="width: 100%; height: auto; object-fit: contain; mix-blend-mode: multiply; filter: grayscale(20%);">
</div>
