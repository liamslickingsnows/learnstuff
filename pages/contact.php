<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Converse Store | Kontak</title>
  <meta name="description" content="Hubungi kami untuk bertanya soal produk, ukuran, atau kerja sama.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&display=swap">
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/contact.js" defer></script>
  <script src="../assets/js/cart-count.js" defer></script>
  <script src="../assets/js/store-ui.js" defer></script>
</head>
<body>
  <header class="site-header">
    <div class="wrap">
      <a class="brand" href="index.php">C-Lovers =w=</a>
      <nav class="nav" aria-label="Navigasi utama">
        <a href="index.php">Beranda</a>
        <a href="collection.php">Koleksi</a>
        <a href="history.php">Sejarah</a>
        <a href="contact.php" aria-current="page">Kontak</a>
        <a class="nav-cart" href="cart.php" aria-label="Keranjang">
          <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
            <path d="M3 3h2l2.4 11.2a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 1.9-1.4L21 7H6"/>
            <circle cx="9.5" cy="19" r="1.5"/>
            <circle cx="17.5" cy="19" r="1.5"/>
          </svg>
          <span data-cart-count>0</span>
        </a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-head on-dark">
      <div class="wrap">
        <h1>Kontak</h1>
        <p>Ada pertanyaan soal ukuran, warna, atau kerja sama? Tulis pesan di sini, atau hubungi kami lewat kontak di bawah.</p>
      </div>
    </section>

    <section class="section" aria-label="Informasi kontak dan formulir">
      <div class="wrap contact-grid">
        <div>
          <h2 class="section-title">Hubungi langsung</h2>
          <dl class="contact-list">
            <div>
              <dt>Email</dt>
              <dd><a href="mailto:mieayamayaman@gmail.com">mieayamayaman@gmail.com</a></dd>
            </div>

            <div>
              <dt>WhatsApp</dt>
              <dd>0812-6767-6767</dd>
            </div>

            <div>
              <dt>Instagram</dt>
              <dd>@converselovers._</dd>
            </div>

            <div>
              <dt>Alamat</dt>
              <dd><a href="https://maps.app.goo.gl/pHbJADcxh5rKjUhz8">Big Mall (Lantai1)</a></dd>
            </div>

            <div>
              <dt>Jam layanan</dt>
              <dd>Minggu, 18:30 sampai 18:40</dd>
            </div>
          </dl>
        </div>

        <div>
          <h2 class="section-title">Kirim pesan</h2>
          <form data-contact-form data-email="testthisisjustanemptyemailplsdontsendanything">
            <div class="form-row">
              <label for="name">Nama</label>
              <input id="name" name="name" type="text" autocomplete="name" required>
            </div>
            <div class="form-row">
              <label for="email">Email</label>
              <input id="email" name="email" type="email" autocomplete="email" required>
            </div>
            <div class="form-row">
              <label for="topic">Topik</label>
              <select id="topic" name="topic" required>
                <option value="">Pilih topik</option>
                <option>Tanya produk</option>
                <option>Tanya ukuran</option>
                <option>Kerja sama</option>
                <option>Lainnya</option>
              </select>
            </div>
            <div class="form-row">
              <label for="message">Pesan</label>
              <textarea id="message" name="message" rows="6" minlength="10" maxlength="1000" required aria-describedby="message-hint"></textarea>
              <p class="note" id="message-hint">Pesan dikirim lewat aplikasi email di perangkatmu. Minimal 10 karakter.</p>
            </div>
            <button class="btn" type="submit">Kirim pesan</button>
            <p class="form-status" data-status role="status"></p>
          </form>
          <noscript><p class="note">Formulir membutuhkan JavaScript. Aktifkan dulu, atau kirim email langsung ke testthisisjustanemptyemailplsdontsendanything.</p></noscript>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="wrap footer-inner">
      <p>&copy; 2026 C-Lovers. Proyek tugas kuliah, bukan situs resmi Converse.</p>
      <nav class="footer-nav" aria-label="Navigasi footer">
        <a href="index.php">Beranda</a>
        <a href="collection.php">Koleksi</a>
        <a href="history.php">Sejarah</a>
        <a href="contact.php">Kontak</a>
      </nav>
    </div>
  </footer>
</body>
</html>