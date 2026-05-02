<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

requireLogin();

$database = new Database();
$pdo      = $database->getConnection();

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$stats = getUserStats((int)$_SESSION['user_id'], $pdo);

// Recently completed lessons - fixed JOIN
$stmt = $pdo->prepare("
    SELECT l.name, l.indonesian, l.type, p.completed_at, p.score
    FROM lessons l
    INNER JOIN progress p ON p.lesson_id = l.id
    WHERE p.user_id = ?
    ORDER BY p.completed_at DESC
    LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
$recentProgress = $stmt->fetchAll();

$typeLabels = ['letter'=>'Letters','number'=>'Numbers','word'=>'Words','sentence'=>'Sentences'];

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nama = trim($_POST['nama_lengkap'] ?? '');
    if (empty($nama)) {
        $error = 'Full name cannot be empty.';
    } else {
        $pdo->prepare("UPDATE users SET nama_lengkap = ? WHERE id = ?")
            ->execute([$nama, $_SESSION['user_id']]);
        $_SESSION['nama_lengkap'] = $nama;
        $user['nama_lengkap']     = $nama;
        $success = 'Profile updated successfully!';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old  = $_POST['old_password'] ?? '';
    $new  = $_POST['new_password'] ?? '';
    $conf = $_POST['confirm_password'] ?? '';

    if (!password_verify($old, $user['password'])) {
        $error = 'Current password is incorrect.';
    } elseif (strlen($new) < 6) {
        $error = 'New password must be at least 6 characters.';
    } elseif ($new !== $conf) {
        $error = 'New passwords do not match.';
    } else {
        $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")
            ->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['user_id']]);
        $success = 'Password changed successfully!';
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="row g-4">
    <!-- Profile Card -->
    <div class="col-lg-4">
        <div class="card text-center mb-3">
            <div class="card-body p-4">
                <div style="width:80px;height:80px;background:var(--gradient);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                    <i class="fas fa-user fa-2x text-white"></i>
                </div>
                <h5 class="fw-bold mb-1"><?= e($user['nama_lengkap']) ?></h5>
                <p class="text-muted mb-1">@<?= e($user['username']) ?></p>
                <p class="text-muted mb-0" style="font-size:.85rem;"><?= e($user['email']) ?></p>
                <hr>
                <small class="text-muted">
                    <i class="fas fa-calendar me-1"></i>
                    Joined <?= date('d F Y', strtotime($user['created_at'])) ?>
                </small>
            </div>
        </div>

        <!-- Stats -->
        <div class="card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-chart-bar me-2"></i>Statistics</h6>
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="stat-card py-2">
                            <div class="stat-number" style="font-size:1.8rem"><?= $stats['completed'] ?></div>
                            <div class="stat-label">Completed</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card py-2">
                            <div class="stat-number" style="font-size:1.8rem"><?= $stats['percent'] ?>%</div>
                            <div class="stat-label">Progress</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="stat-card py-2">
                            <div class="stat-number" style="font-size:1.8rem"><?= $stats['points'] ?></div>
                            <div class="stat-label">Total Points</div>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Overall Progress</small>
                        <small><?= $stats['percent'] ?>%</small>
                    </div>
                    <div class="progress" style="height:10px;">
                        <div class="progress-bar" style="width:<?= $stats['percent'] ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Forms & Activity -->
    <div class="col-lg-8">

        <?php if ($success): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <!-- Edit Profile -->
        <div class="card mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-user-edit me-2"></i>Edit Profile</h6>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="nama_lengkap" class="form-control"
                               value="<?= e($user['nama_lengkap']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" value="<?= e($user['username']) ?>" disabled>
                        <small class="text-muted">Username cannot be changed.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="card mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-lock me-2"></i>Change Password</h6>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="old_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary">
                        <i class="fas fa-key me-2"></i>Change Password
                    </button>
                </form>
            </div>
        </div>

        <!-- Recent Activity -->
        <?php if (!empty($recentProgress)): ?>
        <div class="card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-history me-2"></i>Recent Activity</h6>
                <div class="list-group list-group-flush">
                    <?php foreach ($recentProgress as $p): ?>
                    <div class="list-group-item px-0 d-flex align-items-center gap-3" style="background:transparent;border-color:var(--border)">
                        <span class="badge-type badge-<?= $p['type'] ?>"><?= $typeLabels[$p['type']] ?></span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold"><?= e($p['name']) ?> — <?= e($p['indonesian']) ?></div>
                            <small class="text-muted"><?= date('d M Y H:i', strtotime($p['completed_at'])) ?></small>
                        </div>
                        <span class="badge bg-success">+10 pts</span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Logout Button -->
        <div class="text-end mt-3">
            <a href="logout.php" class="btn btn-danger"
               onclick="return confirm('Are you sure you want to logout?')">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
