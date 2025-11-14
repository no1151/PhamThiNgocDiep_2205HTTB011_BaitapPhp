<?php
require_once 'db.php';
require_once 'auth.php';

$pdo = getPDO();
$userId = $_SESSION['user']['id'];

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$taskId = $_GET['id'];

// Kiểm tra quyền sở hữu task
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id AND user_id = :uid");
$stmt->execute([':id' => $taskId, ':uid' => $userId]);

$task = $stmt->fetch();

if (!$task) {
    // Không có quyền hoặc task không tồn tại
    header("Location: index.php?error=notfound");
    exit;
}

// Xóa task
$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id AND user_id = :uid");
$stmt->execute([':id' => $taskId, ':uid' => $userId]);

header("Location: index.php?deleted=1");
exit;
