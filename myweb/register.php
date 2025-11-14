<?php
require_once 'db.php';
session_start();

$error = "";
$pdo = getPDO();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === "" || $password === "") {
        $error = "Vui lòng nhập đầy đủ thông tin.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u");
        $stmt->execute([':u' => $username]);

        if ($stmt->rowCount() > 0) {
            $error = "Username đã tồn tại.";
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (username, password) VALUES (:u, :p)"
            );
            $stmt->execute([
                ':u' => $username,
                ':p' => $hashed
            ]);

            header("Location: login.php");
            exit;
        }
    }
}
?>

<?php require "header.php"; ?>

<style>
    /* Pastel animated background */
    body {
        background: linear-gradient(135deg, #e0f7fa, #ffe0e9, #fff9c4);
        background-size: 300% 300%;
        animation: pastelFlow 12s infinite alternate;
    }

    @keyframes pastelFlow {
        0% { background-position: left top; }
        100% { background-position: right bottom; }
    }

    .pastel-card {
        background: white;
        border-radius: 18px;
        padding: 35px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        border: 3px solid #b2ebf2;
        transition: 0.3s;
    }
    .pastel-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }

    .pastel-title {
        font-weight: 700;
        color: #00838f;
    }

    .btn-pastel {
        background: #80deea;
        border: none;
        font-weight: 600;
    }
    .btn-pastel:hover {
        background: #4dd0e1;
    }
</style>

<div class="d-flex justify-content-center mt-5">
    <div class="col-md-5 pastel-card">
        <h2 class="text-center pastel-title mb-4">💛 Register</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input name="username" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control">
            </div>

            <button class="btn btn-pastel w-100 py-2">Register</button>
        </form>
    </div>
</div>

<?php require "footer.php"; ?>
