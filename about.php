<?php include 'header.php'; ?>

<main class="about">
  <!-- Hero -->
  <section class="hero small" style="background-image: url('assets/img/about-hero.jpg')" data-parallax>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="center reveal">
          <img src="assets/img/decor.svg" alt="<?php echo htmlspecialchars($t['about_decor_alt'] ?? 'Dekorasi', ENT_QUOTES); ?>" class="about-decor reveal" aria-hidden="true">
        </div>
      <h1 class="reveal"><?php echo $t['about_title'] ?? 'Tentang Tato Mentawai'; ?></h1>
      <p class="lead reveal"><?php echo $t['about_lead'] ?? ''; ?></p>
    </div>
  </section>

  <!-- bingkai dekoratif untuk about: letakkan di luar hero agar berada di bawah background (overlap) -->
  <img src="assets/img/bingkai1.svg" alt="bingkai dekoratif" class="hero-frame hero-frame--small" aria-hidden="true">

  <section class="section">
    <div class="container">
      <div class="grid-2">
        <div class="text reveal">
          <p class="justify"><?php echo $t['about_intro_p1'] ?? ''; ?></p>
          <p class="justify"><?php echo $t['about_intro_p2'] ?? ''; ?></p>
        </div>
        <div class="card reveal">
          <h3><?php echo $t['about_values_h3'] ?? 'Nilai Kami'; ?></h3>
          <ul>
            <li><?php echo $t['about_value_1'] ?? ''; ?></li>
            <li><?php echo $t['about_value_2'] ?? ''; ?></li>
            <li><?php echo $t['about_value_3'] ?? ''; ?></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- About the artist / person section -->
  <section class="section">
    <div class="container">
      <h2 class="about-person-title center"><?php echo $t['about_person_title'] ?? 'Tentang Saya'; ?></h2>
      <div class="grid-2 align-center">
        <div class="reveal">
          <div class="person-image" style="background-image: url('assets/img/penato.jpg');">
          </div>
        </div>
        <div class="text reveal">
          <h3><?php echo $t['about_person_name'] ?? ''; ?></h3>
          <p class="justify"><?php echo $t['about_person_desc'] ?? ''; ?></p>

          <!-- Instagram button: icon + username -->
          <div class="about-social">
            <?php
              $insta_url = $t['about_instagram_url'] ?? 'https://instagram.com/matasulu_';
              $insta_username = $t['about_instagram_username'] ?? '@matasulu_';

              // Optional second Instagram account
              $insta_url_2 = $t['about_instagram_url_2'] ?? 'https://instagram.com/mentawai_dotsline';
              $insta_username_2 = $t['about_instagram_username_2'] ?? '@mentawai_dotsline';
            ?>
            <a href="<?php echo $insta_url; ?>" class="btn btn-instagram" target="_blank" rel="noopener noreferrer">
              <span class="icon" aria-hidden="true">
                <!-- Simplified Instagram glyph, styled via CSS to match site colors -->
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                  <rect x="3" y="3" width="18" height="18" rx="5" ry="5" />
                  <path d="M12 7.5a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9z" />
                  <circle cx="17.5" cy="6.5" r="0.8" />
                </svg>
              </span>
              <span class="username"><?php echo $insta_username; ?></span>
            </a>
            <?php if (!empty($insta_url_2)): ?>
            <a href="<?php echo $insta_url_2; ?>" class="btn btn-instagram" target="_blank" rel="noopener noreferrer" aria-label="Instagram <?php echo htmlspecialchars($insta_username_2 ?: 'Account 2', ENT_QUOTES); ?>">
              <span class="icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                  <rect x="3" y="3" width="18" height="18" rx="5" ry="5" />
                  <path d="M12 7.5a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9z" />
                  <circle cx="17.5" cy="6.5" r="0.8" />
                </svg>
              </span>
              <span class="username"><?php echo htmlspecialchars($insta_username_2 ?: 'Instagram', ENT_QUOTES); ?></span>
            </a>
            <?php endif; ?>
          </div>
          <!-- end Instagram -->
        </div>
      </div>
    </div>
  </section>

  <section class="section dark">
    <div class="container grid-2">
      <div class="reveal">
        <h2><?php echo $t['about_history_h2'] ?? 'Sejarah & Asal-usul'; ?></h2>
        <p class="justify"><?php echo $t['about_history_p'] ?? ''; ?></p>
      </div>
      <div class="reveal">
        <!-- Two history images: upload assets/img/history1.jpg and assets/img/history2.jpg -->
        <div class="history-images">
          <div class="history-image" style="background-image: url('assets/img/history1.jpg');"></div>
          <div class="history-image" style="background-image: url('assets/img/history2.jpg');"></div>
        </div>
      </div>
    </div>
    <!-- Process moved below history so image can sit beside history text -->
    <div class="container" style="margin-top: 28px;">
      <div class="reveal">
        <h2 class="center" style="margin-bottom: 48px;"><?php echo $t['about_process_h2'] ?? 'Proses Kami'; ?></h2>

        <?php
          // Prepare image fallbacks: prefer process images, otherwise use about-card placeholders
          $img1 = file_exists(__DIR__ . '/assets/img/process1.jpg') ? 'assets/img/process1.jpg' : 'assets/img/proses1.jpg';
          $img2 = file_exists(__DIR__ . '/assets/img/process2.jpg') ? 'assets/img/process2.jpg' : 'assets/img/proses2.jpg';
          $img3 = file_exists(__DIR__ . '/assets/img/process3.jpg') ? 'assets/img/process3.jpg' : 'assets/img/proses3.jpg';
        ?>

        <div class="process">
          <!-- Step 1: Konsultasi (image on right) -->
          <div class="process-step">
            <div class="process-content">
              <h4><?php echo $t['about_step1_h'] ?? 'Konsultasi'; ?></h4>
              <p class="justify"><?php echo $t['about_step1_p'] ?? ''; ?></p>
            </div>
            <div class="process-media">
              <img src="<?php echo $img1; ?>" alt="Konsultasi" loading="lazy" decoding="async" fetchpriority="low">
            </div>
          </div>

          <!-- Step 2: Desain & Riset (image on left) -->
          <div class="process-step process-step--reverse">
            <div class="process-media">
              <img src="<?php echo $img2; ?>" alt="Desain dan Riset" loading="lazy" decoding="async" fetchpriority="low">
            </div>
            <div class="process-content">
              <h4><?php echo $t['about_step2_h'] ?? 'Desain & Riset'; ?></h4>
              <p class="justify"><?php echo $t['about_step2_p'] ?? ''; ?></p>
            </div>
          </div>

          <!-- Step 3: Proses Tato (image on right) -->
          <div class="process-step">
            <div class="process-content">
              <h4><?php echo $t['about_step3_h'] ?? 'Proses Tato'; ?></h4>
              <p class="justify"><?php echo $t['about_step3_p'] ?? ''; ?></p>
            </div>
            <div class="process-media">
              <img src="<?php echo $img3; ?>" alt="Proses Tato" loading="lazy" decoding="async" fetchpriority="low">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section cards">
    <div class="container">
      <h2 class="center reveal"><?php echo $t['about_gallery_h2'] ?? 'Koleksi & Detail'; ?></h2>
      <div class="grid-4 reveal image-cards">
        <div class="card image-card" style="position:relative;">
          <img src="assets/img/about-card1.jpg" alt="<?php echo $t['about_card_1_alt'] ?? 'Desain'; ?>">
          <div class="card-caption"><?php echo $t['about_card_1_caption'] ?? ($t['about_card_1_alt'] ?? 'Desain'); ?></div>
        </div>
        <div class="card image-card" style="position:relative;">
          <img src="assets/img/about-card2.jpg" alt="<?php echo $t['about_card_2_alt'] ?? 'Art Work'; ?>">
          <div class="card-caption"><?php echo $t['about_card_2_caption'] ?? ($t['about_card_2_alt'] ?? 'Artwork'); ?></div>
        </div>
        <div class="card image-card" style="position:relative;">
          <img src="assets/img/about-card3.jpg" alt="<?php echo $t['about_card_3_alt'] ?? 'Art Work'; ?>">
          <div class="card-caption"><?php echo $t['about_card_3_caption'] ?? ($t['about_card_3_alt'] ?? 'Artwork'); ?></div>
        </div>
        <div class="card image-card" style="position:relative;">
          <img src="assets/img/about-card4.jpg" alt="<?php echo $t['about_card_4_alt'] ?? 'Desain '; ?>">
          <div class="card-caption"><?php echo $t['about_card_4_caption'] ?? ($t['about_card_4_alt'] ?? 'Desain'); ?></div>
        </div>
      </div>
    </div>
  </section>

  <section class="section cta">
    <div class="container center reveal">
      <h2><?php echo $t['about_cta_h2'] ?? 'Ingin sesi?'; ?></h2>
      <p class="center"><?php echo $t['about_cta_p'] ?? ''; ?></p>
      <a href="contact.php" class="btn btn-cta-large"><?php echo $t['about_cta_btn'] ?? 'Hubungi Sekarang'; ?></a>
    </div>
  </section>

</main>

<?php include 'footer.php'; ?>
