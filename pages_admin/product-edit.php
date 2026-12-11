<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID produk tidak valid.');
}

$loadProduct = static function (mysqli $conn, int $productId): ?array {
    $statement = $conn->prepare('SELECT * FROM products WHERE id = ?');
    $statement->bind_param('i', $productId);
    $statement->execute();
    $product = $statement->get_result()->fetch_assoc();
    $statement->close();
    return $product ?: null;
};

$product = $loadProduct($conn, $id);
if ($product === null) {
    http_response_code(404);
    exit('Produk tidak ditemukan.');
}

$loadVariants = static function (mysqli $conn, int $productId): array {
    $statement = $conn->prepare('SELECT * FROM product_variants WHERE product_id = ? ORDER BY id');
    $statement->bind_param('i', $productId);
    $statement->execute();
    $result = $statement->get_result();
    $variants = [];
    while ($variant = $result->fetch_assoc()) {
        $imageStatement = $conn->prepare(
            'SELECT image_path FROM product_images WHERE variant_id = ? ORDER BY is_primary DESC, sort_order, id'
        );
        $imageStatement->bind_param('i', $variant['id']);
        $imageStatement->execute();
        $imageResult = $imageStatement->get_result();
        $variant['images'] = [];
        while ($image = $imageResult->fetch_assoc()) {
            $variant['images'][] = $image;
        }
        $imageStatement->close();
        $variants[] = $variant;
    }
    $statement->close();
    return $variants;
};

$variants = $loadVariants($conn, $id);
$newColors = [['name' => '', 'code' => '#222222', 'stock' => 0]];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach (['product_code', 'name', 'category', 'short_description', 'description', 'price', 'status'] as $field) {
        if (isset($_POST[$field]) && !is_array($_POST[$field])) {
            $product[$field] = trim((string)$_POST[$field]);
        }
    }
    $postedVariants = is_array($_POST['variants'] ?? null) ? $_POST['variants'] : [];
    $newColors = is_array($_POST['new_colors'] ?? null) ? $_POST['new_colors'] : [];

    $createdFiles = [];
    $transactionStarted = false;
    try {
        $name = $product['name'];
        $price = filter_var($product['price'], FILTER_VALIDATE_FLOAT);
        $status = $product['status'];
        $code = trim((string)$product['product_code']) !== '' ? trim((string)$product['product_code']) : null;
        $category = (string)$product['category'];
        $shortDescription = (string)$product['short_description'];
        $description = (string)$product['description'];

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
        $updateProduct = $conn->prepare(
            'UPDATE products SET product_code = ?, name = ?, category = ?, short_description = ?, description = ?, price = ?, status = ? WHERE id = ?'
        );
        $updateProduct->bind_param(
            'sssssdsi',
            $code,
            $name,
            $category,
            $shortDescription,
            $description,
            $price,
            $status,
            $id
        );
        $updateProduct->execute();
        $updateProduct->close();

        $checkVariant = $conn->prepare('SELECT id FROM product_variants WHERE id = ? AND product_id = ?');
        $updateVariant = $conn->prepare(
            'UPDATE product_variants SET color_name = ?, color_code = ?, stock = ? WHERE id = ? AND product_id = ?'
        );
        foreach ($postedVariants as $variantId => $variant) {
            if (!is_array($variant)) {
                continue;
            }
            $variantId = filter_var($variantId, FILTER_VALIDATE_INT);
            if (!$variantId || $variantId < 1) {
                throw new RuntimeException('ID variasi produk tidak valid.');
            }

            $checkVariant->bind_param('ii', $variantId, $id);
            $checkVariant->execute();
            $checkVariant->store_result();
            $belongsToProduct = $checkVariant->num_rows > 0;
            $checkVariant->free_result();
            if (!$belongsToProduct) {
                throw new RuntimeException('Variasi tidak ditemukan pada produk ini.');
            }

            $colorName = trim((string)($variant['name'] ?? ''));
            $colorCode = trim((string)($variant['code'] ?? ''));
            $stock = filter_var($variant['stock'] ?? 0, FILTER_VALIDATE_INT);
            if ($colorName === '' || strlen($colorName) > 80 || $stock === false || $stock < 0) {
                throw new RuntimeException('Nama warna wajib diisi (maksimal 80 karakter) dan stok tidak boleh negatif.');
            }
            if ($colorCode !== '' && !preg_match('/^#[0-9a-fA-F]{6}$/', $colorCode)) {
                throw new RuntimeException('Kode warna harus berupa warna hex yang valid.');
            }
            $colorCode = $colorCode !== '' ? $colorCode : null;
            $updateVariant->bind_param('ssiii', $colorName, $colorCode, $stock, $variantId, $id);
            $updateVariant->execute();
            save_variant_images(
                $conn,
                $id,
                $variantId,
                get_upload_group($_FILES['variant_images'] ?? [], $variantId),
                $createdFiles
            );
        }
        $checkVariant->close();
        $updateVariant->close();

        $insertVariant = $conn->prepare(
            'INSERT INTO product_variants (product_id, color_name, color_code, stock) VALUES (?, ?, ?, ?)'
        );
        foreach ($newColors as $index => $variant) {
            if (!is_array($variant)) {
                continue;
            }
            $colorName = trim((string)($variant['name'] ?? ''));
            if ($colorName === '') {
                continue;
            }
            $colorCode = trim((string)($variant['code'] ?? ''));
            $stock = filter_var($variant['stock'] ?? 0, FILTER_VALIDATE_INT);
            if (strlen($colorName) > 80 || $stock === false || $stock < 0) {
                throw new RuntimeException('Nama warna maksimal 80 karakter dan stok tidak boleh negatif.');
            }
            if ($colorCode !== '' && !preg_match('/^#[0-9a-fA-F]{6}$/', $colorCode)) {
                throw new RuntimeException('Kode warna harus berupa warna hex yang valid.');
            }
            $colorCode = $colorCode !== '' ? $colorCode : null;
            $insertVariant->bind_param('issi', $id, $colorName, $colorCode, $stock);
            $insertVariant->execute();
            $variantId = (int)$conn->insert_id;
            save_variant_images(
                $conn,
                $id,
                $variantId,
                get_upload_group($_FILES['new_images'] ?? [], $index),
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
        $error = 'Produk gagal diperbarui: ' . $exception->getMessage();
    }

    $product = $loadProduct($conn, $id);
    $variants = $loadVariants($conn, $id);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk | Admin</title>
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
        .image-list { display: flex; gap: .5rem; flex-wrap: wrap; margin: .75rem 0; }
        .image-list img { width: 85px; height: 85px; object-fit: cover; }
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
        <h1>Edit Produk</h1>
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
            <input id="price" type="number" name="price" min="0" step="0.01" required value="<?= e((string)$product['price']) ?>">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="active" <?= $product['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $product['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>

            <h2 style="margin-top:2rem">Variasi warna yang tersedia</h2>
            <?php if (!$variants): ?><p>Belum ada variasi warna untuk produk ini.</p><?php endif; ?>
            <?php foreach ($variants as $variant): ?>
                <section class="variant-box">
                    <h3><?= e($variant['color_name']) ?></h3>
                    <div class="variant-grid">
                        <div>
                            <label>Nama warna</label>
                            <input name="variants[<?= (int)$variant['id'] ?>][name]" required maxlength="80" value="<?= e($variant['color_name']) ?>">
                        </div>
                        <div>
                            <label>Kode warna</label>
                            <input type="color" name="variants[<?= (int)$variant['id'] ?>][code]" value="<?= e($variant['color_code'] ?: '#222222') ?>">
                        </div>
                        <div>
                            <label>Stok</label>
                            <input type="number" min="0" name="variants[<?= (int)$variant['id'] ?>][stock]" value="<?= (int)$variant['stock'] ?>">
                        </div>
                    </div>
                    <div class="image-list">
                        <?php foreach ($variant['images'] as $image): ?>
                            <img src="../<?= e($image['image_path']) ?>" alt="Foto <?= e($variant['color_name']) ?>">
                        <?php endforeach; ?>
                    </div>
                    <label>Tambahkan foto (JPG, PNG, WebP; maksimal 5 MB per foto)</label>
                    <input type="file" name="variant_images[<?= (int)$variant['id'] ?>][]" accept="image/jpeg,image/png,image/webp" multiple>
                    <small>Foto lama tetap tersimpan; foto baru akan ditambahkan.</small>
                </section>
            <?php endforeach; ?>

            <h2 style="margin-top:2rem">Tambahkan variasi warna baru</h2>
            <div id="new-variants"></div>
            <button type="button" class="btn-outline" id="add-new-variant">+ Tambah warna baru</button>
            <div class="form-actions">
                <button class="btn" type="submit">Simpan perubahan</button>
                <a class="btn-outline" href="products.php">Batal</a>
            </div>
        </form>
    </main>
    <template id="new-variant-template">
        <section class="variant-box">
            <div class="admin-top">
                <h3>Warna baru</h3>
                <button type="button" class="btn-outline remove-new">Hapus</button>
            </div>
            <div class="variant-grid">
                <div><label>Nama warna *</label><input data-field="name" maxlength="80"></div>
                <div><label>Kode warna</label><input data-field="code" type="color" value="#222222"></div>
                <div><label>Stok</label><input data-field="stock" type="number" min="0" value="0"></div>
            </div>
            <label>Foto warna baru</label>
            <input data-field="images" type="file" accept="image/jpeg,image/png,image/webp" multiple>
        </section>
    </template>
    <script>
        const wrap = document.getElementById('new-variants');
        const template = document.getElementById('new-variant-template');
        function renumberVariants() {
            [...wrap.children].forEach((section, index) => {
                section.querySelectorAll('[data-field]').forEach((field) => {
                    const key = field.dataset.field;
                    field.name = key === 'images'
                        ? `new_images[${index}][]`
                        : `new_colors[${index}][${key}]`;
                });
            });
        }
        function addVariant() {
            const fragment = template.content.cloneNode(true);
            const section = fragment.querySelector('.variant-box');
            section.querySelector('.remove-new').addEventListener('click', () => {
                section.remove();
                renumberVariants();
            });
            wrap.appendChild(fragment);
            renumberVariants();
        }
        document.getElementById('add-new-variant').addEventListener('click', addVariant);
        addVariant();
    </script>
</body>
</html>
