<?php
require 'config.php';

// Removed session_start() here because config.php already starts session

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get user ID from username
$stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
if ($stmt === false) {
    die("Prepare failed: " . $mysqli->error . " SQL: " . $mysqli->error_list[0]['error']);
}
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $user_id = $row['id'];
} else {
    echo "User not found.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // handle remove
    if (isset($_POST['remove_id'])) {
        $remove = $_POST['remove_id'];
        $stmt = $mysqli->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
        if ($stmt === false) {
            die("Prepare failed: " . $mysqli->error);
        }
        $stmt->bind_param("is", $user_id, $remove);
        $stmt->execute();
        header('Location: cart.php');
        exit;
    }
    // handle update
    if (isset($_POST['update'])) {
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'qty_') === 0) {
                $product_id = substr($key, 4);
                $qty = intval($value);
                if ($qty <= 0) {
                    $stmt = $mysqli->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
                    if ($stmt === false) {
                        die("Prepare failed: " . $mysqli->error);
                    }
                    $stmt->bind_param("is", $user_id, $product_id);
                    $stmt->execute();
                } else {
                    $stmt = $mysqli->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
                    if ($stmt === false) {
                        die("Prepare failed: " . $mysqli->error);
                    }
                    $stmt->bind_param("iis", $qty, $user_id, $product_id);
                    $stmt->execute();
                }
            }
        }
        header('Location: cart.php');
        exit;
    }
}

// Fetch cart items for user
$stmt = $mysqli->prepare("SELECT product_id, product_name, price, quantity FROM cart_items WHERE user_id = ?");
if ($stmt === false) {
    die("Prepare failed: " . $mysqli->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart = [];
$total = 0;
while ($row = $result->fetch_assoc()) {
    $cart[] = $row;
    $total += $row['price'] * $row['quantity'];
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cart</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'partial_nav.php'; ?>
  <main class="section-content">
    <h2>Shopping Cart</h2>
    <?php if (empty($cart)): ?>
      <p>Your cart is empty. <a href="index.php#menu">Go to menu</a></p>
    <?php else: ?>
      <form method="post" action="cart.php">
        <table class="cart-table">
          <thead>
            <tr><th>Item</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>
          </thead>
          <tbody>
            <?php foreach ($cart as $it): ?>
              <tr>
                <td><?=htmlspecialchars($it['product_name'])?></td>
                <td><?=number_format($it['price'], 2)?></td>
                <td>
                  <input type="number" name="qty_<?=htmlspecialchars($it['product_id'])?>" value="<?=intval($it['quantity'])?>" min="1">
                </td>
                <td><?=number_format($it['price'] * $it['quantity'], 2)?></td>
                <td>
                  <button type="submit" name="remove_id" value="<?=htmlspecialchars($it['product_id'])?>">Remove</button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <div class="cart-actions">
          <button type="submit" name="update">Update Cart</button>
        </div>
      </form>
      <div class="cart-total">
        <h3>Total: <?=number_format($total, 2)?></h3>
      </div>
      <div class="order-button-container">
        <button onclick="alert('the order is done');">Order</button>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
