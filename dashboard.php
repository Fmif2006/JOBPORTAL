<?php
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM jobs WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$my_jobs = $stmt->fetchAll();
?>

<main class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2>My Dashboard</h2>
        <a href="post-job.php" class="btn btn-primary"><i class="fas fa-plus"></i> Post New Job</a>
    </div>

    <div style="background: var(--bg-light); border-radius: 12px; border: 1px solid var(--border-color); overflow-x: auto;">
        <div style="padding: 20px; border-bottom: 1px solid var(--border-color);">
            <h3 style="margin: 0;">Jobs I've Posted</h3>
        </div>
        
        <?php if(count($my_jobs) > 0): ?>
            <table style="width: 100%; border-collapse: collapse; min-width: 700px;">
                <thead>
                    <tr style="background: rgba(0,0,0,0.2); text-align: left;">
                        <th style="padding: 15px 20px;">Job Title</th>
                        <th style="padding: 15px 20px;">Company</th>
                        <th style="padding: 15px 20px;">Date Posted</th>
                        <th style="padding: 15px 20px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($my_jobs as $job): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 15px 20px;">
                                <strong style="color: var(--primary);"><?php echo htmlspecialchars($job->title); ?></strong>
                                <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 5px;">
                                    <?php echo htmlspecialchars($job->category); ?> • <?php echo htmlspecialchars($job->type); ?> • <?php echo htmlspecialchars($job->location); ?>
                                </div>
                            </td>
                            <td style="padding: 15px 20px;"><?php echo htmlspecialchars($job->company); ?></td>
                            <td style="padding: 15px 20px; color: var(--text-muted);">
                                <?php echo date('M d, Y', strtotime($job->created_at)); ?>
                            </td>
                            <td style="padding: 15px 20px; text-align: right;">
                                <a href="delete-job.php?id=<?php echo $job->id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this job permanently?');">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="padding: 40px; text-align: center; color: var(--text-muted);">
                <i class="fas fa-briefcase" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
                <p>You haven't posted any jobs yet.</p>
                <a href="post-job.php" class="btn btn-primary" style="margin-top: 15px;">Post Your First Job</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
