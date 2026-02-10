<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../db/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $date = $_POST['date'] ?? '';
    $description = $_POST['description'] ?? '';
    
    if (!empty($title)) {
        $stmt = $conn->prepare("INSERT INTO love_story (title, date, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $date, $description);
        $stmt->execute();
        $success = "Story event added successfully!";
    }
}

$events = $conn->query("SELECT * FROM love_story ORDER BY display_order ASC, id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Love Story - Admin</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>📖 Edit Love Story</h1>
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
                <h3>➕ Add Story Event</h3>
            </div>
            <form method="POST">
                <div class="form-group">
                    <label>Event Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g., First Meeting, First Date" required>
                </div>

                <div class="form-group">
                    <label>Date/Subtitle</label>
                    <input type="text" name="date" class="form-control" placeholder="e.g., The Day Our Paths Crossed">
                    <small style="color: #999; display: block; margin-top: 0.5rem;">
                        💡 This can be a date or a romantic subtitle
                    </small>
                </div>

                <div class="form-group">
                    <label>Event Description</label>
                    <textarea name="description" class="form-control" placeholder="Tell the story of this special moment..." rows="5" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Add Event 💕</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>📚 Story Timeline (<?= $events->num_rows ?> events)</h3>
            </div>
            
            <?php if ($events && $events->num_rows > 0): ?>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php while ($event = $events->fetch_assoc()): ?>
                        <div class="list-item">
                            <div class="list-item-content">
                                <h4><?= htmlspecialchars($event['title']) ?></h4>
                                <p style="color: var(--primary); font-style: italic; margin: 0.5rem 0;">
                                    <?= htmlspecialchars($event['date']) ?>
                                </p>
                                <p><?= htmlspecialchars($event['description']) ?></p>
                            </div>
                            <div class="list-item-actions">
                                <a href="delete-event.php?id=<?= $event['id'] ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this event?')">
                                    🗑️ Delete
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">📖</div>
                    <h3>No story events yet</h3>
                    <p>Add your first timeline event to start telling your love story!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
