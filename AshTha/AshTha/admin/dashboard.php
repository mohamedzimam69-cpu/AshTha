<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AshTha</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>💕 Admin Dashboard</h1>
            <div class="header-actions">
                <a href="../index.html" class="btn btn-secondary" target="_blank">👁️ View Website</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <div class="card">
            <h2 style="color: var(--primary); margin-bottom: 1rem;">Welcome back! 👋</h2>
            <p style="color: #666;">Manage your beautiful love story website from here.</p>
        </div>

        <div class="dashboard-cards">
            <div class="dashboard-card">
                <div class="dashboard-card-icon">📖</div>
                <h3>Love Story</h3>
                <p>Edit your timeline events and milestones</p>
                <a href="edit-story.php" class="btn btn-primary">Manage Story</a>
            </div>
            
            <div class="dashboard-card">
                <div class="dashboard-card-icon">🖼️</div>
                <h3>Photo Gallery</h3>
                <p>Upload and manage your precious memories</p>
                <a href="add-photos.php" class="btn btn-primary">Manage Photos</a>
            </div>
            
            <div class="dashboard-card">
                <div class="dashboard-card-icon">❤️</div>
                <h3>Love Reasons</h3>
                <p>Add reasons why you love her</p>
                <a href="add-reasons.php" class="btn btn-primary">Manage Reasons</a>
            </div>
            
            <div class="dashboard-card">
                <div class="dashboard-card-icon">✉️</div>
                <h3>Love Letters</h3>
                <p>Write and edit your heartfelt letters</p>
                <a href="edit-letters.php" class="btn btn-primary">Manage Letters</a>
            </div>
            
            <div class="dashboard-card">
                <div class="dashboard-card-icon">⚙️</div>
                <h3>Site Settings</h3>
                <p>Configure website settings</p>
                <a href="settings.php" class="btn btn-primary">Settings</a>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-card-icon">🎉</div>
                <h3>Quick Links</h3>
                <p>Access important pages</p>
                <a href="../gallery.php" class="btn btn-secondary" target="_blank">View Gallery</a>
            </div>
        </div>
    </div>
</body>
</html>
