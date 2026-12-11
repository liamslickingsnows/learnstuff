<?php

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function rupiah($amount): string
{
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? '';

    if (!is_string($submitted) || !is_string($expected) || $expected === '' || !hash_equals($expected, $submitted)) {
        http_response_code(403);
        exit('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

function get_upload_group(array $upload, $index): array
{
    if (!isset($upload['name'][$index]) || !is_array($upload['name'][$index])) {
        return [];
    }

    return [
        'name' => $upload['name'][$index],
        'type' => $upload['type'][$index] ?? [],
        'tmp_name' => $upload['tmp_name'][$index] ?? [],
        'error' => $upload['error'][$index] ?? [],
        'size' => $upload['size'][$index] ?? [],
    ];
}

function upload_product_images(array $files, string $directory, array &$createdFiles): array
{
    if (empty($files['name']) || !is_array($files['name'])) {
        return [];
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $saved = [];

    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('Folder upload tidak dapat dibuat.');
    }

    foreach ($files['name'] as $index => $originalName) {
        $error = $files['error'][$index] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Salah satu foto gagal diunggah.');
        }

        $temporaryPath = $files['tmp_name'][$index] ?? '';
        $size = (int)($files['size'][$index] ?? 0);
        if ($size <= 0 || $size > 5 * 1024 * 1024 || !is_uploaded_file($temporaryPath)) {
            throw new RuntimeException('Ukuran foto harus lebih dari 0 dan maksimal 5 MB.');
        }

        $mimeType = $finfo->file($temporaryPath);
        if (!isset($allowedTypes[$mimeType])) {
            throw new RuntimeException('Format foto harus JPG, PNG, atau WebP.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
        $destination = $directory . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($temporaryPath, $destination)) {
            throw new RuntimeException('Foto gagal disimpan ke server.');
        }

        $saved[] = $filename;
        $createdFiles[] = $destination;
    }

    return $saved;
}

function save_variant_images(mysqli $conn, int $productId, int $variantId, array $files, array &$createdFiles): void
{
    $directory = __DIR__ . '/../uploads/products/' . $productId . '/' . $variantId;
    $saved = upload_product_images($files, $directory, $createdFiles);
    if (!$saved) {
        return;
    }

    $query = $conn->prepare('SELECT COUNT(*), COALESCE(MAX(sort_order), -1) + 1 FROM product_images WHERE variant_id = ?');
    $query->bind_param('i', $variantId);
    $query->execute();
    $query->bind_result($imageCount, $sortOrder);
    $query->fetch();
    $query->close();

    $insert = $conn->prepare('INSERT INTO product_images (variant_id, image_path, is_primary, sort_order) VALUES (?, ?, ?, ?)');
    foreach ($saved as $filename) {
        $imagePath = 'uploads/products/' . $productId . '/' . $variantId . '/' . $filename;
        $isPrimary = $imageCount === 0 ? 1 : 0;
        $insert->bind_param('isii', $variantId, $imagePath, $isPrimary, $sortOrder);
        $insert->execute();
        $imageCount++;
        $sortOrder++;
    }
    $insert->close();
}

function remove_uploaded_files(array $files): void
{
    foreach ($files as $file) {
        if (is_file($file) && !unlink($file)) {
            throw new RuntimeException('File upload sementara tidak dapat dibersihkan.');
        }
    }
}

function remove_product_images(array $imagePaths): void
{
    $root = realpath(__DIR__ . '/../uploads/products');
    if ($root === false) {
        return;
    }

    foreach ($imagePaths as $imagePath) {
        $relativePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, (string)$imagePath);
        if (strpos($relativePath, 'uploads' . DIRECTORY_SEPARATOR . 'products' . DIRECTORY_SEPARATOR) !== 0) {
            continue;
        }

        $fullPath = realpath(__DIR__ . '/../' . $relativePath);
        if ($fullPath === false) {
            continue;
        }

        $prefix = $root . DIRECTORY_SEPARATOR;
        if (strpos($fullPath, $prefix) === 0 && is_file($fullPath) && !unlink($fullPath)) {
            throw new RuntimeException('Foto produk tidak dapat dihapus dari server.');
        }
    }
}
