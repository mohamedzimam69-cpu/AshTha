<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../db/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $caption = $_POST['caption'] ?? '';
    $target_dir = "../assets/images/";
    $file_extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO gallery (image_path, caption) VALUES (?, ?)");
        $stmt->bind_param("ss", $new_filename, $caption);
        $stmt->execute();
        $success = "Photo uploaded successfully!";
    } else {
        $error = "Failed to upload photo. Please try again.";
    }
}

$photos = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Photos - Admin</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>🖼️ Manage Photos</h1>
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

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <span>❌</span>
                <span><?= $error ?></span>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3>📤 Upload New Photo</h3>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Choose Photo</label>
                    <div class="file-upload" onclick="document.getElementById('photoInput').click()">
                        <div class="file-upload-icon">📸</div>
                        <div class="file-upload-label">
                            <strong>Click to select a photo</strong>
                            <p style="color: #999; margin-top: 0.5rem;">JPG, PNG or GIF (Max 5MB)</p>
                        </div>
                        <input type="file" id="photoInput" name="photo" accept="image/*" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Photo Caption</label>
                    <textarea name="caption" class="form-control" placeholder="Add a beautiful caption for this memory..." rows="3"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Upload Photo 💕</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>📷 Your Photos (<?= $photos->num_rows ?>)</h3>
            </div>
            
            <?php if ($photos && $photos->num_rows > 0): ?>
                <div class="grid-3">
                    <?php while ($photo = $photos->fetch_assoc()): ?>
                        <div class="photo-item">
                            <img src="../assets/images/<?= htmlspecialchars($photo['image_path']) ?>" alt="Photo">
                            <div class="photo-item-content">
                                <p class="photo-item-caption"><?= htmlspecialchars($photo['caption']) ?: 'No caption' ?></p>
                                <div class="photo-item-actions">
                                    <a href="delete-photo.php?id=<?= $photo['id'] ?>" 
                                       class="btn btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this photo?')">
                                        🗑️ Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">📸</div>
                    <h3>No photos yet</h3>
                    <p>Upload your first photo to get started!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
