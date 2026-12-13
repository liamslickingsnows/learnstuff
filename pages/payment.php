<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pembayaran | Converse Store</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/payment.js" defer></script>
  <script src="../assets/js/cart-count.js" defer></script>
  <script src="../assets/js/store-ui.js" defer></script>
</head>
<body>
  <header class="site-header">
    <div class="wrap">
      <a class="brand" href="index.php">C-Lovers OwO</a>
      <nav class="nav" aria-label="Navigasi utama">
        <a href="index.php">Beranda</a>
        <a href="collection.php">Koleksi</a>
        <a href="history.php">Sejarah</a>
        <a href="contact.php">Kontak</a>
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

  <main class="wrap payment-page">
    <section class="payment-status-card" aria-label="Status pembayaran">
      <div class="payment-status-head">
        <span class="payment-status-icon" aria-hidden="true">!</span>
        <div>
          <p>Menunggu pembayaran</p>
          <strong data-payment-method>Metode pembayaran</strong>
        </div>
      </div>

      <div class="payment-total">
        <span>Total pembayaran</span>
        <strong data-payment-total>Rp 0</strong>
      </div>

      <div data-payment-detail></div>

      <p class="payment-expiry">Selesaikan pembayaran sebelum <strong data-payment-expiry>--:--</strong></p>

      <button class="btn payment-confirm" type="button" data-payment-confirm>Saya sudah bayar</button>
      <p class="form-status" data-payment-status role="status"></p>
    </section>

    <div class="receipt-overlay" data-receipt-overlay hidden>
      <section class="receipt-card" role="dialog" aria-modal="true" aria-labelledby="receipt-title">
        <button type="button" class="receipt-close" data-receipt-close aria-label="Tutup struk">&times;</button>
        <div class="receipt-success-icon" aria-hidden="true">&#10003;</div>
        <p class="receipt-kicker">Pembayaran berhasil</p>
        <h1 id="receipt-title">TERIMA KASIH</h1>
        <p class="receipt-message">Pesanan Anda telah kami terima dan sedang diproses.</p>

        <dl class="receipt-details">
          <div><dt>No. Pesanan</dt><dd data-receipt-order>-</dd></div>
          <div><dt>Waktu</dt><dd data-receipt-time>-</dd></div>
          <div><dt>Metode</dt><dd data-receipt-method>-</dd></div>
        </dl>

        <div class="receipt-items" data-receipt-items></div>

        <div class="receipt-total">
          <span>Total dibayar</span>
          <strong data-receipt-total>Rp 0</strong>
        </div>

        <div class="receipt-actions">
          <button type="button" class="btn-outline" data-receipt-print>Cetak struk</button>
          <a class="btn" href="collection.php">Lanjut belanja</a>
        </div>
      </section>
    </div>
  </main>

  <footer class="site-footer">
    <div class="wrap"><p>Proyek tugas kuliah, bukan situs resmi Converse.</p></div>
  </footer>
</body>
</html>
