<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

requireLogin();
?>
<?php include '../includes/header.php'; ?>

<style>
/* ── Scan Page Styles ── */
.scan-hero {
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    border-radius: var(--radius);
    padding: 1.5rem 2rem;
    color: #fff;
    margin-bottom: 1.5rem;
}

.camera-wrapper {
    position: relative;
    background: #0f172a;
    border-radius: var(--radius);
    overflow: hidden;
    aspect-ratio: 4/3;
    max-height: 480px;
}

#videoEl {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scaleX(-1); /* mirror */
    display: block;
}

#canvasEl {
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    transform: scaleX(-1);
    pointer-events: none;
}

.cam-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: .75rem;
    background: rgba(15,23,42,.85);
    color: #fff;
    transition: opacity .3s;
    z-index: 10;
}

.cam-overlay.hidden { opacity: 0; pointer-events: none; }

.cam-overlay .icon-big { font-size: 3rem; }

/* ── Result Box ── */
.result-box {
    background: var(--card-bg);
    border: 2px solid var(--border);
    border-radius: var(--radius);
    padding: 1.5rem;
    text-align: center;
    transition: border-color .3s, box-shadow .3s;
    min-height: 120px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.result-box.detected {
    border-color: #6366f1;
    box-shadow: 0 0 0 4px rgba(99,102,241,.15);
}

.result-letter {
    font-size: 4rem;
    font-weight: 800;
    background: linear-gradient(135deg,#6366f1,#8b5cf6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
}

.result-label {
    font-size: .9rem;
    color: var(--text-muted);
    margin-top: .25rem;
}

.confidence-bar-wrap {
    width: 100%;
    background: var(--border);
    border-radius: 20px;
    height: 8px;
    margin-top: .75rem;
    overflow: hidden;
}

.confidence-bar {
    height: 100%;
    border-radius: 20px;
    background: linear-gradient(90deg,#6366f1,#8b5cf6);
    transition: width .3s;
}

/* ── History Strip ── */
.history-strip {
    display: flex;
    gap: .5rem;
    flex-wrap: wrap;
    min-height: 52px;
}

.history-chip {
    background: linear-gradient(135deg,#ede9fe,#ddd6fe);
    color: #4f46e5;
    font-weight: 700;
    font-size: 1.1rem;
    border-radius: 10px;
    padding: .3rem .75rem;
    animation: popIn .2s ease;
}

[data-theme="dark"] .history-chip {
    background: linear-gradient(135deg,#2d1f6e,#3b1f7e);
    color: #a5b4fc;
}

@keyframes popIn {
    from { transform: scale(0.7); opacity: 0; }
    to   { transform: scale(1);   opacity: 1; }
}

/* ── Mode Tabs ── */
.mode-tab {
    cursor: pointer;
    padding: .5rem 1rem;
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: .875rem;
    color: var(--text-muted);
    transition: all .2s;
    border: 2px solid transparent;
}

.mode-tab.active {
    background: linear-gradient(135deg,#6366f1,#8b5cf6);
    color: #fff;
}

/* ── Status Badge ── */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    font-size: .8rem;
    font-weight: 600;
    padding: .35rem .8rem;
    border-radius: 50px;
    background: rgba(255,255,255,.2);
    color: #fff;
}

.status-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: #f59e0b;
    animation: pulse 1.5s infinite;
}

.status-dot.ready { background: #10b981; animation: none; }
.status-dot.error { background: #ef4444; animation: none; }

@keyframes pulse {
    0%,100% { opacity: 1; }
    50%      { opacity: .3; }
}

/* Tips */
.tip-item {
    display: flex;
    align-items: flex-start;
    gap: .6rem;
    padding: .6rem 0;
    border-bottom: 1px solid var(--border);
    font-size: .875rem;
    color: var(--text-muted);
}
.tip-item:last-child { border-bottom: none; }
.tip-icon { font-size: 1.1rem; flex-shrink: 0; }
</style>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Scan Gerakan</li>
    </ol>
</nav>

<!-- Hero -->
<div class="scan-hero d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-camera me-2"></i>Scan Gerakan BISINDO</h4>
        <p class="mb-0" style="opacity:.85;font-size:.9rem;">Tampilkan gerakan tangan ke kamera — AI akan mengenali huruf BISINDO secara real-time</p>
    </div>
    <div id="statusBadge" class="status-badge">
        <span class="status-dot" id="statusDot"></span>
        <span id="statusText">Memuat model…</span>
    </div>
</div>

<div class="row g-4">
    <!-- Left: Camera -->
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-body p-3">
                <!-- Mode selector -->
                <div class="d-flex gap-2 mb-3">
                    <span class="mode-tab active" id="tabLive" onclick="setMode('live')">
                        <i class="fas fa-broadcast-tower me-1"></i>Live
                    </span>
                    <span class="mode-tab" id="tabPaused" onclick="setMode('paused')">
                        <i class="fas fa-pause me-1"></i>Pause &amp; Inspect
                    </span>
                </div>

                <!-- Camera View -->
                <div class="camera-wrapper mb-3">
                    <video id="videoEl" playsinline autoplay muted></video>
                    <canvas id="canvasEl"></canvas>

                    <div class="cam-overlay" id="camOverlay">
                        <div class="icon-big">📷</div>
                        <p class="mb-2 fw-semibold">Klik untuk mengaktifkan kamera</p>
                        <button class="btn btn-primary" onclick="startCamera()">
                            <i class="fas fa-video me-2"></i>Aktifkan Kamera
                        </button>
                    </div>
                </div>

                <!-- Controls -->
                <div class="d-flex gap-2 flex-wrap">
                    <button class="btn btn-outline-primary btn-sm" id="btnFlip" onclick="flipCamera()" disabled>
                        <i class="fas fa-sync-alt me-1"></i>Ganti Kamera
                    </button>
                    <button class="btn btn-outline-danger btn-sm" id="btnStop" onclick="stopCamera()" disabled>
                        <i class="fas fa-stop me-1"></i>Stop
                    </button>
                    <button class="btn btn-outline-secondary btn-sm ms-auto" onclick="clearHistory()">
                        <i class="fas fa-trash me-1"></i>Hapus Riwayat
                    </button>
                </div>
            </div>
        </div>

        <!-- Detected Word Builder -->
        <div class="card">
            <div class="card-body p-3">
                <h6 class="fw-bold mb-2"><i class="fas fa-spell-check me-2" style="color:var(--primary)"></i>Kata Terbentuk</h6>
                <div id="wordDisplay" class="history-strip mb-2">
                    <span class="text-muted fst-italic" style="font-size:.875rem;">Gerakan tangan akan membentuk kata di sini…</span>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteLastChar()">
                        <i class="fas fa-backspace me-1"></i>Hapus
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="addSpace()">
                        <i class="fas fa-grip-lines me-1"></i>Spasi
                    </button>
                    <button class="btn btn-sm btn-primary ms-auto" onclick="copyWord()">
                        <i class="fas fa-copy me-1"></i>Salin
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Result + Info -->
    <div class="col-lg-5">
        <!-- Detection Result -->
        <div class="card mb-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-hand-sparkles me-2" style="color:var(--primary)"></i>Huruf Terdeteksi</h6>

                <div class="result-box" id="resultBox">
                    <div class="result-letter" id="resultLetter">–</div>
                    <div class="result-label" id="resultLabel">Arahkan tangan ke kamera</div>
                    <div class="confidence-bar-wrap mt-2" style="display:none" id="confWrap">
                        <div class="confidence-bar" id="confBar" style="width:0%"></div>
                    </div>
                    <div class="mt-1" id="confText" style="font-size:.8rem;color:var(--text-muted);display:none"></div>
                </div>

                <!-- Hold to confirm -->
                <div class="mt-3">
                    <label class="form-label fw-semibold" style="font-size:.85rem;">
                        <i class="fas fa-clock me-1"></i>Tahan selama (detik)
                    </label>
                    <input type="range" class="form-range" id="holdSlider" min="0.5" max="3" step="0.5" value="1.5" oninput="holdMs=this.value*1000;document.getElementById('holdVal').textContent=this.value+'s'">
                    <div class="d-flex justify-content-between" style="font-size:.8rem;color:var(--text-muted)">
                        <span>0.5s</span><span id="holdVal" class="fw-semibold">1.5s</span><span>3s</span>
                    </div>
                </div>

                <!-- Hold progress -->
                <div class="progress mt-2" style="height:6px;display:none" id="holdProgress">
                    <div class="progress-bar bg-success" id="holdBar" style="width:0%;transition:width .1s linear"></div>
                </div>
            </div>
        </div>

        <!-- Reference -->
        <div class="card mb-3">
            <div class="card-body p-3">
                <h6 class="fw-bold mb-2"><i class="fas fa-th me-2" style="color:var(--primary)"></i>Referensi Alfabet BISINDO</h6>
                <div id="alphabetGrid" class="d-flex flex-wrap gap-1">
                    <!-- filled by JS -->
                </div>
            </div>
        </div>

        <!-- Tips -->
        <div class="card">
            <div class="card-body p-3">
                <h6 class="fw-bold mb-2"><i class="fas fa-lightbulb me-2" style="color:#f59e0b"></i>Tips Penggunaan</h6>
                <div class="tip-item"><span class="tip-icon">💡</span><span>Pastikan pencahayaan ruangan cukup terang</span></div>
                <div class="tip-item"><span class="tip-icon">🖐️</span><span>Posisikan tangan 30–60 cm dari kamera</span></div>
                <div class="tip-item"><span class="tip-icon">🎯</span><span>Tahan gerakan selama waktu yang ditentukan agar huruf tersimpan</span></div>
                <div class="tip-item"><span class="tip-icon">🔄</span><span>Gunakan latar belakang polos untuk akurasi lebih baik</span></div>
                <div class="tip-item"><span class="tip-icon">📚</span><span>Pelajari gerakan di halaman <a href="materi.php">Materi</a> terlebih dahulu</span></div>
            </div>
        </div>
    </div>
</div>

<!-- MediaPipe -->
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/control_utils/control_utils.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/drawing_utils/drawing_utils.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js" crossorigin="anonymous"></script>

<script>
/* ============================================================
   BISINDO Gesture Scanner
   Uses MediaPipe Hands + rule-based classifier for BISINDO alphabet
   ============================================================ */

// ── State ──────────────────────────────────────────────────
let cameraStream   = null;
let mpHands        = null;
let mpCamera       = null;
let currentMode    = 'live';
let facingMode     = 'user';
let detectedWord   = [];
let holdMs         = 1500;
let holdTimer      = null;
let lastDetected   = null;
let holdStart      = null;
let cameraActive   = false;

const video    = document.getElementById('videoEl');
const canvas   = document.getElementById('canvasEl');
const ctx      = canvas.getContext('2d');
const overlay  = document.getElementById('camOverlay');

// ── Alphabet Reference ──────────────────────────────────────
const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
const alphaGrid = document.getElementById('alphabetGrid');
ALPHABET.forEach(l => {
    const chip = document.createElement('span');
    chip.className = 'history-chip';
    chip.style.cssText = 'font-size:.85rem;padding:.2rem .5rem;cursor:default;';
    chip.textContent = l;
    chip.title = `Huruf ${l}`;
    alphaGrid.appendChild(chip);
});

// ── Status helpers ──────────────────────────────────────────
function setStatus(text, state) { // state: loading | ready | error
    document.getElementById('statusText').textContent = text;
    const dot = document.getElementById('statusDot');
    dot.className = 'status-dot' + (state === 'ready' ? ' ready' : state === 'error' ? ' error' : '');
}

// ── Init MediaPipe ──────────────────────────────────────────
async function initMediaPipe() {
    setStatus('Memuat model AI…', 'loading');
    try {
        mpHands = new Hands({
            locateFile: file => `https://cdn.jsdelivr.net/npm/@mediapipe/hands/${file}`
        });

        mpHands.setOptions({
            maxNumHands: 1,
            modelComplexity: 1,
            minDetectionConfidence: 0.7,
            minTrackingConfidence: 0.6,
        });

        mpHands.onResults(onHandResults);
        setStatus('Model siap', 'ready');
    } catch (e) {
        setStatus('Gagal memuat model', 'error');
        console.error(e);
    }
}

initMediaPipe();

// ── Camera ─────────────────────────────────────────────────
async function startCamera() {
    try {
        setStatus('Mengakses kamera…', 'loading');
        cameraStream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode, width: { ideal: 1280 }, height: { ideal: 720 } },
            audio: false
        });
        video.srcObject = cameraStream;
        await video.play();

        overlay.classList.add('hidden');
        document.getElementById('btnFlip').disabled = false;
        document.getElementById('btnStop').disabled  = false;
        cameraActive = true;

        // Resize canvas to match
        video.onloadedmetadata = () => {
            canvas.width  = video.videoWidth;
            canvas.height = video.videoHeight;
        };

        // Start detection loop
        mpCamera = new Camera(video, {
            onFrame: async () => {
                if (!cameraActive || currentMode === 'paused') return;
                canvas.width  = video.videoWidth  || 640;
                canvas.height = video.videoHeight || 480;
                await mpHands.send({ image: video });
            },
            width: 1280, height: 720
        });
        mpCamera.start();
        setStatus('Kamera aktif', 'ready');
    } catch (e) {
        setStatus('Izin kamera ditolak', 'error');
        console.error(e);
        alert('Tidak dapat mengakses kamera. Pastikan izin kamera sudah diberikan di browser.');
    }
}

function stopCamera() {
    if (mpCamera) { mpCamera.stop(); mpCamera = null; }
    if (cameraStream) { cameraStream.getTracks().forEach(t => t.stop()); cameraStream = null; }
    video.srcObject = null;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    overlay.classList.remove('hidden');
    document.getElementById('btnFlip').disabled = true;
    document.getElementById('btnStop').disabled  = true;
    cameraActive = false;
    resetHold();
    setStatus('Kamera berhenti', 'loading');
    updateResult(null, 0);
}

async function flipCamera() {
    facingMode = facingMode === 'user' ? 'environment' : 'user';
    stopCamera();
    await startCamera();
}

function setMode(m) {
    currentMode = m;
    document.getElementById('tabLive').classList.toggle('active',   m === 'live');
    document.getElementById('tabPaused').classList.toggle('active', m === 'paused');
    if (m === 'paused') resetHold();
}

// ── Hand Results ────────────────────────────────────────────
function onHandResults(results) {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    if (!results.multiHandLandmarks || results.multiHandLandmarks.length === 0) {
        updateResult(null, 0);
        resetHold();
        return;
    }

    const landmarks = results.multiHandLandmarks[0];

    // Draw hand skeleton
    drawConnectors(ctx, landmarks, HAND_CONNECTIONS, { color: 'rgba(139,92,246,.7)', lineWidth: 3 });
    drawLandmarks(ctx, landmarks, { color: '#6366f1', lineWidth: 1, radius: 4 });

    // Classify
    const { letter, confidence } = classifyBISINDO(landmarks);
    updateResult(letter, confidence);

    // Hold logic
    if (letter) {
        if (letter !== lastDetected) {
            resetHold();
            lastDetected = letter;
            holdStart     = Date.now();
            showHoldProgress(true);
        } else {
            const elapsed = Date.now() - holdStart;
            const pct     = Math.min(100, (elapsed / holdMs) * 100);
            document.getElementById('holdBar').style.width = pct + '%';
            if (elapsed >= holdMs && currentMode === 'live') {
                appendLetter(letter);
                resetHold();
                lastDetected = null;
            }
        }
    } else {
        resetHold();
        lastDetected = null;
    }
}

function showHoldProgress(show) {
    document.getElementById('holdProgress').style.display = show ? 'block' : 'none';
}

function resetHold() {
    holdStart = null;
    document.getElementById('holdBar').style.width = '0%';
    showHoldProgress(false);
}

// ── UI Updates ──────────────────────────────────────────────
function updateResult(letter, confidence) {
    const box   = document.getElementById('resultBox');
    const lEl   = document.getElementById('resultLetter');
    const label = document.getElementById('resultLabel');
    const confW = document.getElementById('confWrap');
    const confB = document.getElementById('confBar');
    const confT = document.getElementById('confText');

    if (letter) {
        box.classList.add('detected');
        lEl.textContent   = letter;
        label.textContent = `Huruf ${letter} terdeteksi`;
        confW.style.display = 'block';
        confT.style.display = 'block';
        confB.style.width   = (confidence * 100).toFixed(0) + '%';
        confT.textContent   = `Kepercayaan: ${(confidence * 100).toFixed(0)}%`;
    } else {
        box.classList.remove('detected');
        lEl.textContent   = '–';
        label.textContent = 'Arahkan tangan ke kamera';
        confW.style.display = 'none';
        confT.style.display = 'none';
    }
}

function appendLetter(letter) {
    detectedWord.push(letter);
    renderWord();
}

function deleteLastChar() {
    if (detectedWord.length) { detectedWord.pop(); renderWord(); }
}

function addSpace() {
    detectedWord.push(' ');
    renderWord();
}

function clearHistory() {
    detectedWord = [];
    renderWord();
}

function copyWord() {
    const word = detectedWord.join('');
    if (!word.trim()) return;
    navigator.clipboard.writeText(word).then(() => {
        const btn = event.target.closest('button');
        btn.innerHTML = '<i class="fas fa-check me-1"></i>Disalin!';
        setTimeout(() => btn.innerHTML = '<i class="fas fa-copy me-1"></i>Salin', 1500);
    });
}

function renderWord() {
    const strip = document.getElementById('wordDisplay');
    if (!detectedWord.length) {
        strip.innerHTML = '<span class="text-muted fst-italic" style="font-size:.875rem;">Gerakan tangan akan membentuk kata di sini…</span>';
        return;
    }
    strip.innerHTML = detectedWord.map(c =>
        c === ' '
            ? '<span style="display:inline-block;width:16px"></span>'
            : `<span class="history-chip">${c}</span>`
    ).join('');
}

// ══════════════════════════════════════════════════════════════
//  BISINDO Classifier
//  Rule-based recognition using MediaPipe 21-point hand landmarks
//  Based on BISINDO alphabet (2-hand system, showing single-hand
//  approximation for browser-accessible detection)
// ══════════════════════════════════════════════════════════════

function classifyBISINDO(lm) {
    // Helper functions
    const dist = (a, b) => Math.hypot(lm[a].x - lm[b].x, lm[a].y - lm[b].y, lm[a].z - lm[b].z);
    const tipY  = i => lm[i].y;
    const pipY  = i => lm[i - 2].y;  // PIP joint
    const mcpY  = i => lm[i - 3].y;  // MCP joint
    const tipX  = i => lm[i].x;

    // Finger extended: tip above pip (lower y = higher on screen)
    const extended = i => tipY(i) < pipY(i) - 0.01;
    // Finger curled: tip clearly below pip
    const curled   = i => tipY(i) > pipY(i) + 0.01;

    // Tip indices: thumb=4, index=8, middle=12, ring=16, pinky=20
    const thumb  = extended(4)  || lm[4].x < lm[3].x - 0.04; // thumb opens sideways
    const index  = extended(8);
    const middle = extended(12);
    const ring   = extended(16);
    const pinky  = extended(20);

    const thumbCurled  = !thumb;
    const indexCurled  = curled(8);
    const middleCurled = curled(12);
    const ringCurled   = curled(16);
    const pinkyCurled  = curled(20);

    const allCurled    = indexCurled && middleCurled && ringCurled && pinkyCurled;
    const allExtended  = index && middle && ring && pinky;

    // Distances
    const thumbIndex  = dist(4, 8);
    const thumbMiddle = dist(4, 12);
    const indexMiddle = dist(8, 12);
    const middleRing  = dist(12, 16);
    const ringPinky   = dist(16, 20);
    const wristSize   = dist(0, 9); // normalizer

    const ti  = thumbIndex  / wristSize;
    const tm  = thumbMiddle / wristSize;
    const im  = indexMiddle / wristSize;
    const mr  = middleRing  / wristSize;
    const rp  = ringPinky   / wristSize;

    // ── Rules (approximate BISINDO hand shapes) ──
    // A: fist, thumb to side
    if (allCurled && thumbCurled && ti > .25) return { letter:'A', confidence: .85 };

    // B: 4 fingers up, thumb tucked
    if (index && middle && ring && pinky && thumbCurled) return { letter:'B', confidence:.88 };

    // C: curved open hand (like holding a ball)
    if (!indexCurled && !middleCurled && ti < .5 && im < .3 && !allCurled) {
        const curved = tipY(8) > lm[6].y && tipY(12) > lm[10].y;
        if (curved) return { letter:'C', confidence:.75 };
    }

    // D: index up, thumb & middle touching, ring+pinky curled
    if (index && !middle && !ring && !pinky && ti < .25) return { letter:'D', confidence:.80 };

    // E: all fingers curled, thumb tucked under
    if (allCurled && thumbCurled && ti < .25) return { letter:'E', confidence:.78 };

    // F: index+thumb circle, other fingers up
    if (ti < .18 && middle && ring && pinky && !index) return { letter:'F', confidence:.80 };

    // G: index pointing sideways, thumb parallel
    if (index && !middle && !ring && !pinky) {
        const sidePoint = Math.abs(lm[8].x - lm[5].x) > Math.abs(lm[8].y - lm[5].y);
        if (sidePoint) return { letter:'G', confidence:.75 };
    }

    // H: index+middle pointing sideways together
    if (index && middle && !ring && !pinky) {
        const sidePoint = Math.abs(lm[8].x - lm[5].x) > Math.abs(lm[8].y - lm[5].y) * .5;
        if (sidePoint) return { letter:'H', confidence:.73 };
    }

    // I: pinky only up
    if (!index && !middle && !ring && pinky && thumbCurled) return { letter:'I', confidence:.85 };

    // J: pinky + movement (static: pinky up, thumb out)
    if (!index && !middle && !ring && pinky && !thumbCurled) return { letter:'J', confidence:.70 };

    // K: index+middle up, thumb between them
    if (index && middle && !ring && !pinky && !thumbCurled && ti < .4) return { letter:'K', confidence:.75 };

    // L: L-shape: index up, thumb out
    if (index && !middle && !ring && !pinky && !thumbCurled && ti > .4) return { letter:'L', confidence:.85 };

    // M: 3 fingers over thumb
    if (!index && !middle && !ring && !pinky && thumbCurled) return { letter:'M', confidence:.65 };

    // N: index+middle over thumb
    if (!index && !middle && !ring && !pinky && !thumbCurled && ti < .2) return { letter:'N', confidence:.65 };

    // O: all fingers form circle with thumb
    if (!allExtended && ti < .2 && im < .25 && !allCurled) return { letter:'O', confidence:.75 };

    // P: index pointing down, thumb+middle pinch
    if (index && !middle && !ring && !pinky && lm[8].y > lm[5].y) return { letter:'P', confidence:.72 };

    // Q: similar to G but pointing down
    if (index && !middle && !ring && !pinky && lm[8].y > lm[6].y) return { letter:'Q', confidence:.68 };

    // R: index+middle crossed
    if (index && middle && !ring && !pinky && im < .15) return { letter:'R', confidence:.75 };

    // S: fist, thumb over fingers
    if (allCurled && !thumbCurled && ti < .35 && tm < .35) return { letter:'S', confidence:.80 };

    // T: thumb between index and middle
    if (!index && !middle && !ring && !pinky && !thumbCurled && ti < .3) return { letter:'T', confidence:.68 };

    // U: index+middle up, together
    if (index && middle && !ring && !pinky && im < .15) return { letter:'U', confidence:.78 };

    // V: index+middle spread (peace/victory)
    if (index && middle && !ring && !pinky && im > .2) return { letter:'V', confidence:.85 };

    // W: index+middle+ring up
    if (index && middle && ring && !pinky) return { letter:'W', confidence:.80 };

    // X: index hooked
    if (!allCurled && !index && !middle && !ring && !pinky) return { letter:'X', confidence:.65 };

    // Y: thumb+pinky out (shaka)
    if (!index && !middle && !ring && pinky && !thumbCurled && ti > .4) return { letter:'Y', confidence:.82 };

    // Z: index draws Z (static: index pointing)
    if (index && !middle && !ring && !pinky && thumbCurled) return { letter:'Z', confidence:.65 };

    return { letter: null, confidence: 0 };
}
</script>

<?php include '../includes/footer.php'; ?>
