<?php
require 'config.php';
session_start();
header('Content-Type: application/json');

// check login
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$username = $_SESSION['username'];

// get user id
$user_stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
$user_stmt->bind_param("s", $username);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
if (!$user_result->num_rows) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit;
}
$user_id = $user_result->fetch_assoc()['id'];

// handle actions
$action = $_POST['action'] ?? 'add';
$id = $_POST['id'] ?? null;
$name = $_POST['name'] ?? null;
$price = floatval($_POST['price'] ?? 0);
$qty = intval($_POST['qty'] ?? 1);

if ($action === 'add') {
    if (!$id || !$name || $price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Missing product data']);
        exit;
    }

    // check existing item
    $check = $mysqli->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
    $check->bind_param("is", $user_id, $id);
    $check->execute();
    $res = $check->get_result();

    if ($row = $res->fetch_assoc()) {
        $new_qty = $row['quantity'] + $qty;
        $update = $mysqli->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $new_qty, $row['id']);
        $update->execute();
    } else {
        $insert = $mysqli->prepare("INSERT INTO cart_items (user_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
        $insert->bind_param("issdi", $user_id, $id, $name, $price, $qty);
        $insert->execute();
    }

    echo json_encode(['success' => true, 'message' => 'Added to cart']);
    exit;
}

if ($action === 'remove') {
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Missing product ID']);
        exit;
    }

    $del = $mysqli->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
    $del->bind_param("is", $user_id, $id);
    $del->execute();

    echo json_encode(['success' => true, 'message' => 'Item removed']);
    exit;
}
?>
