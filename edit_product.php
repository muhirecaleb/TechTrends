<?php
/**
 * Edit Product Page for Admin
 * TechTrends Ltd - Kigali City
 */

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';
require_admin_login();

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    set_flash_message('error', 'Invalid product ID.');
    header('Location: admin_dashboard.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        $errors[] = 'Invalid form submission. Please try again.';
    }

    $name = sanitize_input($_POST['name'] ?? '');
    $category = sanitize_input($_POST['category'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $price = sanitize_input($_POST['price'] ?? '');
    $image = sanitize_input($_POST['image'] ?? '');

    if (empty($name)) $errors[] = 'Product name is required.';
    if (empty($category)) $errors[] = 'Category is required.';
    if (empty($description) || strlen($description) < 20) $errors[] = 'Description must be at least 20 characters.';
    if (empty($price) || !is_numeric($price) || floatval($price) <= 0) $errors[] = 'Enter a valid price.';
    if (empty($image)) $errors[] = 'Image URL is required.';

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare('UPDATE `products` SET `name` = :name, `category` = :category, `description` = :description, `price` = :price, `image` = :image WHERE id = :id');
            $stmt->execute([
                ':name' => $name,
                ':category' => $category,
                ':description' => $description,
                ':price' => number_format((float)$price, 2, '.', ''),
                ':image' => $image,
                ':id' => $id,
            ]);

            set_flash_message('success', 'Product updated successfully.');
            header('Location: admin_dashboard.php');
            exit();
        } catch (PDOException $e) {
            $errors[] = 'Failed to update product. Try again later.';
        }
    }
} else {
    $stmt = $conn->prepare('SELECT * FROM `products` WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();

    if (!$product) {
        set_flash_message('error', 'Product not found.');
        header('Location: admin_dashboard.php');
        exit();
    }

    $name = $product['name'];
    $category = $product['category'];
    $description = $product['description'];
    $price = $product['price'];
    $image = $product['image'];
}

$csrf_token = generate_csrf_token();
?>

<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <ul class="admin-nav">
            <li><a href="admin_dashboard.php">Dashboard Overview</a></li>
            <li><a href="add_product.php">Add New Product</a></li>
            <li><a href="logout.php" style="color: var(--danger);">Sign Out</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="admin-content">
        <div style="margin-bottom: 32px;">
            <a href="admin_dashboard.php" style="font-size: 14px; color: var(--text-muted); display: inline-block; margin-bottom: 8px;">&larr; Back to Dashboard</a>
            <h1 style="font-size: 24px; font-weight: 700; color: var(--primary);">Edit Product</h1>
        </div>

        <div class="form-container" style="max-width: 800px; padding: 32px;">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul style="margin:0; padding-left: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo escape_output($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="edit_product.php?id=<?php echo escape_output($id); ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo escape_output($csrf_token); ?>">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <div class="form-group">
                        <label class="form-label" for="name">Product Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?php echo escape_output($name); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="category">Category</label>
                        <input type="text" id="category" name="category" class="form-control" value="<?php echo escape_output($category); ?>" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <div class="form-group">
                        <label class="form-label" for="price">Price (USD)</label>
                        <input type="text" id="price" name="price" class="form-control" value="<?php echo escape_output($price); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="image">Image URL</label>
                        <input type="url" id="image" name="image" class="form-control" value="<?php echo escape_output($image); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Product Description</label>
                    <textarea id="description" name="description" class="form-control" required><?php echo escape_output($description); ?></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 16px; margin-top: 32px; border-top: 1px solid var(--border-light); padding-top: 24px;">
                    <a href="admin_dashboard.php" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Product</button>
                </div>
            </form>
        </div>
        
    </main>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
