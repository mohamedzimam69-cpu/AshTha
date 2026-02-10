<?php
require_once 'db/config.php';

// Fetch photos from database
$photos = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Memories - AshTha 💕</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="assets/css/style.css?v=3.0">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="logo">❤️ AshTha</div>
        <ul class="nav-links">
            <li><a href="index.html">🏠 Home</a></li>
            <li><a href="story.html">📖 Our Story</a></li>
            <li><a href="gallery.php" class="active">🖼️ Memories</a></li>
            <li><a href="reasons.html">❤️ Why I Love You</a></li>
            <li><a href="letters.html">✉️ Love Letters</a></li>
            <li><a href="anniversary.html">🎉 Anniversary</a></li>
            <li><a href="future.html">🌈 Our Future</a></li>
        </ul>
    </nav>

    <div class="page-header">
        <div class="heart-icon">🖼️</div>
        <h1>Our Memories</h1>
        <p>Every photograph tells a story. These are the moments we've captured together, frozen in time to cherish forever.</p>
    </div>

    <div class="gallery-container">
        <?php if ($photos && $photos->num_rows > 0): ?>
            <?php while ($photo = $photos->fetch_assoc()): ?>
                <div class="gallery-item" onclick="openModal(this)">
                    <img src="assets/images/<?= htmlspecialchars($photo['image_path']) ?>" 
                         alt="<?= htmlspecialchars($photo['caption']) ?>" 
                         onerror="this.src='assets/images/placeholder.svg'">
                    <div class="gallery-caption"><?= htmlspecialchars($photo['caption']) ?></div>
                    <div class="heart-overlay">❤️</div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <!-- Default placeholder images when no photos uploaded -->
            <div class="gallery-item" onclick="openModal(this)">
                <img src="assets/images/placeholder.svg" alt="Add Photo">
                <div class="gallery-caption">Upload your first photo via Admin Panel 💕</div>
                <div class="heart-overlay">❤️</div>
            </div>
            <div class="gallery-item" onclick="openModal(this)">
                <img src="assets/images/placeholder.svg" alt="Add Photo">
                <div class="gallery-caption">Click Admin link to add photos 💕</div>
                <div class="heart-overlay">❤️</div>
            </div>
            <div class="gallery-item" onclick="openModal(this)">
                <img src="assets/images/placeholder.svg" alt="Add Photo">
                <div class="gallery-caption">Your memories will appear here 💕</div>
                <div class="heart-overlay">❤️</div>
            </div>
        <?php endif; ?>
    </div>

    <div id="imageModal" class="modal">
        <span class="close" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="modalImage">
        <div id="modalCaption"></div>
    </div>

    <script src="assets/js/love.js"></script>
</body>
</html>
