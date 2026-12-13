<?php
require_once __DIR__ . '/../config/koneksi.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Metode permintaan tidak valid.']);
    exit;
}

$payload = json_decode(file_get_contents('php://input'), true);
if (!is_array($payload)) {
    http_response_code(400);
    echo json_encode(['message' => 'Data pembayaran tidak valid.']);
    exit;
}

$orderNumber = trim((string)($payload['order_number'] ?? ''));
$paymentMethod = trim((string)($payload['payment_method'] ?? ''));
$shipping = $payload['shipping'] ?? [];
$items = $payload['items'] ?? [];

$allowedMethods = ['GoPay', 'OVO', 'DANA', 'BCA', 'Mandiri', 'QRIS'];
$requiredShipping = ['first_name', 'last_name', 'email', 'address', 'province', 'city', 'postal_code', 'phone'];

if ($orderNumber === '' || strlen($orderNumber) > 50 || !in_array($paymentMethod, $allowedMethods, true)) {
    http_response_code(400);
    echo json_encode(['message' => 'Metode atau nomor pesanan tidak valid.']);
    exit;
}

if (!is_array($shipping) || !is_array($items) || count($items) === 0) {
    http_response_code(400);
    echo json_encode(['message' => 'Data pengiriman atau produk tidak lengkap.']);
    exit;
}

foreach ($requiredShipping as $field) {
    if (!isset($shipping[$field]) || trim((string)$shipping[$field]) === '') {
        http_response_code(422);
        echo json_encode(['message' => 'Data pengiriman belum lengkap.']);
        exit;
    }
}

$fees = [
    'GoPay' => 1500,
    'OVO' => 1500,
    'DANA' => 1500,
    'BCA' => 4000,
    'Mandiri' => 4000,
    'QRIS' => 0,
];

mysqli_begin_transaction($conn);

try {
    $duplicate = $conn->prepare('SELECT id FROM transactions WHERE order_number = ? LIMIT 1');
    $duplicate->bind_param('s', $orderNumber);
    $duplicate->execute();
    $existing = $duplicate->get_result()->fetch_assoc();
    $duplicate->close();

    if ($existing) {
        mysqli_rollback($conn);
        echo json_encode(['message' => 'Pembayaran sudah pernah tersimpan.', 'order_number' => $orderNumber]);
        exit;
    }

    $subtotal = 0.0;
    $verifiedItems = [];

    foreach ($items as $item) {
        $variantId = filter_var($item['variantId'] ?? null, FILTER_VALIDATE_INT);
        $productId = filter_var($item['productId'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);
        $size = trim((string)($item['size'] ?? ''));

        if (!$variantId || $variantId < 1 || !$productId || $productId < 1 || !$quantity || $quantity < 1) {
            throw new RuntimeException('Detail produk dalam transaksi tidak valid.');
        }
        if ($quantity > 10) {
            throw new RuntimeException('Jumlah produk melebihi batas pembelian.');
        }
        if ($size === '' || strlen($size) > 20) {
            throw new RuntimeException('Ukuran produk tidak valid.');
        }

        $product = $conn->prepare(
            'SELECT p.id, p.name, p.price, v.id AS variant_id, v.color_name, v.stock
             FROM products p
             INNER JOIN product_variants v ON v.product_id = p.id
             WHERE p.id = ? AND v.id = ?
             FOR UPDATE'
        );
        $product->bind_param('ii', $productId, $variantId);
        $product->execute();
        $row = $product->get_result()->fetch_assoc();
        $product->close();

        if (!$row) {
            throw new RuntimeException('Produk atau variasi tidak ditemukan.');
        }
        if ((int)$row['stock'] < $quantity) {
            throw new RuntimeException('Stok produk tidak mencukupi.');
        }

        $unitPrice = (float)$row['price'];
        $lineSubtotal = $unitPrice * $quantity;
        $subtotal += $lineSubtotal;
        $verifiedItems[] = [
            'product_id' => (int)$row['id'],
            'variant_id' => (int)$row['variant_id'],
            'product_name' => (string)$row['name'],
            'color_name' => (string)$row['color_name'],
            'size' => $size,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'subtotal' => $lineSubtotal,
        ];
    }

    $totalAmount = $subtotal + $fees[$paymentMethod];
    $customerName = trim($shipping['first_name'] . ' ' . $shipping['last_name']);
    $email = trim((string)$shipping['email']);
    $phone = trim((string)$shipping['phone']);
    $address = trim((string)$shipping['address']);
    $province = trim((string)$shipping['province']);
    $city = trim((string)$shipping['city']);
    $postalCode = trim((string)$shipping['postal_code']);

    $insert = $conn->prepare(
        'INSERT INTO transactions
         (order_number, customer_name, email, phone, address, province, city, postal_code, payment_method, total_amount, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "paid")'
    );
    $insert->bind_param(
        'sssssssssd',
        $orderNumber,
        $customerName,
        $email,
        $phone,
        $address,
        $province,
        $city,
        $postalCode,
        $paymentMethod,
        $totalAmount
    );
    $insert->execute();
    $transactionId = (int)$conn->insert_id;
    $insert->close();

    $insertItem = $conn->prepare(
        'INSERT INTO transaction_items
         (transaction_id, product_id, variant_id, product_name, color_name, size, quantity, unit_price, subtotal)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );

    $updateStock = $conn->prepare(
        'UPDATE product_variants SET stock = stock - ? WHERE id = ?'
    );

    foreach ($verifiedItems as $verified) {
        $insertItem->bind_param(
            'iiisssidd',
            $transactionId,
            $verified['product_id'],
            $verified['variant_id'],
            $verified['product_name'],
            $verified['color_name'],
            $verified['size'],
            $verified['quantity'],
            $verified['unit_price'],
            $verified['subtotal']
        );
        $insertItem->execute();

        $updateStock->bind_param('ii', $verified['quantity'], $verified['variant_id']);
        $updateStock->execute();
    }

    $insertItem->close();
    $updateStock->close();

    mysqli_commit($conn);
    echo json_encode([
        'message' => 'Pembayaran berhasil disimpan.',
        'order_number' => $orderNumber,
        'total_amount' => $totalAmount,
    ]);
} catch (Throwable $error) {
    mysqli_rollback($conn);
    http_response_code(422);
    echo json_encode(['message' => $error->getMessage()]);
}
