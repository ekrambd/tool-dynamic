<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToolFixer — Free Online PDF & Document Tools Without Sign-In</title>
    <meta name="description" content="Convert Word to PDF, PDF to Word, PDF to JPG, and PNG to PDF online for free without sign-in. Fast, secure, and supports large files.">
    <meta name="author" content="Md Ekram Hossain, Web Developer">
    <meta name="geo.region" content="US">
    <meta name="geo.placename" content="United States">
    <link rel="canonical" href="{{ url('/') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @php
        $homeSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'ToolFixer',
            'url' => url('/'),
            'author' => [
                '@type' => 'Person',
                'name' => 'Md Ekram Hossain',
                'jobTitle' => 'Web Developer',
                'sameAs' => [
                    'https://www.linkedin.com/in/md-ekram-hossain-6a5375168/',
                    'https://www.zoominfo.com/p/Ekram-Hossain/8611001583',
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($homeSchema, JSON_UNESCAPED_SLASHES) !!}</script>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ url('/') }}"><img src="{{ asset('assets/logo.svg') }}" alt="ToolFixer Logo" width="32" height="32"><span>ToolFixer</span></a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            @foreach($tools->groupBy('category') as $category => $catTools)
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ $category }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        @foreach($catTools as $navTool)
                            <li><a class="dropdown-item" href="{{ url('/' . $navTool->slug) }}">{{ $navTool->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            <a class="nav-link fw-semibold" href="{{ url('/blog') }}">Blogs</a>
        </div>
    </div>
</nav>

<header class="py-5 bg-white border-bottom text-center">
    <div class="container">
        <h1 class="display-5 fw-bold">Free Online PDF &amp; Document Tools – Without Sign-In</h1>
        <p class="lead text-muted mx-auto" style="max-width: 700px;">
            Convert, merge, and transform your documents in seconds. 100% free, no registration required, and built for large files.
        </p>
    </div>
</header>

<main class="container py-5">
    <div class="row g-4">
        @foreach($tools as $tool)
            <div class="col-md-6 col-lg-3">
                <a href="{{ url('/' . $tool->slug) }}" class="text-decoration-none text-dark">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="fs-2 text-primary mb-3"><i class="fa-solid {{ $tool->icon ?? 'fa-file-pdf' }}"></i></div>
                            <h2 class="h5 fw-bold">{{ $tool->name }}</h2>
                            <p class="text-muted small mb-0">{{ $tool->short_description }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <section class="mt-5 pt-4">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold">Why Choose ToolFixer for Online File Conversion?</h2>
            <p class="text-muted mx-auto" style="max-width: 720px;">
                ToolFixer is designed to make everyday document and image conversions effortless. Whether you need to convert a single photo or combine multiple files for work or school, our browser-based utilities deliver fast, reliable results without clutter.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="fs-3 text-primary mb-3"><i class="fa-solid fa-unlock"></i></div>
                        <h3 class="h5 fw-bold">100% Free &amp; No Sign-In Required</h3>
                        <p class="text-muted small mb-0">
                            Get instant access to all image and document conversion tools without creating an account, entering an email address, or dealing with hidden paywalls. Every converted file is clean and free of watermarks.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="fs-3 text-primary mb-3"><i class="fa-solid fa-shield-halved"></i></div>
                        <h3 class="h5 fw-bold">Privacy-First File Handling</h3>
                        <p class="text-muted small mb-0">
                            Your files belong to you. All uploads are transmitted over encrypted HTTPS connections, processed solely to perform your requested conversion, and automatically deleted from our servers shortly after completion—with zero permanent storage.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="fs-3 text-primary mb-3"><i class="fa-solid fa-bolt"></i></div>
                        <h3 class="h5 fw-bold">Fast, Cross-Device Compatibility</h3>
                        <p class="text-muted small mb-0">
                            ToolFixer runs smoothly in any modern web browser on Windows, macOS, Linux, Android, and iOS. There is no heavy desktop software or mobile app to install—just upload, convert, and download in seconds.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-5 pt-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <h2 class="h4 fw-bold mb-4">Frequently Asked Questions</h2>
                <div class="accordion accordion-flush" id="homeFaqAccordion">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq1">
                                Are my uploaded files safe and private on ToolFixer?
                            </button>
                        </h3>
                        <div id="homeFaq1" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                            <div class="accordion-body text-muted small">
                                Yes. All file transfers are protected with HTTPS encryption, and uploaded or converted files are automatically removed from our servers within <strong>15 minutes</strong>. We never sell, share, or permanently store your files.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq2">
                                Are there any file size or daily usage limits?
                            </button>
                        </h3>
                        <div id="homeFaq2" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                            <div class="accordion-body text-muted small">
                                ToolFixer uses a chunked upload architecture so you can process large PDFs, Word documents, and high-resolution images reliably without hitting frustrating daily paywalls or forced sign-up prompts.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq3">
                                Which file formats does ToolFixer support?
                            </button>
                        </h3>
                        <div id="homeFaq3" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                            <div class="accordion-body text-muted small">
                                We support popular document and image formats including PDF, Word (DOCX), HEIC, WebP, PNG, and JPG/JPEG, plus utility tools like our online Image Color Picker for extracting HEX and RGB values.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq4">
                                Is ToolFixer completely free to use without registration?
                            </button>
                        </h3>
                        <div id="homeFaq4" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                            <div class="accordion-body text-muted small">
                                Yes, every tool on ToolFixer is 100% free to use with no sign-in, no subscription, and no watermarks added to your output files.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="py-4 bg-white border-top text-center text-muted small">
    <div class="container">
        &copy; {{ date('Y') }} ToolFixer by <a href="https://www.linkedin.com/in/md-ekram-hossain-6a5375168/" target="_blank" rel="author noopener noreferrer">Md Ekram Hossain (Web Developer)</a>. |
        <a href="{{ url('/about-us') }}">About Us</a> |
        <a href="{{ url('/contact') }}">Contact</a> |
        <a href="{{ url('/terms-and-conditions') }}">Terms &amp; Conditions</a> |
        <a href="{{ url('/privacy-policy') }}">Privacy Policy</a> |
        <a href="{{ url('/sitemap.xml') }}">Sitemap</a>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
