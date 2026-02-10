<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../db/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $signature = $_POST['signature'] ?? '';
    
    if (!empty($content)) {
        $stmt = $conn->prepare("INSERT INTO love_letters (title, content, signature) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $content, $signature);
        $stmt->execute();
        $success = "Love letter added successfully!";
    }
}

$letters = $conn->query("SELECT * FROM love_letters ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Love Letters - Admin</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>✉️ Manage Love Letters</h1>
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
                <h3>💌 Write New Love Letter</h3>
            </div>
            <form method="POST">
                <div class="form-group">
                    <label>Letter Title (Optional)</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g., To My Dearest Tha">
                </div>

                <div class="form-group">
                    <label>Letter Content</label>
                    <textarea name="content" class="form-control" placeholder="Write your heartfelt message here..." rows="10" required></textarea>
                    <small style="color: #999; display: block; margin-top: 0.5rem;">
                        💡 Write from your heart. Express your feelings, share memories, make promises.
                    </small>
                </div>

                <div class="form-group">
                    <label>Signature</label>
                    <input type="text" name="signature" class="form-control" placeholder="e.g., Forever Yours, Ash" value="Forever Yours, Ash">
                </div>
                
                <button type="submit" class="btn btn-primary">Save Letter 💕</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>📬 Your Love Letters (<?= $letters->num_rows ?>)</h3>
            </div>
            
            <?php if ($letters && $letters->num_rows > 0): ?>
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <?php while ($letter = $letters->fetch_assoc()): ?>
                        <div style="background: #FFF9E6; padding: 2rem; border-radius: 15px; border: 2px solid #E8D5B7;">
                            <?php if ($letter['title']): ?>
                                <h4 style="color: var(--primary); margin-bottom: 1rem; font-family: 'Dancing Script', cursive; font-size: 1.5rem;">
                                    <?= htmlspecialchars($letter['title']) ?>
                                </h4>
                            <?php endif; ?>
                            <p style="white-space: pre-wrap; line-height: 1.8; color: #333; margin-bottom: 1rem;">
                                <?= htmlspecialchars($letter['content']) ?>
                            </p>
                            <p style="text-align: right; font-style: italic; color: var(--primary); margin-bottom: 1rem;">
                                <?= htmlspecialchars($letter['signature']) ?>
                            </p>
                            <div style="text-align: right;">
                                <a href="delete-letter.php?id=<?= $letter['id'] ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this letter?')">
                                    🗑️ Delete
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">💌</div>
                    <h3>No love letters yet</h3>
                    <p>Write your first heartfelt letter to her!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
