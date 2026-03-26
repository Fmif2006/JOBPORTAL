<?php
require_once 'includes/header.php';

// Fetch latest 6 jobs
$stmt = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC LIMIT 6");
$jobs = $stmt->fetchAll();
?>

<main>
    <section class="hero">
        <div class="container hero-content">
            <h1>Find Your Dream Job Today</h1>
            <p>Browse thousands of job openings from top companies and kickstart your career.</p>
            <form action="jobs.php" method="GET" class="hero-search">
                <input type="text" name="search" class="form-control" placeholder="Job title, keyword, or company..." required>
                <button type="submit" class="btn btn-primary">Search Jobs</button>
            </form>
        </div>
    </section>

    <section class="container latest-jobs" style="margin-top: 60px;">
        <h2 class="section-title">Latest Job Postings</h2>
        <div class="job-grid">
            <?php if(count($jobs) > 0): ?>
                <?php foreach($jobs as $job): ?>
                    <div class="job-card">
                        <h3><?php echo htmlspecialchars($job->title); ?></h3>
                        <p class="company"><i class="fas fa-building"></i> <?php echo htmlspecialchars($job->company); ?></p>
                        <div class="job-meta">
                            <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job->location); ?></span>
                            <?php 
                                $typeClass = strtolower(str_replace(' ', '-', $job->type));
                                if($typeClass == "") $typeClass = "full-time"; // fallback
                            ?>
                            <span class="job-type <?php echo $typeClass; ?>"><?php echo htmlspecialchars($job->type); ?></span>
                        </div>
                        <p class="job-category"><?php echo htmlspecialchars($job->category); ?></p>
                        <a href="jobs.php" class="btn btn-outline btn-sm" style="margin-top: 15px; display: block;">View Details & Apply</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1 / -1; text-align: center; color: var(--text-muted);">No jobs posted yet. Be the first to post a job!</p>
            <?php endif; ?>
        </div>
        <div style="text-align: center; margin-top: 50px; margin-bottom: 20px;">
            <a href="jobs.php" class="btn btn-primary">View All Jobs</a>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>
