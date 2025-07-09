<?php
include 'includes/db.php';
include 'includes/header.php';

// Get category ID from URL
$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get search and filter parameters
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'name';
$order = $_GET['order'] ?? 'ASC';

// Build the query
$where_conditions = [];
$params = [];

if ($category_id > 0) {
    $where_conditions[] = "p.category_id = ?";
    $params[] = $category_id;
}

if ($search) {
    $where_conditions[] = "p.name LIKE ?";
    $params[] = "%$search%";
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Get total count
$count_sql = "SELECT COUNT(*) as total FROM products p LEFT JOIN categories c ON p.category_id = c.id $where_clause";
$stmt = $conn->prepare($count_sql);
if (!empty($params)) {
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
}
$stmt->execute();
$total_products = $stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_products / $per_page);

// Get products
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        $where_clause 
        ORDER BY p.$sort $order 
        LIMIT $per_page OFFSET $offset";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Get categories for sidebar
$categories = $conn->query("SELECT * FROM categories ORDER BY name");

// Get current category info
$current_category = null;
if ($category_id > 0) {
    $cat_stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $cat_stmt->bind_param('i', $category_id);
    $cat_stmt->execute();
    $current_category = $cat_stmt->get_result()->fetch_assoc();
}
?>

<!-- Hero Section -->
<section class="hero" style="padding: 4rem 2rem; margin-bottom: 3rem;">
    <h1><?php echo $current_category ? htmlspecialchars($current_category['name']) : 'All Products'; ?></h1>
    <p><?php echo $current_category ? 'Explore our ' . strtolower(htmlspecialchars($current_category['name'])) . ' collection' : 'Discover amazing tech products from all categories'; ?></p>
    <?php if ($current_category): ?>
        <p style="margin-top: 1rem; opacity: 0.9;"><?php echo htmlspecialchars($current_category['description'] ?? ''); ?></p>
    <?php endif; ?>
</section>

<main class="main-content">
    <!-- Search and Filter Section -->
    <div class="content-section" style="margin-bottom: 3rem;">
        <form method="GET" class="search-form">
            <div style="display: grid; grid-template-columns: 1fr auto auto; gap: 1rem; align-items: end;">
                <div class="form-group">
                    <label>Search Products</label>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           class="form-control" placeholder="Search products...">
                </div>
                
                <div class="form-group">
                    <label>Sort By</label>
                    <select name="sort" class="form-control">
                        <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name</option>
                        <option value="price" <?php echo $sort === 'price' ? 'selected' : ''; ?>>Price</option>
                        <option value="created_at" <?php echo $sort === 'created_at' ? 'selected' : ''; ?>>Date Added</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Order</label>
                    <select name="order" class="form-control">
                        <option value="ASC" <?php echo $order === 'ASC' ? 'selected' : ''; ?>>Ascending</option>
                        <option value="DESC" <?php echo $order === 'DESC' ? 'selected' : ''; ?>>Descending</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>
    </div>

    <!-- Categories Sidebar and Products Grid -->
    <div style="display: grid; grid-template-columns: 250px 1fr; gap: 3rem;">
        <!-- Categories Sidebar -->
        <aside class="categories-sidebar">
            <div class="content-section">
                <h3>Categories</h3>
                <div class="category-list">
                    <a href="category.php" class="category-item <?php echo $category_id == 0 ? 'active' : ''; ?>">
                        <i class="fas fa-th-large"></i> All Categories
                    </a>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <a href="category.php?id=<?php echo $cat['id']; ?>" 
                           class="category-item <?php echo $category_id == $cat['id'] ? 'active' : ''; ?>">
                            <i class="fas fa-tag"></i> <?php echo htmlspecialchars($cat['name']); ?>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>
        </aside>

        <!-- Products Grid -->
        <div class="products-section">
            <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2><?php echo $current_category ? htmlspecialchars($current_category['name']) : 'All Products'; ?> 
                    (<?php echo $total_products; ?> products)</h2>
            </div>

            <?php if ($products->num_rows > 0): ?>
                <div class="featured-products">
                    <?php while ($product = $products->fetch_assoc()): ?>
                        <div class="product-card fade-in-up">
                            <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="category"><?php echo htmlspecialchars($product['category_name']); ?></div>
                            <div class="price">$<?php echo number_format($product['price'], 2); ?></div>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div style="text-align: center; margin-top: 3rem;">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo urlencode($sort); ?>&order=<?php echo urlencode($order); ?><?php echo $category_id ? '&id=' . $category_id : ''; ?>" 
                               class="btn <?php echo $page == $i ? 'btn-primary' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; color: var(--dark-gray);">
                    <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <h3>No products found</h3>
                    <p>Try adjusting your search criteria or browse all categories.</p>
                    <a href="category.php" class="btn btn-primary" style="margin-top: 1rem;">
                        <i class="fas fa-th-large"></i> Browse All Products
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<style>
.categories-sidebar {
    position: sticky;
    top: 2rem;
    height: fit-content;
}

.category-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.category-item {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 1rem;
    text-decoration: none;
    color: var(--dark-gray);
    border-radius: var(--border-radius);
    transition: var(--transition);
    border: 2px solid transparent;
}

.category-item:hover {
    background: rgba(52, 152, 219, 0.1);
    color: var(--primary-color);
    border-color: var(--primary-color);
}

.category-item.active {
    background: var(--gradient-primary);
    color: white;
    border-color: var(--primary-color);
}

.category-item i {
    width: 20px;
    text-align: center;
}

@media (max-width: 768px) {
    .main-content > div:first-child {
        grid-template-columns: 1fr;
    }
    
    .categories-sidebar {
        position: static;
        order: 2;
    }
    
    .products-section {
        order: 1;
    }
}
</style>

<?php include 'includes/footer.php'; ?> 