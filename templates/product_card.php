<?php
// Usage: include this file and provide $product array
?>
<div class="product-card">
    <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
    <div class="price">$<?php echo number_format($product['price'], 2); ?></div>
    <a href="product.php?id=<?php echo $product['id']; ?>">View Details</a>
</div> 