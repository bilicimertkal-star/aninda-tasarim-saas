<?php
/*
 * Anında Tasarım - Fiyat & Paket Yönetimi (Admin Paneli V2)
 * Mertkal BİLİCİ tarafından geliştirildi
 */
session_start();
require_once '../config/db.php';

// Admin yetki kontrolü
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }

// --- SETTINGS TABLOSUNU OTOMATİK OLUŞTUR (İlk Kurulum İçin) ---
$db->exec("CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$msg = "";

// Form gönderildiyse ayarları güncelle
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $settings_to_update = [
        'pro_price'     => trim($_POST['pro_price']),
        'pro_period'    => trim($_POST['pro_period']),
        'free_features' => trim($_POST['free_features']),
        'pro_features'  => trim($_POST['pro_features'])
    ];

    $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (:key, :val) ON DUPLICATE KEY UPDATE setting_value = :val");
    foreach ($settings_to_update as $key => $val) {
        $stmt->execute([':key' => $key, ':val' => $val]);
    }
    $msg = "Fiyatlandırma ve paket özellikleri başarıyla güncellendi!";
}

// Mevcut ayarları veritabanından çek
$stmtSettings = $db->query("SELECT setting_key, setting_value FROM settings");
$settings = $stmtSettings->fetchAll(PDO::FETCH_KEY_PAIR);

// Eğer veritabanı boşsa varsayılan metinleri atayalım
$free_features_default = $settings['free_features'] ?? "1 Adet Web Projesi\n.anindatasarim.com.tr Alt Alan Adı\nTemel Şablon Erişimi\nStandart Destek";
$pro_features_default = $settings['pro_features'] ?? "Sınırsız Web Projesi\nKendi Alan Adınızı (Domain) Bağlama\nTüm Premium Şablonlara Erişim\nAnındaTasarım Reklamını Kaldırma\nSEO ve Pazarlama Araçları (Pixel/Analytics)\nÖncelikli 7/24 Teknik Destek";

// Header Çağrısı (CSS, Menü ve Sidebar otomatik gelir)
require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0 text-dark">Fiyatlandırma ve Paket Ayarları</h2>
        <p class="text-muted m-0 mt-1">Platformun vitrinindeki fiyatları ve paket özelliklerini dinamik olarak yönetin.</p>
    </div>
</div>

<?php if($msg): ?>
    <div class="alert alert-success d-flex align-items-center rounded-3 fw-bold border-0 shadow-sm mb-4">
        <i class="bi bi-check-circle-fill fs-4 me-3"></i> <?= $msg ?>
    </div>
<?php endif; ?>

<div class="card p-4 p-md-5 border-0 shadow-sm">
    <form action="" method="POST">
        <div class="row g-5">
            
            <!-- Fiyat Ayarları -->
            <div class="col-lg-12 border-bottom pb-4 mb-2">
                <h5 class="fw-bold text-primary mb-4"><i class="bi bi-currency-dollar me-2"></i> PRO Paket Fiyatlandırma</h3>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary">PRO Paket Fiyatı (₺)</label>
                        <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-light border-end-0 fw-bold">₺</span>
                            <input type="number" name="pro_price" class="form-control border-start-0 fw-bold text-dark" value="<?= htmlspecialchars($settings['pro_price'] ?? '499') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary">Fiyat Periyodu (Süre)</label>
                        <input type="text" name="pro_period" class="form-control form-control-lg fw-bold shadow-sm" placeholder="yıllık, aylık, ömür boyu vb." value="<?= htmlspecialchars($settings['pro_period'] ?? 'yıllık') ?>" required>
                    </div>
                </div>
            </div>

            <!-- Özellikler (Madde Madde) -->
            <div class="col-lg-6">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-person-badge fs-3 text-secondary me-3 opacity-50"></i>
                    <div>
                        <h5 class="fw-bold text-secondary mb-1">Başlangıç (Free) Paket Özellikleri</h5>
                        <p class="text-muted small m-0">Her satıra bir özellik yazın.</p>
                    </div>
                </div>
                <textarea name="free_features" class="form-control font-monospace shadow-sm" rows="8" required><?= htmlspecialchars($free_features_default) ?></textarea>
            </div>

            <div class="col-lg-6">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-star-fill fs-3 text-warning me-3"></i>
                    <div>
                        <h5 class="fw-bold text-dark mb-1">Premium (PRO) Paket Özellikleri</h5>
                        <p class="text-muted small m-0">Satın almaya ikna edecek özellikleri alt alta listeleyin.</p>
                    </div>
                </div>
                <textarea name="pro_features" class="form-control font-monospace bg-light border-primary border-opacity-50 shadow-sm" rows="8" required><?= htmlspecialchars($pro_features_default) ?></textarea>
            </div>

        </div>

        <div class="mt-5 pt-4 border-top text-end">
            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
                <i class="bi bi-save2 me-2"></i> Ayarları Güncelle ve Yayına Al
            </button>
        </div>
    </form>
</div>

<?php 
// JS Dosyaları ve Kapanış Etiketleri
require_once 'includes/footer.php'; 
?>