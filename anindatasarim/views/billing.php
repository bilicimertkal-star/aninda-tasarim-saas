<?php
/*
 * Anında Tasarım - Fatura ve Abonelik Yönetimi (Billing Panel)
 * Mertkal BİLİCİ tarafından geliştirildi
 */
session_start();
require_once '../config/db.php';

// Oturum kontrolü
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Kullanıcı Bilgilerini Çek
$stmtUser = $db->prepare("SELECT email, plan_type FROM users WHERE id = :id");
$stmtUser->execute([':id' => $user_id]);
$currentUser = $stmtUser->fetch();
$is_pro = ($currentUser['plan_type'] == 'pro');

// Fiyat Ayarlarını Çek
$settings = [];
try {
    $stmtSettings = $db->query("SELECT setting_key, setting_value FROM settings");
    $settings = $stmtSettings->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (Exception $e) {}
$pro_price = $settings['pro_price'] ?? '499';
$pro_period = $settings['pro_period'] ?? 'yıllık';

// Aktif Aboneliği Çek
$active_sub = null;
$days_left = 0;
$progress_percent = 0;

if ($is_pro) {
    $stmtSub = $db->prepare("SELECT * FROM subscriptions WHERE user_id = :uid AND payment_status = 'success' AND end_date > NOW() ORDER BY end_date DESC LIMIT 1");
    $stmtSub->execute([':uid' => $user_id]);
    $active_sub = $stmtSub->fetch();
    
    if ($active_sub) {
        $start = new DateTime($active_sub['start_date']);
        $end = new DateTime($active_sub['end_date']);
        $now = new DateTime();
        
        $total_days = $start->diff($end)->days;
        $passed_days = $start->diff($now)->days;
        
        $days_left = $end->diff($now)->days;
        $progress_percent = ($total_days > 0) ? ($passed_days / $total_days) * 100 : 100;
        if ($progress_percent > 100) $progress_percent = 100;
    }
}

// Tüm Ödeme Geçmişini Çek (created_at yerine garantili olan start_date kullanıldı)
$stmtHist = $db->prepare("SELECT * FROM subscriptions WHERE user_id = :uid ORDER BY start_date DESC");
$stmtHist->execute([':uid' => $user_id]);
$invoices = $stmtHist->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faturalar ve Abonelik | AnındaTasarım</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --bg: #f8fafc; --dark: #0f172a; --brand: #3b82f6; --card-bg: #ffffff; }
        body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; }
        
        .navbar-custom { background-color: var(--card-bg); padding: 15px 0; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .brand { font-weight: 800; font-size: 1.5rem; text-decoration: none; color: var(--dark); letter-spacing: -0.5px; }
        .brand span { color: var(--brand); }

        .card { border: none; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
        
        .plan-card { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; position: relative; overflow: hidden; }
        .plan-card::before { content: ''; position: absolute; right: -50px; top: -50px; width: 250px; height: 250px; background: rgba(255,255,255,0.03); border-radius: 50%; }
        
        .table thead th { background-color: transparent; text-transform: uppercase; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px; color: #64748b; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; }
        .table td { vertical-align: middle; border-bottom: 1px solid #f1f5f9; padding: 18px 10px; font-weight: 500; }
        
        .invoice-btn { padding: 6px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; transition: 0.2s; }
        .invoice-btn:hover { background: #f1f5f9; }
        
        @media print {
            body * { visibility: hidden; }
            #printableInvoice, #printableInvoice * { visibility: visible; }
            #printableInvoice { position: absolute; left: 0; top: 0; width: 100%; }
        }
    </style>
</head>
<body>

<nav class="navbar-custom mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="dashboard.php" class="brand">Anında<span>Tasarım</span></a>
        <div>
            <a href="dashboard.php" class="btn btn-light border rounded-pill fw-bold shadow-sm px-4"><i class="bi bi-arrow-left me-1"></i> Panele Dön</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="mb-4">
        <h3 class="fw-bold m-0"><i class="bi bi-credit-card-2-front text-primary me-2"></i>Faturalar ve Abonelik</h3>
        <p class="text-muted m-0">Abonelik planınızı, ödeme geçmişinizi ve faturalarınızı buradan yönetebilirsiniz.</p>
    </div>

    <div class="row g-4 mb-5">
        <!-- AKTİF PLAN BİLGİSİ -->
        <div class="col-lg-5">
            <div class="card plan-card p-4 h-100">
                <div class="position-relative z-1">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="badge bg-white text-dark px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">MEVCUT PLANINIZ</span>
                        <?php if($is_pro): ?>
                            <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-50 px-3 py-2 rounded-pill">Sınırlı Plan</span>
                        <?php endif; ?>
                    </div>
                    
                    <h2 class="fw-bold mb-1"><?= $is_pro ? 'Premium (PRO)' : 'Başlangıç (Free)' ?></h2>
                    
                    <?php if($is_pro && $active_sub): ?>
                        <p class="text-white-50 fw-medium mb-4">Aboneliğiniz tüm premium özellikleri kapsar.</p>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small fw-bold mb-2">
                                <span class="text-white-50">Dönem Kullanımı</span>
                                <span>Kalan: <?= $days_left ?> Gün</span>
                            </div>
                            <div class="progress bg-white bg-opacity-10" style="height: 8px; border-radius: 10px;">
                                <div class="progress-bar <?= $days_left < 7 ? 'bg-danger' : 'bg-primary' ?>" style="width: <?= $progress_percent ?>%"></div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top border-secondary border-opacity-50">
                            <div>
                                <small class="text-white-50 d-block">Sonraki Ödeme Tarihi</small>
                                <span class="fw-bold fs-5"><?= date('d.m.Y', strtotime($active_sub['end_date'])) ?></span>
                            </div>
                            <a href="#" class="btn btn-outline-light rounded-pill fw-bold btn-sm px-3">Planı İptal Et</a>
                        </div>
                    <?php else: ?>
                        <p class="text-white-50 fw-medium mb-4">Sadece 1 adet proje yayınlayabilirsiniz.</p>
                        <div class="bg-white bg-opacity-10 p-3 rounded-3 mb-4">
                            <ul class="list-unstyled m-0 small fw-medium text-light">
                                <li class="mb-2"><i class="bi bi-x-circle text-danger me-2"></i> Özel Domain Eklenemez</li>
                                <li class="mb-2"><i class="bi bi-x-circle text-danger me-2"></i> Premium Şablonlar Kilitli</li>
                                <li><i class="bi bi-x-circle text-danger me-2"></i> Pazarlama Araçları Yok</li>
                            </ul>
                        </div>
                        <a href="pricing.php" class="btn btn-warning w-100 rounded-pill fw-bold text-dark py-3 shadow-sm">
                            <i class="bi bi-rocket-takeoff me-2"></i> PRO Pakete Yükselt
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- ÖDEME BİLGİSİ & KART -->
        <div class="col-lg-7">
            <div class="card p-4 h-100">
                <h5 class="fw-bold mb-4">Ödeme Yöntemi</h5>
                
                <?php if($is_pro): ?>
                <div class="border rounded-4 p-4 mb-4 d-flex justify-content-between align-items-center bg-light">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-white border rounded p-2 shadow-sm d-flex align-items-center justify-content-center" style="width: 60px; height: 40px;">
                            <i class="bi bi-credit-card-2-front-fill text-primary fs-3"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold m-0 text-dark">Mastercard ile biten **** 4242</h6>
                            <small class="text-muted">Son Kullanma: 12/26</small>
                        </div>
                    </div>
                    <button class="btn btn-light border fw-bold rounded-pill btn-sm px-3">Güncelle</button>
                </div>
                <p class="small text-muted m-0"><i class="bi bi-info-circle me-1"></i> Aboneliğiniz her <?= $pro_period ?> otomatik olarak bu karttan yenilenecektir. İşlemler PayTR / Iyzico güvencesiyle saklanmaktadır.</p>
                <?php else: ?>
                <div class="text-center py-4 bg-light rounded-4 border border-dashed">
                    <i class="bi bi-credit-card opacity-25" style="font-size: 3rem;"></i>
                    <p class="text-muted fw-medium mt-3 mb-0">Sistemde kayıtlı bir ödeme yönteminiz bulunmuyor.<br>PRO pakete geçtiğinizde buraya eklenecektir.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- GEÇMİŞ FATURALAR -->
    <div class="card p-4">
        <h5 class="fw-bold mb-4">Fatura ve Ödeme Geçmişi</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Tarih</th>
                        <th>Açıklama</th>
                        <th>Tutar</th>
                        <th>Durum</th>
                        <th class="text-end pe-3">Belge</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($invoices) > 0): foreach($invoices as $inv): ?>
                    <tr>
                        <td class="ps-3 text-muted"><?= date('d M Y', strtotime($inv['start_date'])) ?></td>
                        <td>
                            <span class="fw-bold text-dark d-block">Premium Plan (<?= ucfirst($pro_period) ?>)</span>
                            <span class="small text-muted">Abonelik Yenileme/Başlatma</span>
                        </td>
                        <td class="fw-bold text-dark">₺<?= $pro_price ?></td>
                        <td>
                            <?php if($inv['payment_status'] == 'success'): ?>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i class="bi bi-check-circle me-1"></i> Ödendi</span>
                            <?php else: ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1"><i class="bi bi-x-circle me-1"></i> İptal / Süresi Doldu</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-3">
                            <?php if($inv['payment_status'] == 'success'): ?>
                                <button onclick="printInvoice('INV-<?= str_pad($inv['id'], 6, '0', STR_PAD_LEFT) ?>', '<?= date('d.m.Y', strtotime($inv['start_date'])) ?>', '<?= $pro_price ?>')" class="btn btn-outline-dark invoice-btn">
                                    <i class="bi bi-download me-1"></i> İndir
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-receipt fs-1 text-muted opacity-25"></i>
                            <p class="text-muted fw-medium mt-2 m-0">Henüz herhangi bir fatura hareketiniz bulunmuyor.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- YAZDIRILABİLİR FATURA ŞABLONU (Ekranda gizli) -->
<div id="printableInvoice" class="d-none bg-white p-5" style="max-width: 800px; margin: 0 auto;">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
        <div>
            <h2 class="fw-bold" style="color: var(--brand);">AnındaTasarım</h2>
            <p class="text-muted m-0 small">Dijital Dönüşüm Hizmetleri A.Ş.</p>
            <p class="text-muted m-0 small">Mersis No: 012345678900001</p>
        </div>
        <div class="text-end">
            <h1 class="fw-bold text-dark m-0">FATURA</h1>
            <p class="fw-bold text-muted m-0" id="invNo">INV-000000</p>
        </div>
    </div>
    
    <div class="row mb-5">
        <div class="col-6">
            <h6 class="text-muted fw-bold text-uppercase mb-2">Fatura Kesilen:</h6>
            <h5 class="fw-bold text-dark m-0"><?= explode('@', $currentUser['email'])[0] ?></h5>
            <p class="text-muted m-0"><?= $currentUser['email'] ?></p>
        </div>
        <div class="col-6 text-end">
            <h6 class="text-muted fw-bold text-uppercase mb-2">Fatura Tarihi:</h6>
            <h5 class="fw-bold text-dark m-0" id="invDate">00.00.0000</h5>
        </div>
    </div>

    <table class="table border mb-5">
        <thead class="table-light">
            <tr>
                <th>Hizmet Açıklaması</th>
                <th class="text-end">Tutar</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="py-3 fw-medium">AnındaTasarım Premium Plan (<?= ucfirst($pro_period) ?> Abonelik)</td>
                <td class="py-3 text-end fw-bold">₺<span id="invAmount">0</span></td>
            </tr>
        </tbody>
        <tfoot class="border-top-0">
            <tr>
                <td class="text-end fw-bold text-muted pb-1 pt-3">Ara Toplam:</td>
                <td class="text-end fw-bold pb-1 pt-3">₺<span id="invSub">0</span></td>
            </tr>
            <tr>
                <td class="text-end fw-bold text-muted pb-1">KDV (%20):</td>
                <td class="text-end fw-bold pb-1">₺<span id="invTax">0</span></td>
            </tr>
            <tr>
                <td class="text-end fw-bold text-dark fs-5 pt-3">Genel Toplam:</td>
                <td class="text-end fw-bold text-brand fs-5 pt-3">₺<span id="invTotal">0</span></td>
            </tr>
        </tfoot>
    </table>
    
    <div class="text-center text-muted small mt-5 pt-5 border-top">
        Bu belge sistem tarafından otomatik oluşturulmuş bir e-arşiv fatura kopyasıdır.<br>
        Bizi tercih ettiğiniz için teşekkür ederiz.
    </div>
</div>

<script>
    function printInvoice(invNo, date, amount) {
        // Fatura verilerini doldur
        document.getElementById('invNo').innerText = invNo;
        document.getElementById('invDate').innerText = date;
        
        let total = parseFloat(amount);
        let subtotal = total / 1.20;
        let tax = total - subtotal;
        
        document.getElementById('invAmount').innerText = subtotal.toFixed(2);
        document.getElementById('invSub').innerText = subtotal.toFixed(2);
        document.getElementById('invTax').innerText = tax.toFixed(2);
        document.getElementById('invTotal').innerText = total.toFixed(2);

        // Orijinal içeriği gizle, faturayı göster ve yazdır
        document.body.classList.add('d-none');
        document.getElementById('printableInvoice').classList.remove('d-none');
        document.getElementById('printableInvoice').classList.add('d-block');
        
        window.print();
        
        // Ekranı eski haline getir
        setTimeout(() => {
            document.body.classList.remove('d-none');
            document.getElementById('printableInvoice').classList.add('d-none');
            document.getElementById('printableInvoice').classList.remove('d-block');
        }, 500);
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>