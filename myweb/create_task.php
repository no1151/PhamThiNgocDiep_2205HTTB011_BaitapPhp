<?php
require_once 'db.php';
require_once 'auth.php';
require_once 'header.php';

$pdo = getPDO();
$userId = $_SESSION['user']['id'];

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'];

    if ($title === "") {
        $error = "Vui lòng nhập tiêu đề công việc.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO tasks (user_id, title, description, due_date)
            VALUES (:uid, :t, :d, :due)
        ");
        $stmt->execute([
            ':uid' => $userId,
            ':t' => $title,
            ':d' => $description,
            ':due' => $due_date
        ]);

        $success = "Tạo công việc thành công!";
    }
}
?>

<style>
    body {
        background: linear-gradient(135deg, #fce7f3, #e3f2fd, #fff9c4);
        background-size: 300% 300%;
        animation: bgFlow 12s infinite alternate;
    }

    @keyframes bgFlow {
        0% { background-position: left top; }
        100% { background-position: right bottom; }
    }

    .pastel-card {
        background: white;
        padding: 30px;
        border-radius: 18px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }

    .title-header {
        font-weight: bold;
        color: #c2185b;
    }

    .btn-pastel {
        background: #f48fb1;
        border: none;
        font-weight: 600;
    }

    .btn-pastel:hover {
        background: #ec407a;
    }

    .btn-back {
        background: #b2dfdb;
        border: none;
        font-weight: 600;
        color: #004d40;
    }

    .btn-back:hover {
        background: #80cbc4;
    }
</style>

<div class="d-flex justify-content-center mt-4">
    <div class="col-md-6 pastel-card">

        <h2 class="title-header mb-4 text-center">✨ Tạo công việc mới</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label"><b>Tiêu đề</b></label>
                <input name="title" class="form-control" placeholder="Nhập tiêu đề công việc...">
            </div>

            <div class="mb-3">
                <label class="form-label"><b>Mô tả</b></label>
                <textarea name="description" class="form-control" rows="4" placeholder="Mô tả chi tiết..."></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label"><b>Hạn hoàn thành</b></label>
                <input type="date" name="due_date" class="form-control">
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-pastel px-4">Tạo</button>
                <a href="index.php" class="btn btn-back px-4">Quay lại</a>
            </div>
        </form>

    </div>
</div>

<?php require 'footer.php'; ?>
