<svg class="grain-overlay" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <filter id="filmGrainFilter">
        <feTurbulence type="fractalNoise" baseFrequency="0.82" numOctaves="3" stitchTiles="stitch"></feTurbulence>
        <feColorMatrix type="saturate" values="0"></feColorMatrix>
    </filter>
    <rect width="100%" height="100%" filter="url(#filmGrainFilter)"></rect>
</svg>
<header>
    <div class="container header-inner">
        <a class="brand" href="index.php">
            <span class="brand-mark">TF</span>
            <span>TaskFlow</span>
        </a>
        <div class="header-actions">
            <nav class="nav-links" aria-label="セクション移動">
                <a href="index.php#overview">Overview</a>
                <a href="index.php#summary">Summary</a>
                <a href="index.php#tasks">Tasks</a>
            </nav>
            <button type="button" class="noise-btn" id="noiseToggleBtn" data-mode="subtle" title="フィルムグレインの質感を切り替え">
                <span class="noise-dot"></span>
                <span id="noiseLabel">Noise: Subtle</span>
            </button>
        </div>
    </div>
</header>
