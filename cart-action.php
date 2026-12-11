<?php
require 'functions/helpers.php';
// Add / update / remove cart lines. Works with plain form posts and with fetch() (JSON).
$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
$reply = function (array $data, string $redirect) use ($wantsJson): never {
    if ($wantsJson) { header('Content-Type: application/json'); echo json_encode($data); exit; }
    header('Location: '.$redirect); exit;
};
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfValid($_POST['csrf'] ?? null)) {
    http_response_code(400);
    $reply(['ok' => false, 'message' => 'Please refresh the page and try again.'], 'cart.php');
}
$action = $_POST['action'] ?? '';
$qty = max(1, min(CART_MAX_QTY, (int) ($_POST['qty'] ?? 1)));
$key = is_string($_POST['key'] ?? null) ? $_POST['key'] : '';
$redirect = 'cart.php';
if ($action === 'add') {
    $product = findBy($products, 'id', (int) ($_POST['product_id'] ?? 0));
    if (!$product) { http_response_code(404); $reply(['ok' => false, 'message' => 'Product not found.'], 'cart.php'); }
    cartAdd($product, is_array($_POST['options'] ?? null) ? $_POST['options'] : [], $qty);
    $redirect = ($_POST['go'] ?? '') === 'back' && !empty($_SERVER['HTTP_REFERER']) && str_starts_with($_SERVER['HTTP_REFERER'], $site['url']) ? $_SERVER['HTTP_REFERER'] : 'cart.php';
} elseif ($action === 'set') { cartSet($key, $qty);
} elseif ($action === 'remove') { cartRemove($key);
} elseif ($action === 'clear') { cartClear(); }
$reply(['ok' => true, 'count' => cartCount(), 'name' => $product['name'] ?? ''], $redirect);
