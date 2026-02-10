<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../db/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reason = $_POST['reason'] ?? '';
    if (!empty($reason)) {
        $stmt = $conn->prepare("INSERT INTO love_reasons (reason) VALUES (?)");
        $stmt->bind_param("s", $reason);
        $stmt->execute();
        $success = "Reason added successfully!";
    }
}

$reasons = $conn->query("SELECT * FROM love_reasons ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Love Reasons - Admin</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>❤️ Manage Love Reasons</h1>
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
                <h3>💕 Add New Reason</h3>
            </div>
            <form method="POST">
                <div class="form-group">
                    <label>Why do you love her?</label>
                    <textarea name="reason" class="form-control" placeholder="I love the way you..." rows="4" required></textarea>
                    <small style="color: #999; display: block; margin-top: 0.5rem;">
                        💡 Tip: Be specific and heartfelt. Examples: "I love your smile", "I love how you understand me"
                    </small>
                </div>
                
                <button type="submit" class="btn btn-primary">Add Reason 💖</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>💝 Your Love Reasons (<?= $reasons->num_rows ?>)</h3>
            </div>
            
            <?php if ($reasons && $reasons->num_rows > 0): ?>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php $count = 1; ?>
                    <?php while ($reason = $reasons->fetch_assoc()): ?>
                        <div class="list-item">
                            <div class="list-item-content">
                                <h4>Reason #<?= $count++ ?></h4>
                                <p><?= htmlspecialchars($reason['reason']) ?></p>
                            </div>
                            <div class="list-item-actions">
                                <a href="delete-reason.php?id=<?= $reason['id'] ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this reason?')">
                                    🗑️ Delete
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">💕</div>
                    <h3>No reasons yet</h3>
                    <p>Add your first reason why you love her!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
