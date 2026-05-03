<?php
/*
 * Anında Tasarım - Dinamik ve Güvenli Ödeme Ekranı (Checkout V3 - Havale Modüllü)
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
$cc_active = (!isset($settings['cc_active']) || $settings['cc_active'] == '1');
$eft_active = (!isset($settings['eft_active']) || $settings['eft_active'] == '1');
$eft_details = $settings['eft_details'] ?? "IBAN bilgileri admin panelinden girilmemiş.";

// Abonelik bitiş süresini periyoda göre hesaplama zekası
$period_math = '+1 year';
if (strpos($pro_period, 'ay') !== false) {
    $period_math = '+1 month';
} elseif (strpos($pro_period, 'ömür') !== false) {
    $period_math = '+100 years';
}

// --- FORM GÖNDERİLDİĞİNDE ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['payment_method'])) {
    
    $method = $_POST['payment_method']; // 'cc' veya 'eft'
    $payment_status = ($method == 'eft') ? 'pending_eft' : 'success'; // Havale ise onaya düşer
    
    // 1. Kullanıcının planını 'pro' yap (Simülasyon gereği her iki durumda da panele erişim veriyoruz, ancak statüye göre kısıtlanabilir)
    $updateUser = $db->prepare("UPDATE users SET plan_type = 'pro' WHERE id = :id");
    $updateUser->execute([':id' => $user_id]);

    // 2. Abonelikler tablosuna kaydet
    $start_date = date('Y-m-d H:i:s');
    $end_date = date('Y-m-d H:i:s', strtotime($period_math));
    
    $insertSub = $db->prepare("INSERT INTO subscriptions (user_id, start_date, end_date, payment_status) VALUES (:uid, :sdate, :edate, :pstatus)");
    $insertSub->execute([
        ':uid' => $user_id,
        ':sdate' => $start_date,
        ':edate' => $end_date,
        ':pstatus' => $payment_status
    ]);

    // İşlem başarılı, panele yönlendir
    $redirect_msg = ($method == 'eft') ? 'upgrade=pending' : 'upgrade=success';
    header("Location: dashboard.php?" . $redirect_msg);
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
        
        /* Method Selection Tabs */
        .payment-method-selector { display: flex; gap: 15px; margin-bottom: 30px; }
        .method-btn { flex: 1; text-align: center; padding: 20px 10px; border: 2px solid #e2e8f0; border-radius: 16px; cursor: pointer; transition: 0.3s; background: #fff; color: var(--dark); font-weight: 700; }
        .method-btn:hover { border-color: #cbd5e1; background: #f8fafc; }
        .method-btn.active { border-color: var(--brand); background: rgba(37,99,235,0.05); color: var(--brand); box-shadow: 0 5px 15px rgba(37,99,235,0.1); }
        .method-btn i { font-size: 1.8rem; display: block; margin-bottom: 10px; }

        .form-control { border-radius: 12px; padding: 15px 20px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 15px; font-weight: 500; transition: 0.3s; }
        .form-control:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
        .form-label { font-weight: 700; color: var(--dark); font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        
        .btn-pay { background: #10b981; color: #fff; font-weight: 800; font-size: 1.1rem; padding: 18px; border-radius: 15px; border: none; width: 100%; transition: 0.3s; box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2); display: flex; justify-content: center; align-items: center; gap: 10px; }
        .btn-pay:hover { background: #059669; transform: translateY(-2px); box-shadow: 0 15px 25px rgba(16, 185, 129, 0.3); color: #fff; }
        .btn-pay.loading { background: #94a3b8; pointer-events: none; box-shadow: none; }
        
        .secure-badge { display: flex; align-items: center; gap: 10px; justify-content: center; margin-top: 20px; font-size: 13px; font-weight: 600; color: #64748b; }
        .secure-badge i { color: #10b981; font-size: 18px; }

        /* EFT Details Box */
        .eft-box { background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 16px; padding: 30px; display: none; }
        .eft-box.active { display: block; animation: fadeIn 0.4s ease; }
        .cc-box { display: none; }
        .cc-box.active { display: block; animation: fadeIn 0.4s ease; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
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

                <!-- ÖDEME FORMU (SAĞ TARAF) -->
                <div class="col-md-7 p-4 p-md-5">
                    <h4 class="fw-bold mb-4 text-dark">Nasıl Ödemek İstersiniz?</h4>

                    <!-- Ödeme Yöntemi Seçimi -->
                    <div class="payment-method-selector">
                        <?php if($cc_active): ?>
                        <div class="method-btn active" onclick="setPaymentMethod('cc', this)">
                            <i class="bi bi-credit-card-2-front-fill"></i>
                            Kredi / Banka Kartı
                        </div>
                        <?php endif; ?>

                        <?php if($eft_active): ?>
                        <div class="method-btn <?= !$cc_active ? 'active' : '' ?>" onclick="setPaymentMethod('eft', this)">
                            <i class="bi bi-bank2"></i>
                            Havale / EFT
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if(!$cc_active && !$eft_active): ?>
                        <div class="alert alert-danger fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Sistemde aktif bir ödeme yöntemi bulunmuyor.</div>
                    <?php else: ?>

                    <form action="" method="POST" id="checkoutForm">
                        <input type="hidden" name="payment_method" id="payment_method_input" value="<?= $cc_active ? 'cc' : 'eft' ?>">
                        
                        <!-- KREDİ KARTI KUTUSU -->
                        <div id="cc-section" class="cc-box <?= $cc_active ? 'active' : '' ?>">
                            <div class="mb-4">
                                <label class="form-label">Kart Üzerindeki İsim</label>
                                <input type="text" id="cc-name-field" class="form-control" placeholder="AD SOYAD" required autocomplete="cc-name">
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Kart Numarası</label>
                                <input type="text" id="cc-number" class="form-control" placeholder="0000 0000 0000 0000" maxlength="19" required autocomplete="cc-number">
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-6">
                                    <label class="form-label">Son Kullanma</label>
                                    <input type="text" id="cc-exp" class="form-control" placeholder="AA/YY" maxlength="5" required autocomplete="cc-exp">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">CVC / CVV</label>
                                    <input type="password" id="cc-cvc-field" class="form-control" placeholder="•••" maxlength="3" required autocomplete="cc-csc">
                                </div>
                            </div>
                        </div>

                        <!-- HAVALE/EFT KUTUSU -->
                        <div id="eft-section" class="eft-box <?= !$cc_active ? 'active' : '' ?>">
                            <h6 class="fw-bold text-success mb-3"><i class="bi bi-info-circle-fill me-1"></i> Banka Hesap Bilgilerimiz</h6>
                            <p class="text-muted small mb-4">Lütfen ödemeyi aşağıdaki IBAN adresine gönderin. Açıklama kısmına <strong><?= htmlspecialchars($user['email']) ?></strong> yazmayı unutmayınız.</p>
                            
                            <div class="bg-white border p-4 rounded-3 font-monospace fw-bold text-dark mb-4 shadow-sm" style="font-size: 0.9rem;">
                                <?= nl2br(htmlspecialchars($eft_details)) ?>
                            </div>

                            <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-dark small fw-medium">
                                <i class="bi bi-clock-history me-1"></i> Ödemenizi yaptıktan sonra alttaki butona tıklayın. Sistem yöneticisi onayladığında paketiniz aktifleşecektir.
                            </div>
                        </div>

                        <button type="submit" id="payBtn" class="btn btn-pay mt-2">
                            <span id="btn-text-cc" class="<?= !$cc_active ? 'd-none' : '' ?>"><i class="bi bi-lock-fill"></i> ₺<?= htmlspecialchars($pro_price) ?> Güvenli Öde</span>
                            <span id="btn-text-eft" class="<?= $cc_active ? 'd-none' : '' ?>"><i class="bi bi-check-circle-fill"></i> Ödemeyi Gönderdim (Bildir)</span>
                        </button>
                        
                        <div class="secure-badge">
                            <i class="bi bi-shield-check"></i>
                            <span>256-bit SSL Güvencesiyle Şifrelenmiştir.</span>
                        </div>
                    </form>
                    <?php endif; ?>

                </div>

            </div>
        </div>
    </div>
</div>

<script>
    // Ödeme Yöntemi Değiştirme
    function setPaymentMethod(method, element) {
        // Buton Aktifliği
        document.querySelectorAll('.method-btn').forEach(btn => btn.classList.remove('active'));
        element.classList.add('active');

        // Input Değeri
        document.getElementById('payment_method_input').value = method;

        // Görünümler
        const ccSection = document.getElementById('cc-section');
        const eftSection = document.getElementById('eft-section');
        const btnTextCC = document.getElementById('btn-text-cc');
        const btnTextEFT = document.getElementById('btn-text-eft');
        
        // Form Required alanlarını dinamik yönet (EFT seçilince CC form zorunlulukları kalkmalı)
        const ccInputs = [document.getElementById('cc-name-field'), document.getElementById('cc-number'), document.getElementById('cc-exp'), document.getElementById('cc-cvc-field')];

        if (method === 'cc') {
            eftSection.classList.remove('active');
            ccSection.classList.add('active');
            btnTextEFT.classList.add('d-none');
            btnTextCC.classList.remove('d-none');
            ccInputs.forEach(input => { if(input) input.setAttribute('required', 'required'); });
        } else {
            ccSection.classList.remove('active');
            eftSection.classList.add('active');
            btnTextCC.classList.add('d-none');
            btnTextEFT.classList.remove('d-none');
            ccInputs.forEach(input => { if(input) input.removeAttribute('required'); });
        }
    }

    // Kart Numarası Formatlama (0000 0000 0000 0000)
    const ccNumber = document.getElementById('cc-number');
    if(ccNumber) {
        ccNumber.addEventListener('input', function (e) {
            let target = e.target;
            let value = target.value.replace(/\D/g, '').substring(0, 16);
            value = value != '' ? value.match(/.{1,4}/g).join(' ') : '';
            target.value = value;
        });
    }

    // Son Kullanma Tarihi Formatlama (AA/YY)
    const ccExp = document.getElementById('cc-exp');
    if(ccExp) {
        ccExp.addEventListener('input', function(e){
            let value = e.target.value.replace(/\D/g, '').substring(0,4);
            if (value.length >= 2) {
                value = value.substring(0,2) + '/' + value.substring(2,4);
            }
            e.target.value = value;
        });
    }

    // Form Gönderim Animasyonu
    const form = document.getElementById('checkoutForm');
    if(form) {
        form.addEventListener('submit', function(e) {
            const btn = document.getElementById('payBtn');
            const method = document.getElementById('payment_method_input').value;
            btn.classList.add('loading');
            
            if(method === 'cc') {
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Ödeme Alınıyor...';
            } else {
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Talebiniz İletiliyor...';
            }
        });
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>