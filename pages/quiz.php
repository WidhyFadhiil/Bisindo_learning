<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

requireLogin();

$database = new Database();
$pdo      = $database->getConnection();

$lessons = $pdo->query("SELECT * FROM lessons ORDER BY RAND() LIMIT 10")->fetchAll();
$total   = count($lessons);
?>
<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="d-flex align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-question-circle me-2 text-gradient"></i>BISINDO Quiz</h4>
                <p class="text-muted mb-0">Test your knowledge with <?= $total ?> random questions</p>
            </div>
            <a href="dashboard.php" class="btn btn-outline-primary btn-sm ms-auto">
                <i class="fas fa-arrow-left me-1"></i>Back
            </a>
        </div>

        <!-- Quiz Progress -->
        <div class="card mb-3">
            <div class="card-body py-2 px-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <small class="fw-semibold">Question <span id="currentQ">1</span> of <?= $total ?></small>
                    <small class="text-muted">Score: <span id="scoreDisplay">0</span></small>
                </div>
                <div class="progress" style="height:8px;">
                    <div id="quizProgress" class="progress-bar" style="width:0%;transition:width .4s"></div>
                </div>
            </div>
        </div>

        <!-- Question Card -->
        <div class="card" id="quizCard">
            <div class="card-body p-4 p-md-5">

                <!-- Question -->
                <div id="questionArea">
                    <p class="text-muted fw-semibold mb-3" id="questionLabel">Loading question...</p>
                    <div id="questionImage" class="text-center mb-4" style="min-height:180px;display:flex;align-items:center;justify-content:center;"></div>
                    <div id="optionsArea" class="d-grid gap-2"></div>
                    <div id="feedback" class="mt-3" style="display:none;"></div>
                    <div class="text-center mt-4" id="nextBtnWrap" style="display:none;">
                        <button class="btn btn-primary px-5" onclick="nextQuestion()">
                            Next Question <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Final Result -->
                <div id="resultArea" style="display:none;" class="text-center py-3">
                    <div id="resultIcon" class="mb-3" style="font-size:4rem;"></div>
                    <h3 class="fw-bold mb-2">Quiz Complete!</h3>
                    <p class="text-muted mb-3">Your results:</p>
                    <div class="row g-3 mb-4">
                        <div class="col-4">
                            <div class="stat-card">
                                <div class="stat-number" id="finalScore">0</div>
                                <div class="stat-label">Score</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-card">
                                <div class="stat-number" id="finalCorrect">0</div>
                                <div class="stat-label">Correct</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-card">
                                <div class="stat-number" id="finalWrong">0</div>
                                <div class="stat-label">Wrong</div>
                            </div>
                        </div>
                    </div>
                    <p class="fw-semibold mb-4" id="resultMsg"></p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <button class="btn btn-primary" onclick="restartQuiz()">
                            <i class="fas fa-redo me-2"></i>Play Again
                        </button>
                        <a href="dashboard.php" class="btn btn-outline-primary">
                            <i class="fas fa-home me-2"></i>Dashboard
                        </a>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
const lessons = <?= json_encode($lessons, JSON_UNESCAPED_UNICODE) ?>;
let current = 0, score = 0, correct = 0, answered = false;

function shuffle(arr) {
    return [...arr].sort(() => Math.random() - .5);
}

function loadQuestion() {
    if (current >= lessons.length) { showResult(); return; }

    const lesson  = lessons[current];
    const others  = lessons.filter((_, i) => i !== current);
    const wrongs  = shuffle(others).slice(0, 3);
    const options = shuffle([lesson, ...wrongs]);

    answered = false;

    document.getElementById('currentQ').textContent    = current + 1;
    document.getElementById('quizProgress').style.width = ((current / lessons.length) * 100) + '%';

    const showImage = lesson.image && Math.random() > .4;

    const labelEl = document.getElementById('questionLabel');
    const imgEl   = document.getElementById('questionImage');

    if (showImage) {
        labelEl.textContent = 'What sign is this?';
        imgEl.innerHTML = `
            <img src="../${lesson.image}" style="max-height:200px;max-width:100%;object-fit:contain;border-radius:12px;"
                 onerror="this.parentNode.innerHTML='<span style=font-size:5rem>🖐️</span>'">`;
    } else {
        labelEl.textContent = 'What is the sign for:';
        imgEl.innerHTML     = `<div style="font-size:2.5rem;font-weight:800;color:var(--primary)">${esc(lesson.indonesian)}</div>`;
    }

    const optArea = document.getElementById('optionsArea');
    optArea.innerHTML = options.map(opt => {
        const label = showImage
            ? `${esc(opt.indonesian)}${opt.english ? ' <small class="text-muted">('+esc(opt.english)+')</small>' : ''}`
            : (opt.image
                ? `<img src="../${opt.image}" style="height:60px;object-fit:contain;margin-right:12px;border-radius:8px;" onerror="this.style.display='none'"> ${esc(opt.name)}`
                : `<span style="font-size:1.3rem">🖐️</span> ${esc(opt.name)}`);
        return `<button class="quiz-option d-flex align-items-center gap-2"
                        onclick="checkAnswer(this, ${opt.id}, ${lesson.id})">
                    ${label}
                </button>`;
    }).join('');

    document.getElementById('feedback').style.display  = 'none';
    document.getElementById('nextBtnWrap').style.display = 'none';
}

function checkAnswer(btn, selectedId, correctId) {
    if (answered) return;
    answered = true;

    const allBtns = document.querySelectorAll('.quiz-option');
    allBtns.forEach(b => b.disabled = true);

    const isCorrect = selectedId === correctId;

    if (isCorrect) {
        btn.classList.add('correct');
        score += 10; correct++;
        document.getElementById('scoreDisplay').textContent = score;
        showFeedback('✅ Correct! +10 points', 'success');
    } else {
        btn.classList.add('wrong');
        allBtns.forEach(b => {
            if (parseInt(b.getAttribute('onclick').match(/,\s*(\d+)\)/)[1]) === correctId) {
                b.classList.add('correct');
            }
        });
        showFeedback('❌ Wrong! Study the correct sign carefully.', 'danger');
    }

    document.getElementById('nextBtnWrap').style.display = 'block';
}

function showFeedback(msg, type) {
    const fb = document.getElementById('feedback');
    fb.innerHTML = `<div class="alert alert-${type} mb-0">${msg}</div>`;
    fb.style.display = 'block';
}

function nextQuestion() {
    current++;
    loadQuestion();
}

function showResult() {
    document.getElementById('questionArea').style.display = 'none';
    document.getElementById('resultArea').style.display   = 'block';
    document.getElementById('quizProgress').style.width   = '100%';

    const total   = lessons.length;
    const wrong   = total - correct;
    const pct     = Math.round((correct / total) * 100);

    document.getElementById('finalScore').textContent   = score;
    document.getElementById('finalCorrect').textContent = correct;
    document.getElementById('finalWrong').textContent   = wrong;

    let emoji, msg;
    if (pct === 100)     { emoji = '🏆'; msg = 'Perfect score! Outstanding!'; }
    else if (pct >= 80)  { emoji = '🎉'; msg = 'Great job! Keep it up!'; }
    else if (pct >= 60)  { emoji = '👍'; msg = 'Not bad! Try again for a better score.'; }
    else                 { emoji = '💪'; msg = "Don't give up! Review the lessons and try again."; }

    document.getElementById('resultIcon').textContent = emoji;
    document.getElementById('resultMsg').textContent  = msg;
}

function restartQuiz() {
    for (let i = lessons.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [lessons[i], lessons[j]] = [lessons[j], lessons[i]];
    }
    current = 0; score = 0; correct = 0;
    document.getElementById('scoreDisplay').textContent = 0;
    document.getElementById('questionArea').style.display = 'block';
    document.getElementById('resultArea').style.display   = 'none';
    loadQuestion();
}

function esc(str) {
    const d = document.createElement('div');
    d.textContent = str || '';
    return d.innerHTML;
}

loadQuestion();
</script>

<?php include '../includes/footer.php'; ?>
