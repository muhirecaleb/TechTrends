<?php
/**
 * Frontend Products Page
 * TechTrends Ltd - Kigali City
 */

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';

$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitize_input($_GET['category']) : '';

$query = "SELECT * FROM `products` WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (`name` LIKE :search OR `description` LIKE :search_desc)";
    $params[':search'] = '%' . $search . '%';
    $params[':search_desc'] = '%' . $search . '%';
}

if (!empty($category)) {
    $query .= " AND `category` = :category";
    $params[':category'] = $category;
}

$query .= " ORDER BY `id` DESC";

try {
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
    
    $cat_stmt = $conn->prepare("SELECT DISTINCT `category` FROM `products` WHERE `category` != ''");
    $cat_stmt->execute();
    $categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $products = [];
    $categories = [];
    $error_message = "Error loading products from the database.";
}
?>

<!-- Hero Section -->
<section class="hero-simple">
    <div class="container">
        <h1>Our Hardware Catalog</h1>
        <p>Explore our premium collection of innovative and certified tech gadgets available in Kigali.</p>
    </div>
</section>

<!-- Products Catalog -->
<section class="section">
    <div class="container">
        
        <!-- Filter Bar -->
        <div style="background: var(--bg-light); border: 1px solid var(--border-light); padding: 24px; border-radius: var(--radius); margin-bottom: 48px;">
            <form action="products.php" method="GET" style="display: flex; gap: 16px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 250px;">
                    <label for="search" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-muted); margin-bottom: 8px; text-transform: uppercase;">Search Products</label>
                    <input type="text" id="search" name="search" value="<?php echo escape_output($search); ?>" placeholder="e.g. MacBook Pro" class="form-control">
                </div>
                
                <div style="width: 250px;">
                    <label for="category" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-muted); margin-bottom: 8px; text-transform: uppercase;">Category</label>
                    <select id="category" name="category" class="form-control" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo escape_output($cat); ?>" <?php echo ($category === $cat) ? 'selected' : ''; ?>>
                                <?php echo escape_output($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div style="display: flex; align-items: flex-end; gap: 12px;">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <?php if (!empty($search) || !empty($category)): ?>
                        <a href="products.php" class="btn btn-outline">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo escape_output($error_message); ?></div>
        <?php endif; ?>

        <?php if (count($products) > 0): ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <img src="<?php echo escape_output($product['image']); ?>" alt="<?php echo escape_output($product['name']); ?>" class="product-image">
                        <div class="product-content">
                            <span class="product-category"><?php echo escape_output($product['category']); ?></span>
                            <h3 class="product-title"><?php echo escape_output($product['name']); ?></h3>
                            <p class="product-desc"><?php echo escape_output($product['description']); ?></p>
                            <div class="product-footer">
                                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                                <a href="contact.php?interest=<?php echo urlencode('Inquiry about ' . $product['name']); ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 13px;">Inquire</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 64px 0;">
                <p style="font-size: 18px; color: var(--text-muted); margin-bottom: 24px;">No products found matching your criteria.</p>
                <a href="products.php" class="btn btn-primary">View All Products</a>
            </div>
        <?php endif; ?>
        
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
