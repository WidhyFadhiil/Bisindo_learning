<?php
require_once 'config/config.php';
require_once 'includes/functions.php';
?>
<?php include 'includes/header.php'; ?>

<!-- Hero -->
<div class="row justify-content-center">
    <div class="col-lg-9 text-center mb-5">
        <div class="hero-section">
            <i class="fas fa-hands lesson-icon mb-3"></i>
            <h1 class="display-5 fw-bold text-gradient mb-3">Welcome to BISINDO Learning</h1>
            <p class="lead mb-4" style="color:var(--text-muted)">
                Learn <strong>Indonesian Sign Language</strong> in a fun, interactive, and completely free way!
            </p>
            <?php if (!isLoggedIn()): ?>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="pages/register.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-rocket me-2"></i>Start Learning Free
                </a>
                <a href="pages/login.php" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Already Have an Account
                </a>
            </div>
            <?php else: ?>
            <a href="pages/dashboard.php" class="btn btn-primary btn-lg">
                <i class="fas fa-tachometer-alt me-2"></i>Continue Learning
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Key Features -->
<div class="row g-4 mb-5">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-number">26</div>
            <div class="stat-label"><i class="fas fa-font me-1"></i>Letters A–Z</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-number">10</div>
            <div class="stat-label"><i class="fas fa-hashtag me-1"></i>Numbers 0–9</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-number">50+</div>
            <div class="stat-label"><i class="fas fa-comment me-1"></i>Common Words</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-number">Quiz</div>
            <div class="stat-label"><i class="fas fa-star me-1"></i>Interactive Quiz</div>
        </div>
    </div>
</div>

<!-- Search Lessons -->
<div class="card mb-5">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3"><i class="fas fa-search text-gradient me-2"></i>Search Sign Language Lessons</h5>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0" style="border-radius:50px 0 0 50px;border:2px solid var(--border);">
                <i class="fas fa-search" style="color:var(--primary)"></i>
            </span>
            <input type="text" id="searchInput" class="form-control search-box border-start-0"
                   style="border-radius:0 50px 50px 0;"
                   placeholder="Search letters, numbers, words, or sentences...">
        </div>
    </div>
</div>

<!-- Lesson Grid -->
<div class="row" id="lessonGrid">
    <div class="col-12 text-center py-5">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="mt-2 text-muted">Loading lessons...</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
