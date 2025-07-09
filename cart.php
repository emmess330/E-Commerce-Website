<?php
include 'includes/header.php';
?>

<main class="main-content">
    <div style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
        <h1 class="section-title">Shopping Cart</h1>
        
        <div style="text-align: center; padding: 4rem; color: var(--dark-gray);">
            <i class="fas fa-shopping-cart" style="font-size: 4rem; margin-bottom: 2rem; opacity: 0.5;"></i>
            <h2>Your cart is empty</h2>
            <p>Start shopping to add items to your cart!</p>
            <a href="category.php" class="btn btn-primary" style="margin-top: 2rem;">
                <i class="fas fa-shopping-bag"></i> Start Shopping
            </a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?> 