<?php include 'includes/header.php'; ?>
<main class="gallery-page">
    <h1 class="text-center mt-2">Our Portfolio</h1>
    <div class="gallery-grid">
        <?php
        // ---- AUTO‑LIST ALL JPG/PNG/GIF files in assets/images/gallery/ ----
        $galleryPath = __DIR__ . '/assets/images/gallery/';
        $files = array_diff(scandir($galleryPath), array('..', '.'));
        foreach ($files as $file) {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif'])) {
                $url = "assets/images/gallery/$file";
                echo "<img src='$url' alt='Gallery image' loading='lazy'>";
            }
        }
        ?>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>