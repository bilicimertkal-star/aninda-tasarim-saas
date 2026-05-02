<?php
/*
 * Anında Tasarım - Şifre Sıfırlama Talebi (Gerçek Mail Otomasyonu)
 * Mertkal BİLİCİ tarafından geliştirildi
 */
session_start();
require_once '../config/db.php';

// Güvenlik için password_resets tablosunu otomatik oluştur (Yoksa)
$db->exec("CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$msg = "";
$err = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    
    // Kullanıcı var mı kontrol et
    $stmt = $db->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    
    if ($stmt->fetch()) {
        // Benzersiz Token Üret
        $token = bin2hex(random_bytes(32));
        
        // Önce eski tokenleri sil (Spam engelleme)
        $db->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);
        
        // Yeni tokeni kaydet
        $db->prepare("INSERT INTO password_resets (email, token) VALUES (?, ?)")->execute([$email, $token]);
        
        // --- ŞİFRE SIFIRLAMA MAİLİ GÖNDER ---
        $reset_link = "https://anindatasarim.com.tr/views/reset_password.php?token=" . $token;
        
        $to = $email;
        $subject = "Şifre Sıfırlama Talebi - AnındaTasarım";
        $mail_content = "
        <html>
        <body style='font-family:sans-serif; line-height:1.6; color:#334155; background:#f8fafc; padding:20px;'>
            <div style='max-width:600px; margin:0 auto; background:#fff; padding:30px; border-radius:10px; border-top:4px solid #2563eb;'>
                <h2 style='color:#2563eb; margin-top:0;'>Şifre Sıfırlama Talebi</h2>
                <p>Merhaba, hesabınızın şifresini sıfırlamak için bir talepte bulundunuz.</p>
                <p>Eğer bu talebi siz yapmadıysanız bu e-postayı dikkate almayınız.</p>
                <br>
                <a href='{$reset_link}' style='display:inline-block; background:#2563eb; color:#fff; padding:12px 25px; text-decoration:none; border-radius:50px; font-weight:bold;'>Şifremi Sıfırla</a>
                <br><br>
                <p style='font-size:12px; color:#94a3b8;'>Buton çalışmıyorsa aşağıdaki bağlantıyı tarayıcınıza yapıştırın:<br>{$reset_link}</p>
            </div>
        </body>
        </html>";
        
        $headers = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\nFrom: AnındaTasarım Güvenlik <no-reply@anindatasarim.com.tr>\r\n";
        @mail($to, $subject, $mail_content, $headers);

        $msg = "Şifre sıfırlama bağlantısı e-posta adresinize başarıyla gönderildi. Lütfen spam kutunuzu da kontrol edin.";
    } else {
        $err = "Girdiğiniz e-posta adresine ait bir hesap sistemimizde bulunamadı.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şifremi Unuttum | AnındaTasarım</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .auth-card { background: #fff; width: 100%; max-width: 450px; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.04); padding: 40px; border: 1px solid #f1f5f9; }
        .form-control { border-radius: 12px; padding: 15px 20px; border: 1px solid #e2e8f0; background: #f8fafc; font-weight: 500; transition: 0.3s; }
        .form-control:focus { background: #fff; border-color: #2563eb; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
        .btn-brand { background: #2563eb; color: white; font-weight: 700; padding: 15px; border-radius: 50px; transition: 0.3s; }
        .btn-brand:hover { background: #1d4ed8; color: white; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2); }
    </style>
</head>
<body>

    <div class="auth-card">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #0f172a; letter-spacing: -1px;">Anında<span style="color: #2563eb;">Tasarım</span></h2>
            <p class="text-muted mt-2 fw-medium">Şifrenizi güvenle sıfırlayın.</p>
        </div>

        <?php if($msg): ?> 
            <div class="alert alert-success fw-bold border-0 bg-success bg-opacity-10 text-success rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= $msg ?></div> 
        <?php endif; ?>
        <?php if($err): ?> 
            <div class="alert alert-danger fw-bold border-0 bg-danger bg-opacity-10 text-danger rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $err ?></div> 
        <?php endif; ?>

        <?php if(!$msg): ?>
        <form method="POST">
            <div class="mb-4">
                <label class="form-label fw-bold text-dark small text-uppercase">Kayıtlı E-Posta Adresiniz</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted px-3" style="border-radius: 12px 0 0 12px;"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="ornek@mail.com" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-brand w-100"><i class="bi bi-send-fill me-2"></i> Sıfırlama Bağlantısı Gönder</button>
        </form>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="login.php" class="text-muted text-decoration-none fw-bold small transition"><i class="bi bi-arrow-left me-1"></i> Giriş Ekranına Dön</a>
        </div>
    </div>

</body>
</html>