<?php
require_once 'db.php';
require_once 'header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Username và Password bắt buộc.';
    } else {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username']];
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Thông tin đăng nhập không đúng.';
        }
    }
}
?>

<style>
    /* Pastel background */
    body {
        background: linear-gradient(135deg, #fce7f3, #e0f7fa, #fff9c4);
        background-size: 300% 300%;
        animation: pastelMove 12s infinite alternate;
    }

    @keyframes pastelMove {
        0% { background-position: left top; }
        100% { background-position: right bottom; }
    }

    .pastel-card {
        background: white;
        border-radius: 18px;
        padding: 35px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        border: 3px solid #f8bbd0;
        transition: 0.3s;
    }
    .pastel-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }

    .pastel-title {
        font-weight: 700;
        color: #d81b60;
    }

    .btn-pastel {
        background: #f48fb1;
        border: none;
        font-weight: 600;
    }
    .btn-pastel:hover {
        background: #ec407a;
    }
</style>

<div class="d-flex justify-content-center mt-5">
    <div class="col-md-5 pastel-card">
        <h2 class="text-center pastel-title mb-4">🌸 Login</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
            </div>

            <button class="btn btn-pastel w-100 py-2">Login</button>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>
