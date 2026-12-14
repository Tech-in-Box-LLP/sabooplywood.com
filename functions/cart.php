<?php
/**
 * Session cart + quote orders. Prices are "on request", so an order is a saved quote request
 * that the customer also sends to the business on WhatsApp.
 */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    session_start();
}

const CART_MAX_QTY = 100;

function csrfToken(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrfValid($token): bool { return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token); }

function cartKey(int $productId, array $options): string { ksort($options); return md5($productId.'|'.json_encode($options)); }

/** @return array<string,array{product_id:int,options:array,qty:int}> */
function cartRaw(): array { return $_SESSION['cart'] ?? []; }
function cartCount(): int { return array_sum(array_column(cartRaw(), 'qty')); }

/** Cart lines joined with live catalogue data; lines whose product vanished are dropped. */
function cartLines(): array
{
    global $products;
    $lines = [];
    foreach (cartRaw() as $key => $row) {
        $product = findBy($products, 'id', $row['product_id']);
        if (!$product) { continue; }
        $lines[] = ['key' => $key, 'product' => $product, 'options' => $row['options'], 'qty' => $row['qty']];
    }
    return $lines;
}

/** Keeps only option values that really exist for the product (first variant when none/invalid). */
function cleanOptions(array $product, array $posted): array
{
    $variants = $product['variants'];
    if (!$variants) { return []; }
    $keys = array_keys($variants[0]);
    foreach ($variants as $variant) {
        foreach ($keys as $k) { if (!isset($posted[$k]) || (string) $posted[$k] !== (string) $variant[$k]) { continue 2; } }
        return array_map('strval', array_intersect_key($variant, array_flip($keys)));
    }
    return array_map('strval', array_intersect_key($variants[0], array_flip($keys)));
}

/** The brand picked on a category page, kept only if that brand really covers the product's category. */
function chosenBrand(array $product, array $posted): string
{
    global $categories;
    $wanted = $posted['Brand'] ?? '';
    $category = findBy($categories, 'id', $product['category_id']);
    return is_string($wanted) && $category && in_array($wanted, array_column(brandsIn($category), 'name'), true) ? $wanted : '';
}

function cartAdd(array $product, array $options, int $qty): void
{
    $brand = chosenBrand($product, $options);
    $options = cleanOptions($product, $options);
    if ($brand !== '') { $options = ['Brand' => $brand] + $options; }
    $key = cartKey((int) $product['id'], $options);
    $current = $_SESSION['cart'][$key]['qty'] ?? 0;
    $_SESSION['cart'][$key] = ['product_id' => (int) $product['id'], 'options' => $options, 'qty' => max(1, min(CART_MAX_QTY, $current + $qty))];
}
function cartSet(string $key, int $qty): void { if (isset($_SESSION['cart'][$key])) { $_SESSION['cart'][$key]['qty'] = max(1, min(CART_MAX_QTY, $qty)); } }
function cartRemove(string $key): void { unset($_SESSION['cart'][$key]); }
function cartClear(): void { unset($_SESSION['cart']); }
function optionsText(array $options): string { return implode(' · ', $options); }

function ensureOrderTables(): void
{
    static $done = false;
    if ($done) { return; }
    $schema = file_get_contents(__DIR__.'/../database/schema.sql');
    foreach (['orders', 'order_items'] as $table) {
        if (preg_match('/CREATE TABLE IF NOT EXISTS '.$table.' \(.*?\) ENGINE=[^;]+;/s', $schema, $m)) { db()->exec($m[0]); }
    }
    $done = true;
}

/** Saves the order and returns its reference. Throws on database failure. */
function createOrder(array $customer, array $lines): string
{
    ensureOrderTables();
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $ref = 'SP'.date('ymd').strtoupper(bin2hex(random_bytes(2)));
        $pdo->prepare('INSERT INTO orders (reference,customer_name,phone,email,address,city,pincode,notes) VALUES (?,?,?,?,?,?,?,?)')
            ->execute([$ref, $customer['name'], $customer['phone'], $customer['email'] ?: null, $customer['address'], $customer['city'], $customer['pincode'], $customer['notes'] ?: null]);
        $orderId = (int) $pdo->lastInsertId();
        $item = $pdo->prepare('INSERT INTO order_items (order_id,product_id,product_name,options,quantity,unit) VALUES (?,?,?,?,?,?)');
        foreach ($lines as $l) { $item->execute([$orderId, $l['product']['id'], $l['product']['name'], optionsText($l['options']) ?: null, $l['qty'], $l['product']['unit']]); }
        $pdo->commit();
        return $ref;
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
}

function orderWhatsappMessage(string $ref, array $customer, array $lines): string
{
    $text = "Hello Saboo Plywood, I would like a quote.\n\n*Quote request:* {$ref}\n\n*Items*\n";
    foreach ($lines as $i => $l) {
        $options = $l['options'];
        if (isset($options['Brand'])) { $options['Brand'] = 'Brand: '.$options['Brand']; }
        $unit = strtolower($l['product']['unit']);
        if ((int) $l['qty'] === 1) { $unit = preg_replace('/s$/', '', $unit); }
        $text .= ($i + 1).'. '.$l['product']['name']."\n";
        if ($options) { $text .= '   '.optionsText($options)."\n"; }
        $text .= "   Quantity: {$l['qty']} {$unit}\n";
    }
    $text .= "\n*My details*\nName: {$customer['name']}\nPhone: {$customer['phone']}\n";
    if ($customer['email']) { $text .= "Email: {$customer['email']}\n"; }
    $text .= "Address: {$customer['address']}\nCity: {$customer['city']}\nPincode: {$customer['pincode']}";
    if ($customer['notes']) { $text .= "\nNotes: {$customer['notes']}"; }
    return $text."\n\nPlease share pricing and availability. Thank you.";
}
