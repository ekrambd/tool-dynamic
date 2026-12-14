<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | ToolFixer</title>
    <meta name="description" content="Read the ToolFixer Privacy Policy. Learn how we protect your uploaded files with HTTPS encryption and automatic deletion after conversion.">
    <link rel="canonical" href="{{ url('/privacy-policy') }}">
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
            <a class="nav-link active fw-semibold" href="{{ url('/privacy-policy') }}">Privacy Policy</a>
            <a class="nav-link" href="{{ url('/terms-and-conditions') }}">Terms</a>
        </div>
    </div>
</nav>

<main class="container py-5" style="max-width: 900px;">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h1 class="h2 fw-bold mb-2">Privacy Policy</h1>
            <p class="text-muted small mb-4">Last updated: {{ date('F d, Y') }}</p>

            <div class="alert alert-success border-0">
                <strong>Zero Data Storage Guarantee:</strong> We do <strong>not</strong> save, store, archive, or sell any user's personal data or uploaded files. All temporary uploaded and converted files are automatically and permanently deleted from our server within <strong>15 minutes</strong>.
            </div>

            <h2 class="h5 fw-bold mt-4">1. No Sign-In &amp; Zero Personal Data Collection</h2>
            <p class="text-muted">ToolFixer does not require registration, email addresses, or accounts. Tools such as our Image Color Picker run 100% locally in your browser without uploading any files.</p>

            <h2 class="h5 fw-bold mt-4">2. How Uploaded Files Are Handled</h2>
            <p class="text-muted">When you use server-assisted converters (such as Word to PDF, PDF to Word, PDF to JPG, or HEIC conversion), your file is transmitted over HTTPS, processed temporarily, and automatically deleted immediately after your download completes.</p>

            <h2 class="h5 fw-bold mt-4">3. Cookies &amp; Analytics</h2>
            <p class="text-muted">We may use essential technical cookies for security (such as CSRF protection) and standard analytics or advertising partners (such as Google AdSense) to keep our tools 100% free. You can manage cookie preferences in your browser settings.</p>

            <h2 class="h5 fw-bold mt-4">4. Third-Party Links</h2>
            <p class="text-muted">Our pages may include links to authoritative technical standards (such as ISO, W3C, and MDN). We are not responsible for the privacy practices of external websites.</p>

            <h2 class="h5 fw-bold mt-4">5. Contact</h2>
            <p class="text-muted">If you have any questions about this Privacy Policy, you can reach the developer via <a href="https://www.linkedin.com/in/md-ekram-hossain-6a5375168/" target="_blank" rel="noopener noreferrer">LinkedIn</a>.</p>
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
