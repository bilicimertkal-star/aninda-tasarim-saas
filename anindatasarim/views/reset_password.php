<?php
/*
 * Anında Tasarım - Yeni Şifre Belirleme
 * Mertkal BİLİCİ tarafından geliştirildi
 */
session_start();
require_once '../config/db.php';

$msg = "";
$err = "";
$is_valid_token = false;
$email = "";

// Linkten gelen token kontrolü
if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = $_GET['token'];
    
    // Token veritabanında var mı? Geçerli mi? (Basit kontrol)
    $stmt = $db->prepare("SELECT email FROM password_resets WHERE token = :token");
    $stmt->execute([':token' => $token]);
    $resetData = $stmt->fetch();
    
    if ($resetData) {
        $is_valid_token = true;
        $email = $resetData['email'];
    } else {
        $err = "Bu şifre sıfırlama bağlantısı geçersiz veya süresi dolmuş.";
    }
} else {
    $err = "Geçersiz istek. Lütfen şifremi unuttum sayfasından yeni talep oluşturun.";
}

// Yeni şifre gönderildiğinde
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $is_valid_token) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (strlen($new_password) < 6) {
        $err = "Şifreniz en az 6 karakter olmalıdır.";
    } elseif ($new_password !== $confirm_password) {
        $err = "Girdiğiniz şifreler birbiriyle eşleşmiyor.";
    } else {
        // Şifreyi Güncelle
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        $updateStmt = $db->prepare("UPDATE users SET password_hash = :pass WHERE email = :email");
        $updateStmt->execute([':pass' => $hash, ':email' => $email]);
        
        // Kullanılmış tokeni sil (Güvenlik)
        $db->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);
        
        $msg = "Şifreniz başarıyla güncellendi! Artık yeni şifrenizle giriş yapabilirsiniz.";
        $is_valid_token = false; // Formu gizlemek için
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Şifre Belirle | AnındaTasarım</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .auth-card { background: #fff; width: 100%; max-width: 450px; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.04); padding: 40px; border: 1px solid #f1f5f9; }
        .form-control { border-radius: 12px; padding: 15px 20px; border: 1px solid #e2e8f0; background: #f8fafc; font-weight: 500; transition: 0.3s; }
        .form-control:focus { background: #fff; border-color: #10b981; box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); }
        .btn-success-brand { background: #10b981; color: white; font-weight: 700; padding: 15px; border-radius: 50px; transition: 0.3s; border: none; }
        .btn-success-brand:hover { background: #059669; color: white; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2); }
    </style>
</head>
<body>

    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; font-size: 2rem;">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h3 class="fw-bold text-dark m-0">Yeni Şifre Belirle</h3>
            <p class="text-muted mt-1 fw-medium"><?= htmlspecialchars($email) ?></p>
        </div>

        <?php if($msg): ?> 
            <div class="alert alert-success fw-bold border-0 bg-success bg-opacity-10 text-success rounded-3 text-center p-4">
                <i class="bi bi-check-circle-fill fs-1 d-block mb-3"></i>
                <?= $msg ?>
                <a href="login.php" class="btn btn-success-brand w-100 mt-4">Giriş Yap</a>
            </div> 
        <?php endif; ?>
        
        <?php if($err): ?> 
            <div class="alert alert-danger fw-bold border-0 bg-danger bg-opacity-10 text-danger rounded-3 text-center p-4">
                <i class="bi bi-x-octagon-fill fs-1 d-block mb-3"></i>
                <?= $err ?>
                <a href="forgot_password.php" class="btn btn-outline-danger w-100 mt-4 rounded-pill fw-bold">Yeniden Talep Et</a>
            </div> 
        <?php endif; ?>

        <?php if($is_valid_token): ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold text-dark small text-uppercase">Yeni Şifreniz</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted px-3" style="border-radius: 12px 0 0 12px;"><i class="bi bi-key"></i></span>
                    <input type="password" name="new_password" class="form-control border-start-0 ps-0" placeholder="En az 6 karakter" required minlength="6">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label fw-bold text-dark small text-uppercase">Yeni Şifre (Tekrar)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted px-3" style="border-radius: 12px 0 0 12px;"><i class="bi bi-key-fill"></i></span>
                    <input type="password" name="confirm_password" class="form-control border-start-0 ps-0" placeholder="Şifrenizi doğrulayın" required minlength="6">
                </div>
            </div>
            
            <button type="submit" class="btn btn-success-brand w-100"><i class="bi bi-check-lg me-1"></i> Şifreyi Kaydet ve Değiştir</button>
        </form>
        <?php endif; ?>
    </div>

</body>
</html>