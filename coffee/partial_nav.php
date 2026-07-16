<?php
// partial_nav.php
// expects session started (config.php already starts session)
?>
<header>
  <nav class="navbar section-content">
    <a href="index.php" class="nav-logo">
      <h2 class="logo-text">☕ Vibe n’ Brew</h2>
    </a>
    <ul class="nav-menu">
      <button id="menu-close-button" class="fas fa-times"></button>
      <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
      <li class="nav-item"><a href="index.php#about" class="nav-link">About</a></li>
      <li class="nav-item"><a href="index.php#menu" class="nav-link">Menu</a></li>
      <li class="nav-item"><a href="index.php#testimonials" class="nav-link">Testimonials</a></li>
      <li class="nav-item"><a href="index.php#contact" class="nav-link">Contact</a></li>
    </ul>

    <div class="nav-right">
      <!-- Cart count from session -->
      <a href="cart.php" class="cart-link">
        Cart (
        <?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0 ?>
        )
      </a>

      <!-- Auth section -->
      <?php if (!empty($_SESSION['username'])): ?>
        <span class="nav-greet">Hello, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a class="auth-link" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="auth-link" href="login.php">Login</a>
        <a class="auth-link" href="signup.php">Sign Up</a>
      <?php endif; ?>

      <button id="menu-open-button" class="fas fa-bars"></button>
    </div>
  </nav>
</header>
