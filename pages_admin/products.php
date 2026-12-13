<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$sql = "SELECT p.*,
        (SELECT COUNT(*) FROM product_variants v WHERE v.product_id = p.id) AS variant_count,
        (SELECT COALESCE(SUM(v.stock), 0) FROM product_variants v WHERE v.product_id = p.id) AS total_stock
        FROM products p
        ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die('Gagal mengambil data produk: ' . mysqli_error($conn));
}
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Produk | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-wrap {
            padding-block: 2rem 5rem;
        }
        .admin-top {
            display: flex;
            gap: 1rem;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            color: #111;
        }
        .admin-table th,
        .admin-table td {
            padding: .8rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .admin-table th {
            background: #eee;
        }
        .admin-table img {
            width: 64px;
            height: 64px;
            object-fit: cover;
        }
        .table-scroll {
            overflow-x: auto;
        }
        .action-links {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
        }
        .action-links a,
        .action-links button {
            padding: .45rem .7rem;
            border: 1px solid #222;
            background: white;
            color: #111;
            text-decoration: none;
        }
        .danger {
            color: #a00d25 !important;
        }
        .flash {
            padding: .8rem;
            background: #e8f5e9;
            margin-bottom: 1rem;
        }
        .flash-error {
            background: #ffebee;
            color: #a00d25;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="wrap">
            <a class="brand" href="products.php">C-Lovers Admin</a>
            <nav class="nav">
                <a href="products.php" aria-current="page">Produk</a>
                <a href="featured-products.php">Produk Unggulan</a>
                <a href="transactions.php">Transaksi</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="wrap admin-wrap">
        <div class="admin-top">
            <div>
                <h1>Kelola Produk</h1>
                <p class="note">Tambah, ubah, dan hapus katalog Converse Store.</p>
            </div>
            <a class="btn" href="product-add.php">+ Tambah produk</a>
        </div>

        <?php if (!empty($_GET['saved'])): ?>
            <p class="flash">Produk berhasil disimpan.</p>
        <?php endif; ?>

        <?php if (!empty($_GET['deleted'])): ?>
            <p class="flash">Produk berhasil dihapus.</p>
        <?php endif; ?>

        <?php if (!empty($_GET['error'])): ?>
            <p class="flash flash-error"><?= e($_GET['error']) ?></p>
        <?php endif; ?>

        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Variasi warna</th>
                        <th>Total stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <strong><?= e($p['name']) ?></strong><br>
                                <small><?= e($p['product_code']) ?></small>
                            </td>
                            <td><?= e($p['category']) ?></td>
                            <td><?= e(rupiah($p['price'])) ?></td>
                            <td><?= (int)$p['variant_count'] ?></td>
                            <td><?= (int)$p['total_stock'] ?></td>
                            <td>
                                <div class="action-links">
                                    <a href="product-edit.php?id=<?= (int)$p['id'] ?>">Edit</a>
                                    <form method="post" action="product-delete.php" onsubmit="return confirm('Hapus produk ini beserta semua variasi dan gambarnya?')">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                        <button class="danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$products): ?>
                        <tr>
                            <td colspan="6">Belum ada produk. Klik Tambah produk untuk memulai.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>