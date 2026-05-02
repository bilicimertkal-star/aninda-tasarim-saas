<?php
/*
 * Anında Tasarım - Profil ve Hesap Yönetimi (SaaS Edition V2)
 * Mertkal BİLİCİ tarafından geliştirildi
 */
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch();
$is_pro = ($user['plan_type'] == 'pro');

$msg = "";
$err = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];

    // E-posta benzersiz mi kontrol et
    $checkEmail = $db->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
    $checkEmail->execute([':email' => $email, ':id' => $user_id]);
    
    if ($checkEmail->fetch()) {
        $err = "Bu e-posta adresi başka bir hesap tarafından kullanılıyor.";
    } else {
        if (!empty($new_password)) {
            $hash = password_hash($new_password, PASSWORD_DEFAULT);
            $upd = $db->prepare("UPDATE users SET email = :email, password_hash = :pass WHERE id = :id");
            $upd->execute([':email' => $email, ':pass' => $hash, ':id' => $user_id]);
        } else {
            $upd = $db->prepare("UPDATE users SET email = :email WHERE id = :id");
            $upd->execute([':email' => $email, ':id' => $user_id]);
        }
        $msg = "Hesap bilgileriniz başarıyla güncellendi.";
        $user['email'] = $email; // Ekranda güncel veriyi göstermek için
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profilim | AnındaTasarım</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --bg: #f8fafc; --brand: #2563eb; --dark: #0f172a; --card-bg: #ffffff; }
        body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; }
        
        .navbar-custom { background-color: var(--card-bg); padding: 15px 0; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .brand { font-weight: 800; font-size: 1.5rem; text-decoration: none; color: var(--dark); letter-spacing: -0.5px; }
        .brand span { color: var(--brand); }

        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .form-control { border-radius: 12px; padding: 15px 20px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 15px; font-weight: 500; transition: 0.3s; }
        .form-control:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
        .form-label { font-weight: 700; color: var(--dark); font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
    </style>
</head>
<body>

<nav class="navbar-custom mb-5">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="dashboard.php" class="brand">Anında<span>Tasarım</span></a>
        <div><a href="dashboard.php" class="btn btn-light border rounded-pill fw-bold shadow-sm px-4"><i class="bi bi-arrow-left me-1"></i> Panele Dön</a></div>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            
            <div class="text-center mb-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <h3 class="fw-bold text-dark m-0">Hesap Ayarları</h3>
                <p class="text-muted mt-1">Kişisel bilgilerinizi ve güvenlik tercihlerinizi güncelleyin.</p>
            </div>

            <?php if($msg): ?> 
                <div class="alert alert-success d-flex align-items-center fw-bold rounded-4 border-0 shadow-sm mb-4"><i class="bi bi-check-circle-fill fs-4 me-3"></i> <?= $msg ?></div> 
            <?php endif; ?>
            <?php if($err): ?> 
                <div class="alert alert-danger d-flex align-items-center fw-bold rounded-4 border-0 shadow-sm mb-4"><i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i> <?= $err ?></div> 
            <?php endif; ?>

            <div class="card p-4 p-md-5">
                <form action="" method="POST">
                    
                    <div class="mb-4">
                        <label class="form-label">Mevcut Planınız</label>
                        <div class="d-flex align-items-center justify-content-between p-3 border rounded-4 bg-light">
                            <div class="d-flex align-items-center gap-3">
                                <?php if($is_pro): ?>
                                    <i class="bi bi-star-fill text-warning fs-3"></i>
                                    <div>
                                        <h6 class="fw-bold m-0 text-dark">Premium (PRO)</h6>
                                        <span class="small text-success fw-medium">Tüm Sınırlar Kaldırıldı</span>
                                    </div>
                                <?php else: ?>
                                    <i class="bi bi-person-badge text-secondary fs-3"></i>
                                    <div>
                                        <h6 class="fw-bold m-0 text-dark">Başlangıç (Free)</h6>
                                        <span class="small text-muted fw-medium">Kısıtlı Özellikler</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if(!$is_pro): ?>
                                <a href="pricing.php" class="btn btn-warning btn-sm fw-bold rounded-pill px-3 shadow-sm text-dark">Yükselt</a>
                            <?php else: ?>
                                <a href="billing.php" class="btn btn-light btn-sm fw-bold border rounded-pill px-3 text-dark">Faturalar</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr class="my-4 border-secondary opacity-25">

                    <div class="mb-4">
                        <label class="form-label">E-Posta Adresi</label>
                        <input type="email" name="email" class="form-control text-dark fw-bold" value="<?= htmlspecialchars($user['email']) ?>" required>
                        <div class="form-text small mt-2"><i class="bi bi-info-circle me-1"></i> Sisteme giriş yaparken ve bildirim alırken bu adresi kullanacaksınız.</div>
                    </div>
                    
                    <div class="mb-5">
                        <label class="form-label">Yeni Şifre Belirle</label>
                        <input type="password" name="new_password" class="form-control" placeholder="••••••••">
                        <div class="form-text small mt-2 text-warning fw-medium"><i class="bi bi-shield-lock me-1"></i> Şifrenizi değiştirmek istemiyorsanız bu alanı boş bırakın.</div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold rounded-pill shadow-sm py-3">
                        <i class="bi bi-save2 me-2"></i> Ayarları Güncelle
                    </button>
                </form>
            </div>

            <div class="text-center mt-4">
                <a href="login.php?action=logout" class="text-danger text-decoration-none fw-bold small"><i class="bi bi-power me-1"></i> Tüm cihazlardan güvenli çıkış yap</a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>