<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$featuredResult = mysqli_query(
    $conn,
    'SELECT p.id, p.name, p.category,
            (SELECT pi.image_path
             FROM product_variants v
             INNER JOIN product_images pi ON pi.variant_id = v.id
             WHERE v.product_id = p.id
             ORDER BY pi.is_primary DESC, pi.sort_order, pi.id
             LIMIT 1) AS image_path
     FROM products p
     WHERE p.status = "active" AND p.is_featured = 1
     ORDER BY p.created_at DESC
     LIMIT 5'
);
$featuredProducts = $featuredResult ? mysqli_fetch_all($featuredResult, MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Converse Store | Beranda</title>
  <meta name="description" content="Beranda toko sepatu Converse: koleksi unggulan dari siluet klasik sampai sol tebal.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&display=swap">
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/carousel.js" defer></script>
  <script src="../assets/js/cart-count.js" defer></script>
  <script src="../assets/js/store-ui.js" defer></script>
</head>
<body>

  <header class="site-header">
    <div class="wrap">
      <a class="brand" href="index.php">C-Lovers OwO</a>
      <nav class="nav" aria-label="Navigasi utama">
        <a href="index.php" aria-current="page">Beranda</a>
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

  <main>
    <section aria-labelledby="hero-title">
      <img class="hero-banner" src="../assets/img/hero.jpeg" width="1600" height="800" fetchpriority="high"
           alt="Banner dummy Converse, akan diganti foto kampanye">
      <div class="hero-panel on-dark">
        <h1 id="hero-title">Kanvas polos. Cerita kamu.</h1>
      </div>
    </section>

    <section class="brand-section" aria-labelledby="brand-title">
      <div class="wrap">
        <h2 id="brand-title">Sepatu yang menemani, bukan sekadar dipajang</h2>
        <p>Converse dikenal lewat siluet kanvas yang sederhana dan sol karet yang mudah dikenali. Kami memilih model yang pas untuk ke kampus, ke studio, atau jalan sore, dari yang klasik sampai yang bersol tebal :3</p>
      </div>
    </section>

    <section class="featured" aria-labelledby="featured-title">
      <div class="wrap">
        <div class="featured-head">
          <div>
            <h2 id="featured-title">Produk unggulan</h2>
            <p class="featured-note">Pilihan produk unggulan dari katalog terbaru.</p>
          </div>
          <div class="carousel-controls">
            <button class="carousel-btn" type="button" data-prev aria-label="Produk sebelumnya"><span aria-hidden="true">&#8249;</span></button>
            <button class="carousel-btn" type="button" data-next aria-label="Produk berikutnya"><span aria-hidden="true">&#8250;</span></button>
          </div>
        </div>

        <ul class="track" data-track role="list" tabindex="0" aria-label="Daftar produk unggulan, geser untuk melihat lainnya">
          <?php if ($featuredProducts): ?>
            <?php foreach ($featuredProducts as $featured): ?>
              <?php $featuredImage = $featured['image_path'] ? '../' . $featured['image_path'] : '../assets/img/product-1.jpeg'; ?>
              <li class="card">
                <a href="product.php?id=<?= (int)$featured['id'] ?>">
                  <img src="<?= e($featuredImage) ?>" width="600" height="600" loading="lazy" alt="Foto <?= e($featured['name']) ?>">
                  <div class="card-body">
                    <h3 class="card-name"><?= e($featured['name']) ?></h3>
                    <p class="card-type"><?= e($featured['category'] ?: 'Converse') ?></p>
                  </div>
                </a>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li class="card">
              <a href="collection.php">
                <img src="../assets/img/product-1.jpeg" width="600" height="600" loading="lazy" alt="Lihat koleksi">
                <div class="card-body"><h3 class="card-name">Belum ada produk unggulan</h3><p class="card-type">Lihat koleksi</p></div>
              </a>
            </li>
          <?php endif; ?>
        </ul>

        <div class="cta-row">
          <a class="btn" href="collection.php">Explore Collection</a>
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