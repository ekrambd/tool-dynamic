/**
 * NovaPDF — Application Logic (Vanilla JavaScript)
 * No build tools required — works natively in every browser.
 */

const TOOLS_DATABASE = [
  {
    id: 'merge-pdf',
    title: 'Merge PDF',
    category: 'organize',
    isPopular: true,
    isNew: false,
    badge: 'Most Used',
    badgeClass: 'bg-indigo-soft',
    icon: 'bi-files',
    iconBg: '#eef2ff',
    iconColor: '#4f46e5',
    description: 'Combine multiple PDFs into a single unified file in your preferred order with instant visual reordering.',
    formats: '.pdf',
    studioType: 'merge',
    page: 'merge-pdf.html'
  },
  {
    id: 'compress-pdf',
    title: 'Compress PDF',
    category: 'optimize',
    isPopular: true,
    isNew: false,
    badge: 'Save 80% Space',
    badgeClass: 'bg-emerald-soft',
    icon: 'bi-arrows-angle-contract',
    iconBg: '#ecfdf5',
    iconColor: '#059669',
    description: 'Reduce file size while preserving crystal-clear typography and image resolution using client-side WASM.',
    formats: '.pdf',
    studioType: 'compress',
    page: 'compress-pdf.html'
  },
  {
    id: 'ai-summarize',
    title: 'AI Document Intelligence',
    category: 'ai',
    isPopular: true,
    isNew: true,
    badge: 'GPT-4o Vision',
    badgeClass: 'bg-cyan-soft',
    icon: 'bi-stars',
    iconBg: '#ecfeff',
    iconColor: '#0891b2',
    description: 'Interrogate long PDFs, extract executive summaries, analyze legal risks, and auto-detect balance sheet tables.',
    formats: '.pdf, .docx, .txt',
    studioType: 'ai',
    page: 'ai-studio.html'
  },
  {
    id: 'sign-pdf',
    title: 'Sign & Fill PDF',
    category: 'security',
    isPopular: true,
    isNew: false,
    badge: 'eIDAS Legal',
    badgeClass: 'bg-purple-soft',
    icon: 'bi-pen',
    iconBg: '#faf5ff',
    iconColor: '#7c3aed',
    description: 'Draw smooth vector signatures, type initials, and generate timestamped cryptographic audit certificates.',
    formats: '.pdf',
    studioType: 'sign',
    page: 'sign-pdf.html'
  },
  {
    id: 'pdf-to-word',
    title: 'PDF to Word DOCX',
    category: 'from-pdf',
    isPopular: true,
    isNew: false,
    badge: '99.8% OCR',
    badgeClass: 'bg-indigo-soft',
    icon: 'bi-file-earmark-word',
    iconBg: '#eef2ff',
    iconColor: '#4f46e5',
    description: 'Transform locked PDF documents into fully editable Microsoft Word files with precise paragraph styles.',
    formats: '.pdf',
    studioType: 'convert',
    page: 'pdf-to-word.html'
  },
  {
    id: 'word-to-pdf',
    title: 'Word to PDF',
    category: 'to-pdf',
    isPopular: true,
    isNew: false,
    badge: 'Lossless',
    badgeClass: 'bg-indigo-soft',
    icon: 'bi-filetype-docx',
    iconBg: '#eef2ff',
    iconColor: '#4f46e5',
    description: 'Convert DOC and DOCX files into universal pixel-perfect PDFs readable identically on any operating system.',
    formats: '.doc, .docx',
    studioType: 'convert',
    page: 'word-to-pdf.html'
  },
  {
    id: 'split-pdf',
    title: 'Split PDF',
    category: 'organize',
    isPopular: false,
    isNew: false,
    badge: 'Ranges',
    badgeClass: 'bg-indigo-soft',
    icon: 'bi-scissors',
    iconBg: '#eef2ff',
    iconColor: '#4f46e5',
    description: 'Extract individual chapters, split by custom page ranges, or isolate single pages into new standalone PDFs.',
    formats: '.pdf',
    studioType: 'merge',
    page: 'split-pdf.html'
  },
  {
    id: 'organize-pdf',
    title: 'Visual Page Organizer',
    category: 'organize',
    isPopular: false,
    isNew: false,
    badge: 'Drag & Drop',
    badgeClass: 'bg-cyan-soft',
    icon: 'bi-grid-3x3',
    iconBg: '#ecfeff',
    iconColor: '#0891b2',
    description: 'Rearrange pages visually with thumbnails, delete blanks, duplicate sheets, and reorder on the fly.',
    formats: '.pdf',
    studioType: 'merge',
    page: 'organize-pdf.html'
  },
  {
    id: 'jpg-to-pdf',
    title: 'Images to PDF',
    category: 'to-pdf',
    isPopular: false,
    isNew: false,
    badge: 'Multi-Page',
    badgeClass: 'bg-amber-soft',
    icon: 'bi-images',
    iconBg: '#fffbeb',
    iconColor: '#d97706',
    description: 'Bundle photos, screenshots, and invoices (JPG, PNG, WebP) into an organized PDF dossier.',
    formats: '.jpg, .png, .webp',
    studioType: 'convert',
    page: 'jpg-to-pdf.html'
  },
  {
    id: 'pdf-to-excel',
    title: 'PDF to Excel XLSX',
    category: 'from-pdf',
    isPopular: false,
    isNew: false,
    badge: 'Auto Tables',
    badgeClass: 'bg-emerald-soft',
    icon: 'bi-file-earmark-excel',
    iconBg: '#ecfdf5',
    iconColor: '#059669',
    description: 'Extract complex financial balance sheets and table borders straight into editable Excel cells.',
    formats: '.pdf',
    studioType: 'convert',
    page: 'pdf-to-excel.html'
  },
  {
    id: 'protect-pdf',
    title: 'Protect & Encrypt',
    category: 'security',
    isPopular: false,
    isNew: false,
    badge: 'AES-256 Bit',
    badgeClass: 'bg-emerald-soft',
    icon: 'bi-shield-lock',
    iconBg: '#ecfdf5',
    iconColor: '#059669',
    description: 'Add bank-grade encryption passwords and prevent unauthorized printing, copying, or modifying.',
    formats: '.pdf',
    studioType: 'protect',
    page: 'protect-pdf.html'
  },
  {
    id: 'unlock-pdf',
    title: 'Unlock Restrictions',
    category: 'security',
    isPopular: false,
    isNew: false,
    badge: 'Decrypt',
    badgeClass: 'bg-amber-soft',
    icon: 'bi-unlock',
    iconBg: '#fffbeb',
    iconColor: '#d97706',
    description: 'Remove annoying owner passwords and permissions restrictions from protected PDF documents you own.',
    formats: '.pdf',
    studioType: 'protect',
    page: 'unlock-pdf.html'
  },
  {
    id: 'pdf-to-markdown',
    title: 'PDF to Markdown',
    category: 'from-pdf',
    isPopular: false,
    isNew: true,
    badge: 'LLM Ready',
    badgeClass: 'bg-cyan-soft',
    icon: 'bi-markdown',
    iconBg: '#ecfeff',
    iconColor: '#0891b2',
    description: 'Convert PDFs to clean Markdown (.md) preserving headers, code snippets, lists, and tables for AI prompts.',
    formats: '.pdf',
    studioType: 'convert',
    page: 'pdf-to-markdown.html'
  },
  {
    id: 'ocr-pdf',
    title: 'OCR Text Recognition',
    category: 'security',
    isPopular: false,
    isNew: true,
    badge: '100+ Langs',
    badgeClass: 'bg-cyan-soft',
    icon: 'bi-eye',
    iconBg: '#ecfeff',
    iconColor: '#0891b2',
    description: 'Make scanned physical papers fully selectable, searchable, and copyable with multi-lingual AI OCR.',
    formats: '.pdf, Scans',
    studioType: 'convert',
    page: 'ocr-pdf.html'
  },
  {
    id: 'rotate-pdf',
    title: 'Rotate PDF',
    category: 'optimize',
    isPopular: false,
    isNew: false,
    badge: 'Bulk Angle',
    badgeClass: 'bg-indigo-soft',
    icon: 'bi-arrow-clockwise',
    iconBg: '#eef2ff',
    iconColor: '#4f46e5',
    description: 'Rotate upside-down or sideways pages clockwise or counter-clockwise in batch without losing metadata.',
    formats: '.pdf',
    studioType: 'merge',
    page: 'rotate-pdf.html'
  },
  {
    id: 'watermark-pdf',
    title: 'Add Watermark',
    category: 'optimize',
    isPopular: false,
    isNew: false,
    badge: 'Custom Stamp',
    badgeClass: 'bg-purple-soft',
    icon: 'bi-patch-check',
    iconBg: '#faf5ff',
    iconColor: '#7c3aed',
    description: 'Stamp company logos, confidential watermarks, or page numbers with customizable transparency.',
    formats: '.pdf',
    studioType: 'sign',
    page: 'watermark-pdf.html'
  }
];

// App State
let currentCategory = 'all';
let currentSearch = '';
let visibleToolsCount = 8;
let activeLoadedFile = null;
let activeTool = TOOLS_DATABASE[1]; // default Compress

// DOM Ready
document.addEventListener('DOMContentLoaded', () => {
  renderToolsGrid();
  setupDropzone();
  setupToolPageDropzone();
  setupSearchAndFilters();
  setupSignatureCanvas();
  setupGeoDetection();
  setupThemeToggle();
  setupCompressSlider();
  setupPagePreloader();
});

// Dismiss Page Preloader
function setupPagePreloader() {
  const preloader = document.getElementById('pagePreloader');
  if (!preloader) return;

  const hidePreloader = () => {
    preloader.classList.add('is-hidden');
  };

  if (document.readyState === 'complete') {
    setTimeout(hidePreloader, 250);
  } else {
    window.addEventListener('load', () => setTimeout(hidePreloader, 250), { once: true });
    setTimeout(hidePreloader, 2500);
  }
}

// Render Tools Grid
function renderToolsGrid() {
  const container = document.getElementById('toolsContainer');
  if (!container) return;

  const filtered = TOOLS_DATABASE.filter(tool => {
    // category filter
    let matchCat = true;
    if (currentCategory === 'popular') matchCat = tool.isPopular;
    else if (currentCategory === 'ai') matchCat = tool.category === 'ai' || tool.isNew;
    else if (currentCategory !== 'all') matchCat = tool.category === currentCategory;

    // search filter
    let matchSearch = true;
    if (currentSearch.trim()) {
      const q = currentSearch.toLowerCase().trim();
      matchSearch = tool.title.toLowerCase().includes(q) ||
                    tool.description.toLowerCase().includes(q) ||
                    tool.category.toLowerCase().includes(q) ||
                    tool.formats.toLowerCase().includes(q);
    }
    return matchCat && matchSearch;
  });

  const countBadge = document.getElementById('toolCountBadge');
  if (countBadge) countBadge.innerText = `${filtered.length} Tools`;

  const loadMoreWrap = document.getElementById('loadMoreToolsContainer');
  const loadMoreBtn = document.getElementById('loadMoreToolsBtn');

  if (filtered.length === 0) {
    if (loadMoreWrap) loadMoreWrap.classList.add('d-none');
    container.innerHTML = `
      <div class="col-12 text-center py-5">
        <i class="bi bi-search text-muted fs-1 mb-3 d-block"></i>
        <h5 class="fw-bold">No matching PDF tools found</h5>
        <p class="text-muted small">Try searching for "compress", "merge", "word", or "ai".</p>
      </div>
    `;
    return;
  }

  const visibleTools = filtered.slice(0, visibleToolsCount);

  if (loadMoreWrap && loadMoreBtn) {
    const remaining = filtered.length - visibleTools.length;
    if (remaining > 0) {
      loadMoreWrap.classList.remove('d-none');
      loadMoreBtn.innerHTML = `<i class="bi bi-plus-circle me-1"></i> Load More Tools`;
    } else {
      loadMoreWrap.classList.add('d-none');
    }
  }

  container.innerHTML = visibleTools.map(tool => `
    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
      <a href="${tool.page}" class="card-tool text-decoration-none">
        <div>
          <div class="d-flex align-items-start justify-content-between mb-2">
            <div class="tool-icon-wrapper" style="background-color: ${tool.iconBg}; color: ${tool.iconColor};">
              <i class="bi ${tool.icon}"></i>
            </div>
            ${tool.badge ? `<span class="tool-badge ${tool.badgeClass}">${tool.badge}</span>` : ''}
          </div>
          <h3 class="h6 fw-bold mb-2 text-dark">${tool.title}</h3>
          <p class="small text-muted mb-3 lh-sm">${tool.description}</p>
        </div>
        <div class="d-flex align-items-center justify-content-between pt-2 border-top">
          <span class="font-monospace text-muted" style="font-size: 0.725rem;">${tool.formats}</span>
          <span class="tool-action-link">
            Launch <i class="bi bi-arrow-right"></i>
          </span>
        </div>
      </a>
    </div>
  `).join('');
}

// Setup Filters & Search
function setupSearchAndFilters() {
  const pills = document.querySelectorAll('.category-pill');
  pills.forEach(pill => {
    pill.addEventListener('click', () => {
      pills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      currentCategory = pill.getAttribute('data-cat');
      visibleToolsCount = 8;
      renderToolsGrid();
    });
  });

  const searchInput = document.getElementById('searchInput');
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      currentSearch = e.target.value;
      visibleToolsCount = 8;
      renderToolsGrid();
    });
  }

  const loadMoreBtn = document.getElementById('loadMoreToolsBtn');
  if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', () => {
      visibleToolsCount += 8;
      renderToolsGrid();
    });
  }

  // Keyboard shortcut Ctrl+K / Cmd+K
  window.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
      e.preventDefault();
      searchInput?.focus();
    }
  });
}

// Setup Tool Page Dropzone (for dedicated tool pages)
function setupToolPageDropzone() {
  const dropzone = document.getElementById('toolPageDropzone');
  const fileInput = document.getElementById('toolPageFileInput');
  if (!dropzone || !fileInput) return;

  const updateLoadedFile = (file) => {
    const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
    const sizeLabel = sizeMB > 0.01 ? `${sizeMB} MB` : `${Math.max(1, Math.round(file.size / 1024))} KB`;

    const nameEl = document.getElementById('activeFileName');
    const metaEl = document.getElementById('activeFileMeta');
    const dropTitle = document.getElementById('toolDropTitle');
    if (nameEl) nameEl.textContent = `Active File: ${file.name}`;
    if (metaEl) metaEl.textContent = `Selected Size: ${sizeLabel}`;
    if (dropTitle) {
      dropTitle.innerHTML = `<i class="bi bi-check-circle-fill text-success me-1"></i> ${file.name} <span class="text-muted fw-normal">(${sizeLabel})</span>`;
    }
  };

  dropzone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropzone.classList.add('border-primary', 'bg-indigo-soft');
  });

  dropzone.addEventListener('dragleave', () => {
    dropzone.classList.remove('border-primary', 'bg-indigo-soft');
  });

  dropzone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropzone.classList.remove('border-primary', 'bg-indigo-soft');
    if (e.dataTransfer.files.length > 0) {
      updateLoadedFile(e.dataTransfer.files[0]);
    }
  });

  dropzone.addEventListener('click', () => {
    fileInput.click();
  });

  fileInput.addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
      updateLoadedFile(e.target.files[0]);
    }
  });
}

// Setup Universal Dropzone
function setupDropzone() {
  const dropzone = document.getElementById('heroDropzone');
  const fileInput = document.getElementById('heroFileInput');
  if (!dropzone || !fileInput) return;

  dropzone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropzone.classList.add('drag-active');
  });

  dropzone.addEventListener('dragleave', () => {
    dropzone.classList.remove('drag-active');
  });

  dropzone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropzone.classList.remove('drag-active');
    if (e.dataTransfer.files && e.dataTransfer.files[0]) {
      handleUserFile(e.dataTransfer.files[0]);
    }
  });

  dropzone.addEventListener('click', (e) => {
    // avoid trigger when clicking sample buttons
    if (e.target.closest('.sample-pill')) return;
    fileInput.click();
  });

  fileInput.addEventListener('change', (e) => {
    if (e.target.files && e.target.files[0]) {
      handleUserFile(e.target.files[0]);
    }
  });
}

function handleUserFile(file) {
  activeLoadedFile = {
    name: file.name,
    size: (file.size / (1024 * 1024)).toFixed(2) + ' MB'
  };

  const dropTitle = document.getElementById('dropTitle');
  if (dropTitle) {
    dropTitle.innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i> Loaded: ${activeLoadedFile.name} (${activeLoadedFile.size})</span>`;
  }

  // Auto-detect tool suggestion based on extension
  const ext = file.name.split('.').pop().toLowerCase();
  let suggested = 'compress-pdf';
  if (ext === 'docx' || ext === 'doc') suggested = 'word-to-pdf';
  else if (ext === 'jpg' || ext === 'png') suggested = 'jpg-to-pdf';

  openStudio(suggested);
}

function loadSampleDocument(filename, size, toolId) {
  activeLoadedFile = { name: filename, size: size };
  const dropTitle = document.getElementById('dropTitle');
  if (dropTitle) {
    dropTitle.innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i> Loaded: ${filename} (${size})</span>`;
  }
  openStudio(toolId);
}

// Open Studio Modal
function openStudio(toolId) {
  const tool = TOOLS_DATABASE.find(t => t.id === toolId) || TOOLS_DATABASE[0];
  activeTool = tool;

  const modalTitle = document.getElementById('studioModalTitle');
  const modalSub = document.getElementById('studioDocName');
  if (modalTitle) modalTitle.innerText = `${tool.title} Studio`;
  if (modalSub) {
    const fname = activeLoadedFile ? activeLoadedFile.name : `${tool.title.replace(/\s+/g, '_')}_Document.pdf`;
    const fsize = activeLoadedFile ? activeLoadedFile.size : '8.4 MB';
    modalSub.innerText = `${fname} (${fsize}) • WASM Client-Side Ready`;
  }

  // Switch studio views
  const compressView = document.getElementById('studioCompressView');
  const aiView = document.getElementById('studioAiView');
  const signView = document.getElementById('studioSignView');
  const mergeView = document.getElementById('studioMergeView');
  const convertView = document.getElementById('studioConvertView');

  if (compressView) compressView.classList.add('d-none');
  if (aiView) aiView.classList.add('d-none');
  if (signView) signView.classList.add('d-none');
  if (mergeView) mergeView.classList.add('d-none');
  if (convertView) convertView.classList.add('d-none');

  if (tool.studioType === 'compress' && compressView) compressView.classList.remove('d-none');
  else if (tool.studioType === 'ai' && aiView) aiView.classList.remove('d-none');
  else if (tool.studioType === 'sign' && signView) signView.classList.remove('d-none');
  else if (tool.studioType === 'merge' && mergeView) mergeView.classList.remove('d-none');
  else if (convertView) convertView.classList.remove('d-none');

  // Reset progress and result state
  const progressBox = document.getElementById('studioProgressBox');
  const resultBox = document.getElementById('studioResultBox');
  const mainControls = document.getElementById('studioMainControls');
  if (progressBox) progressBox.classList.add('d-none');
  if (resultBox) resultBox.classList.add('d-none');
  if (mainControls) mainControls.classList.remove('d-none');

  const modalEl = document.getElementById('studioModal');
  if (modalEl && window.bootstrap) {
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
  }
}

// Compress Slider Logic
function setupCompressSlider() {
  const slider = document.getElementById('compressLevelRange');
  const ratioLabel = document.getElementById('compressRatioLabel');
  const estOutput = document.getElementById('estOutputSize');
  if (!slider || !ratioLabel || !estOutput) return;

  slider.addEventListener('input', (e) => {
    const val = parseInt(e.target.value);
    if (val === 1) {
      ratioLabel.innerText = 'Light Compression (25% size reduction)';
      estOutput.innerText = '14.8 MB → 11.1 MB';
    } else if (val === 2) {
      ratioLabel.innerText = 'Recommended Compression (65% reduction, sharp visuals)';
      estOutput.innerText = '14.8 MB → 5.1 MB';
    } else {
      ratioLabel.innerText = 'Extreme Compression (80% reduction for email limits)';
      estOutput.innerText = '14.8 MB → 2.9 MB';
    }
  });
}

// Execute Simulated Processing
function executeProcessing() {
  const mainControls = document.getElementById('studioMainControls');
  const progressBox = document.getElementById('studioProgressBox');
  const resultBox = document.getElementById('studioResultBox');
  const progressBar = document.getElementById('studioProgressBar');
  const progressPercent = document.getElementById('studioProgressPercent');

  if (mainControls) mainControls.classList.add('d-none');
  if (progressBox) progressBox.classList.remove('d-none');

  let pct = 10;
  if (progressBar) progressBar.style.width = '10%';
  if (progressPercent) progressPercent.innerText = '10%';

  const timer = setInterval(() => {
    pct += 25;
    if (progressBar) progressBar.style.width = `${pct}%`;
    if (progressPercent) progressPercent.innerText = `${pct}%`;

    if (pct >= 100) {
      clearInterval(timer);
      setTimeout(() => {
        if (progressBox) progressBox.classList.add('d-none');
        if (resultBox) resultBox.classList.remove('d-none');
      }, 300);
    }
  }, 250);
}

// Signature Canvas Pad
let sigCtx = null;
let sigDrawing = false;
let currentInk = '#1e293b';

function setupSignatureCanvas() {
  const canvas = document.getElementById('sigCanvas');
  if (!canvas) return;
  sigCtx = canvas.getContext('2d');

  function resizeCanvas() {
    canvas.width = canvas.parentElement.clientWidth || 400;
    canvas.height = 150;
    sigCtx.lineWidth = 2.5;
    sigCtx.lineCap = 'round';
    sigCtx.strokeStyle = currentInk;
  }
  resizeCanvas();
  window.addEventListener('resize', resizeCanvas);

  function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    if (e.touches && e.touches[0]) {
      return { x: e.touches[0].clientX - rect.left, y: e.touches[0].clientY - rect.top };
    }
    return { x: e.clientX - rect.left, y: e.clientY - rect.top };
  }

  function start(e) {
    e.preventDefault();
    sigDrawing = true;
    const pos = getPos(e);
    sigCtx.beginPath();
    sigCtx.moveTo(pos.x, pos.y);
  }

  function move(e) {
    if (!sigDrawing) return;
    e.preventDefault();
    const pos = getPos(e);
    sigCtx.lineTo(pos.x, pos.y);
    sigCtx.stroke();
  }

  function end() {
    sigDrawing = false;
  }

  canvas.addEventListener('mousedown', start);
  canvas.addEventListener('mousemove', move);
  canvas.addEventListener('mouseup', end);
  canvas.addEventListener('mouseleave', end);

  canvas.addEventListener('touchstart', start, { passive: false });
  canvas.addEventListener('touchmove', move, { passive: false });
  canvas.addEventListener('touchend', end);
}

function clearSignature() {
  const canvas = document.getElementById('sigCanvas');
  if (canvas && sigCtx) {
    sigCtx.clearRect(0, 0, canvas.width, canvas.height);
  }
}

function setInkColor(color) {
  currentInk = color;
  if (sigCtx) sigCtx.strokeStyle = color;
}

// AI Chat Interaction
function sendAiQuestion(text) {
  const input = document.getElementById('aiChatInput');
  const chatLog = document.getElementById('aiChatLog');
  const msg = text || (input ? input.value : '');
  if (!msg.trim() || !chatLog) return;

  // Append user message
  const userDiv = document.createElement('div');
  userDiv.className = 'text-end mb-2';
  userDiv.innerHTML = `<span class="badge bg-indigo-soft text-dark p-2 text-wrap fw-normal">${msg}</span>`;
  chatLog.appendChild(userDiv);
  if (input) input.value = '';

  // Append AI Response
  setTimeout(() => {
    const aiDiv = document.createElement('div');
    aiDiv.className = 'text-start mb-2';
    let reply = 'According to Section 4.1: Net operating revenue increased by 28.4% YoY. All vendor liabilities remain capped at 100% of fees paid.';
    if (msg.toLowerCase().includes('risk') || msg.toLowerCase().includes('clause')) {
      reply = '⚠️ Risk Audit: Clause 9 specifies a 60-day notice requirement for termination, governed by standard commercial laws.';
    }
    aiDiv.innerHTML = `
      <div class="d-flex align-items-start gap-1">
        <span class="badge bg-cyan-soft p-2 text-wrap text-start fw-normal text-dark">
          <i class="bi bi-robot text-primary me-1"></i> ${reply}
        </span>
      </div>
    `;
    chatLog.appendChild(aiDiv);
    chatLog.scrollTop = chatLog.scrollHeight;
  }, 500);
}

// Geo Detection & Region Settings
function setupGeoDetection() {
  const geoBadge = document.getElementById('geoIndicatorBadge');
  const detectedRegion = document.getElementById('detectedRegionText');

  // Detect timezone and browser language
  const tz = Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC';
  const lang = (navigator.language || 'en-US').toUpperCase();

  let region = 'Global (Edge CDN)';
  let shortRegion = 'Global (14ms)';
  if (tz.includes('Europe')) {
    region = 'EU-Central (Frankfurt Edge • GDPR)';
    shortRegion = 'EU Edge (12ms)';
  } else if (tz.includes('America')) {
    region = 'US-East (Virginia Edge • CCPA)';
    shortRegion = 'US Edge (10ms)';
  } else if (tz.includes('Asia')) {
    region = 'APAC (Singapore Edge • Fast Latency)';
    shortRegion = 'APAC Edge (14ms)';
  }

  if (geoBadge) {
    geoBadge.innerHTML = `<span class="status-dot-pulse"></span><span>${shortRegion}</span>`;
    geoBadge.setAttribute('title', `${region} • Fast Edge Routing`);
  }
  if (detectedRegion) detectedRegion.innerText = `${region} • Language: ${lang}`;
}

// Theme Toggle (Dark / Light)
function setupThemeToggle() {
  const toggleBtn = document.getElementById('themeToggleBtn');
  const isDarkSaved = localStorage.getItem('nova_theme') === 'dark';
  if (isDarkSaved) {
    document.body.classList.add('dark-mode');
  }

  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      document.body.classList.toggle('dark-mode');
      const isDark = document.body.classList.contains('dark-mode');
      localStorage.setItem('nova_theme', isDark ? 'dark' : 'light');
    });
  }
}
