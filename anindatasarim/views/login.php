<?php
/*
 * Anında Tasarım - Müşteri Giriş ve Çıkış Sayfası
 * Mertkal BİLİCİ tarafından geliştirildi
 */

session_start();
require_once '../config/db.php';

// Çıkış (Logout) İşlemi
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: ../index.php");
    exit;
}

// Zaten giriş yapmışsa panele yönlendir
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT id, password_hash FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "E-posta veya şifre hatalı. Lütfen tekrar deneyin.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - AnındaTasarım</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .login-box { background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); width: 100%; max-width: 400px; }
    </style>
</head>
<body>

<div class="login-box">
    <div class="text-center mb-4">
        <a href="../index.php" class="text-decoration-none text-dark fs-4 fw-bold">Anında<span class="text-primary">Tasarım</span></a>
        <p class="text-muted mt-2">Müşteri Paneline Giriş</p>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger p-2 text-center"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label">E-Posta Adresiniz</label>
            <input type="email" name="email" class="form-control" required placeholder="ornek@firma.com">
        </div>
        <div class="mb-4">
            <label class="form-label">Şifreniz</label>
            <input type="password" name="password" class="form-control" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn btn-primary w-100 fw-bold">Giriş Yap</button>
    </form>
    
    <div class="text-center mt-4">
        <small class="text-muted">Hesabınız yok mu? <a href="wizard.php" class="text-primary text-decoration-none fw-bold">Ücretsiz Oluşturun</a></small>
    </div>
</div>

</body>
</html>