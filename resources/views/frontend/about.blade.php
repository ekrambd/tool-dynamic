<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | ToolFixer – Free Online PDF & Document Tools</title>
    <meta name="description" content="Learn about ToolFixer, our mission to provide fast, free, and privacy-first PDF and image conversion tools without sign-in, built by Md Ekram Hossain.">
    <meta name="author" content="Md Ekram Hossain, Web Developer">
    <link rel="canonical" href="{{ url('/about-us') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ url('/') }}"><img src="{{ asset('assets/logo.svg') }}" alt="ToolFixer Logo" width="32" height="32"><span>ToolFixer</span></a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link" href="{{ url('/') }}">All Tools</a>
            <a class="nav-link active fw-semibold" href="{{ url('/about-us') }}">About Us</a>
            <a class="nav-link" href="{{ url('/privacy-policy') }}">Privacy Policy</a>
            <a class="nav-link" href="{{ url('/terms-and-conditions') }}">Terms</a>
        </div>
    </div>
</nav>

<main class="container py-5" style="max-width: 900px;">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h1 class="h2 fw-bold mb-3">About ToolFixer</h1>
            <p class="text-muted">
                <strong>ToolFixer</strong> is a free, privacy-first online utility platform built to help students, professionals, and businesses convert PDFs, Word documents, and images in seconds—<strong>without sign-in, subscriptions, or watermarks</strong>.
            </p>

            <h2 class="h5 fw-bold mt-4">Why We Built ToolFixer</h2>
            <p class="text-muted">
                Most online document converters force users to create accounts, hit strict daily limits, or wait through slow uploads. ToolFixer solves this with a <strong>chunked upload architecture</strong> that handles large files reliably and deletes temporary files automatically after download.
            </p>

            <h2 class="h5 fw-bold mt-4">About the Developer (E-E-A-T)</h2>
            <p class="text-muted">
                ToolFixer is designed, developed, and maintained by <strong>Md Ekram Hossain</strong>, a <strong>Web Developer at Artificial Soft</strong> with a B.Sc. in Computer Science & Engineering (CSE) from Royal University of Dhaka.
            </p>
            <div class="d-flex gap-2 mt-3">
                <a href="https://www.linkedin.com/in/md-ekram-hossain-6a5375168/" target="_blank" rel="author noopener noreferrer" class="btn btn-sm btn-outline-primary">
                    <i class="fa-brands fa-linkedin me-1"></i>LinkedIn Profile
                </a>
                <a href="https://www.zoominfo.com/p/Ekram-Hossain/8611001583" target="_blank" rel="author noopener noreferrer" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-address-card me-1"></i>ZoomInfo Profile
                </a>
            </div>
        </div>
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
</body>
</html>
