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
                <strong>ToolFixer</strong> is a free, privacy-first online utility platform built to help students, creators, developers, and everyday users convert PDFs, Word documents, and images in seconds—<strong>without sign-in, subscriptions, or watermarks</strong>.
            </p>

            <h2 class="h5 fw-bold mt-4">Our Mission</h2>
            <p class="text-muted">
                Most online file converters force users to create accounts, hit restrictive daily limits, or wait through unreliable uploads. ToolFixer was built with a simple mission: to simplify everyday digital file conversion and optimization tasks with speed, reliability, and zero friction. Powered by a chunked upload architecture, our platform handles both quick single-file conversions and larger documents smoothly right in your browser.
            </p>

            <h2 class="h5 fw-bold mt-4">What We Offer</h2>
            <p class="text-muted">
                ToolFixer provides a growing suite of fast, browser-based utilities tailored for modern workflows. Whether you are converting iPhone photos with our <strong>HEIC to JPG</strong> and <strong>HEIC to PNG</strong> converters, optimizing web graphics with <strong>WebP to JPG/PNG</strong> and <strong>PNG to JPG</strong> tools, or managing documents with <strong>PDF to Word</strong>, <strong>Word to PDF</strong>, <strong>PDF to JPG</strong>, and <strong>Combine JPG to PDF</strong>, every tool works seamlessly across Windows, macOS, Android, and iOS without installing extra software.
            </p>

            <h2 class="h5 fw-bold mt-4">Security &amp; Privacy Commitment</h2>
            <p class="text-muted">
                Your privacy comes first. Every file uploaded to ToolFixer is transmitted over an encrypted HTTPS connection and processed strictly to complete your conversion. We never sell, share, or permanently store your documents or images—temporary files are automatically deleted from our servers shortly after your download is ready.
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
