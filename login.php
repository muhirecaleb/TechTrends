<?php
/**
 * Admin Login Page
 * TechTrends Ltd - Kigali City
 */

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';

if (is_admin_logged_in()) {
    header('Location: admin_dashboard.php');
    exit();
}

$username = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        $errors[] = 'Invalid form submission. Please refresh the page and try again.';
    }

    $username = sanitize_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username)) $errors[] = 'Username is required.';
    if (empty($password)) $errors[] = 'Password is required.';

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare('SELECT * FROM `admins` WHERE `username` = :username LIMIT 1');
            $stmt->execute([':username' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                set_flash_message('success', 'Authenticated successfully.');
                header('Location: admin_dashboard.php');
                exit();
            }

            $errors[] = 'Invalid credentials.';
        } catch (PDOException $e) {
            $errors[] = 'System error. Please try again later.';
        }
    }
}

$csrf_token = generate_csrf_token();
?>

<section class="section" style="min-height: calc(100vh - 72px); display: flex; align-items: center; justify-content: center; background-color: var(--bg-light);">
    <div class="container" style="max-width: 480px;">
        
        <div style="text-align: center; margin-bottom: 32px;">
            <h1 style="font-size: 28px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">Admin Portal</h1>
            <p style="color: var(--text-muted); font-size: 15px;">Secure access for authorized personnel only.</p>
        </div>

        <div class="form-container" style="box-shadow: var(--shadow-md);">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul style="margin:0; padding-left: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo escape_output($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo escape_output($csrf_token); ?>">

                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control" value="<?php echo escape_output($username); ?>" required>
                </div>

                <div class="form-group" style="margin-bottom: 32px;">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
            </form>
        </div>
        
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>