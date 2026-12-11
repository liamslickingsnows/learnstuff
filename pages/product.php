<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$product = null;
$variants = [];
$placeholderImage = '../assets/img/product-1.jpeg';

if ($productId && $productId > 0) {
    $statement = $conn->prepare(
        "SELECT id, name, category, short_description, description, price
         FROM products WHERE id = ? AND status = 'active' LIMIT 1"
    );
    $statement->bind_param('i', $productId);
    $statement->execute();
    $product = $statement->get_result()->fetch_assoc();
    $statement->close();

    if ($product) {
        $variantStatement = $conn->prepare(
            'SELECT id, color_name, color_code, stock FROM product_variants WHERE product_id = ? ORDER BY id'
        );
        $variantStatement->bind_param('i', $productId);
        $variantStatement->execute();
        $variantResult = $variantStatement->get_result();

        while ($variant = $variantResult->fetch_assoc()) {
            $imageStatement = $conn->prepare(
                'SELECT image_path FROM product_images WHERE variant_id = ? ORDER BY is_primary DESC, sort_order, id'
            );
            $imageStatement->bind_param('i', $variant['id']);
            $imageStatement->execute();
            $imageResult = $imageStatement->get_result();
            $variant['images'] = [];
            while ($image = $imageResult->fetch_assoc()) {
                $variant['images'][] = '../' . $image['image_path'];
            }
            $imageStatement->close();
            if (!$variant['images']) {
                $variant['images'][] = $placeholderImage;
            }
            $variants[] = $variant;
        }
        $variantStatement->close();
    }
}

$initialImage = $variants ? $variants[0]['images'][0] : $placeholderImage;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $product ? e($product['name']) . ' | Converse Store' : 'Produk tidak ditemukan | Converse Store' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&display=swap">
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/product.js" defer></script>
</head>
<body>
  <header class="site-header">
    <div class="wrap">
      <a class="brand" href="index.html">C-Lovers =w=</a>
      <nav class="nav" aria-label="Navigasi utama">
        <a href="index.html">Beranda</a>
        <a href="collection.php">Koleksi</a>
        <a href="history.html">Sejarah</a>
        <a href="contact.html">Kontak</a>
      </nav>
    </div>
  </header>

  <main class="wrap product-page">
    <a class="back-link" href="collection.php">Kembali ke koleksi</a>

    <?php if ($product): ?>
      <article class="product" data-product data-product-id="<?= (int)$product['id'] ?>">
        <div class="product-media">
          <img data-image src="<?= e($initialImage) ?>" width="600" height="600" alt="Foto <?= e($product['name']) ?>">
        </div>
        <div class="product-info">
          <h1 data-name><?= e($product['name']) ?></h1>
          <p class="card-type"><?= e($product['category'] ?: 'Converse') ?></p>
          <p class="product-price"><?= e(rupiah($product['price'])) ?></p>
          <?php if ($product['short_description']): ?>
            <p><?= e($product['short_description']) ?></p>
          <?php endif; ?>
          <?php if ($product['description']): ?>
            <div class="product-description"><?= nl2br(e($product['description'])) ?></div>
          <?php endif; ?>

          <?php if ($variants): ?>
            <p class="note">Stok tersedia: <strong data-stock><?= (int)$variants[0]['stock'] ?> pasang</strong></p>
            <p class="note">Halaman pembelian ini masih demo; transaksi belum tersedia.</p>
            <form data-form novalidate>
              <fieldset class="field">
                <legend>Warna: <span data-color-label><?= e($variants[0]['color_name']) ?></span></legend>
                <div class="options" data-colors>
                  <?php foreach ($variants as $index => $variant): ?>
                    <?php $swatchImage = $variant['images'][0]; ?>
                    <input
                      class="visually-hidden"
                      type="radio"
                      name="color"
                      id="color-<?= (int)$variant['id'] ?>"
                      value="<?= (int)$variant['id'] ?>"
                      data-color-name="<?= e($variant['color_name']) ?>"
                      data-stock="<?= (int)$variant['stock'] ?>"
                      data-image="<?= e($swatchImage) ?>"
                      <?= $index === 0 ? 'checked' : '' ?>>
                    <label class="swatch" for="color-<?= (int)$variant['id'] ?>">
                      <img src="<?= e($swatchImage) ?>" width="600" height="600" alt="">
                      <span><?= e($variant['color_name']) ?></span>
                    </label>
                  <?php endforeach; ?>
                </div>
              </fieldset>

              <fieldset class="field">
                <legend>Ukuran (EU) — demo</legend>
                <div class="options" data-sizes></div>
              </fieldset>

              <div class="field">
                <label for="qty">Jumlah</label>
                <div class="qty">
                  <button type="button" data-qty-minus aria-label="Kurangi jumlah"><span aria-hidden="true">&minus;</span></button>
                  <input id="qty" data-qty type="number" min="1" max="10" value="1" inputmode="numeric">
                  <button type="button" data-qty-plus aria-label="Tambah jumlah"><span aria-hidden="true">+</span></button>
                </div>
              </div>

              <div class="actions">
                <button class="btn" type="submit" data-buy>Beli sekarang</button>
                <button class="btn-outline" type="button" data-favorite aria-pressed="false">
                  <span data-favorite-icon aria-hidden="true">&#9825;</span>
                  <span data-favorite-text>Simpan ke favorit</span>
                </button>
              </div>
              <p class="form-status" data-status role="status"></p>
            </form>
          <?php else: ?>
            <p class="note">Variasi dan stok produk ini belum tersedia.</p>
          <?php endif; ?>
        </div>
      </article>
    <?php else: ?>
      <section>
        <h1>Produk tidak ditemukan</h1>
        <p class="note">Produk ini tidak tersedia atau sudah tidak aktif. <a href="collection.php">Lihat koleksi</a>.</p>
      </section>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <div class="wrap"><p>Proyek tugas kuliah, bukan situs resmi Converse.</p></div>
  </footer>
</body>
</html>
