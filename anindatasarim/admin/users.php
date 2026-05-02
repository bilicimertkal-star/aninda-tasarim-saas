<?php
/*
 * Anında Tasarım - Admin Kullanıcı Yönetimi
 * Mertkal BİLİCİ tarafından geliştirildi
 */
session_start();
require_once '../config/db.php';
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }

// AJAX veya GET (Paket Güncelleme) İşlemleri
if(isset($_GET['make_pro'])) {
    $db->prepare("UPDATE users SET plan_type = 'pro' WHERE id = ?")->execute([$_GET['make_pro']]);
    header("Location: users.php?msg=updated");
    exit;
}
if(isset($_GET['make_free'])) {
    $db->prepare("UPDATE users SET plan_type = 'free' WHERE id = ?")->execute([$_GET['make_free']]);
    header("Location: users.php?msg=updated");
    exit;
}

$users = $db->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

// Header Çağrısı (CSS, Menü ve Sidebar otomatik gelir)
require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0 text-dark">Müşteri (Kullanıcı) Yönetimi</h2>
        <p class="text-muted m-0 mt-1">Sistemdeki tüm müşterileri ve paketlerini buradan yönetebilirsiniz.</p>
    </div>
</div>

<?php if(isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
    <div class="alert alert-success d-flex align-items-center fw-bold border-0 shadow-sm rounded-3 mb-4">
        <i class="bi bi-check-circle-fill fs-4 me-3"></i> Kullanıcı paketi başarıyla güncellendi!
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">ID</th>
                    <th>Müşteri E-Posta</th>
                    <th>Abonelik Planı</th>
                    <th>Kayıt Tarihi</th>
                    <th class="text-end pe-3">İşlemler (Paket Değişimi)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                <tr>
                    <td class="ps-3 text-muted fw-bold">#<?= $u['id'] ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-person-circle fs-3 text-muted opacity-50"></i>
                            <span class="fw-bold text-dark fs-6"><?= htmlspecialchars($u['email']) ?></span>
                        </div>
                    </td>
                    <td>
                        <?php if($u['plan_type'] == 'pro'): ?>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill"><i class="bi bi-star-fill me-1"></i> Premium (PRO)</span>
                        <?php else: ?>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-3 py-2 rounded-pill"><i class="bi bi-person me-1"></i> Başlangıç (Free)</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted fw-medium"><?= date('d.m.Y H:i', strtotime($u['created_at'])) ?></td>
                    <td class="text-end pe-3">
                        <?php if($u['plan_type'] == 'free'): ?>
                            <a href="?make_pro=<?= $u['id'] ?>" class="btn btn-sm btn-primary fw-bold rounded-pill px-3 shadow-sm" onclick="return confirm('Bu kullanıcıyı Sınırsız PRO Pakete geçirmek istediğinize emin misiniz?');">
                                <i class="bi bi-arrow-up-circle me-1"></i> Pro Yap
                            </a>
                        <?php else: ?>
                            <a href="?make_free=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger fw-bold rounded-pill px-3" onclick="return confirm('Kullanıcıyı ücretsiz pakete düşürmek istediğinize emin misiniz? Özel domain ve premium hakları durdurulacaktır.');">
                                <i class="bi bi-arrow-down-circle me-1"></i> Düşür
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($users)): ?>
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-1 opacity-25 d-block mb-3"></i> 
                        <h6 class="fw-bold text-dark mb-0">Sistemde Kayıtlı Müşteri Yok</h6>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
// JS Dosyaları ve Kapanış Etiketleri
require_once 'includes/footer.php'; 
?>