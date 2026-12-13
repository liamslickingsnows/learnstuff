<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Keranjang | Converse Store</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/cart.js" defer></script>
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
        <a class="nav-cart" href="cart.php" aria-current="page" aria-label="Keranjang">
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

  <main class="wrap cart-page">
    <h1>Keranjang</h1>
    <p class="note" data-cart-status>Produk favoritmu akan tampil di sini.</p>
    <div data-cart-list></div>
  </main>

  <footer class="site-footer">
    <div class="wrap"><p>Proyek tugas kuliah, bukan situs resmi Converse.</p></div>
  </footer>
</body>
</html>
