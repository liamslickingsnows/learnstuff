<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$sql = "SELECT p.id, p.name, p.category, p.short_description, p.price,
        (SELECT COUNT(*) FROM product_variants v WHERE v.product_id = p.id) AS variant_count,
        (SELECT pi.image_path
         FROM product_variants v
         INNER JOIN product_images pi ON pi.variant_id = v.id
         WHERE v.product_id = p.id
         ORDER BY pi.is_primary DESC, pi.sort_order, pi.id
         LIMIT 1) AS image_path
        FROM products p
        WHERE p.status = 'active'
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
</head>
<body>
  <header class="site-header">
    <div class="wrap">
      <a class="brand" href="index.html">C-Lovers OwO</a>
      <nav class="nav" aria-label="Navigasi utama">
        <a href="index.html">Beranda</a>
        <a href="collection.php" aria-current="page">Koleksi</a>
        <a href="history.html">Sejarah</a>
        <a href="contact.html">Kontak</a>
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
        <a href="index.html">Beranda</a>
        <a href="collection.php">Koleksi</a>
        <a href="history.html">Sejarah</a>
        <a href="contact.html">Kontak</a>
      </nav>
    </div>
  </footer>
</body>
</html>
