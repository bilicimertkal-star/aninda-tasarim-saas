<?php
/*
 * Anında Tasarım - Dinamik ve Güvenli Ödeme Ekranı (Checkout V2)
 * Mertkal BİLİCİ tarafından geliştirildi
 */

session_start();
require_once '../config/db.php';

// Oturum Kontrolü
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=checkout");
    exit;
}

$user_id = $_SESSION['user_id'];

// Kullanıcı bilgilerini çekelim
$stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch();

if ($user['plan_type'] == 'pro') {
    die("
    <div style='font-family:sans-serif; text-align:center; padding:50px;'>
        <h2 style='color:#10b981;'>Zaten PRO Pakettesiniz!</h2>
        <p>İlginiz için teşekkür ederiz. Sınırları çoktan kaldırdınız.</p>
        <a href='dashboard.php' style='display:inline-block; margin-top:20px; padding:10px 20px; background:#2563eb; color:#fff; text-decoration:none; border-radius:50px;'>Panele Dön</a>
    </div>");
}

// --- ABONELİK TABLOSU KONTROLÜ VE OLUŞTURMA ---
$db->exec("CREATE TABLE IF NOT EXISTS subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    start_date DATETIME,
    end_date DATETIME,
    payment_status VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// --- DİNAMİK AYARLARI ÇEK (Admin panelindeki ayarlar) ---
$settings = [];
try {
    $stmtSettings = $db->query("SELECT setting_key, setting_value FROM settings");
    $settings = $stmtSettings->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (Exception $e) {}

$pro_price = $settings['pro_price'] ?? '499';
$pro_period = strtolower($settings['pro_period'] ?? 'yıllık');

// Abonelik bitiş süresini periyoda göre hesaplama zekası
$period_math = '+1 year';
if (strpos($pro_period, 'ay') !== false) {
    $period_math = '+1 month';
} elseif (strpos($pro_period, 'ömür') !== false) {
    $period_math = '+100 years';
}

// --- FORM GÖNDERİLDİĞİNDE (SİMÜLASYON) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['process_payment'])) {
    
    // 1. Kullanıcının planını 'pro' yap
    $updateUser = $db->prepare("UPDATE users SET plan_type = 'pro' WHERE id = :id");
    $updateUser->execute([':id' => $user_id]);

    // 2. Abonelikler tablosuna kaydet
    $start_date = date('Y-m-d H:i:s');
    $end_date = date('Y-m-d H:i:s', strtotime($period_math));
    
    $insertSub = $db->prepare("INSERT INTO subscriptions (user_id, start_date, end_date, payment_status) VALUES (:uid, :sdate, :edate, 'success')");
    $insertSub->execute([
        ':uid' => $user_id,
        ':sdate' => $start_date,
        ':edate' => $end_date
    ]);

    // İşlem başarılı, panele yönlendir
    header("Location: dashboard.php?upgrade=success");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Güvenli Ödeme | AnındaTasarım</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --bg: #f8fafc; --brand: #2563eb; --dark: #0f172a; --card-bg: #ffffff; }
        body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; }
        
        .checkout-header { text-align: center; margin-bottom: 40px; margin-top: 30px; }
        .checkout-header .logo { font-size: 1.8rem; font-weight: 800; color: var(--dark); text-decoration: none; letter-spacing: -0.5px; }
        .checkout-header .logo span { color: var(--brand); }
        
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.04); background: var(--card-bg); overflow: hidden; }
        
        .summary-box { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; padding: 40px; height: 100%; position: relative; }
        .summary-box::before { content: ''; position: absolute; right: -50px; top: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%; }
        
        .form-control { border-radius: 12px; padding: 15px 20px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 15px; font-weight: 500; transition: 0.3s; }
        .form-control:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
        .form-label { font-weight: 700; color: var(--dark); font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        
        .btn-pay { background: #10b981; color: #fff; font-weight: 800; font-size: 1.1rem; padding: 18px; border-radius: 15px; border: none; width: 100%; transition: 0.3s; box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2); display: flex; justify-content: center; align-items: center; gap: 10px; }
        .btn-pay:hover { background: #059669; transform: translateY(-2px); box-shadow: 0 15px 25px rgba(16, 185, 129, 0.3); color: #fff; }
        .btn-pay.loading { background: #94a3b8; pointer-events: none; box-shadow: none; }
        
        .secure-badge { display: flex; align-items: center; gap: 10px; justify-content: center; margin-top: 20px; font-size: 13px; font-weight: 600; color: #64748b; }
        .secure-badge i { color: #10b981; font-size: 18px; }
    </style>
</head>
<body>

<div class="container">
    <div class="checkout-header">
        <a href="dashboard.php" class="logo">Anında<span>Tasarım</span></a>
        <p class="text-muted mt-2 fw-medium">Saniyeler içinde sınırları kaldırın.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">
            <div class="card row flex-row mx-0">
                
                <!-- SİPARİŞ ÖZETİ (SOL TARAF) -->
                <div class="col-md-5 p-0">
                    <div class="summary-box">
                        <div class="position-relative z-1">
                            <span class="badge bg-white text-dark mb-3 px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">SİPARİŞ ÖZETİ</span>
                            <h3 class="fw-bold mb-4">Premium (PRO) Paket</h3>
                            
                            <div class="d-flex align-items-baseline mb-4">
                                <span class="fs-4 fw-bold me-1">₺</span>
                                <span class="fw-bold" style="font-size: 3.5rem; line-height: 1;"><?= htmlspecialchars($pro_price) ?></span>
                                <span class="text-white-50 ms-2 fw-medium">/<?= htmlspecialchars($pro_period) ?></span>
                            </div>

                            <ul class="list-unstyled mb-5">
                                <li class="mb-3 d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill text-success fs-5"></i> <span class="fw-medium">Özel Alan Adı (Domain) Bağlama</span></li>
                                <li class="mb-3 d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill text-success fs-5"></i> <span class="fw-medium">Sınırsız Sayfa ve Site Üretimi</span></li>
                                <li class="mb-3 d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill text-success fs-5"></i> <span class="fw-medium">Premium Modüller ve Şablonlar</span></li>
                                <li class="mb-3 d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill text-success fs-5"></i> <span class="fw-medium">Marka Reklamını Kaldırma</span></li>
                            </ul>

                            <hr class="border-secondary opacity-50 mb-4">
                            <div class="d-flex justify-content-between align-items-center fw-bold fs-5">
                                <span>Toplam</span>
                                <span>₺<?= htmlspecialchars($pro_price) ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KREDİ KARTI FORMU (SAĞ TARAF) -->
                <div class="col-md-7 p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold m-0 text-dark">Ödeme Bilgileri</h4>
                        <div class="d-flex gap-2">
                            <i class="bi bi-credit-card-2-front-fill text-primary fs-3"></i>
                            <i class="bi bi-shield-lock-fill text-success fs-3"></i>
                        </div>
                    </div>

                    <form action="" method="POST" id="checkoutForm">
                        <div class="mb-4">
                            <label class="form-label">Kart Üzerindeki İsim</label>
                            <input type="text" class="form-control" placeholder="AD SOYAD" required autocomplete="cc-name">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Kart Numarası</label>
                            <input type="text" id="cc-number" class="form-control" placeholder="0000 0000 0000 0000" maxlength="19" required autocomplete="cc-number">
                        </div>
                        
                        <div class="row mb-5">
                            <div class="col-6">
                                <label class="form-label">Son Kullanma</label>
                                <input type="text" id="cc-exp" class="form-control" placeholder="AA/YY" maxlength="5" required autocomplete="cc-exp">
                            </div>
                            <div class="col-6">
                                <label class="form-label">CVC / CVV</label>
                                <input type="password" class="form-control" placeholder="•••" maxlength="3" required autocomplete="cc-csc">
                            </div>
                        </div>

                        <!-- Gizli Input: Formun tetiklendiğini anlamak için -->
                        <input type="hidden" name="process_payment" value="1">
                        
                        <button type="submit" id="payBtn" class="btn btn-pay">
                            <i class="bi bi-lock-fill"></i> ₺<?= htmlspecialchars($pro_price) ?> Tutarında Güvenli Öde
                        </button>
                        
                        <div class="secure-badge">
                            <i class="bi bi-shield-check"></i>
                            <span>256-bit SSL Güvencesiyle Şifrelenmiştir. <br> (Test Simülasyonudur, gerçek çekim yapılmaz.)</span>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    // Kart Numarası Formatlama (0000 0000 0000 0000)
    const ccNumber = document.getElementById('cc-number');
    ccNumber.addEventListener('input', function (e) {
        let target = e.target;
        let position = target.selectionStart;
        let length = target.value.length;
        let value = target.value.replace(/\D/g, '').substring(0, 16);
        value = value != '' ? value.match(/.{1,4}/g).join(' ') : '';
        target.value = value;
    });

    // Son Kullanma Tarihi Formatlama (AA/YY)
    const ccExp = document.getElementById('cc-exp');
    ccExp.addEventListener('input', function(e){
        let value = e.target.value.replace(/\D/g, '').substring(0,4);
        if (value.length >= 2) {
            value = value.substring(0,2) + '/' + value.substring(2,4);
        }
        e.target.value = value;
    });

    // Form Gönderim Animasyonu
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('payBtn');
        btn.classList.add('loading');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> İşleminiz Gerçekleştiriliyor...';
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>