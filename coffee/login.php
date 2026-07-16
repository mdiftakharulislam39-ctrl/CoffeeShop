<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'config.php'; // DB connection

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // fetch user
    $stmt = $mysqli->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    if ($stmt === false) {
        die("Prepare failed: " . $mysqli->error);
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            // ✅ login success
            $_SESSION['username'] = $row['username'];

            // clear cart on login (optional)
            // $_SESSION['cart'] = [];

            header("Location: index.php"); // redirect to home
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
</head>
<body>
  <h2>Login</h2>
  <?php if ($error): ?>
    <p style="color:red;"><?=htmlspecialchars($error)?></p>
  <?php endif; ?>
  <form method="POST" action="login.php">
    <label>Username:</label><br>
    <input type="text" name="username" required><br>
    <label>Password:</label><br>
    <input type="password" name="password" required><br>
    <button type="submit">Login</button>
  </form>
  <p>Don't have an account? <a href="signup.php">Signup</a></p>
</body>
</html>
