<?php
/**
 * Delete Product Script
 * TechTrends Ltd - Kigali City
 */

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';
require_admin_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        set_flash_message('error', 'Invalid request.');
        header('Location: admin_dashboard.php');
        exit();
    }

    $id = $_POST['id'] ?? null;

    if ($id && is_numeric($id)) {
        try {
            $stmt = $conn->prepare('DELETE FROM `products` WHERE id = :id');
            $stmt->execute([':id' => $id]);
            set_flash_message('success', 'Product deleted successfully.');
        } catch (PDOException $e) {
            set_flash_message('error', 'Unable to delete product.');
        }
    } else {
        set_flash_message('error', 'Invalid product ID.');
    }
}

header('Location: admin_dashboard.php');
exit();
