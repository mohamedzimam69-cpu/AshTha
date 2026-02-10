<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../db/config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM love_letters WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header('Location: edit-letters.php');
exit;
?>
