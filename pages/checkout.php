<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pembayaran | Converse Store</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/checkout.js" defer></script>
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

  <main class="wrap checkout-page">
    <a class="back-link" href="cart.php">Kembali ke keranjang</a>
    <h1 class="visually-hidden">Checkout</h1>

    <div class="checkout-layout">
      <section class="checkout-main">
        <div class="checkout-steps" aria-label="Tahapan checkout">
          <button type="button" class="checkout-step is-active" data-step="shipping" aria-current="step">
            <span>1</span> Pengiriman
          </button>
          <button type="button" class="checkout-step" data-step="payment" disabled>
            <span>2</span> Pembayaran
          </button>
        </div>

        <form data-shipping-form novalidate>
          <p class="checkout-section-title">Masukkan detail pribadi Anda</p>
          <div class="shipping-grid">
            <label class="checkout-field">
              <span>Nama depan *</span>
              <input type="text" name="first_name" autocomplete="given-name" required>
            </label>
            <label class="checkout-field">
              <span>Nama belakang *</span>
              <input type="text" name="last_name" autocomplete="family-name" required>
            </label>
            <label class="checkout-field checkout-field-full">
              <span>Alamat email *</span>
              <input type="email" name="email" autocomplete="email" required>
            </label>
            <label class="checkout-field checkout-field-full">
              <span>Alamat *</span>
              <input type="text" name="address" autocomplete="street-address" required>
            </label>
            <label class="checkout-field">
              <span>Negara *</span>
              <input type="text" name="country" value="Indonesia" readonly>
            </label>
            <label class="checkout-field">
              <span>Provinsi *</span>
              <select name="province" required>
                <option value="">Pilih provinsi</option>
                <option>DKI Jakarta</option>
                <option>Jawa Barat</option>
                <option>Jawa Tengah</option>
                <option>Jawa Timur</option>
                <option>Kalimantan Timur</option>
              </select>
            </label>
            <label class="checkout-field">
              <span>Kota *</span>
              <select name="city" data-city-select required disabled>
                <option value="">Pilih kota</option>
              </select>
            </label>
            <label class="checkout-field">
              <span>Kode pos *</span>
              <input type="text" name="postal_code" inputmode="numeric" required>
            </label>
            <label class="checkout-field checkout-field-full">
              <span>Nomor telepon *</span>
              <input type="tel" name="phone" autocomplete="tel" inputmode="tel" placeholder="08xxxxxxxxxx" required>
            </label>
          </div>
          <p class="form-status" data-shipping-status role="status"></p>
          <button class="btn checkout-submit" type="submit">Selanjutnya</button>
        </form>

        <form data-checkout-form hidden>
          <p class="checkout-section-title">Pilih metode pembayaran</p>
          <fieldset class="payment-methods">
            <legend class="visually-hidden">Metode pembayaran</legend>
            <label class="payment-option">
              <input type="radio" name="payment" value="GoPay" checked>
              <img src="../assets/img/payments/gopay.png" alt="GoPay">
            </label>
            <label class="payment-option">
              <input type="radio" name="payment" value="OVO">
              <img src="../assets/img/payments/ovo.png" alt="OVO">
            </label>
            <label class="payment-option">
              <input type="radio" name="payment" value="DANA">
              <img src="../assets/img/payments/dana.png" alt="DANA">
            </label>
            <label class="payment-option">
              <input type="radio" name="payment" value="BCA">
              <img src="../assets/img/payments/bca.svg" alt="Bank BCA">
            </label>
            <label class="payment-option">
              <input type="radio" name="payment" value="Mandiri">
              <img src="../assets/img/payments/mandiri.svg" alt="Bank Mandiri">
            </label>
            <label class="payment-option">
              <input type="radio" name="payment" value="QRIS">
              <img src="../assets/img/payments/qris.svg" alt="QRIS">
            </label>
          </fieldset>
          <div class="checkout-payment-actions">
            <button class="btn-outline" type="button" data-back-shipping>Kembali</button>
            <button class="btn checkout-submit" type="submit">Bayar sekarang</button>
          </div>
          <p class="form-status" data-checkout-status role="status"></p>
        </form>
      </section>

      <aside class="checkout-summary" aria-label="Ringkasan pesanan">
        <h2>Ringkasan pesanan</h2>
        <div data-checkout-items></div>
        <div class="summary-row"><span>Subtotal</span><strong data-checkout-subtotal>Rp 0</strong></div>
        <div class="summary-row"><span>Biaya pembayaran</span><strong data-checkout-fee>Rp 0</strong></div>
        <div class="summary-row summary-total"><span>Total</span><strong data-checkout-total>Rp 0</strong></div>
      </aside>
    </div>
  </main>

  <footer class="site-footer">
    <div class="wrap"><p>Proyek tugas kuliah, bukan situs resmi Converse.</p></div>
  </footer>
</body>
</html>
