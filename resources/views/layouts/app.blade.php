<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE') . ' | Learn • Practice • Grow')</title>
    <meta name="description" content="@yield('meta_description', ($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE') . ' - Leading Computer Training Institute offering ADCA, DCA, Typing, Tally Prime with GST, and Programming courses in Sasbahana, Sheikhpura, Bihar.')">
    <meta name="keywords" content="@yield('meta_keywords', 'SKILL BHARAT COMPUTER INSTITUTE, Sheikhpura Computer Institute, ADCA, DCA, Typing, Tally Prime, Web Development, Certificate Verification, Bihar, Sasbahana')">
    <meta name="author" content="{{ $instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE' }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Browser Favicon & Touch Icons -->
    <link rel="icon" type="image/x-icon" href="{{ $instituteSettings['favicon_ico_url'] ?? asset('favicon.ico') }}">
    <link rel="shortcut icon" href="{{ $instituteSettings['favicon_ico_url'] ?? asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ $instituteSettings['favicon_48_url'] ?? asset('images/favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ $instituteSettings['favicon_96_url'] ?? ($instituteSettings['favicon_url'] ?? asset('images/favicon-96x96.png')) }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $instituteSettings['apple_touch_icon_url'] ?? asset('apple-touch-icon.png') }}">

    <!-- Open Graph / Facebook Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE' }}">
    <meta property="og:title" content="@yield('title', ($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE'))">
    <meta property="og:description" content="@yield('meta_description', 'Learn • Practice • Grow - Premier Computer Institute in Sheikhpura, Bihar.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('meta_image', $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png'))">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', ($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE'))">
    <meta name="twitter:description" content="@yield('meta_description', 'Learn • Practice • Grow - Premier Computer Institute in Sheikhpura, Bihar.')">
    <meta name="twitter:image" content="@yield('meta_image', $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png'))">

    <!-- Schema.org EducationalOrganization JSON-LD -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@type": "EducationalOrganization",
      "name": "{{ addslashes($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE') }}",
      "url": "{{ url('/') }}",
      "logo": "{{ $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png') }}",
      "telephone": "+91{{ $instituteSettings['contact_phone'] ?? '9162384660' }}",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "{{ addslashes($instituteSettings['corporate_address'] ?? 'Sasbahana, Sheikhpura, Bihar - 801105') }}",
        "addressRegion": "Bihar",
        "postalCode": "801105",
        "addressCountry": "IN"
      }
    }
    </script>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom Brand CSS -->
    <link rel="stylesheet" href="{{ asset('css/drishti-custom.css') }}?v={{ filemtime(public_path('css/drishti-custom.css')) }}">

    <style>
        :root {
            --brand-primary: {{ $instituteSettings['primary_color'] ?? '#001f6b' }};
            --brand-secondary: {{ $instituteSettings['secondary_color'] ?? '#0047ab' }};
            --brand-accent: {{ $instituteSettings['accent_color'] ?? '#d98a00' }};
            --brand-badge-text: "★  {{ addslashes(strtoupper($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE')) }}";
            --brand-inner-banner: url('{{ $instituteSettings['inner_banner_url'] ?? asset('images/banners/banner3.jpg') }}');
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Header (Sticky Topbar & Navbar) -->
    <header class="sticky-top">
        <!-- 1. Top Header Bar (Desktop & Mobile) -->
        <div class="dce-topbar py-1 py-lg-2">
            <div class="container">
                <!-- Desktop Header Topbar (>= 992px) -->
                <div class="row align-items-center d-none d-lg-flex">
                    <div class="col-lg-7">
                        <div class="d-flex align-items-center gap-4">
                            <!-- <span><i class="fa-solid fa-location-dot text-info me-2"></i>{{ $instituteSettings['corporate_address'] ?? 'Sasbahana, Sheikhpura, Bihar - 801105' }}</span> -->
                            <span><i class="fa-solid fa-phone text-warning me-2"></i><a href="tel:{{ $instituteSettings['contact_phone'] ?? '9162384660' }}">{{ $instituteSettings['contact_phone'] ?? '9162384660' }}</a></span>
                        </div>
                    </div>
                    <div class="col-lg-5 text-end">
                        <div class="d-inline-flex gap-2">
                            <a href="{{ route('student.login') }}" class="btn btn-sm btn-info text-white fw-bold px-3 shadow-sm dce-topbar-btn">
                                <i class="fa-solid fa-user-graduate me-1"></i> Student Login
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-sm btn-warning text-dark fw-bold px-3 shadow-sm dce-topbar-btn">
                                <i class="fa-solid fa-building-columns me-1"></i> Franchise Login
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Mobile & Tablet Header Topbar (< 992px) -->
                <div class="d-flex align-items-center justify-content-between gap-1.5 gap-sm-2 d-lg-none py-1">
                    <a href="tel:{{ $instituteSettings['contact_phone'] ?? '9162384660' }}" class="text-white text-decoration-none small d-flex align-items-center text-nowrap py-1" title="Helpline">
                        <i class="fa-solid fa-phone text-warning me-1"></i>
                        <span class="d-none d-sm-inline fw-semibold">{{ $instituteSettings['contact_phone'] ?? '9162384660' }}</span>
                        <span class="d-inline d-sm-none fw-semibold" style="font-size: 0.75rem;">Help</span>
                    </a>
                    <div class="d-flex align-items-center gap-1.5 gap-sm-2 flex-nowrap">
                        <a href="{{ route('student.login') }}" class="btn btn-sm btn-info text-white fw-bold d-inline-flex align-items-center justify-content-center gap-1 px-2.5 py-1 text-nowrap shadow-sm dce-topbar-btn" title="Student Login">
                            <i class="fa-solid fa-user-graduate"></i> <span>Student Login</span>
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-sm btn-warning text-dark fw-bold d-inline-flex align-items-center justify-content-center gap-1 px-2.5 py-1 text-nowrap shadow-sm dce-topbar-btn" title="Franchise Login">
                            <i class="fa-solid fa-building-columns"></i> <span>Franchise Login</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Main Navigation Bar -->
        <nav class="navbar navbar-expand-lg dce-navbar py-2 py-lg-3">
            <div class="container d-flex align-items-center justify-content-between flex-nowrap w-100">
                <!-- Brand / Logo (Clean 2-Line Lockup - Zero Clipping) -->
                <a class="dce-brand-logo d-flex align-items-center gap-2 text-decoration-none flex-shrink-0 me-3" href="{{ route('home') }}">
                    <img src="{{ $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png') }}" 
                         alt="{{ $instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE' }}" 
                         class="dce-brand-img rounded-circle bg-white flex-shrink-0 shadow-sm" 
                         style="width: 50px; height: 50px; object-fit: cover; border: 2px solid var(--brand-accent, #d98a00); padding: 1px;">
                    <div class="dce-brand-text d-flex flex-column justify-content-center">
                        @php
                            $__navName = trim($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE');
                            $__navWords = preg_split('/\s+/', $__navName);
                            $__navLine1A = $__navWords[0] ?? 'SKILL';
                            $__navLine1B = $__navWords[1] ?? '';
                            $__navLine2  = count($__navWords) > 2 ? implode(' ', array_slice($__navWords, 2)) : ($instituteSettings['institute_tagline'] ?? 'Learn • Practice • Grow');
                        @endphp
                        <div class="dce-brand-title fw-extrabold text-nowrap" style="background: none; -webkit-text-fill-color: initial; font-size: 1.24rem; line-height: 1.05; letter-spacing: -0.3px;">
                            <span style="color: var(--brand-primary, #001f6b);">{{ $__navLine1A }}</span>@if($__navLine1B) <span style="color: var(--brand-accent, #d98a00);">{{ $__navLine1B }}</span>@endif
                        </div>
                        <div class="text-nowrap fw-bold text-uppercase" style="font-size: 0.64rem; letter-spacing: 1.15px; color: #334155; line-height: 1.25; margin-top: 2px;">
                            {{ $__navLine2 }}
                        </div>
                    </div>
                </a>

                <!-- Mobile Offcanvas Hamburger Menu Toggle -->
                <div class="d-flex align-items-center d-lg-none flex-shrink-0 ms-2">
                    <button class="navbar-toggler border-0 shadow-none rounded-3 bg-light d-flex align-items-center justify-content-center p-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#dceOffcanvasNav" aria-controls="dceOffcanvasNav" aria-expanded="false" aria-label="Open Navigation Menu" style="width: 38px; height: 38px;">
                        <i class="fa-solid fa-bars fs-5 text-dark"></i>
                    </button>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="collapse navbar-collapse d-none d-lg-flex" id="dceNavbarContent">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                        </li>

                        <!-- About Us Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->is('about-us*') || request()->is('company*') || request()->is('chairman*') || request()->is('mission*') || request()->is('corporate-members*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                About Us
                            </a>
                            <ul class="dropdown-menu shadow-sm border-0 mt-2">
                                <li><a class="dropdown-item py-2" href="{{ route('about') }}"><i class="fa-solid fa-circle-info text-primary me-2"></i>About Us</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('company') }}"><i class="fa-solid fa-id-card text-info me-2"></i>Company Profile</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('chairman') }}"><i class="fa-solid fa-user-tie text-success me-2"></i>Chairman's Message</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('mission') }}"><i class="fa-solid fa-bullseye text-danger me-2"></i>Mission & Vision</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('members') }}"><i class="fa-solid fa-users text-warning me-2"></i>Corporate Members</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('facilities') }}"><i class="fa-solid fa-chalkboard-user text-purple me-2"></i>Our Facilities</a></li>
                            </ul>
                        </li>

                        <!-- Courses Listing -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
                        </li>

                        <!-- Student Zone Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->is('check-*') || request()->is('online-payment*') || request()->is('admission-enquiry*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Student Zone
                            </a>
                            <ul class="dropdown-menu shadow-sm border-0 mt-2">
                                <li><a class="dropdown-item py-2" href="{{ route('verify.certificate') }}"><i class="fa-solid fa-certificate text-warning me-2"></i>Check Certificate / Marksheet</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('verify.admission') }}"><i class="fa-solid fa-id-badge text-primary me-2"></i>Check Admission Status</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('verify.student.search') }}"><i class="fa-solid fa-id-card text-purple me-2"></i>Check Student ID Card</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('payment.index') }}"><i class="fa-solid fa-credit-card text-success me-2"></i>Online Fee Payment</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('student.login') }}"><i class="fa-solid fa-graduation-cap text-info me-2"></i>Student Login</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('enquiry.admission') }}"><i class="fa-solid fa-clipboard-question text-danger me-2"></i>Admission Enquiry</a></li>
                            </ul>
                        </li>

                        <!-- Franchise Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->is('franchise*') || request()->is('frenchise*') || request()->is('search_centre*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Franchise
                            </a>
                            <ul class="dropdown-menu shadow-sm border-0 mt-2">
                                <li><a class="dropdown-item py-2" href="{{ route('franchise.apply') }}"><i class="fa-solid fa-file-signature text-primary me-2"></i>Apply for New Franchise</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('franchise.search') }}"><i class="fa-solid fa-address-card text-success me-2"></i>Check Center ID Card</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('franchise.search') }}"><i class="fa-solid fa-magnifying-glass-location text-info me-2"></i>Search Franchise Centre</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('franchise.status') }}"><i class="fa-solid fa-hourglass-half text-warning me-2"></i>Franchise Application Status</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('login') }}"><i class="fa-solid fa-door-open text-primary me-2"></i>Franchise Login</a></li>
                            </ul>
                        </li>

                        <!-- Store / E-Books Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('store.*') || request()->routeIs('student.mock-tests.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-store text-warning me-1"></i> Store / E-Books
                            </a>
                            <ul class="dropdown-menu shadow-sm border-0 mt-2">
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('store.index') }}">
                                        <i class="fa-solid fa-book-open text-primary me-2"></i>E-Books &amp; Video Store
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('mock-tests.index') }}">
                                        <i class="fa-solid fa-stopwatch-20 text-warning me-2"></i>Online Mock Tests
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('mock-tests.my-purchases') }}">
                                        <i class="fa-solid fa-receipt text-success me-2"></i>My Purchases
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Gallery Dropdown (with Blog submenu) -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('gallery') || request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('gallery') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Gallery
                            </a>
                            <ul class="dropdown-menu shadow-sm border-0 mt-2">
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('gallery') }}">
                                        <i class="fa-solid fa-images text-primary me-2"></i>Campus Gallery
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('blog.index') }}">
                                        <i class="fa-solid fa-newspaper text-info me-2"></i>Blog &amp; News
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-nowrap {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact Us</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Slide-Out Mobile Navigation Drawer (Offcanvas) -->
        <div class="offcanvas offcanvas-end d-lg-none dce-mobile-drawer" tabindex="-1" id="dceOffcanvasNav" aria-labelledby="dceOffcanvasNavLabel">
            <div class="offcanvas-header bg-dark text-white p-3 align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png') }}" 
                         alt="{{ $instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE' }}" 
                         class="rounded-circle bg-white flex-shrink-0 shadow-sm" 
                         style="width: 44px; height: 44px; object-fit: cover; border: 2px solid #f5a623; padding: 1px;">
                    <div>
                        <div class="fw-bold fs-6 lh-1" id="dceOffcanvasNavLabel">
                            <span style="color: #ffffff;">{{ $instituteSettings['brand_short_name'] ?? 'SKILL BHARAT' }}</span>
                        </div>
                        <span style="color: #ffd166; font-size: 0.68rem;">{{ $instituteSettings['institute_tagline'] ?? 'Learn • Practice • Grow' }}</span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <div class="offcanvas-body p-0 d-flex flex-column justify-content-between">
                <div>
                    <!-- Quick Mobile Action Buttons Bar -->
                    <div class="p-3 bg-light border-bottom">
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="{{ route('student.login') }}" class="btn btn-info text-white w-100 fw-bold py-2 shadow-sm d-flex align-items-center justify-content-center gap-1.5" style="min-height: 44px;">
                                    <i class="fa-solid fa-graduation-cap"></i> Student Login
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('login') }}" class="btn btn-warning text-dark w-100 fw-bold py-2 shadow-sm d-flex align-items-center justify-content-center gap-1.5" style="min-height: 44px;">
                                    <i class="fa-solid fa-building-columns"></i> Franchise Login
                                </a>
                            </div>
                            <div class="col-12 mt-2">
                                <a href="{{ route('enquiry.admission') }}" class="btn btn-primary w-100 fw-bold py-2 shadow-sm d-flex align-items-center justify-content-center gap-2" style="min-height: 44px;">
                                    <i class="fa-solid fa-paper-plane"></i> Online Admission Enquiry
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Navigation Menu -->
                    <ul class="list-unstyled mb-0 dce-mobile-nav-list">
                        <li>
                            <a href="{{ route('home') }}" class="dce-mobile-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                                <i class="fa-solid fa-house me-3 text-primary"></i> Home
                            </a>
                        </li>

                        <!-- About Us Accordion -->
                        <li class="dce-mobile-accordion-group">
                            <a class="dce-mobile-nav-item d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#mobileAboutCollapse" role="button" aria-expanded="false">
                                <span><i class="fa-solid fa-circle-info me-3 text-info"></i> About Institute</span>
                                <i class="fa-solid fa-chevron-down small text-muted"></i>
                            </a>
                            <div class="collapse {{ request()->is('about-us*') || request()->is('company*') || request()->is('chairman*') || request()->is('mission*') || request()->is('corporate-members*') ? 'show' : '' }}" id="mobileAboutCollapse">
                                <div class="ps-4 bg-light py-1 border-start border-3 border-info ms-3">
                                    <a href="{{ route('about') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-angle-right me-2"></i>About Us</a>
                                    <a href="{{ route('company') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-angle-right me-2"></i>Company Profile</a>
                                    <a href="{{ route('chairman') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-angle-right me-2"></i>Chairman's Message</a>
                                    <a href="{{ route('mission') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-angle-right me-2"></i>Mission & Vision</a>
                                    <a href="{{ route('members') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-angle-right me-2"></i>Corporate Members</a>
                                    <a href="{{ route('facilities') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-angle-right me-2"></i>Our Facilities</a>
                                </div>
                            </div>
                        </li>

                        <li>
                            <a href="{{ route('courses.index') }}" class="dce-mobile-nav-item {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-book-bookmark me-3 text-success"></i> Courses Directory
                            </a>
                        </li>

                        <!-- Student Zone Accordion -->
                        <li class="dce-mobile-accordion-group">
                            <a class="dce-mobile-nav-item d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#mobileStudentCollapse" role="button" aria-expanded="false">
                                <span><i class="fa-solid fa-user-graduate me-3 text-warning"></i> Student Zone</span>
                                <i class="fa-solid fa-chevron-down small text-muted"></i>
                            </a>
                            <div class="collapse {{ request()->is('check-*') || request()->is('online-payment*') || request()->is('admission-enquiry*') ? 'show' : '' }}" id="mobileStudentCollapse">
                                <div class="ps-4 bg-light py-1 border-start border-3 border-warning ms-3">
                                    <a href="{{ route('verify.certificate') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-certificate me-2 text-warning"></i>Check Certificate / Marksheet</a>
                                    <a href="{{ route('verify.admission') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-id-badge me-2 text-primary"></i>Check Admission Status</a>
                                    <a href="{{ route('verify.student.search') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-id-card me-2 text-purple"></i>Check Student ID Card</a>
                                    <a href="{{ route('payment.index') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-credit-card me-2 text-success"></i>Online Fee Payment</a>
                                    <a href="{{ route('student.login') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-graduation-cap me-2 text-info"></i>Student Login</a>
                                    <a href="{{ route('enquiry.admission') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-clipboard-question me-2 text-danger"></i>Admission Enquiry</a>
                                </div>
                            </div>
                        </li>

                        <!-- Franchise Accordion -->
                        <li class="dce-mobile-accordion-group">
                            <a class="dce-mobile-nav-item d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#mobileFranchiseCollapse" role="button" aria-expanded="false">
                                <span><i class="fa-solid fa-building-columns me-3 text-primary"></i> Franchise Panel</span>
                                <i class="fa-solid fa-chevron-down small text-muted"></i>
                            </a>
                            <div class="collapse {{ request()->is('franchise*') || request()->is('frenchise*') || request()->is('search_centre*') ? 'show' : '' }}" id="mobileFranchiseCollapse">
                                <div class="ps-4 bg-light py-1 border-start border-3 border-primary ms-3">
                                    <a href="{{ route('franchise.apply') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-file-signature me-2 text-primary"></i>Apply for Franchise</a>
                                    <a href="{{ route('franchise.search') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-address-card me-2 text-success"></i>Check Center ID Card</a>
                                    <a href="{{ route('franchise.search') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-magnifying-glass-location me-2 text-info"></i>Search Study Centre</a>
                                    <a href="{{ route('franchise.status') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-hourglass-half me-2 text-warning"></i>Franchise Status</a>
                                    <a href="{{ route('login') }}" class="dce-mobile-sub-item"><i class="fa-solid fa-door-open me-2 text-primary"></i>Franchise Login</a>
                                </div>
                            </div>
                        </li>

                        <!-- Store / E-Books Accordion -->
                        <li class="dce-mobile-accordion-group">
                            <a class="dce-mobile-nav-item d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#mobileStoreCollapse" role="button" aria-expanded="false">
                                <span><i class="fa-solid fa-store me-3 text-warning"></i> Store / E-Books</span>
                                <i class="fa-solid fa-chevron-down small text-muted"></i>
                            </a>
                            <div class="collapse {{ request()->routeIs('store.*') || request()->routeIs('student.mock-tests.*') ? 'show' : '' }}" id="mobileStoreCollapse">
                                <div class="ps-4 bg-light py-1 border-start border-3 border-warning ms-3">
                                    <a href="{{ route('store.index') }}" class="dce-mobile-sub-item">
                                        <i class="fa-solid fa-book-open me-2 text-primary"></i>E-Books &amp; Video Store
                                    </a>
                                    <a href="{{ route('mock-tests.index') }}" class="dce-mobile-sub-item">
                                        <i class="fa-solid fa-stopwatch-20 me-2 text-warning"></i>Online Mock Tests
                                    </a>
                                </div>
                            </div>
                        </li>

                        <!-- Gallery Accordion (with Blog submenu) -->
                        <li class="dce-mobile-accordion-group">
                            <a class="dce-mobile-nav-item d-flex justify-content-between align-items-center {{ request()->routeIs('gallery') || request()->routeIs('blog.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#mobileGalleryCollapse" role="button" aria-expanded="{{ request()->routeIs('gallery') || request()->routeIs('blog.*') ? 'true' : 'false' }}">
                                <span><i class="fa-solid fa-images me-3 text-purple"></i> Gallery</span>
                                <i class="fa-solid fa-chevron-down small text-muted"></i>
                            </a>
                            <div class="collapse {{ request()->routeIs('gallery') || request()->routeIs('blog.*') ? 'show' : '' }}" id="mobileGalleryCollapse">
                                <div class="ps-4 bg-light py-1 border-start border-3 border-info ms-3">
                                    <a href="{{ route('gallery') }}" class="dce-mobile-sub-item">
                                        <i class="fa-solid fa-images me-2 text-primary"></i>Campus Gallery
                                    </a>
                                    <a href="{{ route('blog.index') }}" class="dce-mobile-sub-item">
                                        <i class="fa-solid fa-newspaper me-2 text-info"></i>Blog &amp; News
                                    </a>
                                </div>
                            </div>
                        </li>

                        <li>
                            <a href="{{ route('contact') }}" class="dce-mobile-nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                                <i class="fa-solid fa-envelope me-3 text-danger"></i> Contact Us
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Drawer Contact Footer -->
                <div class="p-3 bg-dark text-white border-top">
                    <div class="small fw-semibold mb-2 text-white-50"><i class="fa-solid fa-headset me-1 text-warning"></i> Need Direct Help?</div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <a href="tel:{{ $instituteSettings['contact_phone'] ?? '9162384660' }}" class="btn btn-sm btn-outline-light w-50 d-flex align-items-center justify-content-center gap-1.5" style="min-height: 40px;">
                            <i class="fa-solid fa-phone text-warning"></i> Call Us
                        </a>
                        <a href="https://api.whatsapp.com/send?phone=91{{ $instituteSettings['contact_phone'] ?? '9162384660' }}&text=Hi%20Tech%20Era%20Computer" target="_blank" class="btn btn-sm btn-success w-50 d-flex align-items-center justify-content-center gap-1.5" style="min-height: 40px;">
                            <i class="fa-brands fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                    <div class="text-white-50" style="font-size: 0.72rem;">
                        <i class="fa-solid fa-location-dot me-1 text-info"></i> {{ $instituteSettings['corporate_address'] ?? 'Sasbahana, Sheikhpura, Bihar - 801105' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Animated Notice Ticker / Marquee -->
        @php
            $marqueeNotices = \App\Models\Notice::where('is_marquee', true)->where('status', true)->latest()->take(5)->get();
        @endphp
        @if($marqueeNotices->isNotEmpty())
        <div class="dce-marquee-container">
            <div class="container d-flex align-items-center">
                <span class="dce-marquee-label me-3"><i class="fa-solid fa-bullhorn me-1"></i> Latest Updates</span>
                <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();">
                    @foreach($marqueeNotices as $notice)
                        <span class="me-4"><i class="fa-solid fa-star text-light me-1"></i> {{ $notice->title }}</span>
                    @endforeach
                </marquee>
            </div>
        </div>
        @endif

        <!-- 3.5. Government & Global Authorizations Marquee (MSME, ISO, MCA, etc.) -->
        @if(!request()->routeIs('home'))
        <div class="govt-accreditation-marquee bg-white border-bottom shadow-xs py-1.5 overflow-hidden">
            <div class="container-fluid px-2 px-md-3 d-flex align-items-center">
                <div class="accred-marquee-badge d-none d-md-flex align-items-center gap-1.5 me-3 flex-shrink-0 bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill small fw-bold text-uppercase" style="font-size: 0.72rem;">
                    <i class="fa-solid fa-award text-warning"></i>
                    <span>Govt. Approved:</span>
                </div>
                <div class="flex-grow-1 overflow-hidden position-relative">
                    <div class="govt-topbar-track py-0.5">
                        <!-- Set 1 -->
                        <div class="govt-topbar-card" title="MSME - Ministry of Micro, Small & Medium Enterprises (Govt. of India)">
                            <img src="{{ asset('images/badges/msme.png') }}" alt="MSME">
                        </div>
                        <div class="govt-topbar-card" title="ISO 9001:2015 Certified Quality Management System">
                            <img src="{{ asset('images/badges/iso.png') }}" alt="ISO 9001:2015">
                        </div>
                        <div class="govt-topbar-card" title="MCA - Ministry of Corporate Affairs (Govt. of India)">
                            <img src="{{ asset('images/badges/mca.png') }}" alt="Ministry of Corporate Affairs">
                        </div>
                        <div class="govt-topbar-card" title="Skill India - कौशल भारत, कुशल भारत">
                            <img src="{{ asset('images/badges/skill-india.png') }}" alt="Skill India">
                        </div>
                        <div class="govt-topbar-card" title="Startup India - DPIIT Govt. of India">
                            <img src="{{ asset('images/badges/startup-india.png') }}" alt="Startup India">
                        </div>
                        <div class="govt-topbar-card" title="Digital India - Power to Empower">
                            <img src="{{ asset('images/badges/digital-india.png') }}" alt="Digital India">
                        </div>
                        <div class="govt-topbar-card" title="NITI Aayog - National Institution for Transforming India">
                            <img src="{{ asset('images/badges/niti-aayog.png') }}" alt="NITI Aayog">
                        </div>
                        <div class="govt-topbar-card" title="IAF - International Accreditation Forum">
                            <img src="{{ asset('images/badges/iaf.png') }}" alt="IAF Accredited">
                        </div>

                        <!-- Continuous Loop Duplicate -->
                        <div class="govt-topbar-card" title="MSME - Ministry of Micro, Small & Medium Enterprises (Govt. of India)">
                            <img src="{{ asset('images/badges/msme.png') }}" alt="MSME">
                        </div>
                        <div class="govt-topbar-card" title="ISO 9001:2015 Certified Quality Management System">
                            <img src="{{ asset('images/badges/iso.png') }}" alt="ISO 9001:2015">
                        </div>
                        <div class="govt-topbar-card" title="MCA - Ministry of Corporate Affairs (Govt. of India)">
                            <img src="{{ asset('images/badges/mca.png') }}" alt="Ministry of Corporate Affairs">
                        </div>
                        <div class="govt-topbar-card" title="Skill India - कौशल भारत, कुशल भारत">
                            <img src="{{ asset('images/badges/skill-india.png') }}" alt="Skill India">
                        </div>
                        <div class="govt-topbar-card" title="Startup India - DPIIT Govt. of India">
                            <img src="{{ asset('images/badges/startup-india.png') }}" alt="Startup India">
                        </div>
                        <div class="govt-topbar-card" title="Digital India - Power to Empower">
                            <img src="{{ asset('images/badges/digital-india.png') }}" alt="Digital India">
                        </div>
                        <div class="govt-topbar-card" title="NITI Aayog - National Institution for Transforming India">
                            <img src="{{ asset('images/badges/niti-aayog.png') }}" alt="NITI Aayog">
                        </div>
                        <div class="govt-topbar-card" title="IAF - International Accreditation Forum">
                            <img src="{{ asset('images/badges/iaf.png') }}" alt="IAF Accredited">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </header>

    <!-- 4. Flash Notifications & Alerts -->
    @if(!request()->routeIs('password.request') && !request()->routeIs('password.reset') && !request()->routeIs('login') && !request()->routeIs('student.login'))
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <strong class="d-block mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i> Please check the form errors:</strong>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
    @endif

    <!-- 5. Main Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- 6. Need Assistance Helpline Strip -->
    <section class="py-4 text-white text-center" style="background: linear-gradient(90deg, #0a192f 0%, #0f172a 50%, #0284c7 100%);">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-8">
                    <h3 class="fw-bold mb-1"><i class="fa-solid fa-headset text-warning me-2"></i> Need Admission Guidance or Information?</h3>
                    <p class="mb-0 text-light opacity-75">Connect directly with SKILL BHARAT COMPUTER INSTITUTE Helpdesk for prompt assistance.</p>
                </div>
                <div class="col-lg-4 mt-3 mt-lg-0">
                    <a href="tel:{{ $instituteSettings['contact_phone'] ?? '9162384660' }}" class="btn btn-warning text-dark btn-lg fw-bold px-4 rounded-2 shadow-sm">
                        <i class="fa-solid fa-phone-volume me-2"></i> {{ $instituteSettings['contact_phone'] ?? '9162384660' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Comprehensive Footer -->
    <footer class="dce-footer">
        <div class="container">
            <div class="row g-4">
                <!-- About Col -->
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ $instituteSettings['logo_url'] ?? asset('images/skill-bharat-logo.png') }}" 
                             alt="{{ $instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE' }}" 
                             class="rounded-circle bg-white flex-shrink-0 shadow" 
                             style="width: 62px; height: 62px; object-fit: cover; border: 2px solid #f5a623; padding: 1px;">
                        <div>
                            <h4 class="text-white fw-bold mb-0" style="font-size: 1.15rem; line-height: 1.25;">
                                {{ $instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE' }}
                            </h4>
                            <div class="small" style="color: #ffd166;">{{ $instituteSettings['institute_tagline'] ?? 'Learn • Practice • Grow' }}</div>
                        </div>
                    </div>
                    <p class="text-secondary small mb-3">
                        {{ $instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE' }} is a premier computer technology institute offering career-oriented IT programs, programming, accounting, and typing courses designed to build job-ready digital skills.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="https://api.whatsapp.com/send?phone=91{{ $instituteSettings['contact_phone'] ?? '9162384660' }}&text={{ urlencode('Hi ' . ($instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE')) }}" target="_blank" class="btn btn-outline-light btn-sm rounded-circle" style="width:36px; height:36px;"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="tel:{{ $instituteSettings['contact_phone'] ?? '9162384660' }}" class="btn btn-outline-light btn-sm rounded-circle" style="width:36px; height:36px;"><i class="fa-solid fa-phone"></i></a>
                    </div>
                </div>

                <!-- Fast Links -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h5>Quick Links</h5>
                    <ul class="dce-footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About Institute</a></li>
                        <li><a href="{{ route('courses.index') }}">Courses Directory</a></li>
                        <li><a href="{{ route('gallery') }}">Campus Gallery</a></li>
                        <li><a href="{{ route('facilities') }}">Lab Facilities</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Student & Franchise Links -->
                <div class="col-lg-3 col-md-6 col-6">
                    <h5>Student & Verification</h5>
                    <ul class="dce-footer-links">
                        <li><a href="{{ route('verify.certificate') }}">Check Certificate / Marksheet</a></li>
                        <li><a href="{{ route('verify.admission') }}">Check Admission Status</a></li>
                        <li><a href="{{ route('payment.index') }}">Online Fee Payment</a></li>
                        <li><a href="{{ route('student.login') }}">Student Login</a></li>
                        <li><a href="{{ route('enquiry.admission') }}">Admission Enquiry</a></li>
                        <li><a href="{{ route('franchise.search') }}">Search Centre Locator</a></li>
                    </ul>
                </div>

                <!-- Contact & Corporate Office -->
                <div class="col-lg-3 col-md-6">
                    <h5>Institute Campus</h5>
                    <ul class="dce-footer-links text-secondary small">
                        <!-- <li class="mb-2"><i class="fa-solid fa-location-dot text-info me-2"></i> {{ $instituteSettings['corporate_address'] ?? 'Sasbahana, Sheikhpura, Bihar - 801105' }}</li> -->
                        <li class="mb-2"><i class="fa-solid fa-phone text-warning me-2"></i> +91 {{ $instituteSettings['contact_phone'] ?? '9162384660' }}</li>
                        @if(!empty($instituteSettings['contact_email']))
                        <li class="mb-2"><i class="fa-solid fa-envelope text-info me-2"></i> {{ $instituteSettings['contact_email'] }}</li>
                        @endif
                        <li class="mb-2"><i class="fa-solid fa-clock text-success me-2"></i> Mon - Sat: 08:00 AM - 07:00 PM</li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Legal Bar -->
            <div class="dce-footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div>
                    &copy; {{ date('Y') }} <strong>{{ $instituteSettings['institute_name'] ?? 'SKILL BHARAT COMPUTER INSTITUTE' }}</strong>. All Rights Reserved.
                </div>
                <div class="d-flex gap-3 small">
                    <a href="{{ route('privacy') }}" class="text-secondary text-decoration-none">Privacy Policy</a>
                    <a href="{{ route('terms') }}" class="text-secondary text-decoration-none">Terms & Conditions</a>
                    <a href="{{ route('refund') }}" class="text-secondary text-decoration-none">Refund & Cancellation</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- 8. Floating Quick-Contact Badges -->
    <a href="https://wa.me/91{{ $instituteSettings['whatsapp_number'] ?? ($instituteSettings['contact_phone'] ?? '9162384660') }}?text=Hello%20Tech%20Era%20Computer,%20I%20have%20an%20enquiry" target="_blank" class="dce-float-whatsapp" title="Chat on WhatsApp" aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
        <span class="dce-float-whatsapp-ping"></span>
    </a>

    <div class="dce-float-helpline d-none d-md-flex">
        <a href="tel:{{ $instituteSettings['contact_phone'] ?? '9162384660' }}" title="Call Helpline"><i class="fa-solid fa-phone"></i></a>
    </div>

    <!-- 9. Mobile Bottom Footer Navigation Bar -->
    <nav class="d-md-none fixed-bottom bg-white border-top shadow-lg py-1" style="z-index: 1040;">
        <div class="container-fluid px-1">
            <div class="row g-0 text-center align-items-center">
                <div class="col">
                    <a href="{{ route('home') }}" class="d-flex flex-column align-items-center text-decoration-none py-1 {{ request()->routeIs('home') ? 'text-primary fw-bold' : 'text-secondary' }}">
                        <i class="fa-solid fa-house mb-1" style="font-size: 1.15rem;"></i>
                        <span style="font-size: 0.68rem;">Home</span>
                    </a>
                </div>
                <div class="col">
                    <a href="{{ route('student.login') }}" class="d-flex flex-column align-items-center text-decoration-none py-1 {{ request()->routeIs('student.login*') ? 'text-primary fw-bold' : 'text-secondary' }}">
                        <i class="fa-solid fa-user-graduate mb-1" style="font-size: 1.15rem;"></i>
                        <span style="font-size: 0.68rem;">Student Login</span>
                    </a>
                </div>
                <div class="col">
                    <a href="{{ route('login') }}" class="d-flex flex-column align-items-center text-decoration-none py-1 {{ request()->is('login*') ? 'text-primary fw-bold' : 'text-secondary' }}">
                        <i class="fa-solid fa-building-columns mb-1" style="font-size: 1.15rem;"></i>
                        <span style="font-size: 0.68rem;">Franchise Login</span>
                    </a>
                </div>
                <div class="col">
                    <a href="{{ route('blog.index') }}" class="d-flex flex-column align-items-center text-decoration-none py-1 {{ request()->routeIs('blog.*') ? 'text-primary fw-bold' : 'text-secondary' }}">
                        <i class="fa-solid fa-newspaper mb-1" style="font-size: 1.15rem;"></i>
                        <span style="font-size: 0.68rem;">Blog</span>
                    </a>
                </div>
                <div class="col">
                    <a href="javascript:void(0)" class="d-flex flex-column align-items-center text-decoration-none py-1 text-secondary" data-bs-toggle="offcanvas" data-bs-target="#dceOffcanvasNav">
                        <i class="fa-solid fa-bars mb-1" style="font-size: 1.15rem;"></i>
                        <span style="font-size: 0.68rem;">Menu</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery 3.7.1 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Custom Brand JS -->
    <script src="{{ asset('js/drishti-custom.js') }}"></script>

    @stack('scripts')
</body>
</html>
