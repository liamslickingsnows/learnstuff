<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$transactions = [];
$itemsByTransaction = [];

$transactionResult = mysqli_query(
    $conn,
    'SELECT * FROM transactions ORDER BY created_at DESC'
);

if (!$transactionResult) {
    die('Gagal mengambil data transaksi: ' . mysqli_error($conn));
}

$transactions = mysqli_fetch_all($transactionResult, MYSQLI_ASSOC);

if ($transactions) {
    $itemResult = mysqli_query(
        $conn,
        'SELECT * FROM transaction_items ORDER BY id ASC'
    );
    if (!$itemResult) {
        die('Gagal mengambil item transaksi: ' . mysqli_error($conn));
    }

    while ($item = mysqli_fetch_assoc($itemResult)) {
        $itemsByTransaction[(int)$item['transaction_id']][] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-wrap { padding-block: 2rem 5rem; }
        .admin-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .table-scroll { overflow-x: auto; }
        .admin-table { width: 100%; border-collapse: collapse; background: #fff; color: #111; }
        .admin-table th, .admin-table td { padding: .8rem; text-align: left; border-bottom: 1px solid #ddd; vertical-align: top; }
        .admin-table th { background: #eee; }
        .transaction-detail { display: grid; gap: .25rem; min-width: 16rem; }
        .transaction-detail small { color: #666; }
        .status-paid { color: #16811f; font-weight: 700; }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="wrap">
            <a class="brand" href="products.php">C-Lovers Admin</a>
            <nav class="nav">
                <a href="products.php">Produk</a>
                <a href="featured-products.php">Produk Unggulan</a>
                <a href="transactions.php" aria-current="page">Transaksi</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>
    <main class="wrap admin-wrap">
        <div class="admin-top">
            <div>
                <h1>Transaksi Pelanggan</h1>
                <p class="note">Daftar pembayaran yang dikonfirmasi pengguna.</p>
            </div>
        </div>
        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Rincian Produk</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $transaction): ?>
                        <?php $transactionItems = $itemsByTransaction[(int)$transaction['id']] ?? []; ?>
                        <tr>
                            <td><strong><?= e($transaction['order_number']) ?></strong></td>
                            <td>
                                <strong><?= e($transaction['customer_name']) ?></strong><br>
                                <small><?= e($transaction['email']) ?></small><br>
                                <small><?= e($transaction['phone']) ?></small><br>
                                <small><?= e($transaction['address']) ?>, <?= e($transaction['city']) ?>, <?= e($transaction['province']) ?> <?= e($transaction['postal_code']) ?></small>
                            </td>
                            <td>
                                <div class="transaction-detail">
                                    <?php foreach ($transactionItems as $item): ?>
                                        <div>
                                            <strong><?= e($item['product_name']) ?></strong>
                                            <small><?= e($item['color_name']) ?> · EU <?= e($item['size']) ?> · <?= (int)$item['quantity'] ?> pasang</small>
                                            <small><?= e(rupiah($item['subtotal'])) ?></small>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td><?= e($transaction['payment_method']) ?></td>
                            <td><strong><?= e(rupiah($transaction['total_amount'])) ?></strong></td>
                            <td><span class="status-paid"><?= e($transaction['status']) ?></span></td>
                            <td><?= e(date('d M Y H:i', strtotime($transaction['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$transactions): ?>
                        <tr><td colspan="7">Belum ada transaksi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
