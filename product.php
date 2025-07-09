<?php
include 'includes/db.php';
include 'includes/header.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$product_id) {
    header('Location: category.php');
    exit;
}

// Get product details
$stmt = $conn->prepare("SELECT p.*, c.name as category_name 
                        FROM products p 
                        LEFT JOIN categories c ON p.category_id = c.id 
                        WHERE p.id = ?");
$stmt->bind_param('i', $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header('Location: category.php');
    exit;
}

// Get related products
$related_stmt = $conn->prepare("SELECT p.*, c.name as category_name 
                               FROM products p 
                               LEFT JOIN categories c ON p.category_id = c.id 
                               WHERE p.category_id = ? AND p.id != ? 
                               ORDER BY p.id DESC LIMIT 4");
$related_stmt->bind_param('ii', $product['category_id'], $product_id);
$related_stmt->execute();
$related_products = $related_stmt->get_result();
?>

<!-- Product Detail Section -->
<main class="main-content">
    <div style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
        <!-- Breadcrumb -->
        <nav style="margin-bottom: 2rem;">
            <a href="index.php" style="color: var(--primary-color); text-decoration: none;">Home</a>
            <span style="margin: 0 0.5rem; color: var(--dark-gray);">/</span>
            <a href="category.php" style="color: var(--primary-color); text-decoration: none;">Categories</a>
            <span style="margin: 0 0.5rem; color: var(--dark-gray);">/</span>
            <a href="category.php?id=<?php echo $product['category_id']; ?>" style="color: var(--primary-color); text-decoration: none;">
                <?php echo htmlspecialchars($product['category_name']); ?>
            </a>
            <span style="margin: 0 0.5rem; color: var(--dark-gray);">/</span>
            <span style="color: var(--dark-gray);"><?php echo htmlspecialchars($product['name']); ?></span>
        </nav>

        <!-- Product Details Grid -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; margin-bottom: 4rem;">
            <!-- Product Image -->
            <div class="product-image-section">
                <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     style="width: 100%; height: 400px; object-fit: cover; border-radius: var(--border-radius-large); box-shadow: var(--shadow-medium);">
            </div>

            <!-- Product Info -->
            <div class="product-info-section">
                <h1 style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--black);">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h1>
                
                <div style="margin-bottom: 1rem;">
                    <span class="category" style="background: var(--gradient-primary); color: white; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem;">
                        <?php echo htmlspecialchars($product['category_name']); ?>
                    </span>
                </div>

                <div class="price" style="font-size: 2.5rem; font-weight: 800; color: var(--accent-color); margin-bottom: 2rem;">
                    $<?php echo number_format($product['price'], 2); ?>
                </div>

                <div style="margin-bottom: 2rem;">
                    <p style="color: var(--dark-gray); line-height: 1.7; font-size: 1.1rem;">
                        <?php echo htmlspecialchars($product['description'] ?? 'No description available.'); ?>
                    </p>
                </div>

                <!-- Product Actions -->
                <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                    <button class="btn btn-primary" style="flex: 1; padding: 1rem 2rem; font-size: 1.1rem;">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                    <button class="btn" style="flex: 1; padding: 1rem 2rem; font-size: 1.1rem; background: var(--light-gray); color: var(--black);">
                        <i class="fas fa-heart"></i> Wishlist
                    </button>
                </div>

                <!-- Product Features -->
                <div style="background: var(--light-gray); padding: 2rem; border-radius: var(--border-radius); margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1rem;">Product Features</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <i class="fas fa-check" style="color: var(--success-color);"></i>
                            High-quality materials
                        </li>
                        <li style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <i class="fas fa-check" style="color: var(--success-color);"></i>
                            Fast shipping available
                        </li>
                        <li style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <i class="fas fa-check" style="color: var(--success-color);"></i>
                            30-day return policy
                        </li>
                        <li style="display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-check" style="color: var(--success-color);"></i>
                            Customer support
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if ($related_products->num_rows > 0): ?>
            <section style="margin-top: 4rem;">
                <h2 class="section-title">Related Products</h2>
                <div class="featured-products">
                    <?php while ($related = $related_products->fetch_assoc()): ?>
                        <div class="product-card fade-in-up">
                            <img src="uploads/<?php echo htmlspecialchars($related['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($related['name']); ?>">
                            <h3><?php echo htmlspecialchars($related['name']); ?></h3>
                            <div class="category"><?php echo htmlspecialchars($related['category_name']); ?></div>
                            <div class="price">$<?php echo number_format($related['price'], 2); ?></div>
                            <a href="product.php?id=<?php echo $related['id']; ?>" class="btn">View Details</a>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</main>

<style>
.product-image-section img {
    transition: transform 0.3s ease;
}

.product-image-section img:hover {
    transform: scale(1.02);
}

.product-info-section h1 {
    color: var(--black);
    font-weight: 700;
}

.product-info-section .price {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--accent-color);
}

@media (max-width: 768px) {
    .main-content > div:first-child {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .product-info-section h1 {
        font-size: 2rem;
    }
    
    .product-info-section .price {
        font-size: 2rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?> 