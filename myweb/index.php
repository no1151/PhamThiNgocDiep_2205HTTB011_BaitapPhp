<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';
require_once 'auth.php';
require_once 'header.php';

$userId = $_SESSION['user']['id'];
$pdo = getPDO();

// Lọc trạng thái
$statusFilter = $_GET['status'] ?? '';
$order = ($_GET['order'] ?? 'asc') === 'asc' ? 'ASC' : 'DESC';

$sql = 'SELECT * FROM tasks WHERE user_id = :uid';
$params = [':uid' => $userId];

if (in_array($statusFilter, ['pending','in_progress','completed'])) {
    $sql .= ' AND status = :status';
    $params[':status'] = $statusFilter;
}

$sql .= ' ORDER BY due_date ' . $order;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();
?>

<style>
    body {
        background: linear-gradient(135deg, #fce7f3, #e3f2fd, #fff9c4);
        background-size: 300% 300%;
        animation: moveBG 12s infinite alternate;
    }

    @keyframes moveBG {
        0% { background-position: left top; }
        100% { background-position: right bottom; }
    }

    .pastel-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }

    .title-header {
        font-weight: 700;
        color: #d81b60;
    }

    .btn-pastel-green {
        background: #b2dfdb;
        border: none;
        color: #004d40;
        font-weight: 600;
    }

    .btn-pastel-green:hover {
        background: #80cbc4;
    }

    .badge-pending {
        background: #ffe0b2;
        color: #e65100;
    }
    .badge-progress {
        background: #b3e5fc;
        color: #0277bd;
    }
    .badge-done {
        background: #c8e6c9;
        color: #1b5e20;
    }

    table thead {
        background: #f8bbd0;
        color: #880e4f;
    }

    table tbody tr:hover {
        background: #fff3e0;
    }
</style>

<div class="pastel-card mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="title-header">📋 Danh sách công việc</h2>
        <a href="create_task.php" class="btn btn-pastel-green">+ Tạo công việc mới</a>
    </div>

    <form class="row g-2 mb-3" method="get">
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="pending" <?= $statusFilter==='pending' ? 'selected' : '' ?>>Pending</option>
                <option value="in_progress" <?= $statusFilter==='in_progress' ? 'selected' : '' ?>>In Progress</option>
                <option value="completed" <?= $statusFilter==='completed' ? 'selected' : '' ?>>Completed</option>
            </select>
        </div>

        <div class="col-md-4">
            <select name="order" class="form-select">
                <option value="asc" <?= $order==='ASC' ? 'selected' : '' ?>>Due date ↑</option>
                <option value="desc" <?= $order==='DESC' ? 'selected' : '' ?>>Due date ↓</option>
            </select>
        </div>

        <div class="col-md-4">
            <button class="btn btn-primary w-100">Lọc</button>
        </div>
    </form>

    <table class="table table-striped table-bordered align-middle">
        <thead>
            <tr>
                <th>Title</th>
                <th>Due date</th>
                <th>Status</th>
                <th>Created at</th>
                <th width="140">Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($tasks as $t): ?>
            <tr>
                <td><?= htmlspecialchars($t['title']) ?></td>
                <td><?= htmlspecialchars($t['due_date']) ?></td>
                <td>
                    <?php if ($t['status'] === 'pending'): ?>
                        <span class="badge badge-pending">Pending</span>
                    <?php elseif ($t['status'] === 'in_progress'): ?>
                        <span class="badge badge-progress">In Progress</span>
                    <?php else: ?>
                        <span class="badge badge-done">Completed</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($t['created_at']) ?></td>
                <td>
                    <a class="btn btn-sm btn-primary" href="edit_task.php?id=<?= $t['id'] ?>">Edit</a>
                    <a class="btn btn-sm btn-danger"
                       href="delete_task.php?id=<?= $t['id'] ?>"
                       onclick="return confirm('Bạn có chắc muốn xóa công việc này?');">
                       Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
