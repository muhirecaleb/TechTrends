<?php
/**
 * Admin Dashboard
 * TechTrends Ltd - Kigali City
 */

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';
require_admin_login();

try {
    $statsStmt = $conn->query('SELECT
        (SELECT COUNT(*) FROM `products`) AS total_products,
        (SELECT COUNT(*) FROM `contacts`) AS total_contacts
    ');
    $stats = $statsStmt->fetch();

    $contactsStmt = $conn->prepare('SELECT `name`, `email`, `subject`, `message`, `created_at` FROM `contacts` ORDER BY `created_at` DESC LIMIT 5');
    $contactsStmt->execute();
    $recentContacts = $contactsStmt->fetchAll();

    $productsStmt = $conn->prepare('SELECT `id`, `name`, `category`, `price`, `created_at` FROM `products` ORDER BY `created_at` DESC LIMIT 10');
    $productsStmt->execute();
    $recentProducts = $productsStmt->fetchAll();
} catch (PDOException $e) {
    set_flash_message('error', 'Unable to load dashboard data.');
    $stats = ['total_products' => 0, 'total_contacts' => 0];
    $recentContacts = [];
    $recentProducts = [];
}
$csrf_token = generate_csrf_token();
?>

<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <ul class="admin-nav">
            <li><a href="admin_dashboard.php" class="active">Dashboard Overview</a></li>
            <li><a href="add_product.php">Add New Product</a></li>
            <li><a href="logout.php" style="color: var(--danger);">Sign Out</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="admin-content">
        <h1 style="font-size: 24px; font-weight: 700; color: var(--primary); margin-bottom: 32px;">Dashboard Overview</h1>

        <!-- Stats -->
        <div class="admin-stats">
            <div class="stat-card">
                <h3>Total Products</h3>
                <div class="stat-value"><?php echo escape_output($stats['total_products']); ?></div>
            </div>
            <div class="stat-card">
                <h3>Support Tickets</h3>
                <div class="stat-value"><?php echo escape_output($stats['total_contacts']); ?></div>
            </div>
            <div class="stat-card" style="display: flex; flex-direction: column; justify-content: center;">
                <a href="add_product.php" class="btn btn-primary" style="width: 100%;">+ Add Product</a>
            </div>
        </div>

        <!-- Products Table -->
        <div style="background: var(--bg-white); border: 1px solid var(--border-light); border-radius: var(--radius); margin-bottom: 48px; overflow: hidden;">
            <div style="padding: 20px 24px; border-bottom: 1px solid var(--border-light); background: var(--bg-light);">
                <h2 style="font-size: 16px; font-weight: 600; color: var(--primary);">Inventory Management</h2>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Date Added</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentProducts)): ?>
                            <?php foreach ($recentProducts as $product): ?>
                                <tr>
                                    <td style="font-weight: 500; color: var(--primary);"><?php echo escape_output($product['name']); ?></td>
                                    <td><span style="background: var(--bg-light); padding: 4px 8px; border-radius: 4px; font-size: 13px; border: 1px solid var(--border-light);"><?php echo escape_output($product['category']); ?></span></td>
                                    <td>$<?php echo number_format($product['price'], 2); ?></td>
                                    <td style="color: var(--text-muted); font-size: 14px;"><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                                    <td style="text-align: right;">
                                        <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 13px;">Edit</a>
                                        <form action="delete_product.php" method="POST" style="display:inline; margin-left: 8px;">
                                            <input type="hidden" name="csrf_token" value="<?php echo escape_output($csrf_token); ?>">
                                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 13px;" onclick="return confirm('Are you sure you want to delete this product?');">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 32px; color: var(--text-muted);">No products found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Contacts -->
        <div style="background: var(--bg-white); border: 1px solid var(--border-light); border-radius: var(--radius); overflow: hidden;">
            <div style="padding: 20px 24px; border-bottom: 1px solid var(--border-light); background: var(--bg-light);">
                <h2 style="font-size: 16px; font-weight: 600; color: var(--primary);">Recent Support Inquiries</h2>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Subject</th>
                            <th>Date Received</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentContacts)): ?>
                            <?php foreach ($recentContacts as $contact): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 500; color: var(--primary);"><?php echo escape_output($contact['name']); ?></div>
                                        <div style="font-size: 13px; color: var(--text-muted);"><?php echo escape_output($contact['email']); ?></div>
                                    </td>
                                    <td><?php echo escape_output($contact['subject']); ?></td>
                                    <td style="color: var(--text-muted); font-size: 14px;"><?php echo date('M d, Y H:i', strtotime($contact['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 32px; color: var(--text-muted);">No messages.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </main>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>