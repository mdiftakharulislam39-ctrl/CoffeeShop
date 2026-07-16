<?php
require 'config.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vibe n’ Brew</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<?php include 'partial_nav.php'; ?>
<main>
  <!-- HERO SECTION -->
  <section class="hero-section">
    <div class="section-content">
      <div class="hero-details">
        <h2 class="title">Brewing Coffee, Brewing Connections</h2>
        <h3 class="subtitle">Start Your Day <br> The Vibe n’ Brew Way!</h3>
        <p class="description">Vibe n’ Brew — Where Each Brew Tells <br> A Story & Every Sip Feels Like a Hug.</p>

      </div>
      <div class="hero-image-wrapper">
        <img src="images/coffeemug.png" alt="Wallpaper" class="hero-image">
      </div>
    </div>
  </section>

  <!-- ABOUT SECTION -->
  <section class="about-section" id="about">
    <div class="section-content">
      <div class="about-image-wrapper">
        <img src="images/About Us.jpg" alt="About Us" class="about-image">
      </div>
      <div class="about-details">
        <h2 class="section-title">About Us</h2>
        <p class="text">At Coffee House in Shanta Tower Rooftop, Dhaka, We Pride Ourselves on Being the Go-to Destination for Coffee Lovers and Conversation Seekers Alike. We’re Dedicated to Providing an Exceptional Coffee Experience In a Cozy & Inviting Atmosphere, Where Guests Can Relax, Unwind, & Enjoy Every Moment In Comfort</p>
        <div class="social-link-list">
          <a href="https://www.instagram.com/" class="social-link" target="_blank"><i class="fa-brands fa-instagram"></i></a>
          <a href="https://www.facebook.com/" class="social-link" target="_blank"><i class="fa-brands fa-facebook"></i></a>
          <a href="https://twitter.com/" class="social-link" target="_blank"><i class="fa-brands fa-twitter"></i></a>
        </div>
      </div>
    </div>
  </section>

  <!-- MENU SECTION -->
  <section class="menu-section" id="menu">
    <h2 class="section-title">Our Menu</h2>
    <div class="section-content">
      <div class="search-container">
        <input type="text" id="menu-search" placeholder="Search menu items...">
        <button id="menu-search-button">Search</button>
      </div>
      <?php
      // Define menu items array
      $menu_items = [
          [
              'id' => 'hot_beverages',
              'image' => 'images/HotCoffee.png',
              'name' => 'Hot Beverages',
              'description' => 'Wide range of Steaming hot coffee to make you fresh and light.',
              'price' => 3.50
          ],
          [
              'id' => 'cold_beverages',
              'image' => 'images/Refreshment.png',
              'name' => 'Cold Beverages',
              'description' => 'Creamy and frothy cold coffee to make you cool',
              'price' => 4.00
          ],
          [
              'id' => 'refreshment',
              'image' => 'images/ColdCoffee.png',
              'name' => 'Refreshment',
              'description' => 'Fruit and icy refreshing drink to make feel refresh',
              'price' => 3.00
          ],
          [
              'id' => 'special_combos',
              'image' => 'images/SpecialCombo.png',
              'name' => 'Special Combos',
              'description' => 'Your favourite eating and drinking combinations.',
              'price' => 7.00
          ],
          [
              'id' => 'dessert',
              'image' => 'images/Dessert.png',
              'name' => 'Dessert',
              'description' => 'Satiate your palate and take you on a culinary treat',
              'price' => 5.00
          ],
          [
              'id' => 'burger_french_fries',
              'image' => 'images/BurgerFrenchfries.png',
              'name' => 'Burger & French Fries',
              'description' => 'Quick bites to satisfy your small size hunger',
              'price' => 6.00
          ],
      ];
      ?>
      <ul class="menu-list">
        <?php foreach ($menu_items as $item): ?>
          <li id="<?=htmlspecialchars($item['id'])?>" class="menu-item">
            <img src="<?=htmlspecialchars($item['image'])?>" alt="<?=htmlspecialchars($item['name'])?>" class="menu-image">
            <h3 class="name"><?=htmlspecialchars($item['name'])?></h3>
            <p class="text"><?=htmlspecialchars($item['description'])?></p>
            <p class="price">$<?=number_format($item['price'], 2)?></p>
            <button class="add-to-cart add"  data-id="<?=htmlspecialchars($item['id'])?>" data-name="<?=htmlspecialchars($item['name'])?>" data-price="<?=htmlspecialchars($item['price'])?>">Add to Cart</button>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- TESTIMONIAL SECTION -->
  <section class="testimonials-section" id="testimonials">
    <h2 class="section-title">Testimonials</h2>
    <div class="section-content">
      <div class="slider-container swiper">
        <div class="slider-wrapper">
          <ul class="testimonials-list swiper-wrapper">
            <li class="testimonial swiper-slide">
              <img src="images/Girly1.jpg" alt="User" class="user-image"> 
              <h3 class="name">Jenin</h3>
              <i class="feedback">"Loved the Vibe and Dessert is Top-Notch!"</i>
            </li>
            <li class="testimonial swiper-slide">
              <img src="images/Boyy1.jpg" alt="User" class="user-image"> 
              <h3 class="name">Jungkook</h3>
              <i class="feedback">"Loved the Combo. Gonna Try again!"</i>
            </li>
            <li class="testimonial swiper-slide">
              <img src="images/Boyy2.jpg" alt="User" class="user-image"> 
              <h3 class="name">Bayazid</h3>
              <i class="feedback">"Fan of their Cold Coffee"</i>
            </li>
            <li class="testimonial swiper-slide">
              <img src="images/Girly2.jpg" alt="User" class="user-image"> 
              <h3 class="name">Stella</h3>
              <i class="feedback">"Excellent quality of the Coffee! Fresh beans. Highly recommend"</i>
            </li>
            <li class="testimonial swiper-slide">
              <img src="images/Boyy3.jpg" alt="User" class="user-image"> 
              <h3 class="name">Raihan</h3>
              <i class="feedback">"Best Place for chiling and the food is very good."</i>
            </li>
          </ul>
          <div class="swiper-pagination"></div>
          <div class="swiper-slide-button swiper-button-prev"></div>
          <div class="swiper-slide-button swiper-button-next"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTACT SECTION -->
  <section class="contact-section" id="contact">
    <h2 class="section-title">Contact Us</h2>
    <div class="section-content">
      <ul class="contact-info-list">
        <li class="contact-info">
          <i class="fa-solid fa-location-crosshairs"></i>
          <p>Shanta Tower , Rooftop, Tejgaon, Dhaka</p>
        </li>
        <li class="contact-info">
          <i class="fa-regular fa-envelope"></i>
          <p>info@Vibe n’ Brew </p>
        </li>
        <li class="contact-info">
          <i class="fa-regular fa-phone"></i>
          <p>01643567189</p>
        </li>
        <li class="contact-info">
          <i class="fa-regular fa-clock"></i>
          <p>Saturday - Thursday: 9:00 AM - 5:00 PM</p>
        </li>
        <li class="contact-info">
          <i class="fa-regular fa-clock"></i>
          <p>Friday: 10:00 AM - 3:00 PM</p>
        </li>
        <li class="contact-info">
          <i class="fa-regular fa-clock"></i>
          <p>Sunday: Closed</p>
        </li>
        <li class="contact-info">
          <i class="fa-solid fa-globe"></i>
          <p>www.Vibe n’ Brew.com</p>
        </li>
      </ul>
      <form action="#" class="contact-form">
        <input type="text" placeholder="Your name" class="form-input" required>
        <input type="email" placeholder="Your email" class="form-input" required>
        <textarea placeholder="Your message" class="form-input" required></textarea>
        <button class="submit-button">Submit</button>
      </form>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer-section">
    <div class="section-content">
      <p class="copyright-text">© 2025 Coffee Shop</p>
      <div class="social-link-list">
        <a href="https://www.instagram.com/" class="social-link" target="_blank"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://www.facebook.com/" class="social-link" target="_blank"><i class="fa-brands fa-facebook"></i></a>
        <a href="#" class="social-link"><i class="fa-brands fa-twitter"></i></a>
      </div>
      <p class="policy-text">
        <a href="#" class="policy-link">Privacy policy</a>
        <span class="separator">•</span>
        <a href="https://twitter.com/" class="policy-link" target="_blank">Refund policy</a> 
      </p>
    </div>
  </footer>  

</main>

<!-- Swiper Script -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!-- Custom JS -->
<script src="script.js"></script>
</body>
</html>
