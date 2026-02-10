<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../db/config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Get image path before deleting
    $stmt = $conn->prepare("SELECT image_path FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($photo = $result->fetch_assoc()) {
        // Delete file from server
        $file_path = "../assets/images/" . $photo['image_path'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        // Delete from database
        $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

header('Location: add-photos.php');
exit;
?>
