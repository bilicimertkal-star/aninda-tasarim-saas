<?php
/*
 * Anında Tasarım - Dinamik Fiyatlandırma ve Paketler (Elite SaaS Edition)
 * Mertkal BİLİCİ tarafından geliştirildi
 */

session_start();
require_once '../config/db.php';

// Ayarları Veritabanından Çek (Admin panelinden yönetilen veriler)
$settings = [];
try {
    // Eğer tablo varsa ayarları çek
    $stmtSettings = $db->query("SELECT setting_key, setting_value FROM settings");
    $settings = $stmtSettings->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (Exception $e) {
    // Tablo henüz oluşturulmadıysa boş dizi döner, varsayılanlar çalışır.
}

// Admin panelinden gelen veya varsayılan veriler
$pro_price = $settings['pro_price'] ?? '499';
$pro_period = $settings['pro_period'] ?? 'yıllık';

$free_features_text = $settings['free_features'] ?? "1 Adet Web Projesi\n.anindatasarim.com.tr Alt Alan Adı\nTemel Şablon Erişimi\nStandart Destek";
$free_features = array_filter(explode("\n", str_replace("\r", "", $free_features_text)));

$pro_features_text = $settings['pro_features'] ?? "Sınırsız Web Projesi\nKendi Alan Adınızı (Domain) Bağlama\nTüm Premium Şablonlara Erişim\nAnındaTasarım Reklamını Kaldırma\nSEO ve Pazarlama Araçları (Pixel/Analytics)\nÖncelikli 7/24 Teknik Destek";
$pro_features = array_filter(explode("\n", str_replace("\r", "", $pro_features_text)));

// Kullanıcı Durumu Kontrolü
$is_logged_in = isset($_SESSION['user_id']);
$current_plan = 'free';

if ($is_logged_in) {
    $stmt = $db->prepare("SELECT plan_type FROM users WHERE id = :id");
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();
    if ($user) {
        $current_plan = strtolower($user['plan_type']);
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paketler ve Fiyatlandırma | AnındaTasarım</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --bg: #f8fafc; --brand: #3b82f6; --dark: #0f172a; --card-bg: #ffffff; }
        body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; overflow-x: hidden; }
        
        .pricing-header { padding: 80px 0 60px; text-align: center; }
        .pricing-header h1 { font-weight: 800; color: var(--dark); font-size: 3rem; letter-spacing: -1px; margin-bottom: 15px; }
        .pricing-header p { font-size: 1.2rem; color: #64748b; max-width: 600px; margin: 0 auto; }

        .pricing-card { border: 1px solid #e2e8f0; border-radius: 24px; padding: 40px; transition: 0.4s; background: var(--card-bg); position: relative; overflow: hidden; height: 100%; display: flex; flex-direction: column; }
        .pricing-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.06); }
        
        /* PRO KART TASARIMI */
        .pro-card { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; border: none; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2); transform: scale(1.05); z-index: 2; }
        .pro-card:hover { transform: scale(1.05) translateY(-10px); box-shadow: 0 30px 50px rgba(15, 23, 42, 0.3); }
        .badge-pro { position: absolute; top: 0; right: 0; background: linear-gradient(90deg, #3b82f6, #8b5cf6); color: white; padding: 8px 25px; border-radius: 0 24px 0 20px; font-weight: 800; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; box-shadow: -5px 5px 15px rgba(0,0,0,0.1); }

        .price-text { font-size: 3.5rem; font-weight: 800; line-height: 1; margin: 30px 0; }
        .price-period { font-size: 1.2rem; font-weight: 500; color: #94a3b8; }
        .pro-card .price-period { color: #cbd5e1; }

        .feature-list { list-style: none; padding: 0; margin-bottom: 40px; flex-grow: 1; }
        .feature-list li { margin-bottom: 18px; display: flex; align-items: flex-start; gap: 12px; font-weight: 600; font-size: 15px; }
        .feature-list .bi-check-circle-fill { color: #10b981; font-size: 1.2rem; margin-top: -2px; }
        .pro-card .feature-list .bi-check-circle-fill { color: #34d399; }
        
        .btn-plan { border-radius: 50px; font-weight: 700; padding: 15px; font-size: 1.1rem; transition: 0.3s; width: 100%; border: 2px solid transparent; }
        .btn-free { background: #f1f5f9; color: var(--dark); border-color: #e2e8f0; }
        .btn-free:hover { background: #e2e8f0; color: var(--dark); }
        .btn-pro { background: var(--brand); color: #fff; box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2); }
        .btn-pro:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 15px 25px rgba(59, 130, 246, 0.4); color: #fff; }

        @media (max-width: 991px) {
            .pro-card { transform: scale(1); margin-top: 20px; }
            .pro-card:hover { transform: translateY(-5px); }
        }
    </style>
</head>
<body>

<div class="container pb-5">
    
    <!-- Üst Bar -->
    <div class="pt-4">
        <a href="<?= $is_logged_in ? 'dashboard.php' : 'index.php' ?>" class="btn btn-white bg-white shadow-sm border rounded-pill fw-bold px-4 py-2">
            <i class="bi bi-arrow-left me-2"></i> Geri Dön
        </a>
    </div>

    <!-- Başlık -->
    <div class="pricing-header">
        <h1>İşletmeniz İçin En Uygun Plan</h1>
        <p>İhtiyaçlarınıza göre şekillendirilmiş, gizli ücret barındırmayan şeffaf fiyatlandırma. İstediğiniz zaman iptal edin.</p>
    </div>

    <!-- Fiyat Kartları -->
    <div class="row justify-content-center align-items-center max-w-75 mx-auto px-3">
        
        <!-- BAŞLANGIÇ (FREE) PAKETİ -->
        <div class="col-lg-5 col-md-8 mb-4 mb-lg-0 z-1">
            <div class="pricing-card">
                <h3 class="fw-bold text-dark">Başlangıç Planı</h3>
                <p class="text-muted fw-medium m-0">Sistemi test etmek isteyenler için.</p>
                <div class="price-text text-dark">₺0 <span class="price-period">/ömür boyu</span></div>
                
                <ul class="feature-list">
                    <?php foreach($free_features as $feature): ?>
                        <li><i class="bi bi-check-circle-fill"></i> <span><?= htmlspecialchars(trim($feature)) ?></span></li>
                    <?php endforeach; ?>
                </ul>
                
                <?php if(!$is_logged_in): ?>
                    <a href="login.php" class="btn btn-plan btn-free">Ücretsiz Başla</a>
                <?php elseif($current_plan == 'free' || $current_plan == 'freemium'): ?>
                    <button class="btn btn-plan btn-free opacity-50" disabled><i class="bi bi-check2 me-2"></i> Mevcut Planınız</button>
                <?php else: ?>
                    <button class="btn btn-plan btn-free opacity-50" disabled>PRO Kullanıcısısınız</button>
                <?php endif; ?>
            </div>
        </div>

        <!-- PRO (ELITE) PAKET -->
        <div class="col-lg-5 col-md-8 position-relative">
            <div class="pricing-card pro-card">
                <span class="badge-pro">En Çok Tercih Edilen</span>
                <h3 class="fw-bold text-white">Premium (PRO)</h3>
                <p class="text-white-50 fw-medium m-0">Kurumsal kimliğini yansıtmak isteyenler için.</p>
                <div class="price-text text-white">₺<?= htmlspecialchars($pro_price) ?> <span class="price-period">/<?= htmlspecialchars($pro_period) ?></span></div>
                
                <ul class="feature-list">
                    <?php foreach($pro_features as $feature): ?>
                        <li><i class="bi bi-check-circle-fill"></i> <span><?= htmlspecialchars(trim($feature)) ?></span></li>
                    <?php endforeach; ?>
                </ul>
                
                <?php if(!$is_logged_in): ?>
                    <a href="login.php?redirect=checkout" class="btn btn-plan btn-pro">Satın Almak İçin Giriş Yap</a>
                <?php elseif($current_plan == 'pro'): ?>
                    <button class="btn btn-plan btn-light text-dark opacity-75" disabled><i class="bi bi-patch-check-fill text-success me-2"></i> Pro Plan Aktif</button>
                <?php else: ?>
                    <a href="checkout.php?plan=pro" class="btn btn-plan btn-pro">Şimdi PRO'ya Yükselt</a>
                <?php endif; ?>
            </div>
        </div>

    </div>
    
    <div class="text-center mt-5 pt-4 text-muted small fw-medium">
        <i class="bi bi-shield-lock-fill me-1"></i> Tüm ödemeleriniz 256-bit SSL sertifikası ile güvence altındadır. <br> Fiyatlara KDV dahildir.
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>