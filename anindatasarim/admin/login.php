<?php
session_start();
require_once '../config/db.php';

if (isset($_SESSION['admin_logged_in'])) { header("Location: index.php"); exit; }

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT id, password_hash, is_admin FROM users WHERE email = :email AND is_admin = 1 LIMIT 1");
    $stmt->execute([':email' => $email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user_id'] = $admin['id'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Yetkisiz giriş denemesi veya hatalı şifre!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Pro Panel - Admin Girişi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #1e1e2d; display: flex; align-items: center; justify-content: center; height: 100vh; }</style>
</head>
<body>
    <div class="card bg-dark text-white p-4 shadow" style="width: 350px;">
        <h4 class="text-center mb-4 text-primary">Pro Panel Girişi</h4>
        <?php if($error): ?><div class="alert alert-danger p-2 text-center"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Admin E-Posta</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-4">
                <label>Şifre</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Giriş Yap</button>
        </form>
    </div>
</body>
</html>