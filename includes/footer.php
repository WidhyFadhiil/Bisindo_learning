    </div><!-- /.container -->

    <footer class="mt-5 py-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-5">
                    <h5 class="fw-bold mb-2">
                        <i class="fas fa-hands-holding me-2"></i>BISINDO Learning
                    </h5>
                    <p class="mb-0 opacity-75">An interactive and fun platform to learn Indonesian Sign Language for everyone.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Lessons</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-1"><a href="<?= BASE_URL ?>pages/materi.php?type=letter" class="footer-link"><i class="fas fa-font me-1"></i>Letters A-Z</a></li>
                        <li class="mb-1"><a href="<?= BASE_URL ?>pages/materi.php?type=number" class="footer-link"><i class="fas fa-hashtag me-1"></i>Numbers 0-9</a></li>
                        <li class="mb-1"><a href="<?= BASE_URL ?>pages/materi.php?type=word" class="footer-link"><i class="fas fa-comment me-1"></i>Common Words</a></li>
                        <li><a href="<?= BASE_URL ?>pages/materi.php?type=sentence" class="footer-link"><i class="fas fa-align-left me-1"></i>Sentences</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">About</h6>
                    <p class="opacity-75 mb-0">
                        BISINDO (Bahasa Isyarat Indonesia) is the sign language used by the deaf community in Indonesia.
                        Let's learn together! 🤟
                    </p>
                </div>
            </div>
            <hr class="my-4 opacity-25">
            <div class="text-center opacity-75">
                <small>&copy; 2026 BISINDO Learning — Made with <i class="fas fa-heart text-danger"></i> for the Indonesian deaf community</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php
    $inPages = (strpos($_SERVER['SCRIPT_FILENAME'], DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR) !== false);
    $assetBase = $inPages ? '../assets' : 'assets';
    ?>
    <script src="<?= $assetBase ?>/js/main.js"></script>
</body>
</html>
