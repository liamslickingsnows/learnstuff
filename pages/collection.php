<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$sql = "SELECT p.id, p.name, p.category, p.short_description, p.price, p.status,
        (SELECT COUNT(*) FROM product_variants v WHERE v.product_id = p.id) AS variant_count,
        (SELECT pi.image_path
         FROM product_variants v
         INNER JOIN product_images pi ON pi.variant_id = v.id
         WHERE v.product_id = p.id
         ORDER BY pi.is_primary DESC, pi.sort_order, pi.id
         LIMIT 1) AS image_path
        FROM products p
        ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die('Gagal memuat koleksi produk: ' . mysqli_error($conn));
}
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Converse Store | Koleksi</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&display=swap">
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/cart-count.js" defer></script>
  <script src="../assets/js/store-ui.js" defer></script>
</head>
<body>
  <header class="site-header">
    <div class="wrap">
      <a class="brand" href="index.php">C-Lovers -w-</a>
      <nav class="nav" aria-label="Navigasi utama">
        <a href="index.php">Beranda</a>
        <a href="collection.php" aria-current="page">Koleksi</a>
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

  <main>
    <section class="page-head on-dark">
      <div class="wrap">
        <h1>Koleksi</h1>
        <p class="note">Produk aktif yang tersedia di Converse Store.</p>
      </div>
    </section>
    <section class="catalog-section" aria-label="Daftar produk">
      <div class="wrap">
        <div class="catalog-search">
          <label for="catalog-search-input">Cari produk</label>
          <input id="catalog-search-input" type="search" data-catalog-search placeholder="Nama atau kategori produk">
          <p class="note" data-search-status><?= count($products) ?> produk tersedia</p>
        </div>
        <?php if ($products): ?>
          <ul class="catalog" role="list">
            <?php foreach ($products as $product): ?>
              <?php $image = $product['image_path'] ? '../' . $product['image_path'] : '../assets/img/product-1.jpeg'; ?>
              <li class="catalog-card">
                <a href="product.php?id=<?= (int)$product['id'] ?>">
                  <img src="<?= e($image) ?>" width="600" height="600" loading="lazy" alt="Foto <?= e($product['name']) ?>">
                  <div class="card-body">
                    <h2 class="card-name"><?= e($product['name']) ?></h2>
                    <p class="card-type"><?= e($product['category'] ?: 'Converse') ?> · <?= (int)$product['variant_count'] ?> variasi</p>
                    <?php if ($product['status'] !== 'active'): ?>
                      <p class="card-type">Produk tidak aktif</p>
                    <?php endif; ?>
                    <p class="card-type"><?= e(rupiah($product['price'])) ?></p>
                  </div>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="note">Belum ada produk aktif. Silakan kembali lagi nanti.</p>
        <?php endif; ?>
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
