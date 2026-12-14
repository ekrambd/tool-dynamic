<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $tool->meta_title }}</title>
    <meta name="description" content="{{ $tool->meta_description }}">
    <meta name="author" content="Md Ekram Hossain, Web Developer">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="geo.region" content="US">
    <meta name="geo.placename" content="United States">
    <link rel="canonical" href="{{ url('/' . $tool->slug) }}">
    <link rel="alternate" hreflang="en-us" href="{{ url('/' . $tool->slug) }}">
    <link rel="alternate" hreflang="x-default" href="{{ url('/' . $tool->slug) }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $tool->meta_title }}">
    <meta property="og:description" content="{{ $tool->meta_description }}">
    <meta property="og:url" content="{{ url('/' . $tool->slug) }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $tool->meta_title }}">
    <meta name="twitter:description" content="{{ $tool->meta_description }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @php
        $authorSchema = [
            '@type' => 'Person',
            '@id' => url('/') . '#author',
            'name' => 'Md Ekram Hossain',
            'alternateName' => 'Ekram Hossain',
            'jobTitle' => 'Web Developer',
            'description' => 'Web Developer at Artificial Soft with a B.Sc. in Computer Science & Engineering (CSE) from Royal University of Dhaka, specializing in secure web applications and online document tools.',
            'worksFor' => [
                '@type' => 'Organization',
                'name' => 'Artificial Soft',
            ],
            'alumniOf' => [
                '@type' => 'CollegeOrUniversity',
                'name' => 'Royal University of Dhaka',
            ],
            'knowsAbout' => ['Web Development', 'PDF Processing', 'Document Conversion', 'File Security'],
            'url' => 'https://www.linkedin.com/in/md-ekram-hossain-6a5375168/',
            'sameAs' => [
                'https://www.linkedin.com/in/md-ekram-hossain-6a5375168/',
                'https://www.zoominfo.com/p/Ekram-Hossain/8611001583',
            ],
        ];

        $webPageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $tool->meta_title,
            'url' => url('/' . $tool->slug),
            'description' => $tool->meta_description,
            'inLanguage' => 'en-US',
            'datePublished' => $tool->created_at?->toAtomString(),
            'dateModified' => $tool->updated_at?->toAtomString(),
            'author' => $authorSchema,
            'reviewedBy' => $authorSchema,
        ];

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $tool->name, 'item' => url('/' . $tool->slug)],
            ],
        ];

        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($tool->faqs ?? [])->map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f['question'] ?? '',
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer'] ?? ''],
            ])->values()->all(),
        ];

        $howToSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'HowTo',
            'name' => $tool->h1_title,
            'author' => $authorSchema,
            'step' => collect($tool->conversion_steps ?? [])->map(fn ($s, $i) => [
                '@type' => 'HowToStep',
                'position' => $i + 1,
                'name' => $s['title'] ?? '',
                'text' => $s['description'] ?? '',
            ])->values()->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($webPageSchema, JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($howToSchema, JSON_UNESCAPED_SLASHES) !!}</script>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ url('/') }}"><img src="{{ asset('assets/logo.svg') }}" alt="ToolFixer Logo" width="32" height="32"><span>ToolFixer</span></a>
        @php $navGroups = \App\Models\Tool::where('is_active', true)->orderBy('sort_order')->get()->groupBy('category'); @endphp
        <div class="navbar-nav ms-auto flex-row gap-3">
            @foreach($navGroups as $category => $catTools)
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ $category }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        @foreach($catTools as $navTool)
                            <li><a class="dropdown-item {{ $navTool->id === $tool->id ? 'active' : '' }}" href="{{ url('/' . $navTool->slug) }}">{{ $navTool->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            <a class="nav-link fw-semibold" href="{{ url('/blog') }}">Blogs</a>
        </div>
    </div>
</nav>

<main class="container py-5">
    {{-- H1 Primary Keyword + H2 Secondary Keyword + AEO Paragraph --}}
    <section class="text-center mb-4">
        <h1 class="display-6 fw-bold">{{ $tool->h1_title }}</h1>
        @if($tool->h2_subtitle)
            <h2 class="h5 text-primary fw-semibold mt-2">{{ $tool->h2_subtitle }}</h2>
        @endif
        @if($tool->aeo_paragraph)
            <p class="text-muted mx-auto mt-3" style="max-width: 780px;">{{ $tool->aeo_paragraph }}</p>
        @endif
    </section>

    {{-- Tool Interactive Area: Color Picker OR Chunked File Upload --}}
    @if($tool->slug === 'image-color-picker')
    <section class="card shadow-sm border-0 mx-auto mb-5" style="max-width: 820px;">
        <div class="card-body p-4 text-center">
            <input type="file" id="cpInput" accept="image/*" class="form-control mb-3">
            <div id="cpCanvasWrapper" class="position-relative d-inline-block d-none">
                <button type="button" id="cpRemoveBtn" class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-2 shadow" title="Remove Image" aria-label="Remove Image" style="width: 32px; height: 32px; line-height: 1; z-index: 5;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <canvas id="cpCanvas" class="border rounded mx-auto img-fluid" style="cursor: crosshair; max-height: 420px;"></canvas>
            </div>
            <div id="cpResult" class="row g-2 mt-3 d-none align-items-center justify-content-center">
                <div class="col-auto">
                    <div id="cpSwatch" class="rounded border" style="width: 48px; height: 48px; background: #2563eb;"></div>
                </div>
                <div class="col-auto">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">HEX</span>
                        <input type="text" id="cpHex" class="form-control" readonly style="width: 95px;">
                        <button class="btn btn-outline-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('cpHex').value)">Copy</button>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">RGB</span>
                        <input type="text" id="cpRgb" class="form-control" readonly style="width: 145px;">
                        <button class="btn btn-outline-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('cpRgb').value)">Copy</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @else
    <section class="card shadow-sm border-0 mx-auto mb-5" style="max-width: 760px;">
        <div class="card-body p-4 p-md-5 text-center">
            <div id="dropZone" class="border border-2 border-primary border-dashed rounded-3 p-5 bg-white" style="cursor: pointer;">
                <i class="fa-solid {{ $tool->icon ?? 'fa-cloud-arrow-up' }} fs-1 text-primary mb-3"></i>
                <h3 class="h5 fw-bold">Drop your file here or click to browse</h3>
                <p class="text-muted small mb-0">
                    Supports large files via chunked <span class="fw-bold text-success text-decoration-underline" style="cursor: pointer;">upload</span>. 100% Free &amp; No Sign-In.
                    @if(!empty($allowedExts))
                        <span class="d-block mt-1 fw-semibold text-primary">Allowed: {{ strtoupper(implode(', ', $allowedExts)) }}</span>
                    @endif
                </p>
                <input type="file" id="fileInput" class="d-none" @if($acceptAttr) accept="{{ $acceptAttr }}" @endif>
            </div>

            <div id="errorAlert" class="alert alert-danger mt-3 d-none mb-0"></div>

            <div id="imagePreviewWrapper" class="mt-4 d-none">
                <img id="imagePreviewImg" src="" alt="Uploaded Image Preview" class="img-fluid rounded border shadow-sm mb-2 d-none" style="max-height: 240px;">
                <p id="imagePreviewName" class="small text-muted fw-semibold mb-2 d-none"></p>
            </div>

            <div id="progressWrapper" class="mt-4 d-none">
                <div class="d-flex justify-content-between small fw-semibold mb-1">
                    <span id="statusText">Uploading &amp; processing...</span>
                    <span id="progressPercent">0%</span>
                </div>
                <div class="progress" style="height: 22px;">
                    <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%;">0%</div>
                </div>
                <p id="processingWarning" class="text-warning small mt-2 mb-0"><i class="fa-solid fa-triangle-exclamation"></i> Please do not reload or close this page while processing.</p>
            </div>

            <div id="downloadWrapper" class="mt-4 d-none">
                <div class="alert alert-success">Conversion complete! Your file is ready.</div>
                <div id="imageSizeWrapper" class="mb-3 d-none">
                    <div class="small fw-semibold text-muted mb-2">Select Download Size:</div>
                    <div class="btn-group flex-wrap" role="group" aria-label="Image size options">
                        <input type="radio" class="btn-check" name="imgScale" id="scale100" value="100" checked>
                        <label class="btn btn-outline-primary btn-sm" for="scale100">Original (100%)</label>

                        <input type="radio" class="btn-check" name="imgScale" id="scale75" value="75">
                        <label class="btn btn-outline-primary btn-sm" for="scale75">75% (Large)</label>

                        <input type="radio" class="btn-check" name="imgScale" id="scale50" value="50">
                        <label class="btn btn-outline-primary btn-sm" for="scale50">50% (Medium)</label>

                        <input type="radio" class="btn-check" name="imgScale" id="scale25" value="25">
                        <label class="btn btn-outline-primary btn-sm" for="scale25">25% (Small)</label>

                        <input type="radio" class="btn-check" name="imgScale" id="scale10" value="10">
                        <label class="btn btn-outline-primary btn-sm" for="scale10">10% (Thumb)</label>
                    </div>
                </div>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a id="downloadBtn" href="#" class="btn btn-success btn-lg px-4">
                        <i class="fa-solid fa-download me-2"></i><span id="downloadBtnText">Download Converted File</span>
                    </a>
                    <button type="button" id="removeFileBtn" class="btn btn-outline-danger btn-lg px-4">
                        <i class="fa-solid fa-trash me-2"></i>Remove File
                    </button>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Step-by-Step Conversion Guide (ul/li with detailed content) --}}
    @if(!empty($tool->conversion_steps))
    <section class="card border-0 shadow-sm mb-5">
        <div class="card-body p-4">
            <h2 class="h4 fw-bold mb-3">How to Use {{ $tool->name }} (Step-by-Step)</h2>
            <ul class="list-group list-group-flush">
                @foreach($tool->conversion_steps as $index => $step)
                    <li class="list-group-item px-0 py-3">
                        <strong class="text-primary">Step {{ $index + 1 }}: {{ $step['title'] ?? '' }}</strong>
                        <p class="text-muted mb-0 mt-1">{{ $step['description'] ?? '' }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
    @endif

    {{-- More Tools You May Also Need (Inbound Category Links) --}}
    @if($relatedTools->isNotEmpty())
    <section class="mb-5">
        <h2 class="h4 fw-bold mb-3">More Tools You May Also Need</h2>
        <div class="row g-3">
            @foreach($relatedTools as $rel)
                <div class="col-md-6 col-lg-3">
                    <a href="{{ url('/' . $rel->slug) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h3 class="h6 fw-bold text-primary">{{ $rel->name }}</h3>
                                <p class="text-muted small mb-0">{{ $rel->short_description }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Supporting Blog Inbound Link --}}
    @if(!empty($supportingBlog))
    <section class="mb-5">
        <h2 class="h4 fw-bold mb-3">Related Guide &amp; Best Practices</h2>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <span class="badge bg-primary-subtle text-primary mb-1">Technical Guide</span>
                    <h3 class="h5 fw-bold mb-1">
                        <a href="{{ url('/blog/' . $supportingBlog->slug) }}" class="text-decoration-none text-dark">{{ $supportingBlog->title }}</a>
                    </h3>
                    <p class="text-muted small mb-0">{{ $supportingBlog->excerpt }}</p>
                </div>
                <a href="{{ url('/blog/' . $supportingBlog->slug) }}" class="btn btn-outline-primary btn-sm flex-shrink-0">Read Full Guide</a>
            </div>
        </div>
    </section>
    @endif

    {{-- FAQ Section --}}
    @if(!empty($tool->faqs))
    <section class="mb-5">
        <h2 class="h4 fw-bold mb-3">Frequently Asked Questions</h2>
        <div class="accordion" id="faqAccordion">
            @foreach($tool->faqs as $i => $faq)
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button fw-bold {{ $i > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">
                            {{ $faq['question'] ?? '' }}
                        </button>
                    </h3>
                    <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">{{ $faq['answer'] ?? '' }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Semantic SEO Article with Contextual Outbound Links --}}
    @if(!empty($tool->outbound_links))
    <section class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">How {{ $tool->name }} Works Under the Hood</h2>
            <p class="text-muted mb-2">
                Modern document conversion relies on strict formatting and compression standards so your files look identical across Windows, macOS, and mobile devices. When you use our <strong>{{ $tool->primary_keyword }}</strong> tool, every uploaded file is processed in alignment with the
                @if(isset($tool->outbound_links[0]))
                    <a href="{{ $tool->outbound_links[0]['url'] }}" target="_blank" rel="noopener noreferrer">{{ $tool->outbound_links[0]['anchor_text'] ?? $tool->outbound_links[0]['title'] }}</a>
                @endif
                to ensure fonts, margins, and visual fidelity remain intact.
            </p>
            <p class="text-muted mb-0">
                Unlike legacy desktop software that requires heavy installations, our browser-based workflow handles large files in small chunks while respecting
                @if(isset($tool->outbound_links[1]))
                    <a href="{{ $tool->outbound_links[1]['url'] }}" target="_blank" rel="noopener noreferrer">{{ $tool->outbound_links[1]['anchor_text'] ?? $tool->outbound_links[1]['title'] }}</a>
                @endif
                @if(isset($tool->outbound_links[2]))
                    and <a href="{{ $tool->outbound_links[2]['url'] }}" target="_blank" rel="noopener noreferrer">{{ $tool->outbound_links[2]['anchor_text'] ?? $tool->outbound_links[2]['title'] }}</a>
                @endif.
                This guarantees clean, portable output that opens reliably in any modern viewer without requiring sign-in.
            </p>
        </div>
    </section>
    @endif

    {{-- E-E-A-T Author & Trustworthiness Section --}}
    <section class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div class="d-flex align-items-start gap-3">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 56px; height: 56px; font-size: 1.2rem;">
                    EH
                </div>
                <div>
                    <span class="badge bg-primary-subtle text-primary mb-1">Verified Author &amp; Developer (E-E-A-T)</span>
                    <h2 class="h6 fw-bold mb-1">
                        Built &amp; Reviewed by
                        <a href="https://www.linkedin.com/in/md-ekram-hossain-6a5375168/" target="_blank" rel="author noopener noreferrer" class="text-decoration-none">Md Ekram Hossain</a>
                        <span class="text-muted fw-normal">— Web Developer at Artificial Soft</span>
                    </h2>
                    <p class="small text-muted mb-1">
                        B.Sc. in Computer Science & Engineering (CSE) (Royal University of Dhaka). Specializing in fast, privacy-first web applications and document tools.
                    </p>
                    <p class="small text-muted mb-0">
                        <i class="fa-solid fa-shield-halved text-success me-1"></i>HTTPS Encrypted &amp; Auto-Deleted After Download · Last verified: {{ $tool->updated_at?->format('M d, Y') }}
                    </p>
                </div>
            </div>
            <div class="d-flex gap-2 flex-shrink-0">
                <a href="https://www.linkedin.com/in/md-ekram-hossain-6a5375168/" target="_blank" rel="author noopener noreferrer" class="btn btn-sm btn-outline-primary">
                    <i class="fa-brands fa-linkedin me-1"></i>LinkedIn
                </a>
                <a href="https://www.zoominfo.com/p/Ekram-Hossain/8611001583" target="_blank" rel="author noopener noreferrer" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-address-card me-1"></i>ZoomInfo
                </a>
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
@if($tool->slug === 'image-color-picker')
<script>
(function () {
    const input = document.getElementById('cpInput');
    const canvas = document.getElementById('cpCanvas');
    const ctx = canvas.getContext('2d');
    const result = document.getElementById('cpResult');
    const swatch = document.getElementById('cpSwatch');
    const hexOut = document.getElementById('cpHex');
    const rgbOut = document.getElementById('cpRgb');
    const removeBtn = document.getElementById('cpRemoveBtn');
    const canvasWrapper = document.getElementById('cpCanvasWrapper');

    input.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const img = new Image();
        img.onload = function () {
            canvas.width = img.width;
            canvas.height = img.height;
            ctx.drawImage(img, 0, 0);
            canvasWrapper.classList.remove('d-none');
            result.classList.remove('d-none');
        };
        img.src = URL.createObjectURL(file);
    });

    removeBtn.addEventListener('click', function () {
        input.value = '';
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        canvasWrapper.classList.add('d-none');
        result.classList.add('d-none');
        hexOut.value = '';
        rgbOut.value = '';
    });

    canvas.addEventListener('click', function (e) {
        const rect = canvas.getBoundingClientRect();
        const x = Math.floor((e.clientX - rect.left) * (canvas.width / rect.width));
        const y = Math.floor((e.clientY - rect.top) * (canvas.height / rect.height));
        const [r, g, b] = ctx.getImageData(x, y, 1, 1).data;
        const hex = '#' + [r, g, b].map(v => v.toString(16).padStart(2, '0')).join('').toUpperCase();
        const rgb = `rgb(${r}, ${g}, ${b})`;
        swatch.style.background = hex;
        hexOut.value = hex;
        rgbOut.value = rgb;
    });
})();
</script>
@else
<script>
(function () {
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const errorAlert = document.getElementById('errorAlert');
    const progressWrapper = document.getElementById('progressWrapper');
    const progressBar = document.getElementById('progressBar');
    const progressPercent = document.getElementById('progressPercent');
    const statusText = document.getElementById('statusText');
    const processingWarning = document.getElementById('processingWarning');
    const downloadWrapper = document.getElementById('downloadWrapper');
    const downloadBtn = document.getElementById('downloadBtn');
    const downloadBtnText = document.getElementById('downloadBtnText');
    const removeFileBtn = document.getElementById('removeFileBtn');
    const imagePreviewWrapper = document.getElementById('imagePreviewWrapper');
    const imagePreviewImg = document.getElementById('imagePreviewImg');
    const imagePreviewName = document.getElementById('imagePreviewName');
    const imageSizeWrapper = document.getElementById('imageSizeWrapper');
    const allowedExts = @json($allowedExts);
    const isImageTool = @json($tool->category === 'Image Tools' || in_array($tool->slug, ['png-to-pdf-converter', 'combine-jpg-to-pdf']));

    let isProcessing = false;
    let isCancelled = false;
    let hasConvertedFile = false;
    let baseDownloadUrl = '';
    let pendingFile = null;

    function resetUploadState() {
        isCancelled = true;
        isProcessing = false;
        hasConvertedFile = false;
        pendingFile = null;
        fileInput.value = '';
        progressWrapper.classList.add('d-none');
        downloadWrapper.classList.add('d-none');
        errorAlert.classList.add('d-none');
        if (imagePreviewWrapper) {
            imagePreviewWrapper.classList.add('d-none');
            imagePreviewImg.classList.add('d-none');
            imagePreviewImg.src = '';
            imagePreviewName.classList.add('d-none');
            startConvertBtn.classList.add('d-none');
        }
        progressBar.classList.remove('bg-success');
        progressBar.classList.add('progress-bar-animated');
        progressBar.style.width = '0%';
        progressBar.textContent = '0%';
        progressPercent.textContent = '0%';
    }

    if (removeFileBtn) removeFileBtn.addEventListener('click', resetUploadState);
    if (downloadBtn) {
        downloadBtn.addEventListener('click', function () {
            hasConvertedFile = false;
        });
    }
    document.querySelectorAll('input[name="imgScale"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            if (baseDownloadUrl) {
                downloadBtn.href = baseDownloadUrl + '&scale=' + this.value;
            }
        });
    });

    window.addEventListener('beforeunload', function (e) {
        if (isProcessing || hasConvertedFile) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    dropZone.addEventListener('click', () => {
        fileInput.value = '';
        fileInput.click();
    });
    dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('bg-light'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('bg-light'));
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('bg-light');
        if (e.dataTransfer.files.length) handleFileSelection(e.dataTransfer.files[0]);
    });
    fileInput.addEventListener('change', () => {
        if (fileInput.files.length) handleFileSelection(fileInput.files[0]);
    });

    function handleFileSelection(file) {
        errorAlert.classList.add('d-none');
        downloadWrapper.classList.add('d-none');
        progressWrapper.classList.add('d-none');

        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (allowedExts.length && !allowedExts.includes(ext)) {
            showError('Invalid file type .' + ext + '. Please upload: .' + allowedExts.join(', .'));
            return;
        }

        if (isImageTool && imagePreviewWrapper) {
            imagePreviewWrapper.classList.remove('d-none');
            if (['png', 'jpg', 'jpeg', 'webp'].includes(ext)) {
                imagePreviewImg.src = URL.createObjectURL(file);
                imagePreviewImg.classList.remove('d-none');
                imagePreviewName.classList.add('d-none');
            } else {
                imagePreviewImg.classList.add('d-none');
                imagePreviewName.textContent = 'Selected: ' + file.name;
                imagePreviewName.classList.remove('d-none');
            }
        }

        uploadInChunks(file);
    }

    function showError(msg) {
        errorAlert.textContent = msg;
        errorAlert.classList.remove('d-none');
        progressWrapper.classList.add('d-none');
    }

    async function uploadInChunks(file) {
        errorAlert.classList.add('d-none');
        downloadWrapper.classList.add('d-none');

        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (allowedExts.length && !allowedExts.includes(ext)) {
            showError('Invalid file type .' + ext + '. Please upload: .' + allowedExts.join(', .'));
            return;
        }

        if (['png', 'jpg', 'jpeg', 'webp'].includes(ext) && imagePreviewWrapper) {
            imagePreviewImg.src = URL.createObjectURL(file);
            imagePreviewWrapper.classList.remove('d-none');
        } else if (imagePreviewWrapper) {
            imagePreviewWrapper.classList.add('d-none');
        }

        const chunkSize = 1024 * 1024; // 1MB chunks
        const totalChunks = Math.max(1, Math.ceil(file.size / chunkSize));
        const uploadId = 'up_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        isProcessing = true;
        isCancelled = false;
        progressWrapper.classList.remove('d-none');
        processingWarning.classList.remove('d-none');
        progressBar.classList.remove('bg-success');
        progressBar.classList.add('progress-bar-animated');
        progressBar.style.width = '0%';
        progressBar.textContent = '0%';
        progressPercent.textContent = '0%';
        statusText.textContent = 'Uploading file chunks...';

        try {
            for (let i = 0; i < totalChunks; i++) {
                if (isCancelled) return;
                if (i === totalChunks - 1) {
                    statusText.textContent = 'Converting file on server...';
                }

                const start = i * chunkSize;
                const end = Math.min(file.size, start + chunkSize);
                const chunk = file.slice(start, end);

                const formData = new FormData();
                formData.append('chunk', chunk);
                formData.append('chunkIndex', i);
                formData.append('totalChunks', totalChunks);
                formData.append('uploadId', uploadId);
                formData.append('filename', file.name);
                formData.append('fileSize', file.size);

                const res = await fetch("{{ route('tools.upload-chunk', $tool->slug) }}", {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    body: formData
                });

                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || 'Upload or conversion failed');
                }

                progressBar.style.width = data.progress + '%';
                progressBar.textContent = data.progress + '%';
                progressPercent.textContent = data.progress + '%';

                if (data.completed) {
                    hasConvertedFile = true;
                    statusText.textContent = 'Completed!';
                    progressBar.classList.remove('progress-bar-animated');
                    progressBar.classList.add('bg-success');
                    processingWarning.classList.add('d-none');
                    baseDownloadUrl = data.download_url;
                    const scale100 = document.getElementById('scale100');
                    if (scale100) scale100.checked = true;
                    downloadBtn.href = baseDownloadUrl;
                    downloadBtnText.textContent = 'Download ' + (data.output_filename || 'Converted File');
                    downloadWrapper.classList.remove('d-none');

                    const outExt = ((data.output_filename || '').split('.').pop() || '').toLowerCase();
                    if (['png', 'jpg', 'jpeg', 'webp'].includes(outExt) && imagePreviewWrapper) {
                        imagePreviewImg.src = data.download_url;
                        imagePreviewImg.classList.remove('d-none');
                        imagePreviewName.classList.add('d-none');
                        imagePreviewWrapper.classList.remove('d-none');
                        if (imageSizeWrapper) imageSizeWrapper.classList.remove('d-none');
                    } else if (imageSizeWrapper) {
                        imageSizeWrapper.classList.add('d-none');
                    }
                }
            }
        } catch (err) {
            showError(err.message || 'Error during upload or conversion. Please try again.');
        } finally {
            isProcessing = false;
        }
    }
})();
</script>
@endif
</body>
</html>
