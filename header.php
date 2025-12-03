<?php include 'lang.php'; ?>
<!DOCTYPE html>
<html lang="<?php echo $t['html_lang'] ?? 'en'; ?>">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?php echo $t['site_title'] ?? 'Tato Mentawai — Personal Branding'; ?></title>
  <meta name="description" content="<?php echo $t['meta_description'] ?? ''; ?>" />
  <link rel="stylesheet" href="assets/css/styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <a class="skip-link" href="#main"><?php echo htmlspecialchars($t['skip_to_content'] ?? 'Skip to content', ENT_QUOTES); ?></a>
  <header class="nav">
    <div class="container nav-inner" role="banner">
      <a class="brand" href="index.php">
        <img class="brand-logo" src="assets/img/logo.JPG" alt="<?php echo htmlspecialchars($t['logo_alt'] ?? 'Logo', ENT_QUOTES); ?>" width="44" height="44" loading="eager">
        <?php echo $t['brand_name'] ?? 'MENTAWAI'; ?> <span class="accent"><?php echo $t['brand_span'] ?? 'DOTS LINE'; ?></span>
        </span>
      </a>
      <nav class="menu" role="navigation" aria-label="<?php echo htmlspecialchars($t['main_navigation'] ?? 'Main navigation', ENT_QUOTES); ?>">
        <?php $curr = basename($_SERVER['SCRIPT_NAME']); ?>
        <a href="index.php" <?php if($curr==='index.php') echo 'aria-current="page"'; ?>><?php echo $t['nav_home'] ?? 'Beranda'; ?></a>
        <a href="about.php" <?php if($curr==='about.php') echo 'aria-current="page"'; ?>><?php echo $t['nav_about'] ?? 'Tentang'; ?></a>
        <a href="gallery.php" <?php if($curr==='gallery.php') echo 'aria-current="page"'; ?>><?php echo $t['nav_gallery'] ?? 'Galeri'; ?></a>
        <a href="contact.php" class="btn-cta" <?php if($curr==='contact.php') echo 'aria-current="page"'; ?>><?php echo $t['nav_contact'] ?? 'Kontak'; ?></a>
      </nav>
      <div class="lang-switcher" style="margin-left:12px">
        <?php $baseUrl = strtok($_SERVER['REQUEST_URI'], '?'); ?>
        <!-- Order: English, Italian, Indonesian -->
        <a class="flag <?php echo ($lang === 'en') ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>?lang=en" aria-label="English">
          <img src="assets/img/flags/en.svg" alt="EN" width="20" height="15">
        </a>
        <a class="flag <?php echo ($lang === 'it') ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>?lang=it" aria-label="Italiano">
          <img src="assets/img/flags/it.svg" alt="IT" width="20" height="15">
        </a>
        <a class="flag <?php echo ($lang === 'id') ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>?lang=id" aria-label="Bahasa Indonesia">
          <img src="assets/img/flags/id.svg" alt="ID" width="20" height="15">
        </a>
      </div>
      <button class="nav-toggle" id="navToggle" aria-label="<?php echo htmlspecialchars($t['toggle_menu'] ?? 'Toggle menu', ENT_QUOTES); ?>" aria-expanded="false">☰</button>
    </div>
  </header>
