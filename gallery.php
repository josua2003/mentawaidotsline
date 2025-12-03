<?php include 'header.php'; ?>

<main id="main">
  <!-- Decorative frames (left & right) removed as requested -->
  <section class="section">
    <div class="container gallery-header">
      <h1 class="reveal"><?php echo $t['gallery_page_title'] ?? ($t['gallery_title'] ?? 'Galeri'); ?></h1>
      <p class="reveal"><?php echo $t['gallery_lead'] ?? ''; ?></p>
    </div>

    <!-- Decorative small hero frame placed after the gallery header (same as the footer frame) -->
    <img src="assets/img/bingkai2.svg" alt="bingkai dekoratif" class="hero-frame hero-frame--small" aria-hidden="true">

      <!-- Local gallery styles: mimic screenshot — tight gutters, larger portrait images, full-width gallery -->
      <style>
        .gallery-full { width: 100%; max-width: 100%; box-sizing: border-box; padding: 0 12px; }

        /* Gallery header: center text and slightly larger typography (uses site's fonts) */
        .gallery-header {
          text-align: center;
          display: block;
          margin: 0 auto 0; /* remove bottom gap */
          padding-bottom: 0;
        }
        .gallery-header h1.reveal {
          font-size: clamp(1.8rem, 3.2vw, 2.6rem);
          letter-spacing: 0.04em;
          margin: 0 0 8px;
          color: var(--gold);
          font-weight: 700;
          /* Use site's heading font (Unbounded) if available, otherwise fall back */
          font-family: "Unbounded", "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .gallery-header p.reveal {
          font-size: 1.05rem;
          color: var(--muted);
          margin: 0 auto; /* ensure no extra margin */
          max-width: 900px;
          /* Inherit body font stack so paragraph matches site */
          font-family: inherit;
          padding-bottom: 0;
        }

        /* Small gap between images for a neater layout (≈0.5rem / 8px) */
        .gallery-grid {
          display: grid;
          grid-template-columns: repeat(4, minmax(0, 1fr));
          gap: 0.5rem; /* small space between photos */
          margin-top: 0; /* remove extra gap above grid */
          align-items: stretch;
          grid-auto-rows: 1fr;
          background: transparent; /* no white frame */
        }

        /* Left/right decorative frames removed per request */

        /* Ensure the main section stacks above the decorative frames */
        .section { position: relative; z-index: 10; padding-top: 0; }

        /* Each cell shows a tall image; keep rounded corners so edges align nicely */
        .gallery-grid .mitem {
          position: relative;
          overflow: hidden;
          border-radius: 10px;
          background: transparent;
          min-height: 420px; /* portrait-heavy visual height */
          display: block;
          border: none; /* override global .mitem border */
          margin: 0;
          padding: 0;
        }

        /* Responsive adjustments for height */
        @media (max-width: 1200px) { .gallery-grid .mitem { min-height: 380px; } }
        @media (max-width: 900px) { .gallery-grid .mitem { min-height: 320px; } }
        @media (max-width: 600px) { .gallery-grid .mitem { min-height: 220px; } }

        .gallery-grid .mitem img {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
          border-radius: inherit;
          transition: transform 360ms cubic-bezier(0.22, 0.9, 0.35, 1), box-shadow 360ms ease;
          cursor: zoom-in;
          vertical-align: middle;
          border: none;
        }

        /* Hover / press gives a clear 'expand' feeling */
        .gallery-grid .mitem:hover img { transform: scale(1.06); }
        .gallery-grid .mitem:active img,
        .gallery-grid .mitem:focus-within img { transform: scale(1.08); }

        /* Keep caption subtle / hidden like screenshot (optional) */
        .gallery-grid .card-caption { display: none; }

        /* Responsive column counts */
        @media (max-width: 900px) { .gallery-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 600px) { .gallery-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); padding: 10px; gap: 0.5rem; } }
        @media (max-width: 400px) { .gallery-grid { grid-template-columns: repeat(1, 1fr); padding: 8px; gap: 0.5rem; } }
      </style>

      <div class="gallery-grid reveal">
        <!-- Ganti nama file gambar sesuai aset -->
        <?php
            $images = ['foto1.jpg','foto2.jpg','foto3.jpg','foto4.jpg','foto5.jpg','foto6.jpg','foto7.jpg','foto8.jpg','foto9.jpg','foto10.jpg','foto11.jpg','foto12.jpg','foto13.jpg','foto14.jpg','foto15.jpg','foto16.jpg','foto17.jpg','foto18.jpg','foto19.jpg','foto20.jpg','foto21.jpg','foto22.jpg','foto23.jpg','foto24.jpg','foto25.jpg','foto26.jpg','foto27.jpg','foto28.jpg','foto29.jpg','foto30.jpg','foto31.jpg','foto32.jpg','foto33.jpg','foto34.jpg','foto35.jpg','foto36.jpg'];

          // Build a reliable base URL for assets regardless of current script path
          $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
          if ($base === '/' || $base === '.') {
            $base = '';
          }

          foreach($images as $img){
            $filePath = __DIR__ . '/assets/img/' . $img;
            $exists = file_exists($filePath);
            $url = $base . '/assets/img/' . ($exists ? $img : 'placeholder.svg');
            $alt = $exists ? pathinfo($img, PATHINFO_FILENAME) : 'Placeholder image';
            // Use .image-card so existing lightbox in assets/js/main.js picks it up
            echo "<figure class='mitem image-card'>";
            echo "<img src='" . htmlspecialchars($url, ENT_QUOTES) . "' loading='lazy' decoding='async' fetchpriority='low' alt='" . htmlspecialchars($alt, ENT_QUOTES) . "'>";
            echo "<div class='card-caption'>" . htmlspecialchars(
              ($t['gallery_item_caption'] ?? 'Motif Mentawai'), ENT_QUOTES) . "</div>";
            echo "</figure>";
          }
        ?>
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

<!-- Decorative small hero frame placed above the footer -->
<img src="assets/img/bingkai2.svg" alt="bingkai dekoratif" class="hero-frame hero-frame--small" aria-hidden="true">

<!-- Page-specific footer styles: center footer content on gallery page and add spacing below decorative frame -->
<style>
  footer.footer { text-align: center; margin-top: 80px; }
  footer.footer .container { display: flex; flex-direction: column; align-items: center; gap: 4px; padding-top: 6px; }
  footer.footer p { margin: 0; }

  /* Decorative frame (small) sizing --- make frame full-bleed edge-to-edge while remaining responsive */
  .hero-frame.hero-frame--small {
    display: block;
    position: relative;
    left: 50%;
    transform: translateX(-50%);
    width: 100vw;       /* span the full viewport width */
    max-width: 100vw;
    margin: 0;          /* no vertical spacing */
    /* Fixed cropped height so SVG's internal canvas doesn't add visual gap */
    height: 48px;
    object-fit: cover;  /* ensure the SVG scales nicely */
  }

  /* Footer spacing and responsive tweaks */
  /* Keep footer pushed down from the lower frame */
  footer.footer { text-align: center; margin-top: 80px; }
  footer.footer .container { display: flex; flex-direction: column; align-items: center; gap: 4px; padding-top: 6px; }
  footer.footer p { margin: 0; }

  /* Slightly reduce the top gap and frame size on narrow screens so layout remains balanced */
  @media (max-width: 900px) {
    /* Keep zero vertical spacing on narrower screens */
    .hero-frame.hero-frame--small { margin: 0; height: 40px; }
    footer.footer { margin-top: 28px; }
  }

  @media (max-width: 600px) {
    /* Keep zero vertical spacing on phones */
    .hero-frame.hero-frame--small { margin: 0; height: 36px; }
    footer.footer { margin-top: 18px; margin-bottom: 40px; }
  }

  /* Make the top decorative frame (the one immediately after the gallery header)
     have the same top-gap as the bottom frame's gap to the footer. This keeps
     spacing symmetric without changing the bottom frame behavior. */
  .gallery-header + .hero-frame.hero-frame--small {
    margin-top: 80px; /* desktop */
    margin-bottom:40px; /* keep bottom gap equal to top gap */
  }

  @media (max-width: 900px) {
    .gallery-header + .hero-frame.hero-frame--small { margin: 28px 0 18px; }
  }

  @media (max-width: 600px) {
    .gallery-header + .hero-frame.hero-frame--small { margin: 18px 0 2px; }
  }
</style>

<?php include 'footer.php'; ?>
