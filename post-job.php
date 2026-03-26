<?php
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $company = trim($_POST['company']);
    $location = trim($_POST['location']);
    $type = $_POST['type'];
    $category = $_POST['category'];
    $description = trim($_POST['description']);

    if (empty($title) || empty($company) || empty($location) || empty($type) || empty($category) || empty($description)) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO jobs (user_id, title, company, location, type, category, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$_SESSION['user_id'], $title, $company, $location, $type, $category, $description])) {
            $success = "Job posted successfully!";
        } else {
            $error = "Failed to post job. Please try again.";
        }
    }
}
?>

<main class="container">
    <div class="auth-container" style="max-width: 800px;">
        <h2>Post a New Job</h2>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 25px;">Fill out the form below to publish your job opening.</p>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form action="post-job.php" method="POST">
            <div class="form-group">
                <label for="title">Job Title</label>
                <input type="text" id="title" name="title" class="form-control" required placeholder="e.g. Senior Frontend Developer">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="company">Company Name</label>
                    <input type="text" id="company" name="company" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" class="form-control" required placeholder="e.g. Remote, New York">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="type">Job Type</label>
                    <select id="type" name="type" class="form-control" required>
                        <option value="">Select Type</option>
                        <option value="Full Time">Full Time</option>
                        <option value="Part Time">Part Time</option>
                        <option value="Contract">Contract</option>
                        <option value="Freelance">Freelance</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="category">Job Category</label>
                    <select id="category" name="category" class="form-control" required>
                        <option value="">Select Category</option>
                        <option value="Technology">Technology</option>
                        <option value="Design">Design</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Sales">Sales</option>
                        <option value="Finance">Finance</option>
                        <option value="Healthcare">Healthcare</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Job Description</label>
                <textarea id="description" name="description" class="form-control" required placeholder="Describe the role, responsibilities, and requirements..."></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary" style="font-size: 1.1rem; padding: 12px 24px;">Publish Job</button>
        </form>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
