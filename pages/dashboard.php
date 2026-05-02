<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

requireLogin();

$database = new Database();
$pdo      = $database->getConnection();

$stats    = getUserStats((int)$_SESSION['user_id'], $pdo);

// Get 4 most recently completed lessons
// Fixed: use INNER JOIN with explicit table reference to avoid column ambiguity
$stmt = $pdo->prepare("
    SELECT l.*, p.completed_at
    FROM lessons l
    INNER JOIN progress p ON p.lesson_id = l.id
    WHERE p.user_id = ?
    ORDER BY p.completed_at DESC
    LIMIT 4
");
$stmt->execute([$_SESSION['user_id']]);
$recentCompleted = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<!-- Greeting -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            Hello, <?= e($_SESSION['nama_lengkap'] ?? $_SESSION['username']) ?>! 👋
        </h4>
        <p class="text-muted mb-0">Keep up the great work today!</p>
    </div>
    <a href="materi.php" class="btn btn-primary">
        <i class="fas fa-play me-2"></i>Start Learning
    </a>
</div>

<!-- Statistics -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['completed'] ?></div>
            <div class="stat-label">Completed</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total'] ?></div>
            <div class="stat-label">Total Lessons</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['percent'] ?>%</div>
            <div class="stat-label">Progress</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['points'] ?></div>
            <div class="stat-label">Points</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Latest Lessons -->
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="fas fa-book-open me-2 text-gradient"></i>Latest Lessons</h5>
            <a href="materi.php" class="btn btn-outline-primary btn-sm">View All</a>
        </div>
        <div class="row g-3" id="dashboardLessons">
            <div class="col-12 text-center py-4">
                <div class="spinner-border text-primary" role="status"></div>
            </div>
        </div>
    </div>

    <!-- Progress & Activity -->
    <div class="col-lg-4">
        <!-- Progress Bar -->
        <div class="card mb-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-chart-line me-2"></i>Learning Progress</h6>
                <div class="progress mb-2" style="height:20px;">
                    <div class="progress-bar" role="progressbar"
                         style="width: <?= $stats['percent'] ?>%"
                         aria-valuenow="<?= $stats['percent'] ?>"
                         aria-valuemin="0" aria-valuemax="100">
                         <?= $stats['percent'] ?>%
                    </div>
                </div>
                <small class="text-muted">
                    <?= $stats['completed'] ?> of <?= $stats['total'] ?> lessons completed
                </small>

                <hr class="my-3">

                <!-- Per category -->
                <?php
                $types = ['letter' => 'Letters', 'number' => 'Numbers', 'word' => 'Words', 'sentence' => 'Sentences'];
                foreach ($types as $type => $label):
                    $totalType = (int)$pdo->query("SELECT COUNT(*) FROM lessons WHERE type='$type'")->fetchColumn();
                    $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM progress p INNER JOIN lessons l ON l.id = p.lesson_id WHERE p.user_id=? AND l.type=?");
                    $stmt2->execute([$_SESSION['user_id'], $type]);
                    $doneType = (int)$stmt2->fetchColumn();
                    $pctType  = $totalType > 0 ? round(($doneType / $totalType) * 100) : 0;
                ?>
                <div class="mb-2">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="fw-semibold"><?= $label ?></small>
                        <small class="text-muted"><?= $doneType ?>/<?= $totalType ?></small>
                    </div>
                    <div class="progress" style="height:8px;">
                        <div class="progress-bar" style="width:<?= $pctType ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
                <a href="materi.php?type=letter" class="btn btn-outline-primary btn-sm w-100 mb-2 text-start">
                    <i class="fas fa-font me-2"></i>Learn Letters A–Z
                </a>
                <a href="materi.php?type=number" class="btn btn-outline-primary btn-sm w-100 mb-2 text-start">
                    <i class="fas fa-hashtag me-2"></i>Learn Numbers 0–9
                </a>
                <a href="materi.php?type=word" class="btn btn-outline-primary btn-sm w-100 mb-2 text-start">
                    <i class="fas fa-comment me-2"></i>Learn Common Words
                </a>
                <a href="quiz.php" class="btn btn-outline-primary btn-sm w-100 mb-2 text-start">
                    <i class="fas fa-question-circle me-2"></i>Start Quiz
                </a>
                <a href="scan.php" class="btn btn-primary btn-sm w-100 text-start">
                    <i class="fas fa-camera me-2"></i>Scan Gerakan Tangan
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
