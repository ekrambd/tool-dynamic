<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->meta_title }}</title>
    <meta name="description" content="{{ $post->meta_description }}">
    <meta name="author" content="Md Ekram Hossain, Web Developer">
    <link rel="canonical" href="{{ url('/blog/' . $post->slug) }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .blog-content { font-size: 1.05rem; line-height: 1.8; color: #334155; }
        .blog-content h2 { font-size: 1.35rem; font-weight: 700; color: #0f172a; margin-top: 1.75rem; margin-bottom: 0.75rem; }
        .blog-content p { margin-bottom: 1.1rem; }
        .blog-content ul { padding-left: 1.3rem; margin-bottom: 1.25rem; }
        .blog-content li { margin-bottom: 0.5rem; }
    </style>
    @php
        $authorSchema = [
            '@type' => 'Person',
            'name' => 'Md Ekram Hossain',
            'jobTitle' => 'Web Developer',
            'worksFor' => ['@type' => 'Organization', 'name' => 'Artificial Soft'],
            'alumniOf' => ['@type' => 'CollegeOrUniversity', 'name' => 'Royal University of Dhaka'],
            'sameAs' => [
                'https://www.linkedin.com/in/md-ekram-hossain-6a5375168/',
                'https://www.zoominfo.com/p/Ekram-Hossain/8611001583',
            ],
        ];

        $articleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post->title,
            'description' => $post->meta_description,
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url('/blog/' . $post->slug)],
            'datePublished' => $post->created_at?->toAtomString(),
            'dateModified' => $post->updated_at?->toAtomString(),
            'author' => $authorSchema,
            'publisher' => ['@type' => 'Organization', 'name' => 'ToolFixer', 'url' => url('/')],
        ];

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blogs', 'item' => url('/blog')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => url('/blog/' . $post->slug)],
            ],
        ];

        preg_match_all('/<li><strong>\d+\.\s*(.*?)<\/strong>\s*(.*?)<\/li>/s', $post->content, $faqMatches, PREG_SET_ORDER);
        $faqEntities = [];
        foreach ($faqMatches as $m) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name' => trim(strip_tags($m[1])),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($m[2]))],
            ];
        }
        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqEntities,
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES) !!}</script>
    @if(!empty($faqEntities))
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES) !!}</script>
    @endif
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">ToolFixer</a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link" href="{{ url('/') }}">All Tools</a>
            <a class="nav-link" href="{{ url('/blog') }}">Blog</a>
        </div>
    </div>
</nav>

<main class="container py-5" style="max-width: 860px;">
    <article class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h1 class="h2 fw-bold mb-2">{{ $post->title }}</h1>
            <p class="text-muted small mb-4">
                By <a href="https://www.linkedin.com/in/md-ekram-hossain-6a5375168/" target="_blank" rel="author noopener noreferrer">Md Ekram Hossain</a> (Web Developer at Artificial Soft) · Updated {{ $post->updated_at?->format('M d, Y') }}
            </p>
            <div class="blog-content">{!! $post->content !!}</div>

            @if($post->related_tool_slug)
                <div class="mt-4 p-3 bg-light rounded border d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Ready to convert right now?</span>
                    <a href="{{ url('/' . $post->related_tool_slug) }}" class="btn btn-primary btn-sm">Open Free Tool</a>
                </div>
            @endif
        </div>
    </article>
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
