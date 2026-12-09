<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms &amp; Conditions | ToolFixer</title>
    <meta name="description" content="Read the Terms and Conditions for using ToolFixer free online PDF, Word, and image conversion tools.">
    <link rel="canonical" href="{{ url('/terms-and-conditions') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ url('/') }}"><img src="{{ asset('assets/logo.svg') }}" alt="ToolFixer Logo" width="32" height="32"><span>ToolFixer</span></a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link" href="{{ url('/') }}">All Tools</a>
            <a class="nav-link" href="{{ url('/about-us') }}">About Us</a>
            <a class="nav-link" href="{{ url('/privacy-policy') }}">Privacy Policy</a>
            <a class="nav-link active fw-semibold" href="{{ url('/terms-and-conditions') }}">Terms</a>
        </div>
    </div>
</nav>

<main class="container py-5" style="max-width: 900px;">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h1 class="h2 fw-bold mb-2">Terms &amp; Conditions</h1>
            <p class="text-muted small mb-4">Last updated: {{ date('F d, Y') }}</p>

            <h2 class="h5 fw-bold mt-4">1. Acceptance of Terms</h2>
            <p class="text-muted">By accessing and using ToolFixer, you agree to be bound by these Terms &amp; Conditions. All tools are provided free of charge without sign-in for lawful personal and business document processing.</p>

            <h2 class="h5 fw-bold mt-4">2. Acceptable Use</h2>
            <p class="text-muted">You agree not to upload malicious files, malware, copyrighted material you do not own or have permission to convert, or attempt to overload or disrupt our servers through automated scraping or abuse.</p>

            <h2 class="h5 fw-bold mt-4">3. File Ownership &amp; Temporary Processing</h2>
            <p class="text-muted">You retain 100% ownership and copyright of all files you upload and convert. Files are processed temporarily and automatically deleted after download.</p>

            <h2 class="h5 fw-bold mt-4">4. Disclaimer of Warranties</h2>
            <p class="text-muted">ToolFixer is provided on an "as-is" and "as-available" basis. While we strive for accurate formatting and 99.9% uptime, we do not guarantee uninterrupted service or error-free conversions for every complex file.</p>

            <h2 class="h5 fw-bold mt-4">5. Limitation of Liability</h2>
            <p class="text-muted">In no event shall ToolFixer or its developer be liable for any indirect, incidental, or consequential damages arising from your use of the service. Always keep backups of your original files.</p>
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
