<?php
/**
 * Frontend Contact Page
 * TechTrends Ltd - Kigali City
 */

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';

$name = '';
$email = '';
$subject = '';
$message = '';
$interest = isset($_GET['interest']) ? sanitize_input($_GET['interest']) : '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        $errors[] = 'Invalid form submission. Please try again.';
    }

    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    if (empty($name)) $errors[] = 'Name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (empty($subject)) $errors[] = 'Subject is required.';
    if (empty($message) || strlen($message) < 10) $errors[] = 'Message must be at least 10 characters.';

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO `contacts` (`name`, `email`, `subject`, `message`) VALUES (:name, :email, :subject, :message)");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':subject' => $subject,
                ':message' => $message,
            ]);

            set_flash_message('success', 'Your message was sent successfully. We will contact you soon.');
            header('Location: contact.php');
            exit();
        } catch (PDOException $e) {
            $errors[] = 'Failed to send message. Please try again later.';
        }
    }
}

$csrf_token = generate_csrf_token();
?>

<section class="hero-simple">
    <div class="container">
        <h1>Contact Support</h1>
        <p>Our dedicated enterprise and consumer support team is here to assist you.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 64px;">
            
            <!-- Contact Information -->
            <div>
                <h2 style="font-size: 24px; font-weight: 700; margin-bottom: 24px; color: var(--primary);">Get in Touch</h2>
                <p style="color: var(--text-muted); margin-bottom: 40px;">Reach out directly to our Kigali team for product inquiries, order assistance, and premium tech support.</p>
                
                <div style="display: flex; flex-direction: column; gap: 32px; margin-bottom: 48px;">
                    <div style="display: flex; gap: 16px;">
                        <div style="font-size: 24px;">📍</div>
                        <div>
                            <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 4px;">Head Office</h4>
                            <p style="color: var(--text-muted);">Kigali Heights, Floor 3<br>KG 7 Ave, Kigali City, Rwanda</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 16px;">
                        <div style="font-size: 24px;">📞</div>
                        <div>
                            <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 4px;">Phone Support</h4>
                            <p style="color: var(--text-muted);">+250 788 123 456<br>Mon-Fri, 9am - 6pm</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 16px;">
                        <div style="font-size: 24px;">✉️</div>
                        <div>
                            <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 4px;">Email Support</h4>
                            <p style="color: var(--text-muted);">info@techtrends.rw<br>support@techtrends.rw</p>
                        </div>
                    </div>
                </div>

                <div style="background: var(--bg-light); padding: 16px; border-radius: var(--radius); border: 1px solid var(--border-light);">
                    <iframe 
                        width="100%" 
                        height="250" 
                        style="border:0; border-radius: 4px;" 
                        loading="lazy" 
                        allowfullscreen 
                        src="https://maps.google.com/maps?q=Kigali%20Heights,%20KG%207%20Ave,%20Kigali,%20Rwanda&t=&z=14&ie=UTF8&iwloc=&output=embed">
                    </iframe>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                <div class="form-container">
                    <h3 style="font-size: 20px; font-weight: 600; margin-bottom: 24px; color: var(--primary);">Send a Message</h3>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul style="margin: 0; padding-left: 20px;">
                                <?php foreach ($errors as $err): ?>
                                    <li><?php echo escape_output($err); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="contact.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo escape_output($csrf_token); ?>">
                        
                        <div class="form-group">
                            <label class="form-label" for="name">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?php echo escape_output($name); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Business Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo escape_output($email); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" class="form-control" value="<?php echo escape_output($subject ?: ($interest ?: '')); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="message">How can we help?</label>
                            <textarea id="message" name="message" class="form-control" required><?php echo escape_output($message); ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Inquiry</button>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>