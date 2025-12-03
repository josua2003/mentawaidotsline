<?php include 'header.php'; ?>

<main id="main">
  <section class="section">
    <div class="container">
      <div class="center">
        <h1 class="reveal"><?php echo $t['contact_title'] ?? 'Kontak & Pemesanan'; ?></h1>

        <p class="reveal"><?php echo $t['contact_lead'] ?? ''; ?></p>
      </div>

      <div class="center reveal" style="margin-top:20px;">
        <a class="btn btn-whatsapp btn-primary" href="https://wa.me/6282234643249?text=Halo%20saya%20ingin%20memesan%20sesi%20tato" target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($t['contact_whatsapp_text'] ?? 'Chat WhatsApp — +62 822 3464 3249', ENT_QUOTES); ?>">
          <svg class="wa-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
            <path d="M20.52 3.48A11.95 11.95 0 0012 0C5.373 0 .01 5.373.01 12c0 2.11.554 4.066 1.605 5.82L0 24l6.32-1.635A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12 0-3.2-1.24-6.163-3.48-8.52z" fill="#070607"/>
            <path d="M17.3 14.1c-.3-.15-1.78-.88-2.06-.98-.28-.1-.48-.15-.68.15-.2.3-.78.98-.96 1.18-.18.2-.36.22-.66.07-.3-.15-1.28-.47-2.44-1.51-.9-.81-1.5-1.8-1.67-2.1-.17-.3-.02-.46.13-.61.13-.12.3-.32.45-.48.15-.16.2-.27.3-.45.1-.18.05-.34-.02-.49-.07-.15-.68-1.64-.93-2.24-.24-.58-.48-.5-.67-.51l-.57-.01c-.18 0-.47.07-.72.34-.24.26-.92.9-.92 2.2 0 1.3.94 2.56 1.07 2.74.13.18 1.86 2.85 4.51 3.88 2.65 1.03 2.65.69 3.12.65.47-.04 1.5-.61 1.71-1.2.21-.6.21-1.12.15-1.23-.06-.11-.24-.18-.54-.33z" fill="#fff"/>
          </svg>
          <span><?php echo $t['contact_whatsapp_text'] ?? 'Chat WhatsApp — +62 822 3464 3249'; ?></span>
        </a>
      </div>

      <div class="small reveal" style="margin-top:30px;">
        <p><?php echo $t['contact_note'] ?? 'Catatan: Harap sertakan informasi berikut di pesan WhatsApp Anda: nama lengkap, deskripsi singkat motif, estimasi ukuran/area, dan tanggal yang Anda inginkan.'; ?></p>
      </div>
    </div>
  </section>
</main>

<?php include 'footer.php'; ?>
