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
