<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | ToolFixer</title>
    <meta name="description" content="Contact ToolFixer for technical support, bug reports, or feedback regarding our free online PDF and image tools.">
    <link rel="canonical" href="{{ url('/contact') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ url('/') }}"><img src="{{ asset('assets/logo.svg') }}" alt="ToolFixer Logo" width="32" height="32"><span>ToolFixer</span></a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link" href="{{ url('/') }}">All Tools</a>
            <a class="nav-link" href="{{ url('/about-us') }}">About Us</a>
            <a class="nav-link active fw-semibold" href="{{ url('/contact') }}">Contact</a>
        </div>
    </div>
</nav>

<main class="container py-5" style="max-width: 820px;">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h1 class="h2 fw-bold mb-3">Contact ToolFixer</h1>
            <p class="text-muted">
                Have a question, found a conversion bug, or want to suggest a new utility tool? You can reach the developer directly through the verified profiles below.
            </p>
            <div class="list-group list-group-flush mt-4">
                <div class="list-group-item px-0 py-3">
                    <strong>Developer &amp; Maintainer:</strong> Md Ekram Hossain (Web Developer at Artificial Soft)
                </div>
                <div class="list-group-item px-0 py-3">
                    <strong>LinkedIn:</strong>
                    <a href="https://www.linkedin.com/in/md-ekram-hossain-6a5375168/" target="_blank" rel="author noopener noreferrer">linkedin.com/in/md-ekram-hossain-6a5375168</a>
                </div>
                <div class="list-group-item px-0 py-3">
                    <strong>ZoomInfo:</strong>
                    <a href="https://www.zoominfo.com/p/Ekram-Hossain/8611001583" target="_blank" rel="author noopener noreferrer">zoominfo.com/p/Ekram-Hossain/8611001583</a>
                </div>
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
