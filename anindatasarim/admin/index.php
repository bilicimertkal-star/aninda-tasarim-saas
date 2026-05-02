<?php
/*
 * Anında Tasarım - Süper Admin Dashboard
 * Mertkal BİLİCİ tarafından geliştirildi
 */
session_start();
require_once '../config/db.php';

// CSS, Sidebar ve Yetki Kontrollerini İçeren Header Dosyasını Çağırıyoruz
require_once 'includes/header.php';

// İstatistikleri Çek
$stats = [
    'total_users' => $db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'pro_users'   => $db->query("SELECT COUNT(*) FROM users WHERE plan_type = 'pro'")->fetchColumn(),
    'total_pages' => $db->query("SELECT COUNT(*) FROM pages")->fetchColumn(),
    'total_views' => $db->query("SELECT COUNT(*) FROM page_views")->fetchColumn(),
    'messages'    => $db->query("SELECT COUNT(*) FROM messages")->fetchColumn()
];

// Son 10 Aktivite (Sayfa oluşturma)
$recent_activities = $db->query("
    SELECT p.subdomain, u.email, p.created_at 
    FROM pages p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC 
    LIMIT 10
")->fetchAll();
?>

<!-- Sayfa Üst Bilgisi -->
<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="fw-bold m-0 text-dark">Sisteme Genel Bakış</h2>
        <p class="text-muted m-0 mt-1">Platformunuzun anlık metriklerini buradan takip edebilirsiniz.</p>
    </div>
    <div class="bg-white px-4 py-2 rounded-pill shadow-sm border fw-bold text-primary">
        <i class="bi bi-calendar3 me-2"></i> <?= date('d F Y, l') ?>
    </div>
</div>

<!-- İstatistik Kartları -->
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card stat-card h-100">
            <div class="icon-box bg-primary bg-opacity-10 text-primary"><i class="bi bi-people-fill"></i></div>
            <h6 class="text-muted small fw-bold text-uppercase">Toplam Kullanıcı</h6>
            <h2 class="fw-bold m-0 text-dark"><?= $stats['total_users'] ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card h-100">
            <div class="icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-patch-check-fill"></i></div>
            <h6 class="text-muted small fw-bold text-uppercase">Pro (Ücretli) Üye</h6>
            <h2 class="fw-bold m-0 text-dark"><?= $stats['pro_users'] ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card h-100">
            <div class="icon-box bg-info bg-opacity-10 text-info"><i class="bi bi-layers-fill"></i></div>
            <h6 class="text-muted small fw-bold text-uppercase">Aktif Siteler</h6>
            <h2 class="fw-bold m-0 text-dark"><?= $stats['total_pages'] ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card h-100">
            <div class="icon-box bg-warning bg-opacity-10 text-warning"><i class="bi bi-graph-up-arrow"></i></div>
            <h6 class="text-muted small fw-bold text-uppercase">Toplam Ziyaretçi (Hit)</h6>
            <h2 class="fw-bold m-0 text-dark"><?= $stats['total_views'] ?></h2>
        </div>
    </div>
</div>

<!-- Son Aktiviteler Tablosu -->
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold m-0"><i class="bi bi-activity text-primary me-2"></i>Son Oluşturulan Siteler</h5>
        <a href="users.php" class="btn btn-light btn-sm fw-bold border rounded-pill px-3">Tümünü Gör</a>
    </div>
    
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Kullanıcı (Müşteri)</th>
                    <th>Subdomain (Proje Linki)</th>
                    <th>Kayıt Tarihi</th>
                    <th class="text-end pe-3">Durum</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($recent_activities) > 0): foreach($recent_activities as $act): ?>
                <tr>
                    <td class="ps-3 fw-bold text-dark"><i class="bi bi-person-circle text-muted me-2"></i> <?= explode('@', htmlspecialchars($act['email']))[0] ?></td>
                    <td>
                        <a href="http://<?= htmlspecialchars($act['subdomain']) ?>.anindatasarim.com.tr" target="_blank" class="badge bg-light text-primary border text-decoration-none px-3 py-2" style="font-size: 13px;">
                            <?= htmlspecialchars($act['subdomain']) ?>.anindatasarim.com.tr <i class="bi bi-box-arrow-up-right ms-1"></i>
                        </a>
                    </td>
                    <td class="text-muted"><?= date('d.m.Y H:i', strtotime($act['created_at'])) ?></td>
                    <td class="text-end pe-3"><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill"><i class="bi bi-broadcast me-1"></i> Yayında</span></td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 opacity-50 mb-2 d-block"></i>
                        Henüz sisteminizde bir web sitesi oluşturulmadı.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
// Javascript kodlarını ve kapanış etiketlerini barındıran Footer dosyasını çağırıyoruz.
require_once 'includes/footer.php'; 
?>