<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['dark_mode'])) {
    $dark_mode = $_POST['dark_mode'];
    $stmt = $pdo->prepare("UPDATE user_settings SET dark_mode = ? WHERE user_id = ?");
    $stmt->execute([$dark_mode, $user_id]);
}

if (isset($_POST['language'])) {
    $language = $_POST['language'];
    $stmt = $pdo->prepare("UPDATE user_settings SET language = ? WHERE user_id = ?");
    $stmt->execute([$language, $user_id]);
}

echo 'success';
?>