<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

requireLogin();

$database = new Database();
$pdo      = $database->getConnection();

$type   = $_GET['type'] ?? 'all';
$search = trim($_GET['q'] ?? '');

$params = [];
$where  = [];

if ($type !== 'all' && in_array($type, ['letter','number','word','sentence'])) {
    $where[]  = "type = ?";
    $params[] = $type;
}
if ($search !== '') {
    $where[]  = "(name LIKE ? OR indonesian LIKE ? OR english LIKE ?)";
    $like     = '%' . $search . '%';
    $params   = array_merge($params, [$like, $like, $like]);
}

$sql = "SELECT * FROM lessons" . ($where ? " WHERE " . implode(" AND ", $where) : "") . " ORDER BY FIELD(type,'letter','number','word','sentence'), name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$lessons = $stmt->fetchAll();

$doneStmt = $pdo->prepare("SELECT lesson_id FROM progress WHERE user_id = ?");
$doneStmt->execute([$_SESSION['user_id']]);
$doneLessons = array_column($doneStmt->fetchAll(), 'lesson_id');

$typeLabels = ['letter'=>'Letters','number'=>'Numbers','word'=>'Words','sentence'=>'Sentences'];
?>
<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-book me-2 text-gradient"></i>BISINDO Learning Lessons</h4>
        <p class="text-muted mb-0"><?= count($lessons) ?> lesson(s) found</p>
    </div>
</div>

<!-- Filter + Search -->
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search" style="color:var(--primary)"></i></span>
                    <input type="text" name="q" class="form-control search-box border-start-0"
                           value="<?= e($search) ?>" placeholder="Search lessons...">
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex gap-2 flex-wrap">
                    <?php
                    $allTypes = ['all' => 'All', 'letter' => 'Letters', 'number' => 'Numbers', 'word' => 'Words', 'sentence' => 'Sentences'];
                    foreach ($allTypes as $t => $label):
                        $active = ($type === $t) ? 'btn-primary' : 'btn-outline-primary';
                    ?>
                    <a href="materi.php?type=<?= $t ?><?= $search ? '&q='.urlencode($search) : '' ?>"
                       class="btn btn-sm <?= $active ?>"><?= $label ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Lesson Grid -->
<?php if (empty($lessons)): ?>
<div class="text-center py-5">
    <i class="fas fa-search fa-3x mb-3" style="color:var(--text-muted)"></i>
    <h5 class="text-muted">No lessons found</h5>
    <a href="materi.php" class="btn btn-outline-primary mt-2">Show All</a>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($lessons as $lesson):
        $isDone = in_array($lesson['id'], $doneLessons);
    ?>
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100 lesson-card" style="position:relative;">
            <?php if ($isDone): ?>
                <div class="completed-badge"><i class="fas fa-check me-1"></i>Done</div>
            <?php endif; ?>

            <?php if ($lesson['image']): ?>
                <img src="../<?= e($lesson['image']) ?>"
                     class="card-img-top" style="height:170px;object-fit:cover;"
                     loading="lazy" alt="<?= e($lesson['indonesian']) ?>"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                <div class="lesson-icon-wrap" style="display:none">
                    <?= ['letter'=>'🔤','number'=>'🔢','word'=>'💬','sentence'=>'📝'][$lesson['type']] ?? '🖐️' ?>
                </div>
            <?php else: ?>
                <div class="lesson-icon-wrap">
                    <?= ['letter'=>'🔤','number'=>'🔢','word'=>'💬','sentence'=>'📝'][$lesson['type']] ?? '🖐️' ?>
                </div>
            <?php endif; ?>

            <div class="card-body d-flex flex-column">
                <span class="badge-type badge-<?= $lesson['type'] ?> mb-2 d-inline-block">
                    <?= $typeLabels[$lesson['type']] ?? $lesson['type'] ?>
                </span>
                <h6 class="card-title mb-1"><?= e($lesson['name']) ?></h6>
                <p class="fw-semibold mb-1" style="color:var(--primary)"><?= e($lesson['indonesian']) ?></p>
                <?php if ($lesson['english']): ?>
                    <small class="text-muted"><?= e($lesson['english']) ?></small>
                <?php endif; ?>
                <?php if ($lesson['description']): ?>
                    <small class="text-muted d-block mt-1" style="font-size:.78rem;">
                        <?= e(mb_substr($lesson['description'], 0, 60)) ?>...
                    </small>
                <?php endif; ?>
                <div class="mt-auto pt-3">
                    <a href="lesson-detail.php?id=<?= $lesson['id'] ?>" class="btn btn-primary btn-sm w-100">
                        <?php if ($isDone): ?>
                            <i class="fas fa-redo me-1"></i>Review
                        <?php else: ?>
                            <i class="fas fa-play me-1"></i>Learn
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
