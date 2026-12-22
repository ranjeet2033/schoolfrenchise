@php
    $badgeHeight = $height ?? '26px';
    $badgeGap = $gap ?? '10px';
    $badgeMaxWidth = $maxWidth ?? 'none';
    $extraClass = $class ?? '';

    $badges = [
        ['file' => 'mca.png', 'alt' => 'Ministry of Corporate Affairs - Government of India'],
        ['file' => 'iso.png', 'alt' => 'ISO 9001:2015 Certified Company'],
        ['file' => 'iaf.png', 'alt' => 'International Accreditation Forum (IAF)'],
        ['file' => 'msme.png', 'alt' => 'MSME - Micro, Small & Medium Enterprises'],
        ['file' => 'niti-aayog.png', 'alt' => 'NITI Aayog - Government of India'],
        ['file' => 'skill-india.png', 'alt' => 'Skill India - Kaushal Bharat Kushal Bharat'],
        ['file' => 'digital-india.png', 'alt' => 'Digital India - Power To Empower'],
        ['file' => 'startup-india.png', 'alt' => '#startupindia'],
    ];
@endphp

<div class="doc-accred-strip {{ $extraClass }}"
     style="display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: {{ $badgeGap }}; max-width: {{ $badgeMaxWidth }}; margin-left: auto; margin-right: auto;">
    @foreach ($badges as $badge)
        <img src="{{ asset('images/badges/' . $badge['file']) }}"
             alt="{{ $badge['alt'] }}"
             title="{{ $badge['alt'] }}"
             style="height: {{ $badgeHeight }}; width: auto; max-width: 90px; object-fit: contain; display: block; flex-shrink: 0;">
    @endforeach
</div>
