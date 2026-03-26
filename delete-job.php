<?php
session_start();
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $job_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Ensure the job belongs to the logged-in user before deleting
    $stmt = $conn->prepare("DELETE FROM jobs WHERE id = ? AND user_id = ?");
    $stmt->execute([$job_id, $user_id]);
}

header("Location: dashboard.php");
exit();
?>
