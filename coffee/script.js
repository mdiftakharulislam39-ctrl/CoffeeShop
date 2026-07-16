// =============================
// Swiper Initialization (your code)
// =============================
const swiper = new Swiper('.slider-wrapper', {
  loop: true,
  grabCursor: true,
  spaceBetween: 25,
  pagination: {
    el: '.swiper-pagination',
    clickable: true,
    dynamicBullets: true,
  },
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
  breakpoints: {
    0: { slidesPerView: 1 },
    768: { slidesPerView: 2 },
    1024: { slidesPerView: 3 }
  }
});

// =============================
// Login / Logout (Backend Handling)
// =============================

document.addEventListener("DOMContentLoaded", () => {
  const loginBtn = document.getElementById("login-btn");
  const logoutBtn = document.getElementById("logout-btn");
  const userGreeting = document.getElementById("user-greeting");

  function updateLoginUI(loggedIn, username) {
    if (loggedIn) {
      userGreeting.textContent = `Hello, ${username}`;
      loginBtn.style.display = "none";
      logoutBtn.style.display = "inline-block";
    } else {
      userGreeting.textContent = "";
      loginBtn.style.display = "inline-block";
      logoutBtn.style.display = "none";
    }
  }

  // Check login status from backend
  fetch('login_status.php')
    .then(response => response.json())
    .then(data => {
      updateLoginUI(data.logged_in, data.username);
    });

  logoutBtn?.addEventListener("click", () => {
    // Logout by redirecting to logout.php which destroys session
    window.location.href = "logout.php";
  });
});

document.addEventListener("DOMContentLoaded", () => {
  const cartCount = document.getElementById("cart-count");

  function updateCartCount(count) {
    if (cartCount) {
      cartCount.textContent = count;
    }
  }

  // Fetch initial cart count from server (optional)
  fetch('add_to_cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'action=get_cart_count'
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      updateCartCount(data.total_items);
    }
  });

  // Attach add-to-cart event listeners to "Add to Cart" buttons only
  document.querySelectorAll(".add-to-cart").forEach(button => {
    button.addEventListener("click", (event) => {
      event.stopPropagation(); // Prevent event bubbling to parent elements
      const productId = button.getAttribute("data-id");
      const productName = button.getAttribute("data-name");
      const price = parseFloat(button.getAttribute("data-price"));

      fetch('add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${encodeURIComponent(productId)}&name=${encodeURIComponent(productName)}&price=${encodeURIComponent(price)}&qty=1`
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          updateCartCount(data.total_items);
          alert(`${productName} added to cart!`);
        } else {
          if (data.message === 'User not logged in') {
            alert('Please log in to add items to your cart.');
          } else {
            alert('Error: ' + data.message);
          }
        }
      })
      .catch(() => {
        alert('Failed to add to cart.');
      });
    });
  });
});

document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("menu-search");
  const searchButton = document.getElementById("menu-search-button");

  searchButton.addEventListener("click", () => {
    console.log("Search button clicked");
    try {
      const searchTerm = searchInput.value.toLowerCase().trim();
      console.log("Search term:", searchTerm);
      if (!searchTerm) return;

      const menuItems = document.querySelectorAll(".menu-item");
      let foundItem = null;

      menuItems.forEach(item => {
        const name = item.querySelector(".name").textContent.toLowerCase();
        item.style.border = "none"; // Clear previous highlights
        console.log("Checking item:", name);
        if (!foundItem && name.includes(searchTerm)) {
          foundItem = item;
        }
      });

      if (foundItem) {
        const menuSection = document.getElementById("menu");
        if (menuSection) {
          console.log("Scrolling to menu section");
          menuSection.scrollIntoView({ behavior: "smooth", block: "start" });
        }
        console.log("Scrolling to item:", foundItem.id);
        setTimeout(() => {
          foundItem.scrollIntoView({ behavior: "smooth", block: "center" });
          foundItem.style.border = "2px solid orange"; // Highlight matched item
        }, 500); // Delay to allow menu section scroll first
      } else {
        alert("Item not found: " + searchTerm);
      }
    } catch (error) {
      console.error("Error during search:", error);
    }
  });

  searchInput.addEventListener("keydown", (event) => {
    if (event.key === "Enter") {
      event.preventDefault();
      searchButton.click();
    }
  });
});
