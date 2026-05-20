<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Background Remover — SnapCut</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Sidebar overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->
<aside class="app-sidebar">

    <div class="sidebar-logo">
        <a href="index.php" class="logo-link">
            <span class="logo-mark">✂️</span>
            SnapCut
        </a>
    </div>

    <p class="sidebar-section-label">Image Tools</p>
    <nav class="sidebar-nav">
        <a href="index.php" class="nav-item active">
            <span class="nav-icon">🖼️</span>
            <span class="nav-label">BG Remover</span>
            <span class="nav-badge">Live</span>
        </a>
    </nav>

    <p class="sidebar-section-label">Coming Soon</p>
    <nav class="sidebar-nav">
        <div class="nav-item disabled">
            <span class="nav-icon">🔄</span>
            <span class="nav-label">Converter</span>
            <span class="nav-badge soon">Soon</span>
        </div>
        <div class="nav-item disabled">
            <span class="nav-icon">✂️</span>
            <span class="nav-label">Resizer</span>
            <span class="nav-badge soon">Soon</span>
        </div>
        <div class="nav-item disabled">
            <span class="nav-icon">🗜️</span>
            <span class="nav-label">Compressor</span>
            <span class="nav-badge soon">Soon</span>
        </div>
        <div class="nav-item disabled">
            <span class="nav-icon">🎨</span>
            <span class="nav-label">Color Picker</span>
            <span class="nav-badge soon">Soon</span>
        </div>
        <div class="nav-item disabled">
            <span class="nav-icon">📐</span>
            <span class="nav-label">Cropper</span>
            <span class="nav-badge soon">Soon</span>
        </div>
    </nav>

    <div class="sidebar-footer">
        Powered by poof.bg API<br>
        &copy; <?php echo date('Y'); ?> SnapCut
    </div>

</aside>

<!-- MAIN SHELL -->
<div class="app-shell">

    <header class="topbar">
        <button class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Toggle sidebar">☰</button>
        <div class="topbar-info">
            <div class="topbar-title">Background Remover</div>
            <div class="topbar-sub">Remove image backgrounds instantly — no signup needed</div>
        </div>
        <span class="topbar-badge">⚡ AI Powered</span>
    </header>

    <main class="content-area anim-fade-up">

        <h1 class="section-heading">Remove Background</h1>
        <p class="section-sub">
            Upload your image below. Our AI automatically detects and cleanly removes the background,
            delivering a transparent PNG in seconds.
        </p>

        <!-- Form action = original upload.php — backend untouched -->
        <form action="upload.php" method="POST" enctype="multipart/form-data" class="upload-form" id="uploadForm">

            <!-- Drop Zone -->
            <div class="drop-zone" id="dropZone">
                <!-- Covers full zone — native click-to-browse stays intact -->
                <input type="file" name="image" id="fileInput" class="file-input"
                       accept="image/jpeg,image/png,image/webp" required>
                <div class="dz-icon-wrap">📂</div>
                <p class="dz-title">Drop your image here</p>
                <p class="dz-subtitle">or click anywhere to browse</p>
                <div class="dz-formats">
                    <span class="format-tag">JPG</span>
                    <span class="format-tag">PNG</span>
                    <span class="format-tag">WEBP</span>
                </div>
            </div>

            <!-- Preview — hidden until file chosen -->
            <div class="preview-wrap" id="previewWrap">
                <img src="" alt="Selected image preview" class="preview-img" id="previewImg">
                <!-- Scanner — activates only on submit -->
                <div class="scanner-overlay" id="scannerOverlay">
                    <div class="scan-beam"></div>
                    <div class="scan-corners">
                        <div class="scan-corner tl"></div>
                        <div class="scan-corner tr"></div>
                        <div class="scan-corner bl"></div>
                        <div class="scan-corner br"></div>
                    </div>
                    <div class="scan-status-pill">
                        <div class="pulse-dot"></div>
                        Analyzing &amp; removing background...
                    </div>
                </div>
            </div>

            <!-- Disabled until file chosen -->
            <button type="submit" name="submit" class="btn btn-primary btn-full" id="submitBtn" disabled>
                <span id="btnIcon">✨</span>
                <span id="btnText">Remove Background</span>
            </button>

        </form>

        <div class="feature-grid anim-fade-up-delay">
            <div class="feature-tile">
                <span class="feature-icon">⚡</span>
                <span class="feature-title">Instant Results</span>
                <p class="feature-desc">AI processes your image in seconds, no waiting around.</p>
            </div>
            <div class="feature-tile">
                <span class="feature-icon">🎯</span>
                <span class="feature-title">HD Quality</span>
                <p class="feature-desc">Full resolution transparent PNG output every time.</p>
            </div>
            <div class="feature-tile">
                <span class="feature-icon">🔒</span>
                <span class="feature-title">Secure</span>
                <p class="feature-desc">Processed securely — your images stay private.</p>
            </div>
        </div>

    </main>
</div>

<script>
(function () {
    'use strict';

    // ── Sidebar Toggle (mobile) ──────────────────────────────
    var sidebar        = document.querySelector('.app-sidebar');
    var sidebarToggle  = document.getElementById('sidebarToggle');
    var sidebarOverlay = document.getElementById('sidebarOverlay');

    function openSidebar() {
        sidebar.classList.add('sidebar-open');
        sidebarOverlay.classList.add('is-visible');
        sidebarToggle.textContent = '✕';
        sidebarToggle.setAttribute('aria-label', 'Close sidebar');
    }

    function closeSidebar() {
        sidebar.classList.remove('sidebar-open');
        sidebarOverlay.classList.remove('is-visible');
        sidebarToggle.textContent = '☰';
        sidebarToggle.setAttribute('aria-label', 'Open sidebar');
    }

    sidebarToggle.addEventListener('click', function () {
        sidebar.classList.contains('sidebar-open') ? closeSidebar() : openSidebar();
    });

    sidebarOverlay.addEventListener('click', closeSidebar);

    // Close sidebar on nav item click (mobile UX)
    document.querySelectorAll('.nav-item:not(.disabled)').forEach(function (item) {
        item.addEventListener('click', function () {
            if (window.innerWidth <= 820) closeSidebar();
        });
    });

    // ── Upload Form ──────────────────────────────────────────
    var dropZone       = document.getElementById('dropZone');
    var previewWrap    = document.getElementById('previewWrap');
    var previewImg     = document.getElementById('previewImg');
    var scannerOverlay = document.getElementById('scannerOverlay');
    var uploadForm     = document.getElementById('uploadForm');
    var submitBtn      = document.getElementById('submitBtn');
    var btnIcon        = document.getElementById('btnIcon');
    var btnText        = document.getElementById('btnText');

    let selectedFile = null;

    // File Select / Drag & Drop
    fileInput.addEventListener('change', handleFileSelect);
    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('is-dragover'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('is-dragover'));
    dropZone.addEventListener('drop', function (e) {
        e.preventDefault();
        dropZone.classList.remove('is-dragover');
        selectedFile = e.dataTransfer.files[0];
        if (selectedFile && selectedFile.type.startsWith('image/')) {
            handleFileSelect();
        }
    });

    function handleFileSelect() {
        selectedFile = fileInput.files[0] || selectedFile;
        if (!selectedFile) return;

        previewImg.src = URL.createObjectURL(selectedFile);
        dropZone.style.display = 'none';
        previewWrap.classList.add('is-visible');
        submitBtn.disabled = false;
        resetButton();
    }

    // Reset Button
    function resetButton() {
        submitBtn.disabled = false;
        btnIcon.textContent = '✨';
        btnText.textContent = 'Remove Background';
    }

    // Main Submit with AJAX
    uploadForm.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!selectedFile) return;

        // Start Processing
        scannerOverlay.classList.add('is-active');
        submitBtn.disabled = true;
        btnIcon.textContent = '⏳';
        btnText.textContent = 'Removing Background...';

        const formData = new FormData();
        formData.append('image', selectedFile);
        formData.append('submit', '1');

        fetch('upload.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            scannerOverlay.classList.remove('is-active');

            if (data.status === 'success') {

                // Reset preview-wrap constraints so result renders properly
                previewWrap.style.maxHeight  = 'none';
                previewWrap.style.minHeight  = '0';
                previewWrap.style.display    = 'block';
                previewWrap.style.background = 'repeating-conic-gradient(#e5e7eb 0% 25%, #f9fafb 0% 50%) 0 0 / 18px 18px';
                previewWrap.style.padding    = '0';

                previewWrap.innerHTML = `
                    <div class="result-success-wrap">
                        <p class="result-success-title">Background Removed Successfully!</p>
                        <img src="${data.result_url}"
                             alt="Background Removed"
                             class="result-success-img">
                        <div class="result-success-actions">
                            <a href="${data.result_url}"
                               download="${data.filename}"
                               class="btn btn-primary">
                                ⬇️ Download Transparent Image
                            </a>
                            <a href="index.php" class="btn btn-ghost">↩ Try New Image</a>
                        </div>
                    </div>
                `;

            } else {
                // Error
                previewWrap.style.maxHeight  = 'none';
                previewWrap.style.minHeight  = '0';
                previewWrap.style.display    = 'block';
                previewWrap.style.background = 'none';
                previewWrap.style.padding    = 'var(--space-6)';
                previewWrap.style.textAlign  = 'center';

                previewWrap.innerHTML = `
                    <span class="error-icon">❌</span>
                    <p class="error-title">Processing Failed</p>
                    <p class="error-msg">${data.message || 'Something went wrong'}</p>
                    <a href="index.php" class="btn btn-ghost">↩ Try Again</a>
                `;
            }
        })
        .catch(err => {
            previewWrap.style.maxHeight  = 'none';
            previewWrap.style.minHeight  = '0';
            previewWrap.style.display    = 'block';
            previewWrap.style.background = 'none';
            previewWrap.style.padding    = 'var(--space-6)';
            previewWrap.style.textAlign  = 'center';

            previewWrap.innerHTML = `
                <span class="error-icon">🌐</span>
                <p class="error-title">Network Error</p>
                <p class="error-msg">Please check your connection and try again.</p>
                <a href="index.php" class="btn btn-ghost">↩ Refresh</a>
            `;
            console.error(err);
        });
    });

})();
</script>
</body>
</html>