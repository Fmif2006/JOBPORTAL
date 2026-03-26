<?php
require_once 'includes/header.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $success = "Your message has been sent successfully. We will get back to you soon!";
        } else {
            $error = "Oops! Something went wrong. Please try again.";
        }
    }
}
?>

<main class="container">
    <div style="max-width: 900px; margin: 0 auto; padding: 40px 20px;">
        <h2 style="text-align: center; margin-bottom: 20px; font-size: 2.5rem;">Contact Us</h2>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 40px; font-size: 1.1rem;">Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div style="display: flex; gap: 40px; flex-wrap: wrap;">
            <!-- Contact Info -->
            <div style="flex: 1; min-width: 250px; background: var(--bg-light); padding: 30px; border-radius: 12px; border: 1px solid var(--border-color);">
                <h3 style="margin-bottom: 30px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">Get in Touch</h3>
                <div style="margin-bottom: 30px; display: flex; align-items: flex-start; gap: 15px;">
                    <i class="fas fa-map-marker-alt" style="color: var(--primary); font-size: 1.5rem; margin-top: 5px;"></i>
                    <div>
                        <h4 style="margin-bottom: 5px;">Our Office</h4>
                        <p style="color: var(--text-muted); font-size: 0.95rem;">123 Innovation Drive<br>Tech City, TC 10024</p>
                    </div>
                </div>
                <div style="margin-bottom: 30px; display: flex; align-items: flex-start; gap: 15px;">
                    <i class="fas fa-envelope" style="color: var(--primary); font-size: 1.5rem; margin-top: 5px;"></i>
                    <div>
                        <h4 style="margin-bottom: 5px;">Email Us</h4>
                        <p style="color: var(--text-muted); font-size: 0.95rem;">support@jobportal.com<br>info@jobportal.com</p>
                    </div>
                </div>
                <div style="margin-bottom: 20px; display: flex; align-items: flex-start; gap: 15px;">
                    <i class="fas fa-phone-alt" style="color: var(--primary); font-size: 1.5rem; margin-top: 5px;"></i>
                    <div>
                        <h4 style="margin-bottom: 5px;">Call Us</h4>
                        <p style="color: var(--text-muted); font-size: 0.95rem;">+1 (555) 123-4567<br>Mon-Fri, 9am - 6pm</p>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div style="flex: 2; min-width: 300px; background: var(--bg-light); padding: 30px; border-radius: 12px; border: 1px solid var(--border-color);">
                <form action="contact.php" method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Your Email</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" class="form-control" required style="min-height: 180px;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 12px;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
