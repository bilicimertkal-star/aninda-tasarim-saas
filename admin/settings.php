<?php
/*
 * Anında Tasarım - Fiyat, Paket ve Ödeme/API Yönetimi (Admin Paneli V3)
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
        'pro_features'  => trim($_POST['pro_features']),
        // Ödeme ve API Ayarları
        'cc_active'     => isset($_POST['cc_active']) ? '1' : '0',
        'eft_active'    => isset($_POST['eft_active']) ? '1' : '0',
        'eft_details'   => trim($_POST['eft_details']),
        'paytr_id'      => trim($_POST['paytr_id']),
        'paytr_key'     => trim($_POST['paytr_key']),
        'paytr_salt'    => trim($_POST['paytr_salt'])
    ];

    $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (:key, :val) ON DUPLICATE KEY UPDATE setting_value = :val");
    foreach ($settings_to_update as $key => $val) {
        $stmt->execute([':key' => $key, ':val' => $val]);
    }
    $msg = "Tüm ayarlar ve API yapılandırmaları başarıyla güncellendi!";
}

// Mevcut ayarları veritabanından çek
$stmtSettings = $db->query("SELECT setting_key, setting_value FROM settings");
$settings = $stmtSettings->fetchAll(PDO::FETCH_KEY_PAIR);

// Eğer veritabanı boşsa varsayılan metinleri atayalım
$free_features_default = $settings['free_features'] ?? "1 Adet Web Projesi\n.anindatasarim.com.tr Alt Alan Adı\nTemel Şablon Erişimi\nStandart Destek";
$pro_features_default = $settings['pro_features'] ?? "Sınırsız Web Projesi\nKendi Alan Adınızı (Domain) Bağlama\nTüm Premium Şablonlara Erişim\nAnındaTasarım Reklamını Kaldırma\nSEO ve Pazarlama Araçları (Pixel/Analytics)\nÖncelikli 7/24 Teknik Destek";

$eft_details_default = $settings['eft_details'] ?? "Banka: Ziraat Bankası\nAlıcı: Anında Tasarım Dijital Hizmetler\nIBAN: TR00 0000 0000 0000 0000 0000 00\nAçıklama kısmına kayıtlı E-Posta adresinizi yazmayı unutmayınız.";

// Header Çağrısı (CSS, Menü ve Sidebar otomatik gelir)
require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0 text-dark">Sistem ve Ödeme Ayarları</h2>
        <p class="text-muted m-0 mt-1">Fiyatlandırmayı, ödeme yöntemlerini ve API entegrasyonlarını yönetin.</p>
    </div>
</div>

<?php if($msg): ?>
    <div class="alert alert-success d-flex align-items-center rounded-3 fw-bold border-0 shadow-sm mb-4">
        <i class="bi bi-check-circle-fill fs-4 me-3"></i> <?= $msg ?>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm overflow-hidden">
    <!-- Üst Sekmeler -->
    <ul class="nav nav-tabs bg-light px-4 pt-3 border-bottom-0" id="settingsTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold text-dark border-0 bg-white rounded-top-3 px-4 py-3 shadow-sm" data-bs-toggle="tab" data-bs-target="#pricing" type="button" role="tab">
                <i class="bi bi-tags-fill text-primary me-2"></i> Fiyatlar & Paketler
            </button>
        </li>
        <li class="nav-item ms-2" role="presentation">
            <button class="nav-link fw-bold text-muted border-0 bg-transparent px-4 py-3" data-bs-toggle="tab" data-bs-target="#payments" type="button" role="tab">
                <i class="bi bi-credit-card-2-front-fill text-success me-2"></i> Ödeme Altyapısı & API
            </button>
        </li>
    </ul>

    <div class="card-body p-4 p-md-5">
        <form action="" method="POST">
            <div class="tab-content" id="settingsTabContent">
                
                <!-- SEKME 1: FİYATLANDIRMA -->
                <div class="tab-pane fade show active" id="pricing" role="tabpanel">
                    <div class="row g-5">
                        <div class="col-lg-12 border-bottom pb-4 mb-2">
                            <h5 class="fw-bold text-primary mb-4">PRO Paket Fiyatlandırma</h5>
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
                </div>

                <!-- SEKME 2: ÖDEME ALTYAPISI VE API -->
                <div class="tab-pane fade" id="payments" role="tabpanel">
                    
                    <!-- Aktif Ödeme Yöntemleri -->
                    <h5 class="fw-bold text-dark mb-4">Müşteriye Sunulacak Ödeme Yöntemleri</h5>
                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="form-check form-switch p-4 border rounded-4 shadow-sm bg-light d-flex align-items-center justify-content-between">
                                <div>
                                    <label class="form-check-label fw-bold fs-5 text-dark" for="cc_active"><i class="bi bi-credit-card me-2 text-primary"></i> Kredi Kartı ile Ödeme</label>
                                    <p class="text-muted small m-0 mt-1">Sanal POS üzerinden online ödeme alır.</p>
                                </div>
                                <input class="form-check-input m-0" type="checkbox" role="switch" id="cc_active" name="cc_active" style="transform: scale(1.5); cursor: pointer;" <?= (!isset($settings['cc_active']) || $settings['cc_active'] == '1') ? 'checked' : '' ?>>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch p-4 border rounded-4 shadow-sm bg-light d-flex align-items-center justify-content-between">
                                <div>
                                    <label class="form-check-label fw-bold fs-5 text-dark" for="eft_active"><i class="bi bi-bank me-2 text-success"></i> Banka Havalesi / EFT</label>
                                    <p class="text-muted small m-0 mt-1">Müşteriye IBAN gösterir ve onay bekler.</p>
                                </div>
                                <input class="form-check-input m-0" type="checkbox" role="switch" id="eft_active" name="eft_active" style="transform: scale(1.5); cursor: pointer;" <?= (!isset($settings['eft_active']) || $settings['eft_active'] == '1') ? 'checked' : '' ?>>
                            </div>
                        </div>
                    </div>

                    <!-- Havale/EFT Detayları -->
                    <div class="mb-5 p-4 rounded-4" style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2);">
                        <h6 class="fw-bold text-success mb-3"><i class="bi bi-info-circle me-1"></i> Havale / EFT Bilgileri (Müşteriye Gösterilecek)</h6>
                        <textarea name="eft_details" class="form-control bg-white font-monospace shadow-sm" rows="4"><?= htmlspecialchars($eft_details_default) ?></textarea>
                    </div>

                    <!-- PayTR Sanal POS API -->
                    <h5 class="fw-bold text-dark mb-4">PayTR Sanal POS API Ayarları</h5>
                    <div class="p-4 rounded-4 bg-dark text-white shadow-sm position-relative overflow-hidden">
                        <i class="bi bi-shield-lock-fill position-absolute text-white opacity-10" style="font-size: 15rem; right: -20px; top: -50px; pointer-events: none;"></i>
                        <div class="row g-4 position-relative z-1">
                            <div class="col-md-4">
                                <label class="form-label text-white-50 fw-bold">Mağaza No (Merchant ID)</label>
                                <input type="text" name="paytr_id" class="form-control bg-light font-monospace" placeholder="Örn: 123456" value="<?= htmlspecialchars($settings['paytr_id'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-white-50 fw-bold">Mağaza Parolası (Merchant Key)</label>
                                <input type="text" name="paytr_key" class="form-control bg-light font-monospace" placeholder="Gizli Anahtar" value="<?= htmlspecialchars($settings['paytr_key'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-white-50 fw-bold">Mağaza Gizli Anahtarı (Salt)</label>
                                <input type="text" name="paytr_salt" class="form-control bg-light font-monospace" placeholder="Gizli Salt" value="<?= htmlspecialchars($settings['paytr_salt'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <div class="alert alert-warning border-0 bg-warning bg-opacity-25 text-warning m-0 small fw-bold">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Not: Kredi kartı sistemi şu an simülasyon modundadır. İlerleyen aşamada PayTR webhook entegrasyonu yazıldığında buradaki API anahtarları kullanılacaktır.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <div class="mt-5 pt-4 border-top text-end">
                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
                    <i class="bi bi-save2 me-2"></i> Ayarları Güncelle ve Yayına Al
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Tab menü stillerini düzenlemek için JS
    document.querySelectorAll('#settingsTab .nav-link').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('#settingsTab .nav-link').forEach(t => {
                t.classList.remove('active', 'bg-white', 'text-dark', 'shadow-sm');
                t.classList.add('bg-transparent', 'text-muted');
            });
            this.classList.remove('bg-transparent', 'text-muted');
            this.classList.add('active', 'bg-white', 'text-dark', 'shadow-sm');
        });
    });
</script>

<?php 
// JS Dosyaları ve Kapanış Etiketleri
require_once 'includes/footer.php'; 
?>