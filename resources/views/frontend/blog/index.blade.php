<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog &amp; Guides | ToolFixer – Free Online Document Tools</title>
    <meta name="description" content="Step-by-step guides on converting PDFs, Word documents, and HEIC images for free without sign-in.">
    <link rel="canonical" href="{{ url('/blog') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">ToolFixer</a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link" href="{{ url('/') }}">All Tools</a>
            <a class="nav-link active fw-semibold" href="{{ url('/blog') }}">Blog</a>
        </div>
    </div>
</nav>

<main class="container py-5" style="max-width: 960px;">
    <h1 class="h2 fw-bold mb-4">Document &amp; Image Conversion Guides</h1>
    <div class="row g-4">
        @foreach($posts as $post)
            <div class="col-md-6">
                <a href="{{ url('/blog/' . $post->slug) }}" class="text-decoration-none text-dark">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <span class="badge bg-primary-subtle text-primary mb-2">Guide</span>
                            <h2 class="h5 fw-bold">{{ $post->title }}</h2>
                            <p class="text-muted small mb-0">{{ $post->excerpt }}</p>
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
</body>
</html>
