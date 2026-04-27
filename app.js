/**
 * Iraq passport-style output: 35×45 mm @ 300 DPI → 413×531 px, white background.
 * Face framing: head height target ~72% of photo height (within common 31.5–36 mm / 45 mm range).
 */

const MM = { w: 35, h: 45 };
const DPI = 300;
const MM_PER_IN = 25.4;
const OUT_W = Math.round((MM.w * DPI) / MM_PER_IN);
const OUT_H = Math.round((MM.h * DPI) / MM_PER_IN);
const ASPECT = MM.w / MM.h;
const TARGET_HEAD_RATIO = 0.72;
const EYE_FROM_TOP_RATIO = 0.38;

const MODEL_URL = 'https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@0.22.2/weights';

function isHeicFile(file) {
  const name = (file.name || '').toLowerCase();
  const type = (file.type || '').toLowerCase();
  return (
    type === 'image/heic' ||
    type === 'image/heif' ||
    name.endsWith('.heic') ||
    name.endsWith('.heif')
  );
}

function isAcceptedImageFile(file) {
  if (!file) return false;
  if (isHeicFile(file)) return true;
  const t = (file.type || '').toLowerCase();
  return t.startsWith('image/');
}

/**
 * Safari (and some environments) decode HEIC natively — no libheif WASM.
 */
async function tryNativeHeicToJpegBlob(file) {
  const url = URL.createObjectURL(file);
  try {
    if (typeof createImageBitmap === 'function') {
      try {
        const bitmap = await createImageBitmap(file);
        if (bitmap.width > 0 && bitmap.height > 0) {
          const c = document.createElement('canvas');
          c.width = bitmap.width;
          c.height = bitmap.height;
          c.getContext('2d').drawImage(bitmap, 0, 0);
          bitmap.close();
          const blob = await new Promise((res, rej) => {
            c.toBlob((b) => (b ? res(b) : rej(new Error('toBlob'))), 'image/jpeg', 0.92);
          });
          return blob;
        }
        bitmap.close();
      } catch {
        /* fall through to Image */
      }
    }
    const img = new Image();
    img.crossOrigin = 'anonymous';
    await new Promise((resolve, reject) => {
      img.onload = () => resolve();
      img.onerror = () => reject(new Error('img'));
      img.src = url;
    });
    const w = img.naturalWidth;
    const h = img.naturalHeight;
    if (!w || !h) return null;
    const c = document.createElement('canvas');
    c.width = w;
    c.height = h;
    c.getContext('2d').drawImage(img, 0, 0);
    const blob = await new Promise((res, rej) => {
      c.toBlob((b) => (b ? res(b) : rej(new Error('toBlob'))), 'image/jpeg', 0.92);
    });
    return blob;
  } catch {
    return null;
  } finally {
    URL.revokeObjectURL(url);
  }
}

/** HEIC/HEIF → JPEG blob; otherwise returns the file as-is. Uses native decode when possible, then heic-to (libheif 1.21+). */
async function normalizeRasterInput(file) {
  if (!isHeicFile(file)) return file;

  setStatus('جاري فتح ملف HEIC/HEIF…');
  const native = await tryNativeHeicToJpegBlob(file);
  if (native) return native;

  setStatus('جاري تحويل HEIC/HEIF… (تحميل المحوّل، المرة الأولى قد تستغرق ثوانٍ)');
  const HeicTo = globalThis.HeicTo;
  if (typeof HeicTo !== 'function') {
    throw new Error(
      'تعذّر تحميل محوّل HEIC. تحقق من الاتصال أو صدّر الصورة كـ JPEG من التطبيق ثم ارفعها.'
    );
  }
  try {
    const jpeg = await HeicTo({
      blob: file,
      type: 'image/jpeg',
      quality: 0.92,
    });
    if (!jpeg || !(jpeg instanceof Blob)) {
      throw new Error('empty');
    }
    return jpeg;
  } catch (e) {
    const msg = e && e.message ? String(e.message) : '';
    throw new Error(
      msg.includes('LIBHEIF') || msg.includes('format not supported')
        ? 'هذا الملف HEIC بتنسيق لا يدعمه المتصفح بعد. على الآيفون: صدّر كـ JPEG من الصور. على الماك: معاينة ← ملف ← تصدير ← JPEG، ثم ارفع الصورة.'
        : 'تعذّر قراءة ملف HEIC/HEIF. صدّره كـ JPEG وحاول مجدداً، أو جرّب Safari على ماك/آيفون.'
    );
  }
}

let removeBackground = null;
let modelsLoaded = false;
let bgLibLoading = null;

function setStatus(msg, isError = false) {
  const statusBox   = document.getElementById('statusBox');
  const errorBox    = document.getElementById('errorBox');
  const statusText  = document.getElementById('statusText');
  const errorText   = document.getElementById('errorText');
  const progressWrap = document.getElementById('progressWrap');

  statusBox.classList.toggle('d-none', isError || !msg);
  errorBox.classList.toggle('d-none',  !isError || !msg);

  if (isError) {
    errorText.textContent = msg;
    if (progressWrap) progressWrap.classList.add('d-none');
  } else {
    statusText.textContent = msg;
  }
}

async function loadFaceModels() {
  if (modelsLoaded) return;
  await faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL);
  modelsLoaded = true;
}

async function ensureBackgroundRemoval() {
  if (removeBackground) return removeBackground;
  if (bgLibLoading) return bgLibLoading;
  bgLibLoading = (async () => {
    const { removeBackground: rb } = await import('@imgly/background-removal');
    removeBackground = rb;
    return removeBackground;
  })();
  return bgLibLoading;
}

function loadImageFromBlob(blob) {
  return new Promise((resolve, reject) => {
    const url = URL.createObjectURL(blob);
    const img = new Image();
    img.crossOrigin = 'anonymous';
    img.onload = () => {
      URL.revokeObjectURL(url);
      resolve(img);
    };
    img.onerror = () => {
      URL.revokeObjectURL(url);
      reject(new Error('فشل تحميل الصورة بعد المعالجة.'));
    };
    img.src = url;
  });
}

function clamp(v, min, max) {
  return Math.max(min, Math.min(max, v));
}

/**
 * @param {{ x: number, y: number, width: number, height: number } | null} faceBox
 * @param {number} w
 * @param {number} h
 * @returns {{ sx: number, sy: number, sw: number, sh: number }}
 */
function computeCropRect(faceBox, w, h) {
  let cropW;
  let cropH;
  let cropLeft;
  let cropTop;

  if (faceBox) {
    const box = faceBox;
    const cx = box.x + box.width / 2;
    const eyeY = box.y + box.height * 0.36;
    const headTop = box.y - box.height * 0.5;
    const headBottom = box.y + box.height * 1.12;
    const headH = Math.max(headBottom - headTop, box.height * 1.2);

    cropH = headH / TARGET_HEAD_RATIO;
    cropW = cropH * ASPECT;
    cropTop = eyeY - EYE_FROM_TOP_RATIO * cropH;
    cropLeft = cx - cropW / 2;
  } else {
    cropH = h;
    cropW = cropH * ASPECT;
    if (cropW > w) {
      cropW = w;
      cropH = cropW / ASPECT;
    }
    cropLeft = (w - cropW) / 2;
    cropTop = (h - cropH) / 2;
  }

  if (cropW > w) {
    cropW = w;
    cropH = cropW / ASPECT;
  }
  if (cropH > h) {
    cropH = h;
    cropW = cropH * ASPECT;
  }

  cropLeft = clamp(cropLeft, 0, w - cropW);
  cropTop = clamp(cropTop, 0, h - cropH);

  if (cropLeft < 0) cropLeft = 0;
  if (cropTop < 0) cropTop = 0;
  if (cropLeft + cropW > w) cropLeft = w - cropW;
  if (cropTop + cropH > h) cropTop = h - cropH;

  return {
    sx: Math.round(cropLeft),
    sy: Math.round(cropTop),
    sw: Math.round(cropW),
    sh: Math.round(cropH),
  };
}

/**
 * @param {HTMLImageElement} cutout — RGBA with transparency
 * @param {{ sx: number, sy: number, sw: number, sh: number }} crop
 */
function renderPassport(cutout, crop, outCanvas) {
  outCanvas.width = OUT_W;
  outCanvas.height = OUT_H;
  const ctx = outCanvas.getContext('2d');
  ctx.fillStyle = '#ffffff';
  ctx.fillRect(0, 0, OUT_W, OUT_H);
  ctx.imageSmoothingEnabled = true;
  ctx.imageSmoothingQuality = 'high';
  ctx.drawImage(
    cutout,
    crop.sx,
    crop.sy,
    crop.sw,
    crop.sh,
    0,
    0,
    OUT_W,
    OUT_H
  );
}

async function processFile(file) {
  const resultSection = document.getElementById('resultSection');
  const canvas = document.getElementById('resultCanvas');
  const downloadBtn = document.getElementById('downloadBtn');

  resultSection.classList.add('d-none');
  setStatus('جاري تجهيز كشف الوجه…');

  await loadFaceModels();
  const raster = await normalizeRasterInput(file);
  const img = await loadImageFromBlob(raster);

  const maxSide = 1280;
  let workW = img.naturalWidth;
  let workH = img.naturalHeight;
  if (Math.max(workW, workH) > maxSide) {
    const shrink = maxSide / Math.max(workW, workH);
    workW = Math.round(workW * shrink);
    workH = Math.round(workH * shrink);
  }

  const work = document.createElement('canvas');
  work.width = workW;
  work.height = workH;
  const wctx = work.getContext('2d');
  wctx.drawImage(img, 0, 0, workW, workH);

  const det = await faceapi.detectSingleFace(
    work,
    new faceapi.SsdMobilenetv1Options({ minConfidence: 0.45 })
  );

  const rawBox = det?.box ?? det?.detection?.box;
  let faceBoxFull = null;
  if (rawBox) {
    faceBoxFull = {
      x: (rawBox.x / workW) * img.naturalWidth,
      y: (rawBox.y / workH) * img.naturalHeight,
      width: (rawBox.width / workW) * img.naturalWidth,
      height: (rawBox.height / workH) * img.naturalHeight,
    };
  }

  setStatus('جاري إزالة الخلفية (قد يُحمَّل نموذج كبير في المرة الأولى)…');

  const rb = await ensureBackgroundRemoval();
  const progressWrap = document.getElementById('progressWrap');
  const progressFill = document.getElementById('progressFill');
  if (progressFill) progressFill.style.width = '0%';
  if (progressWrap) progressWrap.classList.remove('d-none');

  let maxPct = 0;
  const cutoutBlob = await rb(raster, {
    progress: (_key, current, total) => {
      if (total <= 0) return;
      const raw = Math.min(100, Math.max(0, Math.round((100 * current) / total)));
      const pct = Math.max(maxPct, raw);
      maxPct = pct;
      setStatus(`جاري إزالة الخلفية… ${pct}٪`);
      if (progressFill) progressFill.style.width = `${pct}%`;
    },
  });
  if (progressWrap) progressWrap.classList.add('d-none');
  if (progressFill) progressFill.style.width = '0%';

  const cutout = await loadImageFromBlob(cutoutBlob);
  const cw = cutout.naturalWidth;
  const ch = cutout.naturalHeight;
  const faceForCrop =
    faceBoxFull && cw && ch
      ? {
          x: (faceBoxFull.x / img.naturalWidth) * cw,
          y: (faceBoxFull.y / img.naturalHeight) * ch,
          width: (faceBoxFull.width / img.naturalWidth) * cw,
          height: (faceBoxFull.height / img.naturalHeight) * ch,
        }
      : null;

  const crop = computeCropRect(faceForCrop, cw, ch);

  const framingNote = document.getElementById('framingNote');
  const framingNoteText = document.getElementById('framingNoteText');
  if (!det || !faceForCrop) {
    if (framingNoteText) framingNoteText.textContent =
      'لم يُكتشف وجه — استُخدم قصٌّ من المنتصف. لنتائج أفضل استخدم صورة واضحة بوجهك للأمام.';
    framingNote.classList.remove('d-none');
  } else {
    framingNote.classList.add('d-none');
    if (framingNoteText) framingNoteText.textContent = '';
  }

  renderPassport(cutout, crop, canvas);

  canvas.toBlob(
    (blob) => {
      if (!blob) return;
      const prev = downloadBtn.getAttribute('href') || '';
      if (prev.startsWith('blob:')) URL.revokeObjectURL(prev);
      downloadBtn.href = URL.createObjectURL(blob);
    },
    'image/png',
    1
  );

  resultSection.classList.remove('d-none');
  document.getElementById('statusBox').classList.add('d-none');
}

function wireUi() {
  const dropZone = document.getElementById('dropZone');
  const fileInput = document.getElementById('fileInput');
  const pickBtn = document.getElementById('pickBtn');
  const resetBtn = document.getElementById('resetBtn');

  pickBtn.addEventListener('click', () => fileInput.click());

  dropZone.addEventListener('click', (e) => {
    if (e.target === pickBtn || pickBtn.contains(e.target)) return;
    fileInput.click();
  });

  dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('active');
  });
  dropZone.addEventListener('dragleave', () => dropZone.classList.remove('active'));
  dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('active');
    const f = e.dataTransfer.files?.[0];
    if (f && isAcceptedImageFile(f)) runWithFile(f);
  });

  fileInput.addEventListener('change', () => {
    const f = fileInput.files?.[0];
    if (f) runWithFile(f);
    fileInput.value = '';
  });

  resetBtn.addEventListener('click', () => {
    document.getElementById('resultSection').classList.add('d-none');
    document.getElementById('errorBox').classList.add('d-none');
    document.getElementById('statusBox').classList.add('d-none');
    const note = document.getElementById('framingNote');
    note.classList.add('d-none');
    const noteText = document.getElementById('framingNoteText');
    if (noteText) noteText.textContent = '';
    const a = document.getElementById('downloadBtn');
    const href = a.getAttribute('href') || '';
    if (href.startsWith('blob:')) URL.revokeObjectURL(href);
    a.removeAttribute('href');
  });
}

async function runWithFile(file) {
  document.getElementById('errorBox').classList.add('d-none');
  try {
    await processFile(file);
  } catch (err) {
    console.error(err);
    setStatus(err.message || 'حدث خطأ غير متوقع.', true);
  }
}

wireUi();
