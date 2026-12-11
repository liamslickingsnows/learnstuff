<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode permintaan tidak diizinkan.');
}

verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID produk tidak valid.');
}

$transactionStarted = false;
try {
    mysqli_begin_transaction($conn);
    $transactionStarted = true;

    $imagesQuery = $conn->prepare(
        'SELECT pi.image_path FROM product_images pi
         INNER JOIN product_variants pv ON pv.id = pi.variant_id
         WHERE pv.product_id = ?'
    );
    $imagesQuery->bind_param('i', $id);
    $imagesQuery->execute();
    $imagesResult = $imagesQuery->get_result();
    $imagePaths = [];
    while ($image = $imagesResult->fetch_assoc()) {
        $imagePaths[] = $image['image_path'];
    }
    $imagesQuery->close();

    $delete = $conn->prepare('DELETE FROM products WHERE id = ?');
    $delete->bind_param('i', $id);
    $delete->execute();
    $deleted = $delete->affected_rows > 0;
    $delete->close();
    if (!$deleted) {
        mysqli_rollback($conn);
        http_response_code(404);
        exit('Produk tidak ditemukan.');
    }

    mysqli_commit($conn);
    $transactionStarted = false;
    remove_product_images($imagePaths);
    header('Location: products.php?deleted=1');
    exit;
} catch (Throwable $exception) {
    if ($transactionStarted) {
        mysqli_rollback($conn);
    }
    header('Location: products.php?error=' . rawurlencode('Produk gagal dihapus: ' . $exception->getMessage()));
    exit;
}
