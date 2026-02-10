<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../db/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_title = $_POST['site_title'] ?? '';
    $anniversary_date = $_POST['anniversary_date'] ?? '';
    $homepage_text = $_POST['homepage_text'] ?? '';
    
    $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = 'site_title'");
    $stmt->bind_param("s", $site_title);
    $stmt->execute();
    
    $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = 'anniversary_date'");
    $stmt->bind_param("s", $anniversary_date);
    $stmt->execute();
    
    $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = 'homepage_text'");
    $stmt->bind_param("s", $homepage_text);
    $stmt->execute();
    
    $success = "Settings updated successfully!";
}

$settings = [];
$result = $conn->query("SELECT * FROM site_settings");
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings - Admin</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>⚙️ Site Settings</h1>
            <div class="header-actions">
                <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <span>✅</span>
                <span><?= $success ?></span>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3>🔧 Website Configuration</h3>
            </div>
            <form method="POST">
                <div class="form-group">
                    <label>Site Title</label>
                    <input type="text" name="site_title" class="form-control" 
                           value="<?= htmlspecialchars($settings['site_title'] ?? '') ?>"
                           placeholder="Our Love Journey - AshTha">
                    <small style="color: #999; display: block; margin-top: 0.5rem;">
                        💡 This appears in browser tabs and page titles
                    </small>
                </div>

                <div class="form-group">
                    <label>Anniversary Date</label>
                    <input type="date" name="anniversary_date" class="form-control" 
                           value="<?= htmlspecialchars($settings['anniversary_date'] ?? '') ?>">
                    <small style="color: #999; display: block; margin-top: 0.5rem;">
                        💡 The countdown on the anniversary page will count down to this date
                    </small>
                </div>

                <div class="form-group">
                    <label>Homepage Text</label>
                    <textarea name="homepage_text" class="form-control" rows="3"><?= htmlspecialchars($settings['homepage_text'] ?? '') ?></textarea>
                    <small style="color: #999; display: block; margin-top: 0.5rem;">
                        💡 The main text displayed on the landing page
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">💾 Save Settings</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>ℹ️ Quick Info</h3>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                <div style="padding: 1.5rem; background: var(--light); border-radius: 10px;">
                    <h4 style="color: var(--primary); margin-bottom: 0.5rem;">🌐 Website URL</h4>
                    <p style="color: #666; word-break: break-all;">http://localhost/AshTha/</p>
                </div>
                <div style="padding: 1.5rem; background: var(--light); border-radius: 10px;">
                    <h4 style="color: var(--primary); margin-bottom: 0.5rem;">🔐 Admin Panel</h4>
                    <p style="color: #666; word-break: break-all;">http://localhost/AshTha/admin/</p>
                </div>
                <div style="padding: 1.5rem; background: var(--light); border-radius: 10px;">
                    <h4 style="color: var(--primary); margin-bottom: 0.5rem;">📅 Anniversary</h4>
                    <p style="color: #666;"><?= htmlspecialchars($settings['anniversary_date'] ?? 'Not set') ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
