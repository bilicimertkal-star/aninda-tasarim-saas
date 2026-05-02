<?php
/*
 * Anında Tasarım - Akıllı Müşteri Kontrol Paneli (Elite SaaS Edition V3)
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
$main_domain = 'anindatasarim.com.tr';

// 1. KULLANICI VE PAKET BİLGİLERİ
$stmtUser = $db->prepare("SELECT email, plan_type, created_at FROM users WHERE id = :id");
$stmtUser->execute([':id' => $user_id]);
$currentUser = $stmtUser->fetch();
$is_pro = ($currentUser['plan_type'] == 'pro');

// 2. KULLANICI SAYFALARI VE LİMİT KONTROLÜ
$stmt = $db->prepare("
    SELECT p.*, t.name as template_name 
    FROM pages p 
    JOIN templates t ON p.template_id = t.id 
    WHERE p.user_id = :uid 
    ORDER BY p.created_at DESC
");
$stmt->execute([':uid' => $user_id]);
$pages = $stmt->fetchAll();

$total_pages = count($pages);
$max_pages = $is_pro ? 9999 : 1; // Free kullanıcı 1 site, Pro sınırsız
$can_create_new = ($total_pages < $max_pages);

// 3. ANALİTİK VERİSİ (Grafik İçin)
$sevenDaysAgo = date('Y-m-d', strtotime('-6 days'));
$statsQuery = $db->prepare("
    SELECT view_date, COUNT(*) as count 
    FROM page_views 
    WHERE page_id IN (SELECT id FROM pages WHERE user_id = :uid) 
    AND view_date >= :sdate 
    GROUP BY view_date 
    ORDER BY view_date ASC
");
$statsQuery->execute([':uid' => $user_id, ':sdate' => $sevenDaysAgo]);
$rawStats = $statsQuery->fetchAll(PDO::FETCH_KEY_PAIR);

$chartLabels = [];
$chartData = [];
$total_weekly_views = 0;
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chartLabels[] = date('d M', strtotime($date));
    $val = isset($rawStats[$date]) ? $rawStats[$date] : 0;
    $chartData[] = $val;
    $total_weekly_views += $val;
}

// 4. MESAJ VERİSİ (Gelen Kutusu)
$msgQuery = $db->prepare("
    SELECT m.*, p.subdomain 
    FROM messages m 
    JOIN pages p ON m.page_id = p.id 
    WHERE p.user_id = :uid 
    ORDER BY m.created_at DESC LIMIT 5
");
$msgQuery->execute([':uid' => $user_id]);
$recentMessages = $msgQuery->fetchAll();

// Günün Saatine Göre Karşılama
$hour = date('H');
if ($hour < 12) { $greeting = "Günaydın"; $greet_icon = "bi-brightness-alt-high-fill text-warning"; }
elseif ($hour < 18) { $greeting = "İyi Günler"; $greet_icon = "bi-sun-fill text-warning"; }
else { $greeting = "İyi Akşamlar"; $greet_icon = "bi-moon-stars-fill text-primary"; }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Müşteri Paneli | AnındaTasarım</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --bg: #f4f7fe; --dark: #0f172a; --brand: #2563eb; --card-bg: #ffffff; }
        body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; overflow-x: hidden; }
        
        /* Navbar */
        .navbar-custom { background-color: var(--card-bg); padding: 15px 0; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .brand { font-weight: 800; font-size: 1.5rem; text-decoration: none; color: var(--dark); letter-spacing: -0.5px; }
        .brand span { color: var(--brand); }
        
        /* Cards */
        .card { border: none; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); background: var(--card-bg); transition: 0.3s; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.06); }
        .stat-icon { width: 55px; height: 55px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }
        
        /* Tables */
        .table thead th { background-color: transparent; text-transform: uppercase; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px; color: #64748b; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; }
        .table td { vertical-align: middle; border-bottom: 1px solid #f1f5f9; padding: 15px 10px; font-weight: 500; }
        
        /* Elements */
        .btn-action { border-radius: 12px; font-weight: 700; font-size: 0.85rem; padding: 10px 18px; transition: 0.2s; }
        .message-item { border-radius: 16px; border: 1px solid #f1f5f9; margin-bottom: 12px; transition: 0.2s; cursor: pointer; }
        .message-item:hover { border-color: var(--brand); background: #f8fafc; transform: translateX(5px); }
        
        /* Custom Widgets */
        .limit-widget { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; border-radius: 20px; padding: 30px; position: relative; overflow: hidden; }
        .limit-widget::before { content: ''; position: absolute; right: -50px; top: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%; }
        
        .domain-widget { background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-radius: 20px; padding: 30px; border: 1px solid #bfdbfe; }
    </style>
</head>
<body>

<nav class="navbar-custom mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="dashboard.php" class="brand">Anında<span>Tasarım</span></a>
        
        <div class="d-flex align-items-center gap-3">
            <?php if($is_pro): ?>
                <div class="d-none d-md-flex align-items-center bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fw-bold" style="font-size: 0.85rem;">
                    <i class="bi bi-patch-check-fill me-2 fs-5"></i> PRO Üyelik
                </div>
            <?php else: ?>
                <button data-bs-toggle="modal" data-bs-target="#upgradeModal" class="btn btn-sm btn-warning fw-bold rounded-pill px-4 d-none d-md-block shadow-sm">
                    <i class="bi bi-star-fill me-1"></i> Sınırları Kaldır
                </button>
            <?php endif; ?>
            
            <div class="dropdown">
                <button class="btn btn-light border rounded-pill d-flex align-items-center gap-2 px-3 py-2 shadow-sm" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle fs-5 text-secondary"></i>
                    <span class="fw-bold d-none d-md-block"><?= explode('@', htmlspecialchars($currentUser['email']))[0] ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2" style="border-radius: 15px; width: 220px;">
                    <li class="px-3 py-2">
                        <span class="d-block small text-muted">Kayıtlı E-Posta</span>
                        <strong class="d-block text-truncate"><?= htmlspecialchars($currentUser['email']) ?></strong>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 fw-medium" href="profile.php"><i class="bi bi-gear me-2 text-muted"></i> Hesap Ayarları</a></li>
                    <li><a class="dropdown-item py-2 fw-medium text-danger" href="login.php?action=logout"><i class="bi bi-box-arrow-right me-2"></i> Güvenli Çıkış</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="container pb-5">
    
    <!-- Karşılama ve Hızlı İşlem -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi <?= $greet_icon ?> me-2"></i><?= $greeting ?>,</h4>
            <p class="text-muted m-0">Kontrol paneline hoş geldiniz. İşte projelerinizin son durumu.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <?php if($can_create_new): ?>
                <a href="wizard.php" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm px-4"><i class="bi bi-plus-lg me-2"></i> Yeni Site Oluştur</a>
            <?php else: ?>
                <button data-bs-toggle="modal" data-bs-target="#upgradeModal" class="btn btn-dark btn-lg rounded-pill fw-bold shadow-sm px-4"><i class="bi bi-lock-fill me-2 text-warning"></i> Limit Doldu - Yükselt</button>
            <?php endif; ?>
        </div>
    </div>

    <!-- İstatistik Kartları -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-hover p-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3"><i class="bi bi-window-stack"></i></div>
                    <div>
                        <h3 class="mb-0 fw-bold"><?= $total_pages ?></h3>
                        <p class="text-muted small fw-bold text-uppercase mb-0">Aktif Site</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-hover p-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-success bg-opacity-10 text-success me-3"><i class="bi bi-graph-up-arrow"></i></div>
                    <div>
                        <h3 class="mb-0 fw-bold"><?= $total_weekly_views ?></h3>
                        <p class="text-muted small fw-bold text-uppercase mb-0">Haftalık Hit</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-hover p-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3"><i class="bi bi-envelope-paper"></i></div>
                    <div>
                        <h3 class="mb-0 fw-bold"><?= count($recentMessages) ?></h3>
                        <p class="text-muted small fw-bold text-uppercase mb-0">Son Mesajlar</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Hesap Kotası (Limit) Widget'ı -->
        <div class="col-md-3">
            <div class="limit-widget h-100">
                <div class="position-relative z-1">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small fw-bold text-white-50 text-uppercase">Kullanılan Kota</span>
                        <span class="small fw-bold"><?= $total_pages ?> / <?= $is_pro ? '∞' : '1' ?></span>
                    </div>
                    <?php $perc = $is_pro ? 100 : ($total_pages >= 1 ? 100 : 0); ?>
                    <div class="progress bg-white bg-opacity-25 mb-3" style="height: 8px; border-radius: 10px;">
                        <div class="progress-bar <?= $perc == 100 && !$is_pro ? 'bg-danger' : 'bg-success' ?>" style="width: <?= $perc ?>%"></div>
                    </div>
                    <?php if(!$is_pro): ?>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#upgradeModal" class="text-warning text-decoration-none small fw-bold"><i class="bi bi-lightning-charge-fill me-1"></i> Sınırları Kaldır</a>
                    <?php else: ?>
                        <span class="text-success small fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Sınırsız Plan Aktif</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik ve Gelen Kutusu -->
    <div class="row g-4 mb-4">
        <!-- Grafik -->
        <div class="col-lg-8">
            <div class="card h-100 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0"><i class="bi bi-activity text-primary me-2"></i>Ziyaretçi Trafiği</h5>
                    <span class="badge bg-light text-muted border text-uppercase">Son 7 Gün</span>
                </div>
                <div style="height: 300px;">
                    <canvas id="viewChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Gelen Kutusu -->
        <div class="col-lg-4">
            <div class="card h-100 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0"><i class="bi bi-chat-text text-success me-2"></i>Gelen Kutusu</h5>
                    <a href="#" class="btn btn-sm btn-light border">Tümü</a>
                </div>
                <div class="d-flex flex-column gap-2 overflow-auto" style="max-height: 300px; padding-right: 5px;">
                    <?php if($recentMessages): foreach($recentMessages as $msg): ?>
                        <div class="message-item p-3 bg-white shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-dark" style="font-size: 0.95rem;"><i class="bi bi-person-circle text-muted me-1"></i> <?= htmlspecialchars($msg['sender_name']) ?></span>
                                <span class="badge bg-light text-secondary border"><?= date('H:i', strtotime($msg['created_at'])) ?></span>
                            </div>
                            <p class="small text-muted mb-2" style="line-height: 1.5;"><?= mb_strimwidth($msg['message'], 0, 60, "...") ?></p>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25" style="font-size: 0.65rem;">Proje: <?= $msg['subdomain'] ?></span>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="text-center py-5">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-inbox text-muted fs-3"></i>
                            </div>
                            <h6 class="fw-bold text-dark">Mesaj Yok</h6>
                            <p class="text-muted small mb-0">Sitenizden henüz bir iletişim formu doldurulmadı.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Hızlı Aksiyon & QR Kod Alanı (Sadece ilk site için) -->
    <?php if(!empty($pages)): 
        $first_page = $pages[0];
        $first_page_url = !empty($first_page['custom_domain']) ? $first_page['custom_domain'] : $first_page['subdomain'].".".$main_domain;
    ?>
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="domain-widget h-100 d-flex flex-column justify-content-center">
                <h4 class="fw-bold text-primary mb-2"><i class="bi bi-globe me-2"></i> Kendi Domaininizi Bağlayın!</h4>
                <p class="text-primary text-opacity-75 fw-medium mb-4">"<?= $first_page['subdomain'] ?>.<?= $main_domain ?>" yerine "www.firmaniz.com" kullanmak çok kolay. PRO pakete geçin ve kurumsal kimliğinizi tamamlayın.</p>
                <div>
                    <a href="domain_settings.php?id=<?= $first_page['id'] ?>" class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm">Alan Adı Yönetimi <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card bg-dark text-white h-100 p-4 text-center d-flex flex-column justify-content-center">
                <h6 class="fw-bold mb-3"><i class="bi bi-qr-code-scan me-2 text-warning"></i> Dijital Kartvizitiniz</h6>
                <div class="bg-white p-2 rounded-4 mx-auto mb-3" style="width: fit-content;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=https://<?= urlencode($first_page_url) ?>" alt="QR" class="rounded-3" width="120">
                </div>
                <a href="https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=https://<?= urlencode($first_page_url) ?>" target="_blank" class="text-warning small fw-bold text-decoration-none"><i class="bi bi-download me-1"></i> Yüksek Kalite İndir</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Proje Yönetimi Tablosu -->
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0"><i class="bi bi-layers text-brand me-2"></i> Web Projeleriniz</h5>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Proje Adı / Kategori</th>
                        <th>Bağlantı URL</th>
                        <th>Oluşturulma</th>
                        <th class="text-end pe-3">Hızlı İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($pages) > 0): foreach ($pages as $page): 
                        $data = json_decode($page['page_data'], true);
                        $company = htmlspecialchars($data['company_name'] ?? 'İsimsiz Proje');
                        $site_url = !empty($page['custom_domain']) ? "http://".$page['custom_domain'] : "http://".$page['subdomain'].".".$main_domain;
                    ?>
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-3">
                                <?php if(!empty($data['logo'])): ?>
                                    <img src="../uploads/<?= $data['logo'] ?>" width="45" height="45" class="rounded object-fit-contain bg-light p-1 border">
                                <?php else: ?>
                                    <div class="bg-light text-primary rounded border d-flex align-items-center justify-content-center" style="width:45px; height:45px; font-weight:800; font-size:18px;">
                                        <?= mb_substr($company, 0, 1) ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="fw-bold text-dark fs-6"><?= $company ?></div>
                                    <span class="badge bg-light text-secondary border mt-1" style="font-size: 0.65rem;"><?= htmlspecialchars($page['template_name']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="<?= $site_url ?>" target="_blank" class="text-decoration-none fw-bold text-primary">
                                <?= str_replace(['http://', 'https://'], '', $site_url) ?> <i class="bi bi-box-arrow-up-right ms-1 small text-muted"></i>
                            </a>
                            <?php if(!empty($page['custom_domain'])): ?>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 ms-2" style="font-size: 0.6rem;">ÖZEL DOMAİN AKTİF</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted fw-medium"><?= date('d.m.Y', strtotime($page['created_at'])) ?></td>
                        <td class="text-end pe-3">
                            <a href="edit_page.php?id=<?= $page['id'] ?>" class="btn btn-light border btn-action me-2 text-dark"><i class="bi bi-sliders me-1"></i> Yönet</a>
                            <a href="domain_settings.php?id=<?= $page['id'] ?>" class="btn btn-white border btn-action shadow-sm text-dark"><i class="bi bi-globe me-1"></i> Domain</a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" width="80" class="mb-3 opacity-50" alt="Empty">
                            <h6 class="fw-bold text-dark">Hiç Siteniz Yok</h6>
                            <p class="text-muted small fw-medium">Sistemi test etmek için sağ üstten yeni bir site oluşturabilirsiniz.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- UPGRADE MODAL (Limit Dolduğunda veya Yükselt Denildiğinde Açılır) -->
<div class="modal fade" id="upgradeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-rocket-takeoff me-2 text-warning"></i> Sınırları Kaldırma Vakti!</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-star-fill fs-1"></i>
                </div>
                <h4 class="fw-bold mb-3">PRO Pakete Geçiş Yapın</h4>
                <p class="text-muted mb-4">Ücretsiz planda sadece 1 adet site oluşturabilirsiniz. İşletmenizi büyütmek için PRO pakete geçerek harika özelliklerin kilidini açın:</p>
                <ul class="list-unstyled text-start w-75 mx-auto mb-4 fw-medium text-secondary">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Sınırsız Sayıfa/Site Oluşturma</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Kendi Domaininizi Bağlama (.com/.com.tr)</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Pazarlama Araçları (Pixel, Analytics)</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Premium Şablonlara Erişim</li>
                </ul>
                <a href="pricing.php" class="btn btn-warning btn-lg rounded-pill fw-bold w-100 shadow-sm text-dark py-3">Paketleri İncele</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Modern Trafik Grafiği
    const ctx = document.getElementById('viewChart').getContext('2d');
    let gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(37, 99, 235, 0.25)'); // Brand color
    gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [{
                label: ' Ziyaretçi',
                data: <?= json_encode($chartData) ?>,
                borderColor: '#2563eb',
                backgroundColor: gradient,
                borderWidth: 4,
                tension: 0.4, // Smooth curve
                fill: true,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a', padding: 12,
                    titleFont: { family: 'Plus Jakarta Sans', size: 13 },
                    bodyFont: { family: 'Plus Jakarta Sans', size: 14, weight: 'bold' },
                    displayColors: false, cornerRadius: 8,
                }
            },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#f1f5f9', drawBorder: false }, ticks: { stepSize: 1, color: '#94a3b8', font: { family: 'Plus Jakarta Sans' } } },
                x: { grid: { display: false, drawBorder: false }, ticks: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans', size: 12, weight: '500' } } }
            },
            interaction: { intersect: false, mode: 'index' }
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>