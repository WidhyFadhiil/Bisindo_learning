<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = $success = '';
$form  = ['nama_lengkap' => '', 'username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
    $form['username']     = trim($_POST['username'] ?? '');
    $form['email']        = trim($_POST['email'] ?? '');
    $password             = $_POST['password'] ?? '';
    $confirm              = $_POST['confirm_password'] ?? '';

    if (empty($form['nama_lengkap']) || empty($form['username']) || empty($form['email']) || empty($password)) {
        $error = 'All fields are required!';
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters!';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match!';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $form['username'])) {
        $error = 'Username may only contain letters, numbers, and underscores!';
    } else {
        try {
            $database = new Database();
            $pdo      = $database->getConnection();

            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$form['username'], $form['email']]);

            if ($stmt->fetch()) {
                $error = 'Username or email is already taken!';
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $pdo->prepare("INSERT INTO users (nama_lengkap, username, email, password, created_at) VALUES (?, ?, ?, ?, NOW())")
                    ->execute([$form['nama_lengkap'], $form['username'], $form['email'], $hashed]);

                header('Location: login.php?registered=1');
                exit;
            }
        } catch (PDOException $e) {
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <i class="fas fa-user-plus lesson-icon mb-2"></i>
                    <h3 class="fw-bold">Create Account</h3>
                    <p class="text-muted">Start your BISINDO learning journey!</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i><?= e($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="nama_lengkap" class="form-control"
                               value="<?= e($form['nama_lengkap']) ?>"
                               placeholder="Your full name" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control"
                               value="<?= e($form['username']) ?>"
                               placeholder="Letters, numbers, underscore" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= e($form['email']) ?>"
                               placeholder="example@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="pwd1" class="form-control"
                                   placeholder="Min. 6 characters" required>
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePwd('pwd1','eye1')">
                                <i class="fas fa-eye" id="eye1"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <input type="password" name="confirm_password" id="pwd2" class="form-control"
                                   placeholder="Repeat your password" required>
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePwd('pwd2','eye2')">
                                <i class="fas fa-eye" id="eye2"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-user-plus me-2"></i>Register Now
                    </button>
                </form>

                <div class="text-center">
                    <p class="text-muted mb-0">
                        Already have an account?
                        <a href="login.php" class="fw-semibold">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePwd(id, iconId) {
    const inp  = document.getElementById(id);
    const icon = document.getElementById(iconId);
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        inp.type = 'password';
        icon.className = 'fas fa-eye';
    }
}
</script>

<?php include '../includes/footer.php'; ?>
