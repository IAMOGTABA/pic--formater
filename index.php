<?php
if (!headers_sent()) {
    header('Cross-Origin-Opener-Policy: same-origin');
    header('Cross-Origin-Embedder-Policy: require-corp');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>مولّد صورة جواز — العراق 35×45 مم</title>
  <script type="importmap">
  {
    "imports": {
      "onnxruntime-web/webgpu": "https://cdn.jsdelivr.net/npm/onnxruntime-web@1.21.0/dist/ort.webgpu.bundle.min.mjs",
      "onnxruntime-web": "https://cdn.jsdelivr.net/npm/onnxruntime-web@1.21.0/dist/ort.bundle.min.mjs",
      "@imgly/background-removal": "https://cdn.jsdelivr.net/npm/@imgly/background-removal@1.7.0/dist/index.mjs"
    }
  }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
  /* ══════════════════════════════════════════
     TOKENS
  ══════════════════════════════════════════ */
  :root {
    /* base */
    --bg:          #0B0F1A;
    --bg2:         #111827;
    --card:        #FFFFFF;
    --border:      #E4E7EF;
    --border-dark: rgba(255,255,255,.10);

    /* text on dark */
    --dk-1: #F1F5FF;
    --dk-2: #8A93B0;
    --dk-3: #4A5270;

    /* text on white */
    --lt-1: #111827;
    --lt-2: #6B7280;
    --lt-3: #9CA3AF;

    /* brand palette */
    --purple:   #7C3AED;
    --blue:     #2563EB;
    --teal:     #0891B2;
    --emerald:  #059669;
    --pink:     #DB2777;
    --amber:    #D97706;

    /* gradients */
    --g-brand:   linear-gradient(135deg, #7C3AED 0%, #2563EB 50%, #0891B2 100%);
    --g-green:   linear-gradient(135deg, #059669 0%, #0891B2 100%);
    --g-warm:    linear-gradient(135deg, #DB2777 0%, #7C3AED 100%);
    --g-hero:    linear-gradient(135deg, #0B0F1A 0%, #13193A 50%, #0D1F2D 100%);

    /* misc */
    --radius-sm: 10px;
    --radius-md: 16px;
    --radius-lg: 24px;
    --radius-xl: 32px;
    --shadow-card: 0 4px 6px rgba(0,0,0,.05), 0 20px 60px rgba(0,0,0,.12);
    --shadow-btn:  0 4px 14px rgba(124,58,237,.40);
    --trans: .2s ease;
  }

  /* ══════════════════════════════════════════
     RESET
  ══════════════════════════════════════════ */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { font-size: 16px; -webkit-font-smoothing: antialiased; }
  body {
    font-family: 'Noto Sans Arabic', 'Inter', system-ui, sans-serif;
    background: var(--bg);
    color: var(--dk-1);
    min-height: 100dvh;
    line-height: 1.6;
    overflow-x: hidden;
  }

  /* ══════════════════════════════════════════
     BACKGROUND BLOBS
  ══════════════════════════════════════════ */
  .bg-blobs {
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    overflow: hidden;
  }
  .blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: .18;
    animation: drift 14s ease-in-out infinite alternate;
  }
  .blob-1 {
    width: 600px; height: 600px;
    background: #7C3AED;
    top: -180px; left: -160px;
    animation-delay: 0s;
  }
  .blob-2 {
    width: 500px; height: 500px;
    background: #2563EB;
    top: -100px; right: -120px;
    animation-delay: -4s;
  }
  .blob-3 {
    width: 400px; height: 400px;
    background: #059669;
    bottom: -100px; left: 30%;
    animation-delay: -8s;
  }
  .blob-4 {
    width: 300px; height: 300px;
    background: #DB2777;
    bottom: 20%; right: -80px;
    animation-delay: -2s;
  }
  @keyframes drift {
    from { transform: translate(0,0) scale(1); }
    to   { transform: translate(30px, 40px) scale(1.08); }
  }

  /* ══════════════════════════════════════════
     LAYOUT
  ══════════════════════════════════════════ */
  .page {
    position: relative;
    z-index: 1;
    min-height: 100dvh;
    display: flex;
    flex-direction: column;
    padding: clamp(28px,6vw,72px) clamp(16px,5vw,24px) clamp(24px,4vw,48px);
  }
  .wrap {
    width: 100%;
    max-width: 800px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 32px;
    flex: 1;
  }

  /* ══════════════════════════════════════════
     HEADER
  ══════════════════════════════════════════ */
  .header { text-align: center; }

  .header__badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 16px;
    border-radius: 100px;
    background: linear-gradient(135deg,rgba(124,58,237,.25),rgba(37,99,235,.25));
    border: 1px solid rgba(124,58,237,.35);
    font-size: .72rem;
    font-weight: 600;
    letter-spacing: .02em;
    color: #A78BFA;
    margin-bottom: 18px;
    backdrop-filter: blur(8px);
  }
  .badge-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: #A78BFA;
    box-shadow: 0 0 8px #A78BFA;
    animation: pulse-dot 2s ease-in-out infinite;
  }
  @keyframes pulse-dot {
    0%,100% { opacity: 1; transform: scale(1); }
    50%      { opacity: .5; transform: scale(.7); }
  }

  .header h1 {
    font-size: clamp(1.8rem, 5.5vw, 3rem);
    font-weight: 700;
    letter-spacing: -.03em;
    line-height: 1.15;
    margin-bottom: 14px;
    background: linear-gradient(135deg, #FFFFFF 30%, #A78BFA 70%, #60A5FA 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .header p {
    font-size: clamp(.875rem, 2.5vw, 1rem);
    color: var(--dk-2);
    max-width: 500px;
    margin: 0 auto 24px;
  }
  .header p strong { color: var(--dk-1); font-weight: 500; }

  /* Feature pills */
  .feature-pills {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
  }
  .pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 100px;
    font-size: .775rem;
    font-weight: 500;
    border: 1px solid;
    backdrop-filter: blur(6px);
  }
  .pill-purple { color: #C4B5FD; background: rgba(124,58,237,.15); border-color: rgba(124,58,237,.3); }
  .pill-blue   { color: #93C5FD; background: rgba(37,99,235,.15);  border-color: rgba(37,99,235,.3); }
  .pill-teal   { color: #67E8F9; background: rgba(8,145,178,.15);  border-color: rgba(8,145,178,.3); }
  .pill-green  { color: #6EE7B7; background: rgba(5,150,105,.15);  border-color: rgba(5,150,105,.3); }
  .pill svg    { flex-shrink: 0; }

  /* ══════════════════════════════════════════
     MAIN CARD
  ══════════════════════════════════════════ */
  .card {
    background: var(--card);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-card);
    overflow: hidden;
    position: relative;
  }

  /* Rainbow top stripe */
  .card::before {
    content: '';
    display: block;
    height: 4px;
    background: linear-gradient(90deg,
      #7C3AED 0%, #2563EB 25%, #0891B2 50%, #059669 75%, #DB2777 100%);
  }

  .card-body { padding: clamp(24px, 5vw, 40px); }

  /* ══════════════════════════════════════════
     DROP ZONE
  ══════════════════════════════════════════ */
  .drop-zone {
    position: relative;
    border-radius: var(--radius-lg);
    padding: clamp(36px, 8vw, 64px) 24px;
    text-align: center;
    cursor: pointer;
    overflow: hidden;
    background: #F8F9FF;
    transition: background var(--trans);
  }

  /* animated gradient border */
  .drop-zone::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    padding: 2px;
    background: linear-gradient(135deg, #7C3AED, #2563EB, #0891B2, #059669);
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    opacity: .3;
    transition: opacity var(--trans);
  }
  .drop-zone:hover::before,
  .drop-zone.active::before { opacity: 1; }
  .drop-zone:hover,
  .drop-zone.active { background: #F0F3FF; }

  .drop-icon-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 72px; height: 72px;
    border-radius: 20px;
    margin: 0 auto 18px;
    background: linear-gradient(135deg, rgba(124,58,237,.12), rgba(37,99,235,.12));
    border: 1.5px solid rgba(124,58,237,.2);
    color: #7C3AED;
    transition: transform var(--trans), background var(--trans);
  }
  .drop-zone:hover .drop-icon-wrap,
  .drop-zone.active .drop-icon-wrap {
    transform: translateY(-3px);
    background: linear-gradient(135deg, rgba(124,58,237,.2), rgba(37,99,235,.2));
  }

  .drop-zone h2 {
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--lt-1);
    margin-bottom: 6px;
  }
  .drop-zone p {
    font-size: .825rem;
    color: var(--lt-2);
    max-width: 320px;
    margin: 0 auto 22px;
  }

  /* ══════════════════════════════════════════
     BUTTONS
  ══════════════════════════════════════════ */
  .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: inherit;
    font-size: .875rem;
    font-weight: 600;
    line-height: 1;
    padding: 13px 26px;
    border-radius: var(--radius-sm);
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: transform var(--trans), box-shadow var(--trans), opacity var(--trans);
    white-space: nowrap;
    -webkit-user-select: none; user-select: none;
  }
  .btn:hover  { transform: translateY(-1px); }
  .btn:active { transform: translateY(0); }

  .btn-primary {
    background: var(--g-brand);
    color: #fff;
    box-shadow: 0 4px 14px rgba(124,58,237,.35);
  }
  .btn-primary:hover { box-shadow: 0 6px 20px rgba(124,58,237,.5); }

  .btn-download {
    background: var(--g-green);
    color: #fff;
    box-shadow: 0 4px 14px rgba(5,150,105,.35);
  }
  .btn-download:hover { box-shadow: 0 6px 20px rgba(5,150,105,.5); }

  .btn-ghost {
    background: transparent;
    color: var(--lt-2);
    border: 1.5px solid var(--border);
  }
  .btn-ghost:hover { background: #F3F4F6; color: var(--lt-1); }

  /* ══════════════════════════════════════════
     ALERTS & STATUS
  ══════════════════════════════════════════ */
  .alert {
    border-radius: var(--radius-sm);
    padding: 14px 16px;
    font-size: .875rem;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 20px;
    border: 1px solid;
  }
  .alert-info {
    background: linear-gradient(135deg, #EFF6FF, #EEF2FF);
    color: #1D4ED8;
    border-color: #BFDBFE;
  }
  .alert-danger {
    background: linear-gradient(135deg, #FEF2F2, #FFF1F2);
    color: #B91C1C;
    border-color: #FCA5A5;
  }
  .alert svg  { flex-shrink: 0; margin-top: 1px; }
  .alert-text { flex: 1; }

  .d-none { display: none !important; }

  /* ══════════════════════════════════════════
     PROGRESS
  ══════════════════════════════════════════ */
  .progress-wrap {
    height: 4px;
    background: #E0E7FF;
    border-radius: 100px;
    overflow: hidden;
    margin-top: 10px;
    direction: ltr;
  }
  .progress-fill {
    height: 100%;
    border-radius: 100px;
    width: 0%;
    background: linear-gradient(90deg, #7C3AED, #2563EB, #0891B2);
    transition: width .3s ease;
  }

  /* ══════════════════════════════════════════
     DIVIDER
  ══════════════════════════════════════════ */
  .divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 28px 0 0;
  }
  .divider::before, .divider::after {
    content: ''; flex: 1;
    height: 1px; background: var(--border);
  }
  .divider span {
    font-size: .72rem;
    font-weight: 600;
    letter-spacing: .02em;
    color: var(--lt-3);
  }

  /* ══════════════════════════════════════════
     RESULT GRID
  ══════════════════════════════════════════ */
  .result-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: clamp(20px, 4vw, 32px);
    align-items: start;
    margin-top: 24px;
  }
  @media (max-width: 580px) {
    .result-grid { grid-template-columns: 1fr; }
  }

  /* ══════════════════════════════════════════
     CANVAS PREVIEW
  ══════════════════════════════════════════ */
  .preview-outer {
    border-radius: var(--radius-md);
    padding: 3px;
    background: linear-gradient(135deg, #7C3AED, #2563EB, #0891B2, #059669);
  }
  .preview-inner {
    border-radius: calc(var(--radius-md) - 3px);
    overflow: hidden;
    background: repeating-conic-gradient(#EBEBEB 0% 25%, #F7F7F7 0% 50%) 50% / 14px 14px;
    line-height: 0;
  }
  #resultCanvas {
    display: block;
    width: 100%;
    height: auto;
  }

  /* ══════════════════════════════════════════
     SPEC CARDS
  ══════════════════════════════════════════ */
  .col-label {
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .02em;
    color: var(--lt-3);
    margin-bottom: 14px;
  }

  .spec-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 18px;
  }
  .spec-card {
    border-radius: var(--radius-sm);
    padding: 13px 14px;
    border: 1px solid var(--border);
    background: #FAFBFF;
    position: relative;
    overflow: hidden;
  }
  .spec-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
  }
  .spec-card.c-purple::before { background: var(--purple); }
  .spec-card.c-blue::before   { background: var(--blue); }
  .spec-card.c-teal::before   { background: var(--teal); }
  .spec-card.c-green::before  { background: var(--emerald); }

  .spec-k {
    font-size: .72rem;
    color: var(--lt-3);
    font-weight: 500;
    margin-bottom: 3px;
  }
  .spec-v {
    font-size: .9rem;
    font-weight: 700;
    color: var(--lt-1);
    letter-spacing: -.01em;
  }
  .spec-card.c-purple .spec-v { color: var(--purple); }
  .spec-card.c-blue   .spec-v { color: var(--blue); }
  .spec-card.c-teal   .spec-v { color: var(--teal); }
  .spec-card.c-green  .spec-v { color: var(--emerald); }

  /* ══════════════════════════════════════════
     FRAMING NOTE
  ══════════════════════════════════════════ */
  .framing-note {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    font-size: .8rem;
    color: #92400E;
    background: linear-gradient(135deg,#FFFBEB,#FFF7ED);
    border: 1px solid #FDE68A;
    border-radius: var(--radius-sm);
    padding: 12px 14px;
    margin-bottom: 16px;
  }
  .framing-note svg { flex-shrink: 0; margin-top: 1px; color: var(--amber); }

  /* ══════════════════════════════════════════
     DISCLAIMER
  ══════════════════════════════════════════ */
  .disclaimer {
    font-size: .775rem;
    color: var(--lt-3);
    background: #F9FAFB;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 10px 14px;
    margin-bottom: 18px;
    line-height: 1.5;
  }

  /* ══════════════════════════════════════════
     ACTION ROW
  ══════════════════════════════════════════ */
  .action-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }
  @media (max-width: 400px) {
    .action-row { flex-direction: column; }
    .btn        { width: 100%; }
  }

  /* ══════════════════════════════════════════
     PRIVACY STRIP
  ══════════════════════════════════════════ */
  .privacy-strip {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    padding: 14px 20px;
    background: rgba(255,255,255,.03);
    border: 1px solid var(--border-dark);
    border-radius: var(--radius-md);
    backdrop-filter: blur(8px);
  }
  .privacy-item {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: .775rem;
    color: var(--dk-2);
  }
  .privacy-item svg { color: #6EE7B7; flex-shrink: 0; }
  </style>
</head>
<body>

  <!-- Background blobs -->
  <div class="bg-blobs" aria-hidden="true">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
    <div class="blob blob-4"></div>
  </div>

  <div class="page">
    <div class="wrap">

      <!-- ── HEADER ── -->
      <header class="header">
        <div class="header__badge">
          <span class="badge-dot"></span>
          الصيغة العراقية الرسمية · ٣٥ × ٤٥ مم
        </div>

        <h1>مولّد صورة<br>الجواز</h1>

        <p>ارفع صورة شخصية — تُزال الخلفية تلقائياً، خلفية <strong>بيضاء</strong>، وتُصدَّر بالمقاس الدقيق <strong>٣٥ × ٤٥ مم / ٣٠٠ DPI</strong>. كل المعالجة داخل متصفحك.</p>

        <div class="feature-pills">
          <span class="pill pill-purple">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="6.5" cy="6.5" r="5.5"/><path d="M4 6.5l2 2 3-3"/></svg>
            إزالة الخلفية تلقائياً
          </span>
          <span class="pill pill-blue">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><rect x="1.5" y="1.5" width="10" height="10" rx="2"/><path d="M4 6.5h5M6.5 4v5"/></svg>
            إطار الوجه تلقائياً
          </span>
          <span class="pill pill-teal">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M6.5 1v2M6.5 10v2M1 6.5h2M10 6.5h2"/><circle cx="6.5" cy="6.5" r="3"/></svg>
            مخرجات ٣٠٠ DPI
          </span>
          <span class="pill pill-green">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M11 2L5 8M2 5l3 6 6-9"/></svg>
            خاص · لا رفع للخادم
          </span>
        </div>
      </header>

      <!-- ── MAIN CARD ── -->
      <div class="card">
        <div class="card-body">

          <!-- Drop zone -->
          <div id="dropZone" class="drop-zone" role="button" tabindex="0" aria-label="رفع صورة">
            <div class="drop-icon-wrap">
              <svg width="32" height="32" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="26" height="26" rx="6"/>
                <circle cx="11" cy="11" r="2.5"/>
                <path d="M3 20l7-7 5 5 4-4 10 10"/>
                <path d="M22 9l2.5-2.5L27 9"/>
                <path d="M24.5 6.5v7"/>
              </svg>
            </div>
            <h2>أسقط الصورة هنا</h2>
            <p>JPG أو PNG أو WebP أو HEIC/HEIF (صور آيفون) — تُعالج على جهازك ولا تُرفع.</p>
            <input type="file" id="fileInput" accept="image/jpeg,image/png,image/webp,image/heic,image/heif,.heic,.heif" class="d-none" aria-hidden="true">
            <button type="button" class="btn btn-primary" id="pickBtn">
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M8 1.5v8M5 4.5L8 1.5l3 3"/>
                <path d="M1.5 11v2a1.5 1.5 0 001.5 1.5h10A1.5 1.5 0 0014.5 13v-2"/>
              </svg>
              اختر صورة
            </button>
          </div>

          <!-- Status -->
          <div id="statusBox" class="alert alert-info d-none" role="status" aria-live="polite">
            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="8.5" cy="8.5" r="7"/>
              <path d="M8.5 5.5v3.5l2 1.5"/>
            </svg>
            <div class="alert-text">
              <span id="statusText"></span>
              <div class="progress-wrap d-none" id="progressWrap">
                <div class="progress-fill" id="progressFill"></div>
              </div>
            </div>
          </div>

          <!-- Error -->
          <div id="errorBox" class="alert alert-danger d-none" role="alert">
            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="8.5" cy="8.5" r="7"/>
              <path d="M8.5 5.5v3.5M8.5 11.5h.01"/>
            </svg>
            <span class="alert-text" id="errorText"></span>
          </div>

          <!-- Result -->
          <div id="resultSection" class="d-none">
            <div class="divider"><span>النتيجة</span></div>

            <div class="result-grid">

              <!-- Left: canvas -->
              <div>
                <p class="col-label">معاينة</p>
                <div class="preview-outer">
                  <div class="preview-inner">
                    <canvas id="resultCanvas" width="413" height="531"></canvas>
                  </div>
                </div>
              </div>

              <!-- Right: specs + actions -->
              <div>
                <p class="col-label">مواصفات الملف</p>
                <div class="spec-grid">
                  <div class="spec-card c-purple">
                    <div class="spec-k">حجم الطباعة</div>
                    <div class="spec-v">٣٥×٤٥ مم</div>
                  </div>
                  <div class="spec-card c-blue">
                    <div class="spec-k">الدقة</div>
                    <div class="spec-v">٣٠٠ DPI</div>
                  </div>
                  <div class="spec-card c-teal">
                    <div class="spec-k">البكسل</div>
                    <div class="spec-v">٤١٣×٥٣١</div>
                  </div>
                  <div class="spec-card c-green">
                    <div class="spec-k">الخلفية</div>
                    <div class="spec-v">#FFFFFF</div>
                  </div>
                </div>

                <p id="framingNote" class="framing-note d-none">
                  <svg width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M7.5 1L14 13H1L7.5 1z"/>
                    <path d="M7.5 6v3M7.5 11h.01"/>
                  </svg>
                  <span id="framingNoteText"></span>
                </p>

                <div class="disclaimer">
                  الإطار يستهدف حوالي ٧٠–٨٠٪ من ارتفاع الصورة. تحقّق دائماً من الصورة النهائية لدى الجهة المصدّرة قبل التقديم.
                </div>

                <div class="action-row">
                  <a id="downloadBtn" class="btn btn-download" download="iraq-passport-35x45.png">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M8 1.5v8M5 6.5l3 3 3-3"/>
                      <path d="M1.5 11v2A1.5 1.5 0 003 14.5h10A1.5 1.5 0 0014.5 13v-2"/>
                    </svg>
                    تنزيل PNG
                  </a>
                  <button type="button" class="btn btn-ghost" id="resetBtn">
                    صورة جديدة
                  </button>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>

      <!-- ── PRIVACY STRIP ── -->
      <div class="privacy-strip" aria-label="خصوصية المعالجة">
        <div class="privacy-item">
          <svg width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.5 1L13 3.5v4c0 3-2.5 5.5-5.5 6.5C4.5 13 2 10.5 2 7.5v-4L7.5 1z"/><path d="M5 7.5l2 2 3-3"/></svg>
          لا يُرسل شيء إلى الخوادم
        </div>
        <div class="privacy-item">
          <svg width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="11" height="8" rx="1.5"/><path d="M5 6V4.5a2.5 2.5 0 015 0V6"/></svg>
          يُعالج داخل المتصفح
        </div>
        <div class="privacy-item">
          <svg width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="7.5" cy="7.5" r="6"/><path d="M5 7.5l2 2 3-3"/></svg>
          مجاني · بلا حساب
        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/heic-to@1.4.2/dist/iife/heic-to.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js" crossorigin="anonymous"></script>
  <script type="module" src="app.js"></script>
</body>
</html>
