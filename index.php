<?php
include 'includes/db.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <h1>Discover Amazing Tech Products</h1>
    <p>Explore our curated collection of premium smartphones, laptops, tablets, and smart home devices. Find the perfect tech companion for your lifestyle.</p>
    <a href="category.php" class="cta-button">Shop Now</a>
</section>

<main class="main-content">
    <!-- Categories Section -->
    <section>
        <h2 class="section-title">Shop by Category</h2>
        <div class="categories">
            <?php
            $sql = "SELECT * FROM categories LIMIT 7";
            $result = $conn->query($sql);
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="category-card fade-in-up" onclick="window.location.href=\'category.php?id=' . $row['id'] . '\'">';
                    echo '<img src="assets/images/category-' . strtolower(str_replace(' ', '-', $row['name'])) . '.png" alt="' . htmlspecialchars($row['name']) . '">';
                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                    echo '<p>Explore our ' . strtolower(htmlspecialchars($row['name'])) . ' collection</p>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section>
        <h2 class="section-title">Featured Products</h2>
        <div class="featured-products">
            <?php
            $sql = "SELECT p.*, c.name as category_name FROM products p 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    WHERE p.featured = 1 
                    ORDER BY p.id DESC LIMIT 6";
            $result = $conn->query($sql);
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="product-card fade-in-up">';
                    echo '<img src="uploads/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '">';
                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                    echo '<div class="category">' . htmlspecialchars($row['category_name']) . '</div>';
                    echo '<div class="price">$' . number_format($row['price'], 2) . '</div>';
                    echo '<a href="product.php?id=' . $row['id'] . '" class="btn">View Details</a>';
                    echo '</div>';
                }
            } else {
                echo '<p style="text-align: center; grid-column: 1 / -1; color: #7f8c8d;">No featured products available at the moment.</p>';
            }
            ?>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter">
        <h2>Stay Updated</h2>
        <p>Subscribe to our newsletter for exclusive deals, new product announcements, and tech tips!</p>
        <form class="newsletter-form" action="/subscribe.php" method="POST">
            <input type="email" name="email" placeholder="Enter your email address" required>
            <button type="submit">Subscribe</button>
        </form>
    </section>

    <!-- Why Choose Us Section -->
    <section class="features-section">
        <h2 class="section-title">Why Choose TechStore?</h2>
        <div class="features-grid">
            <div class="feature-card fade-in-up">
                <i class="fas fa-shipping-fast"></i>
                <h3>Fast Shipping</h3>
                <p>Free shipping on orders over $50. Get your products delivered within 2-3 business days with our premium delivery service.</p>
            </div>
            <div class="feature-card fade-in-up">
                <i class="fas fa-shield-alt"></i>
                <h3>Secure Shopping</h3>
                <p>Your data is protected with industry-standard SSL encryption and secure payment processing for complete peace of mind.</p>
            </div>
            <div class="feature-card fade-in-up">
                <i class="fas fa-headset"></i>
                <h3>24/7 Support</h3>
                <p>Our dedicated customer support team is available round the clock to help you with any questions or concerns.</p>
            </div>
            <div class="feature-card fade-in-up">
                <i class="fas fa-medal"></i>
                <h3>Quality Guarantee</h3>
                <p>All our products come with a comprehensive warranty and 30-day money-back guarantee for your satisfaction.</p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?> 