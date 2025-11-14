<?php
require_once 'db.php';
require_once 'auth.php';
require_once 'header.php';

$pdo = getPDO();
$userId = $_SESSION['user']['id'];

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$taskId = $_GET['id'];

// Lấy task theo ID và user sở hữu
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id AND user_id = :uid");
$stmt->execute([':id' => $taskId, ':uid' => $userId]);
$task = $stmt->fetch();

if (!$task) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Không tìm thấy công việc hoặc bạn không có quyền chỉnh sửa.</div></div>";
    require 'footer.php';
    exit;
}

$error = "";
$success = "";

// Khi nhấn nút Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'];
    $status = $_POST['status'];

    if ($title === "") {
        $error = "Tiêu đề không được để trống.";
    } else {
        $stmt = $pdo->prepare("
            UPDATE tasks 
            SET title = :t, description = :d, due_date = :due, status = :s
            WHERE id = :id AND user_id = :uid
        ");
        $stmt->execute([
            ':t' => $title,
            ':d' => $description,
            ':due' => $due_date,
            ':s' => $status,
            ':id' => $taskId,
            ':uid' => $userId
        ]);

        $success = "Cập nhật thành công!";
    }
}

?>

<!-- BOOTSTRAP ICONS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container mt-4" style="max-width: 700px;">
    
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4 d-flex align-items-center">
            <i class="bi bi-pencil-square me-2"></i>
            <h4 class="mb-0">Chỉnh sửa công việc</h4>
        </div>

        <div class="card-body p-4">

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <form method="post" class="mt-3">

                <div class="mb-3">
                    <label class="fw-semibold">Tiêu đề</label>
                    <input name="title" class="form-control form-control-lg rounded-3"
                           value="<?= htmlspecialchars($task['title']) ?>">
                </div>

                <div class="mb-3">
                    <label class="fw-semibold">Mô tả</label>
                    <textarea name="description" class="form-control rounded-3" rows="4"><?= htmlspecialchars($task['description']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="fw-semibold">Hạn hoàn thành</label>
                    <input type="date" name="due_date"
                           class="form-control rounded-3"
                           value="<?= $task['due_date'] ?>">
                </div>

                <div class="mb-3">
                    <label class="fw-semibold">Trạng thái</label>
                    <select name="status" class="form-select rounded-3">
                        <option value="pending"     <?= $task['status'] === 'pending'     ? 'selected' : '' ?>>⏳ Pending</option>
                        <option value="in_progress" <?= $task['status'] === 'in_progress' ? 'selected' : '' ?>>🔧 In Progress</option>
                        <option value="completed"   <?= $task['status'] === 'completed'   ? 'selected' : '' ?>>✔ Completed</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="index.php" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left"></i> Quay lại
                    </a>

                    <button class="btn btn-primary px-4">
                        <i class="bi bi-save"></i> Cập nhật
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
