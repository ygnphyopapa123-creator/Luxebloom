<?php
session_start();
include 'includes/header.php';
include 'includes/nav.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LuxeBloom - Premium Cosmetics</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="css/styles.css" rel="stylesheet">
</head>
<body>

<!-- Hero Section -->
<section class="lb-hero-section">
  <div class="container">
    <div class="lb-hero-content">
      <div class="lb-hero-text">
        <h1 class="lb-hero-title">LUXE BLOOM</h1>
        <p class="lb-hero-subtitle">Discover the artistry of beauty with our exquisite collection of luxury cosmetics</p>
        <div class="lb-btn-group">
          <a href="store.php" class="lb-btn-primary">Shop Now</a>
          <a href="category.php" class="lb-btn-outline">Explore Collections</a>
        </div>
      </div>
      <div class="lb-hero-image">
        <img src="img/gchero.jpg" alt="LuxeBloom Premium Cosmetics">
      </div>
    </div>
  </div>
</section>

<!-- Featured Categories -->
<section class="lb-categories-section">
  <div class="container">
    <h2 class="lb-section-title">Shop By Category</h2>
    <p class="lb-section-subtitle">Explore our luxurious collections crafted for the modern, sophisticated woman</p>
    
    <div class="row g-4">
      <div class="col-md-4">
        <div class="lb-category-card">
          <div class="lb-category-img-container">
            <img src="img/asskin.jpg" alt="Skincare" class="lb-category-img">
            <div class="lb-category-overlay"></div>
          </div>
          <div class="lb-category-content">
            <h3 class="lb-category-name">Skincare</h3>
            <a href="category.php?cat=skincare" class="lb-shop-now">
              Shop Now <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="lb-category-card">
          <div class="lb-category-img-container">
            <img src="img/OIP.jpg" alt="Makeup" class="lb-category-img">
            <div class="lb-category-overlay"></div>
          </div>
          <div class="lb-category-content">
            <h3 class="lb-category-name">Makeup</h3>
            <a href="category.php?cat=makeup" class="lb-shop-now">
              Shop Now <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="lb-category-card">
          <div class="lb-category-img-container">
            <img src="img/asfra.jpg" alt="Fragrance" class="lb-category-img">
            <div class="lb-category-overlay"></div>
          </div>
          <div class="lb-category-content">
            <h3 class="lb-category-name">Fragrance</h3>
            <a href="category.php?cat=fragrance" class="lb-shop-now">
              Shop Now <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Products -->
<section class="lb-products-section">
  <div class="container">
    <h2 class="lb-section-title">Featured Products</h2>
    <p class="lb-section-subtitle">Discover our best-selling products loved by beauty enthusiasts worldwide</p>
    
    <div class="row g-4">
      <!-- Product 1 -->
      <div class="col-lg-3 col-md-6">
        <div class="lb-product-card">
          <div class="lb-product-img-container">
            <img src="img/medicube1.jpg" alt="Medicube Suncream" class="lb-product-img">
            <span class="lb-product-badge">Bestseller</span>
            <div class="lb-product-actions">
              <button class="lb-action-btn" title="Quick View">
                <i class="fas fa-eye"></i>
              </button>
              <button class="lb-action-btn" title="Add to Wishlist">
                <i class="far fa-heart"></i>
              </button>
            </div>
          </div>
          <div class="lb-product-info">
            <h3 class="lb-product-name">Medicube Suncream</h3>
            <p class="lb-product-price">77,000 MMK</p>
            <form method="POST" action="store.php">
              <input type="hidden" name="product_id" value="101">
              <button type="submit" class="lb-add-to-cart">
                <i class="fas fa-shopping-bag"></i> Quick View
              </button>
            </form>
          </div>
        </div>
      </div>
      
      <!-- Product 2 -->
      <div class="col-lg-3 col-md-6">
        <div class="lb-product-card">
          <div class="lb-product-img-container">
            <img src="img/collagen.jpg" alt="Collagen Jelly Cream" class="lb-product-img">
            <span class="lb-product-badge">New</span>
            <div class="lb-product-actions">
              <button class="lb-action-btn" title="Quick View">
                <i class="fas fa-eye"></i>
              </button>
              <button class="lb-action-btn" title="Add to Wishlist">
                <i class="far fa-heart"></i>
              </button>
            </div>
          </div>
          <div class="lb-product-info">
            <h3 class="lb-product-name">Collagen Jelly Cream</h3>
            <p class="lb-product-price">75,000 MMK</p>
            <form method="POST" action="store.php">
              <input type="hidden" name="product_id" value="102">
              <button type="submit" class="lb-add-to-cart">
                <i class="fas fa-shopping-bag"></i> Quick View
              </button>
            </form>
          </div>
        </div>
      </div>
      
      <!-- Product 3 -->
      <div class="col-lg-3 col-md-6">
        <div class="lb-product-card">
          <div class="lb-product-img-container">
            <img src="img/cushion.jpg" alt="Rom&nD Cushion" class="lb-product-img">
            <span class="lb-product-badge">Sale</span>
            <div class="lb-product-actions">
              <button class="lb-action-btn" title="Quick View">
                <i class="fas fa-eye"></i>
              </button>
              <button class="lb-action-btn" title="Add to Wishlist">
                <i class="far fa-heart"></i>
              </button>
            </div>
          </div>
          <div class="lb-product-info">
            <h3 class="lb-product-name">Rom&nD Cushion</h3>
            <p class="lb-product-price">35,000 MMK</p>
            <form method="POST" action="store.php">
              <input type="hidden" name="product_id" value="103">
              <button type="submit" class="lb-add-to-cart">
                <i class="fas fa-shopping-bag"></i> Quick View
              </button>
            </form>
          </div>
        </div>
      </div>
      
      <!-- Product 4 -->
      <div class="col-lg-3 col-md-6">
        <div class="lb-product-card">
          <div class="lb-product-img-container">
            <img src="img/tirtir.jpg" alt="Tir Tir Cushion" class="lb-product-img">
            <div class="lb-product-actions">
              <button class="lb-action-btn" title="Quick View">
                <i class="fas fa-eye"></i>
              </button>
              <button class="lb-action-btn" title="Add to Wishlist">
                <i class="far fa-heart"></i>
              </button>
            </div>
          </div>
          <div class="lb-product-info">
            <h3 class="lb-product-name">Tir Tir Cushion</h3>
            <p class="lb-product-price">38,000 MMK</p>
            <form method="POST" action="store.php">
              <input type="hidden" name="product_id" value="104">
              <button type="submit" class="lb-add-to-cart">
                <i class="fas fa-shopping-bag"></i> Quick View
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Newsletter Section -->
<section class="lb-newsletter-section">
  <div class="container">
    <div class="lb-newsletter-content">
      <div class="lb-newsletter-text">
        <h2 class="lb-newsletter-title">Stay in the Glow</h2>
        <p class="lb-newsletter-subtitle">Subscribe to receive exclusive beauty insights and special offers</p>
        
        <div class="lb-newsletter-benefits">
          <div class="lb-benefit-item">
            <i class="fas fa-gift"></i>
            <span>First access to new product launches</span>
          </div>
          <div class="lb-benefit-item">
            <i class="fas fa-percent"></i>
            <span>Members-only discounts and promotions</span>
          </div>
          <div class="lb-benefit-item">
            <i class="fas fa-star"></i>
            <span>Expert beauty tips and tutorials</span>
          </div>
        </div>
        
        <form class="lb-newsletter-form">
          <div class="input-group">
            <input type="email" class="form-control" placeholder="Your email address" required>
            <button type="submit" class="btn btn-primary">Subscribe Now</button>
          </div>
        </form>
        
        <p class="lb-newsletter-note">We respect your privacy. Unsubscribe at any time.</p>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="js/script.js"></script>
</body>
</html>