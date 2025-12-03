  <?php
    $current_page = basename($_SERVER['SCRIPT_NAME']);
    $show_map_pages = array('index.php', 'contact.php');
    if (in_array($current_page, $show_map_pages)) :
  ?>
  <!-- Map lokasi: ditampilkan sebelum footer (peta berada di dalam container, terpusat) -->
  <section class="section map-section">
    <div class="container">
      <div class="map-embed">
        <iframe
          class="map-iframe"
          src="https://www.google.com/maps?q=-8.5241389,115.1743056&z=17&output=embed"
          allowfullscreen
          loading="lazy"
          fetchpriority="low"
          referrerpolicy="no-referrer-when-downgrade"
          title="<?php echo htmlspecialchars($t['map_iframe_title'] ?? ($t['map_title'] ?? 'Lokasi Studio'), ENT_QUOTES); ?>"
          aria-describedby="map-info"></iframe>
      </div>

      <div class="map-info" id="map-info">
        <h3><?php echo htmlspecialchars($t['map_title'] ?? 'Lokasi Studio', ENT_QUOTES); ?></h3>
        <p class="small address"><?php echo htmlspecialchars($t['map_address'] ?? 'Werdi Bhuwana, Kec. Mengwi, Kabupaten Badung, Bali 80351', ENT_QUOTES); ?></p>
        <p class="small"><?php echo htmlspecialchars($t['map_lead'] ?? 'Untuk membuka di Google Maps, klik tombol di bawah.', ENT_QUOTES); ?></p>
        <p>
          <a class="btn btn-primary" href="https://maps.app.goo.gl/UP2fXXnhe3ieJQt47" target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($t['map_button'] ?? 'Buka di Google Maps', ENT_QUOTES); ?>">
            <?php echo htmlspecialchars($t['map_button'] ?? 'Buka di Google Maps', ENT_QUOTES); ?>
          </a>
        </p>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <footer class="footer">
    <div class="container">
      <p>© <?php echo date('Y'); ?> <?php echo htmlspecialchars($t['copyright_notice'] ?? 'Tato Mentawai — Melestarikan Warisan Budaya', ENT_QUOTES); ?></p>
      <p class="small"><?php echo htmlspecialchars($t['footer_small'] ?? 'MENTAWAI TRADITIONAL HANDTAPPING TATTO METHOD', ENT_QUOTES); ?></p>
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
</body>
</html>
