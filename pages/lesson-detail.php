<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

requireLogin();

$lesson_id = (int)($_GET['id'] ?? 0);

if ($lesson_id <= 0) {
    header('Location: materi.php');
    exit;
}

$database = new Database();
$pdo      = $database->getConnection();

$stmt = $pdo->prepare("SELECT * FROM lessons WHERE id = ?");
$stmt->execute([$lesson_id]);
$lesson = $stmt->fetch();

if (!$lesson) {
    header('Location: materi.php');
    exit;
}

// Prev / Next
$stmt = $pdo->prepare("SELECT id FROM lessons WHERE id < ? AND type = ? ORDER BY id DESC LIMIT 1");
$stmt->execute([$lesson_id, $lesson['type']]);
$prev = $stmt->fetch();

$stmt = $pdo->prepare("SELECT id FROM lessons WHERE id > ? AND type = ? ORDER BY id ASC LIMIT 1");
$stmt->execute([$lesson_id, $lesson['type']]);
$next = $stmt->fetch();

$isDone = isLessonCompleted((int)$_SESSION['user_id'], $lesson_id, $pdo);

$typeLabels = ['letter'=>'Letters','number'=>'Numbers','word'=>'Words','sentence'=>'Sentences'];
?>
<?php include '../includes/header.php'; ?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="materi.php">Lessons</a></li>
        <li class="breadcrumb-item"><a href="materi.php?type=<?= $lesson['type'] ?>">
            <?= $typeLabels[$lesson['type']] ?? $lesson['type'] ?>
        </a></li>
        <li class="breadcrumb-item active"><?= e($lesson['name']) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <!-- Header -->
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="badge-type badge-<?= $lesson['type'] ?> fs-6 px-3 py-2">
                        <?= $typeLabels[$lesson['type']] ?? $lesson['type'] ?>
                    </span>
                    <div>
                        <h2 class="fw-bold mb-0"><?= e($lesson['name']) ?></h2>
                        <p class="text-muted mb-0"><?= e($lesson['indonesian']) ?>
                            <?= $lesson['english'] ? ' — ' . e($lesson['english']) : '' ?>
                        </p>
                    </div>
                    <?php if ($isDone): ?>
                        <span class="ms-auto badge bg-success fs-6 px-3 py-2">
                            <i class="fas fa-check-circle me-1"></i>Completed
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Video -->
                <?php if (!empty($lesson['video'])): ?>
                <div class="mb-4">
                    <h6 class="fw-bold mb-2"><i class="fas fa-video me-2" style="color:var(--primary)"></i>Sign Video</h6>
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <video controls class="w-100" poster="../<?= e($lesson['image'] ?? '') ?>">
                            <source src="../<?= e($lesson['video']) ?>" type="video/mp4">
                            Your browser does not support video.
                        </video>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Image -->
                <?php if (!empty($lesson['image'])): ?>
                <div class="text-center mb-4">
                    <img src="../<?= e($lesson['image']) ?>"
                         class="img-fluid rounded-3"
                         style="max-height:320px;object-fit:contain;"
                         alt="<?= e($lesson['indonesian']) ?>"
                         onerror="this.style.display='none'">
                </div>
                <?php endif; ?>

                <!-- Description -->
                <?php if (!empty($lesson['description'])): ?>
                <div class="alert alert-info">
                    <h6 class="fw-bold mb-1"><i class="fas fa-info-circle me-2"></i>How to Perform This Sign</h6>
                    <?= nl2br(e($lesson['description'])) ?>
                </div>
                <?php endif; ?>

                <!-- Mark Complete -->
                <div class="text-center mt-4">
                    <?php if ($isDone): ?>
                        <div class="alert alert-success d-inline-block px-5">
                            <i class="fas fa-check-circle me-2"></i>
                            You have already completed this lesson!
                        </div>
                    <?php else: ?>
                        <button id="markBtn" onclick="markAsCompleted(<?= $lesson['id'] ?>)"
                                class="btn btn-success btn-lg px-5">
                            <i class="fas fa-check-circle me-2"></i>I Understand!
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar: Prev/Next + Tips -->
    <div class="col-lg-4">
        <!-- Lesson Navigation -->
        <div class="card mb-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-compass me-2"></i>Lesson Navigation</h6>
                <?php if ($prev): ?>
                <a href="lesson-detail.php?id=<?= $prev['id'] ?>" class="btn btn-outline-primary btn-sm w-100 mb-2 text-start">
                    <i class="fas fa-chevron-left me-2"></i>Previous Lesson
                </a>
                <?php endif; ?>
                <?php if ($next): ?>
                <a href="lesson-detail.php?id=<?= $next['id'] ?>" class="btn btn-primary btn-sm w-100 mb-2 text-start">
                    Next Lesson <i class="fas fa-chevron-right ms-2"></i>
                </a>
                <?php endif; ?>
                <a href="materi.php?type=<?= $lesson['type'] ?>" class="btn btn-outline-primary btn-sm w-100 text-start">
                    <i class="fas fa-list me-2"></i>All <?= $typeLabels[$lesson['type']] ?? 'Lessons' ?>
                </a>
            </div>
        </div>

        <!-- Study Tips -->
        <div class="card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-lightbulb me-2" style="color:#f59e0b"></i>Study Tips</h6>
                <ul class="list-unstyled mb-0" style="color:var(--text-muted);font-size:.9rem;">
                    <li class="mb-2">✅ Watch the video multiple times</li>
                    <li class="mb-2">🖐️ Practice in front of a mirror</li>
                    <li class="mb-2">🔄 Repeat every day</li>
                    <li class="mb-2">📝 Mark as complete after you understand</li>
                    <li>🧠 Try the quiz to test your memory</li>
                </ul>
                <a href="quiz.php" class="btn btn-outline-primary btn-sm w-100 mt-3">
                    <i class="fas fa-question-circle me-2"></i>Start Quiz
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function markAsCompleted(lessonId) {
    const btn = document.getElementById('markBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
    }

    fetch('mark_complete.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'lesson_id=' + lessonId
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            if (btn) {
                btn.outerHTML = `
                    <div class="alert alert-success d-inline-block px-5">
                        <i class="fas fa-check-circle me-2"></i>
                        Lesson completed! +${data.points_earned} points
                    </div>`;
            }
            <?php if ($next): ?>
            setTimeout(() => {
                if (confirm('Continue to the next lesson?')) {
                    window.location.href = 'lesson-detail.php?id=<?= $next['id'] ?>';
                }
            }, 1000);
            <?php endif; ?>
        } else {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check-circle me-2"></i>I Understand!';
            }
            alert(data.message || 'An error occurred.');
        }
    })
    .catch(() => {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle me-2"></i>I Understand!';
        }
        alert('Failed to save. Please try again.');
    });
}
</script>

<?php include '../includes/footer.php'; ?>
