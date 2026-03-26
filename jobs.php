<?php
require_once 'includes/header.php';

// Filtering Logic
$whereClauses = [];
$params = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $whereClauses[] = "(title LIKE ? OR company LIKE ?)";
    $params[] = "%".$_GET['search']."%";
    $params[] = "%".$_GET['search']."%";
}

if (isset($_GET['location']) && !empty($_GET['location'])) {
    $whereClauses[] = "location LIKE ?";
    $params[] = "%".$_GET['location']."%";
}

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $whereClauses[] = "category = ?";
    $params[] = $_GET['category'];
}

if (isset($_GET['type']) && !empty($_GET['type'])) {
    $whereClauses[] = "type = ?";
    $params[] = $_GET['type'];
}

$whereSQL = "";
if (count($whereClauses) > 0) {
    $whereSQL = "WHERE " . implode(" AND ", $whereClauses);
}

// Ensure the latest jobs are shown first
$stmt = $conn->prepare("SELECT * FROM jobs $whereSQL ORDER BY created_at DESC");
$stmt->execute($params);
$jobs = $stmt->fetchAll();
?>

<main class="container">
    <div style="display: flex; gap: 30px; margin-top: 20px; flex-wrap: wrap;">
        <!-- Filters Sidebar -->
        <aside style="flex: 1; min-width: 250px; max-width: 300px; background: var(--bg-light); padding: 25px; border-radius: 12px; border: 1px solid var(--border-color); height: fit-content;">
            <h3 style="margin-bottom: 20px;">Filter Jobs</h3>
            <form action="jobs.php" method="GET">
                <div class="form-group">
                    <label for="search">Keyword</label>
                    <input type="text" id="search" name="search" class="form-control" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" placeholder="Job title or company">
                </div>
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" class="form-control" value="<?php echo isset($_GET['location']) ? htmlspecialchars($_GET['location']) : ''; ?>" placeholder="City, state, or Remote">
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" class="form-control">
                        <option value="">All Categories</option>
                        <option value="Technology" <?php if(isset($_GET['category']) && $_GET['category']=='Technology') echo 'selected'; ?>>Technology</option>
                        <option value="Design" <?php if(isset($_GET['category']) && $_GET['category']=='Design') echo 'selected'; ?>>Design</option>
                        <option value="Marketing" <?php if(isset($_GET['category']) && $_GET['category']=='Marketing') echo 'selected'; ?>>Marketing</option>
                        <option value="Sales" <?php if(isset($_GET['category']) && $_GET['category']=='Sales') echo 'selected'; ?>>Sales</option>
                        <option value="Finance" <?php if(isset($_GET['category']) && $_GET['category']=='Finance') echo 'selected'; ?>>Finance</option>
                        <option value="Healthcare" <?php if(isset($_GET['category']) && $_GET['category']=='Healthcare') echo 'selected'; ?>>Healthcare</option>
                        <option value="Other" <?php if(isset($_GET['category']) && $_GET['category']=='Other') echo 'selected'; ?>>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="type">Job Type</label>
                    <select id="type" name="type" class="form-control">
                        <option value="">All Types</option>
                        <option value="Full Time" <?php if(isset($_GET['type']) && $_GET['type']=='Full Time') echo 'selected'; ?>>Full Time</option>
                        <option value="Part Time" <?php if(isset($_GET['type']) && $_GET['type']=='Part Time') echo 'selected'; ?>>Part Time</option>
                        <option value="Contract" <?php if(isset($_GET['type']) && $_GET['type']=='Contract') echo 'selected'; ?>>Contract</option>
                        <option value="Freelance" <?php if(isset($_GET['type']) && $_GET['type']=='Freelance') echo 'selected'; ?>>Freelance</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Apply Filters</button>
                <a href="jobs.php" class="btn btn-outline" style="width: 100%; margin-top: 10px;">Clear Filters</a>
            </form>
        </aside>

        <!-- Jobs List -->
        <section style="flex: 2; min-width: 300px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2><?php echo count($jobs); ?> Jobs Found</h2>
            </div>
            
            <div class="job-grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));">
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
                            <a href="#" class="btn btn-outline btn-sm" style="margin-top: 15px; display: block;" onclick="alert('Application functional to be implemented!')">Apply Now</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; color: var(--text-muted); padding: 40px; text-align: center; background: var(--bg-light); border-radius: 12px; border: 1px dashed var(--border-color);">
                        <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
                        <p>No jobs match your criteria. Try adjusting your filters.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
