<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$error = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $productId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $action = trim((string)($_POST['action'] ?? ''));

    if (!$productId || $productId < 1 || !in_array($action, ['add', 'remove'], true)) {
        http_response_code(400);
        exit('Permintaan produk unggulan tidak valid.');
    }

    if ($action === 'add') {
        $countResult = mysqli_query(
            $conn,
            'SELECT COUNT(*) AS total FROM products WHERE status = "active" AND is_featured = 1'
        );
        $featuredCount = (int)(mysqli_fetch_assoc($countResult)['total'] ?? 0);

        $check = $conn->prepare('SELECT id, status, is_featured FROM products WHERE id = ?');
        $check->bind_param('i', $productId);
        $check->execute();
        $product = $check->get_result()->fetch_assoc();
        $check->close();

        if (!$product) {
            $error = 'Produk tidak ditemukan.';
        } elseif ($product['status'] !== 'active') {
            $error = 'Produk inactive tidak dapat ditambahkan sebagai unggulan.';
        } elseif ((int)$product['is_featured'] === 1) {
            $message = 'Produk sudah menjadi unggulan.';
        } elseif ($featuredCount >= 5) {
            $error = 'Produk unggulan maksimal 5. Hapus salah satu terlebih dahulu.';
        } else {
            $update = $conn->prepare('UPDATE products SET is_featured = 1 WHERE id = ?');
            $update->bind_param('i', $productId);
            $update->execute();
            $update->close();
            $message = 'Produk berhasil ditambahkan sebagai unggulan.';
        }
    } else {
        $update = $conn->prepare('UPDATE products SET is_featured = 0 WHERE id = ?');
        $update->bind_param('i', $productId);
        $update->execute();
        $update->close();
        $message = 'Produk berhasil dihapus dari unggulan.';
    }
}

$featuredResult = mysqli_query(
    $conn,
    'SELECT p.id, p.product_code, p.name, p.category, p.price
     FROM products p
     WHERE p.status = "active" AND p.is_featured = 1
     ORDER BY p.created_at DESC'
);
$featuredProducts = $featuredResult ? mysqli_fetch_all($featuredResult, MYSQLI_ASSOC) : [];

$availableResult = mysqli_query(
    $conn,
    'SELECT p.id, p.product_code, p.name, p.category, p.price
     FROM products p
     WHERE p.status = "active" AND p.is_featured = 0
     ORDER BY p.created_at DESC'
);
$availableProducts = $availableResult ? mysqli_fetch_all($availableResult, MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk Unggulan | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-wrap { padding-block: 2rem 5rem; }
        .admin-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .featured-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.5rem; }
        .featured-panel { border: 1px solid #ddd; background: #fff; }
        .featured-panel h2 { padding: 1rem; border-bottom: 1px solid #ddd; font-size: 1.25rem; }
        .featured-list { display: grid; }
        .featured-row { display: grid; grid-template-columns: 1fr auto; gap: 1rem; align-items: center; padding: 1rem; border-bottom: 1px solid #eee; }
        .featured-row:last-child { border-bottom: 0; }
        .featured-row strong { display: block; }
        .featured-row small { color: #666; }
        .featured-actions form { margin: 0; }
        .flash { padding: .8rem; background: #e8f5e9; margin-bottom: 1rem; }
        .flash-error { background: #ffebee; color: #a00d25; }
        @media (max-width: 48rem) { .featured-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="wrap">
            <a class="brand" href="products.php">C-Lovers Admin</a>
            <nav class="nav">
                <a href="products.php">Produk</a>
                <a href="featured-products.php" aria-current="page">Produk Unggulan</a>
                <a href="transactions.php">Transaksi</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>
    <main class="wrap admin-wrap">
        <div class="admin-top">
            <div>
                <h1>Kelola Produk Unggulan</h1>
                <p class="note">Tambah atau hapus produk dari bagian unggulan beranda. Maksimal 5 produk.</p>
            </div>
            <a class="btn" href="product-add.php">+ Tambah produk baru</a>
        </div>
        <?php if ($message): ?><p class="flash"><?= e($message) ?></p><?php endif; ?>
        <?php if ($error): ?><p class="flash flash-error"><?= e($error) ?></p><?php endif; ?>

        <div class="featured-grid">
            <section class="featured-panel">
                <h2>Produk Unggulan (<?= count($featuredProducts) ?>/5)</h2>
                <div class="featured-list">
                    <?php foreach ($featuredProducts as $product): ?>
                        <div class="featured-row">
                            <div>
                                <strong><?= e($product['name']) ?></strong>
                                <small><?= e($product['product_code'] ?: '-') ?> · <?= e($product['category'] ?: '-') ?> · <?= e(rupiah($product['price'])) ?></small>
                            </div>
                            <div class="featured-actions">
                                <form method="post">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                    <input type="hidden" name="action" value="remove">
                                    <button type="submit" class="btn-outline">Hapus unggulan</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$featuredProducts): ?><div class="featured-row"><small>Belum ada produk unggulan.</small></div><?php endif; ?>
                </div>
            </section>

            <section class="featured-panel">
                <h2>Produk Aktif</h2>
                <div class="featured-list">
                    <?php foreach ($availableProducts as $product): ?>
                        <div class="featured-row">
                            <div>
                                <strong><?= e($product['name']) ?></strong>
                                <small><?= e($product['product_code'] ?: '-') ?> · <?= e($product['category'] ?: '-') ?> · <?= e(rupiah($product['price'])) ?></small>
                            </div>
                            <div class="featured-actions">
                                <form method="post">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                    <input type="hidden" name="action" value="add">
                                    <button type="submit" class="btn" <?= count($featuredProducts) >= 5 ? 'disabled' : '' ?>>Tambah unggulan</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$availableProducts): ?><div class="featured-row"><small>Tidak ada produk aktif yang dapat ditambahkan.</small></div><?php endif; ?>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
