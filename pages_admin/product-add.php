<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$error = '';
$product = [
    'product_code' => '',
    'name' => '',
    'category' => '',
    'short_description' => '',
    'description' => '',
    'price' => '',
    'status' => 'active',
];
$variants = [['name' => '', 'code' => '#222222', 'stock' => 0]];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($product as $field => $default) {
        if (isset($_POST[$field]) && !is_array($_POST[$field])) {
            $product[$field] = trim((string)$_POST[$field]);
        }
    }
    $variants = is_array($_POST['variants'] ?? null) ? $_POST['variants'] : [];

    $createdFiles = [];
    $transactionStarted = false;
    try {
        $name = $product['name'];
        $price = filter_var($product['price'], FILTER_VALIDATE_FLOAT);
        $status = $product['status'];
        $code = $product['product_code'] !== '' ? $product['product_code'] : null;
        $category = $product['category'];
        $shortDescription = $product['short_description'];
        $description = $product['description'];

        if ($name === '' || strlen($name) > 150 || $price === false || !is_finite((float)$price) || $price < 0) {
            throw new RuntimeException('Nama produk dan harga yang valid wajib diisi.');
        }
        if (!in_array($status, ['active', 'inactive'], true)) {
            throw new RuntimeException('Status produk tidak valid.');
        }
        if ($code !== null && strlen($code) > 50) {
            throw new RuntimeException('Kode produk maksimal 50 karakter.');
        }
        if (strlen($category) > 80 || strlen($shortDescription) > 255) {
            throw new RuntimeException('Kategori maksimal 80 karakter dan deskripsi singkat maksimal 255 karakter.');
        }

        mysqli_begin_transaction($conn);
        $transactionStarted = true;
        $insertProduct = $conn->prepare(
            'INSERT INTO products (product_code, name, category, short_description, description, price, status) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $insertProduct->bind_param('sssssds', $code, $name, $category, $shortDescription, $description, $price, $status);
        $insertProduct->execute();
        $productId = (int)$conn->insert_id;
        $insertProduct->close();

        $insertVariant = $conn->prepare(
            'INSERT INTO product_variants (product_id, color_name, color_code, stock) VALUES (?, ?, ?, ?)'
        );
        foreach ($variants as $index => $variant) {
            if (!is_array($variant)) {
                continue;
            }
            $colorName = trim((string)($variant['name'] ?? ''));
            if ($colorName === '') {
                continue;
            }
            $colorCode = trim((string)($variant['code'] ?? ''));
            if ($colorCode !== '' && !preg_match('/^#[0-9a-fA-F]{6}$/', $colorCode)) {
                throw new RuntimeException('Kode warna harus berupa warna hex yang valid.');
            }
            $stock = filter_var($variant['stock'] ?? 0, FILTER_VALIDATE_INT);
            if (strlen($colorName) > 80 || $stock === false || $stock < 0) {
                throw new RuntimeException('Nama warna maksimal 80 karakter dan stok tidak boleh negatif.');
            }
            $colorCode = $colorCode !== '' ? $colorCode : null;
            $insertVariant->bind_param('issi', $productId, $colorName, $colorCode, $stock);
            $insertVariant->execute();
            $variantId = (int)$conn->insert_id;
            save_variant_images(
                $conn,
                $productId,
                $variantId,
                get_upload_group($_FILES['variant_images'] ?? [], $index),
                $createdFiles
            );
        }
        $insertVariant->close();

        mysqli_commit($conn);
        header('Location: products.php?saved=1');
        exit;
    } catch (Throwable $exception) {
        if ($transactionStarted) {
            mysqli_rollback($conn);
        }
        remove_uploaded_files($createdFiles);
        $error = 'Produk gagal ditambahkan: ' . $exception->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-form { max-width: 900px; padding-block: 2rem 5rem; }
        .admin-form label { display: block; font-weight: 700; margin-top: 1rem; }
        .admin-form input:not([type=file]):not([type=color]), .admin-form textarea, .admin-form select {
            width: 100%; padding: .75rem; border: 1px solid #777; background: white; color: #111;
        }
        .admin-form input[type=color] { width: 4rem; height: 2.5rem; }
        .admin-form textarea { min-height: 100px; }
        .variant-box { border: 1px solid #aaa; padding: 1rem; margin: 1rem 0; }
        .variant-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: .75rem; }
        .error-box { color: #a00d25; margin: 1rem 0; }
        .form-actions { display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 2rem; }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="wrap">
            <a class="brand" href="products.php">C-Lovers Admin</a>
            <nav class="nav"><a href="products.php">Kembali ke produk</a><a href="logout.php">Logout</a></nav>
        </div>
    </header>
    <main class="wrap admin-form">
        <h1>Tambah Produk</h1>
        <?php if ($error !== ''): ?><p class="error-box"><?= e($error) ?></p><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label for="product_code">Kode produk</label>
            <input id="product_code" name="product_code" maxlength="50" value="<?= e($product['product_code']) ?>">
            <label for="name">Nama produk *</label>
            <input id="name" name="name" required maxlength="150" value="<?= e($product['name']) ?>">
            <label for="category">Kategori</label>
            <input id="category" name="category" maxlength="80" value="<?= e($product['category']) ?>">
            <label for="short_description">Deskripsi singkat</label>
            <input id="short_description" name="short_description" maxlength="255" value="<?= e($product['short_description']) ?>">
            <label for="description">Deskripsi lengkap</label>
            <textarea id="description" name="description"><?= e($product['description']) ?></textarea>
            <label for="price">Harga *</label>
            <input id="price" type="number" name="price" min="0" step="0.01" required value="<?= e($product['price']) ?>">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="active" <?= $product['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $product['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>

            <h2 style="margin-top:2rem">Variasi warna dan stok</h2>
            <div id="variants">
                <?php foreach ($variants as $index => $variant): ?>
                    <section class="variant-box">
                        <div class="variant-grid">
                            <div><label>Nama warna</label><input name="variants[<?= (int)$index ?>][name]" maxlength="80" value="<?= e($variant['name'] ?? '') ?>"></div>
                            <div><label>Kode warna</label><input type="color" name="variants[<?= (int)$index ?>][code]" value="<?= e($variant['code'] ?? '#222222') ?>"></div>
                            <div><label>Stok</label><input type="number" min="0" name="variants[<?= (int)$index ?>][stock]" value="<?= e((string)($variant['stock'] ?? 0)) ?>"></div>
                        </div>
                        <label>Foto warna (JPG, PNG, WebP; maksimal 5 MB per foto)</label>
                        <input type="file" name="variant_images[<?= (int)$index ?>][]" accept="image/jpeg,image/png,image/webp" multiple>
                    </section>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn-outline" id="add-variant">+ Tambah warna</button>
            <div class="form-actions">
                <button class="btn" type="submit">Simpan produk</button>
                <a class="btn-outline" href="products.php">Batal</a>
            </div>
        </form>
    </main>
    <script>
        const variants = document.getElementById('variants');
        document.getElementById('add-variant').addEventListener('click', () => {
            const index = variants.children.length;
            const section = document.createElement('section');
            section.className = 'variant-box';
            section.innerHTML = `<div class="variant-grid">
                <div><label>Nama warna</label><input name="variants[${index}][name]" maxlength="80"></div>
                <div><label>Kode warna</label><input type="color" name="variants[${index}][code]" value="#222222"></div>
                <div><label>Stok</label><input type="number" min="0" name="variants[${index}][stock]" value="0"></div>
            </div><label>Foto warna (JPG, PNG, WebP; maksimal 5 MB per foto)</label>
            <input type="file" name="variant_images[${index}][]" accept="image/jpeg,image/png,image/webp" multiple>`;
            variants.appendChild(section);
        });
    </script>
</body>
</html>
