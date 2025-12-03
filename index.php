<?php include 'header.php'; ?>

<main id="main">
  <!-- HERO dengan parallax -->
  <section class="hero hero--video" data-parallax>
    <video id="heroVideo" class="hero-video" autoplay muted loop playsinline poster="assets/img/hero.jpg" aria-hidden="true">
      <?php if(file_exists(__DIR__ . '/assets/videos/hero.mp4')): ?>
        <source src="assets/videos/hero.mp4?v=<?php echo filemtime(__DIR__ . '/assets/videos/hero.mp4'); ?>" type="video/mp4">
      <?php endif; ?>
      <?php if(file_exists(__DIR__ . '/assets/videos/hero.webm')): ?>
        <source src="assets/videos/hero.webm?v=<?php echo filemtime(__DIR__ . '/assets/videos/hero.webm'); ?>" type="video/webm">
      <?php endif; ?>
    </video>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
      <div class="hero-top-title"><?php echo $t['hero_top_title'] ?? "LILIPPAT & PATI'TI"; ?></div>
      <h1 class="reveal hero-main"><?php echo $t['hero_title'] ?? 'Seni Tato Mentawai'; ?></h1>
      <p class="lead reveal"><?php echo $t['hero_lead'] ?? 'Mengabadikan identitas, tradisi, dan perjalanan hidup melalui tinta tradisional.'; ?></p>
      <div class="hero-actions reveal">
        <a href="gallery.php" class="btn btn-primary"><?php echo $t['btn_view_gallery'] ?? 'Lihat Galeri'; ?></a>
        <a href="about.php" class="btn btn-outline"><?php echo $t['btn_learn_more'] ?? 'Pelajari Lebih'; ?></a>
      </div>
    </div>
  </section>

  <!-- bingkai dekoratif: letakkan di luar hero agar berada di bawah background (overlap) -->
  <img src="assets/img/bingkai1.svg" alt="<?php echo htmlspecialchars($t['decorative_frame_alt'] ?? 'bingkai dekoratif', ENT_QUOTES); ?>" class="hero-frame" aria-hidden="true">

  <!-- Intro / Highlight -->
  <section class="section dark">
    <div class="container grid-2">
      <div class="card reveal">
        <h2><?php echo $t['section1_h2'] ?? 'Makna & Tradisi'; ?></h2>
        <p class="justify"><?php echo $t['section1_p'] ?? ''; ?></p>
        <img src="assets/img/index1.jpg" alt="<?php echo $t['section1_h2'] ?? 'Makna & Tradisi'; ?>" class="card-image">
      </div>
      <div class="card reveal">
        <h2><?php echo $t['section2_h2'] ?? 'Proses Autentik'; ?></h2>
       <p class="justify"><?php echo $t['section2_p'] ?? ''; ?></p>
        <img src="assets/img/index2.jpg" alt="<?php echo $t['section2_h2'] ?? 'Proses Autentik'; ?>" class="card-image">
      </div>
    </div>
  </section>

  <!-- Gallery preview -->
  <section class="section">
    <div class="container">
      <h2 class="section-title reveal"><?php echo $t['gallery_title'] ?? 'Potongan Karya'; ?></h2>
      <div class="gallery preview-grid reveal">
        <img src="assets/img/foto15.jpg" alt="gallery 1">
        <img src="assets/img/foto35.jpg" alt="gallery 2">
        <img src="assets/img/foto22.jpg" alt="gallery 3">
      </div>
      <div class="center">
        <a href="gallery.php" class="btn btn-primary"><?php echo $t['gallery_view_all'] ?? 'Lihat Semua Galeri'; ?></a>
      </div>
    </div>
  </section>

<?php include 'footer.php'; ?>
