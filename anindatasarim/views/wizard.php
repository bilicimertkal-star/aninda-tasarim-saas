<?php
/*
 * Anında Tasarım - Görsel Sihirbaz ve Onboarding (SaaS Edition V3)
 * Mertkal BİLİCİ tarafından geliştirildi
 */
session_start();
require_once '../config/db.php';

// Oturum kontrolü ve Kullanıcı Planı
$is_logged_in = isset($_SESSION['user_id']);
$is_pro = false;
$user_id = null;
$can_create_new = true;

if ($is_logged_in) {
    $user_id = $_SESSION['user_id'];
    $stmtUser = $db->prepare("SELECT plan_type FROM users WHERE id = :id");
    $stmtUser->execute([':id' => $user_id]);
    $is_pro = ($stmtUser->fetchColumn() === 'pro');

    // Free üye kota kontrolü (Sadece 1 site açabilir)
    if (!$is_pro) {
        $checkSites = $db->prepare("SELECT COUNT(*) FROM pages WHERE user_id = :uid");
        $checkSites->execute([':uid' => $user_id]);
        if ($checkSites->fetchColumn() >= 1) {
            $can_create_new = false;
        }
    }
}

// Şablonları çek
$templates = $db->query("SELECT * FROM templates")->fetchAll();

// PRO Şablonları belirle (Örn: ID 2 Avukat, ID 4 QR Menü pro olsun)
// Bu kısım ileride veritabanından 'is_pro_only' kolonu eklenerek dinamikleştirilebilir.
$pro_templates = [2, 4]; 
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sitenizi Oluşturun | AnındaTasarım</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --bg: #f8fafc; --brand: #2563eb; --dark: #0f172a; }
        body { background: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; }
        
        .wizard-header { text-align: center; margin: 40px 0 50px; }
        .wizard-header h2 { font-weight: 800; color: var(--dark); font-size: 2.5rem; letter-spacing: -1px; }
        
        /* Şablon Kartları */
        .template-card { background: #fff; border: 2px solid transparent; border-radius: 20px; overflow: hidden; transition: 0.3s; cursor: pointer; box-shadow: 0 10px 30px rgba(0,0,0,0.03); position: relative; }
        .template-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.08); }
        .template-card.selected { border-color: var(--brand); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15); transform: translateY(-5px); }
        
        .template-img { width: 100%; height: 220px; background: #e2e8f0; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #94a3b8; position: relative; overflow: hidden; }
        .template-card:hover .template-img { background: #cbd5e1; color: #64748b; }
        .template-card.selected .template-img { background: var(--brand); color: #fff; }
        
        .pro-badge { position: absolute; top: 15px; right: 15px; background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3); z-index: 10; }
        
        .step-container { display: none; max-width: 1000px; margin: 0 auto; }
        .step-container.active { display: block; animation: slideIn 0.4s ease-out forwards; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .form-control { border-radius: 12px; padding: 15px 20px; border: 1px solid #e2e8f0; background: #fff; font-size: 15px; font-weight: 500; transition: 0.3s; }
        .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
        
        /* Adım Göstergesi (Progress) */
        .step-indicator { display: flex; justify-content: center; gap: 15px; margin-bottom: 40px; }
        .step-dot { width: 12px; height: 12px; border-radius: 50%; background: #cbd5e1; transition: 0.3s; }
        .step-dot.active { background: var(--brand); transform: scale(1.5); }
    </style>
</head>
<body>

<div class="container py-4">
    
    <!-- Top Nav -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="<?= $is_logged_in ? 'dashboard.php' : 'index.php' ?>" class="text-decoration-none fw-bold text-dark d-flex align-items-center">
            <i class="bi bi-arrow-left me-2"></i> Vazgeç
        </a>
        <div class="fw-bold fs-5 text-dark">Anında<span style="color: var(--brand);">Tasarım</span></div>
    </div>

    <?php if(!$can_create_new): ?>
        <!-- KOTA DOLU UYARISI -->
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden max-w-75 mx-auto" style="max-width: 600px; margin-top: 80px;">
            <div class="card-body p-5 text-center">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                    <i class="bi bi-lock-fill fs-1"></i>
                </div>
                <h3 class="fw-bold mb-3 text-dark">Proje Limitine Ulaştınız</h3>
                <p class="text-muted mb-4">Ücretsiz Başlangıç Planı kapsamında sadece 1 adet web sayfası oluşturabilirsiniz. Yeni projeler üretmek ve sınırları kaldırmak için PRO pakete geçiş yapın.</p>
                <a href="pricing.php" class="btn btn-warning btn-lg rounded-pill fw-bold w-100 shadow-sm">Sınırları Kaldır (PRO)</a>
            </div>
        </div>
    <?php else: ?>

        <div class="wizard-header">
            <h2>Sitenizi Oluşturun</h2>
            <p class="text-muted">Sektörünüze en uygun şablonu seçin ve saniyeler içinde yayına alın.</p>
        </div>

        <div class="step-indicator">
            <div class="step-dot active" id="dot-1"></div>
            <div class="step-dot" id="dot-2"></div>
        </div>

        <form action="../process_wizard.php" method="POST" id="wizardForm">
            
            <!-- ADIM 1: ŞABLON SEÇİMİ -->
            <div id="step-1" class="step-container active">
                <div class="row g-4 mb-4">
                    <?php foreach($templates as $t): 
                        $is_template_pro = in_array($t['id'], $pro_templates);
                        $onclick_action = ($is_template_pro && !$is_pro) ? "showProModal()" : "selectTemplate({$t['id']}, this)";
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="template-card" onclick="<?= $onclick_action ?>">
                            <?php if($is_template_pro): ?>
                                <span class="pro-badge"><i class="bi bi-star-fill me-1"></i> PRO</span>
                            <?php endif; ?>
                            
                            <div class="template-img">
                                <?php 
                                    if($t['id'] == 1) echo '<i class="bi bi-building mb-2" style="font-size: 3rem;"></i><span class="fs-6 fw-bold">Kurumsal Web</span>'; 
                                    elseif($t['id'] == 2) echo '<i class="bi bi-bank mb-2" style="font-size: 3rem;"></i><span class="fs-6 fw-bold">Hukuk & Danışmanlık</span>'; 
                                    elseif($t['id'] == 3) echo '<i class="bi bi-shop mb-2" style="font-size: 3rem;"></i><span class="fs-6 fw-bold">E-Ticaret Vitrini</span>'; 
                                    elseif($t['id'] == 4) echo '<i class="bi bi-qr-code-scan mb-2" style="font-size: 3rem;"></i><span class="fs-6 fw-bold">Dijital QR Menü</span>'; 
                                    else echo '<i class="bi bi-layout-text-window mb-2" style="font-size: 3rem;"></i><span class="fs-6 fw-bold">Genel Şablon</span>'; 
                                ?>
                            </div>
                            <div class="p-4 text-center">
                                <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($t['name']) ?></h5>
                                <div class="small fw-bold mt-2" style="color: var(--brand);"><i class="bi bi-check2-circle me-1"></i> Şablonu Seç</div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" name="template_id" id="selected_template" required>
                <div class="text-center mt-5">
                    <button type="button" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm" onclick="nextStep()" style="padding: 15px 40px;">
                        Sonraki Adım <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

            <!-- ADIM 2: BİLGİ GİRİŞİ -->
            <div id="step-2" class="step-container">
                <div class="card p-4 p-md-5 border-0 shadow-sm rounded-4 mx-auto" style="max-width: 700px;">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-3"><i class="bi bi-rocket-takeoff fs-2"></i></div>
                        <h4 class="fw-bold text-dark">Son Bir Adım Kaldı</h4>
                        <p class="text-muted small">Bu bilgileri daha sonra panelinizden detaylıca değiştirebilirsiniz.</p>
                    </div>

                    <?php if(!$is_logged_in): ?>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">E-Posta (Hesap Oluşturma)</label>
                            <input type="email" name="email" class="form-control" placeholder="ornek@mail.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Şifre Belirleyin</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>
                    <hr class="mb-4 border-secondary opacity-25">
                    <?php else: ?>
                        <!-- Zaten giriş yapmışsa sahte verilerle arka planı geç -->
                        <input type="hidden" name="email" value="user@logged.in">
                        <input type="hidden" name="password" value="nopass">
                    <?php endif; ?>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Firma veya Proje Adınız</label>
                        <input type="text" name="company_name" class="form-control form-control-lg fw-bold" placeholder="Örn: Özkan Lojistik A.Ş." required>
                    </div>
                    <div class="mb-5">
                        <label class="form-label fw-bold text-dark">Alt Alan Adı (Subdomain) Tercihi</label>
                        <div class="input-group input-group-lg shadow-sm">
                            <input type="text" name="subdomain" class="form-control border-end-0 fw-bold text-primary" placeholder="firmaadi" required>
                            <span class="input-group-text bg-light text-muted border-start-0 fw-medium">.anindatasarim.com.tr</span>
                        </div>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Türkçe karakter (ç,ş,ğ vb.) ve boşluk kullanmayınız. (PRO pakette kendi domaininizi bağlayabilirsiniz.)</div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="button" class="btn btn-light border fw-bold px-4 rounded-pill" onclick="prevStep()"><i class="bi bi-arrow-left me-2"></i> Şablonlara Dön</button>
                        <button type="submit" class="btn btn-success btn-lg fw-bold px-5 rounded-pill shadow-sm" style="background: #10b981;">SİTEMİ YAYINLA <i class="bi bi-magic ms-2"></i></button>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<!-- PRO KİLİT UYARISI (MODAL) -->
<div class="modal fade" id="proAlertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-star-fill text-warning me-2"></i> Premium Şablon</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <h4 class="fw-bold mb-3">PRO Pakete Geçiş Yapın</h4>
                <p class="text-muted mb-4">Seçmeye çalıştığınız bu gelişmiş şablon (Çoklu sayfa mimarisi, özel rezervasyon modülleri vb.) sadece PRO üyelerimiz içindir. Sınırları kaldırmak için hesabınızı yükseltin.</p>
                <a href="pricing.php" class="btn btn-warning btn-lg rounded-pill fw-bold w-100 shadow-sm text-dark py-3">Fiyatları İncele</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function selectTemplate(id, element) {
        document.getElementById('selected_template').value = id;
        document.querySelectorAll('.template-card').forEach(el => el.classList.remove('selected'));
        element.classList.add('selected');
    }
    
    function showProModal() {
        var myModal = new bootstrap.Modal(document.getElementById('proAlertModal'));
        myModal.show();
    }

    function nextStep() {
        if(!document.getElementById('selected_template').value) { 
            alert("Lütfen bir şablon seçin!"); 
            return; 
        }
        document.getElementById('step-1').classList.remove('active');
        document.getElementById('step-2').classList.add('active');
        document.getElementById('dot-1').classList.remove('active');
        document.getElementById('dot-2').classList.add('active');
    }

    function prevStep() {
        document.getElementById('step-2').classList.remove('active');
        document.getElementById('step-1').classList.add('active');
        document.getElementById('dot-2').classList.remove('active');
        document.getElementById('dot-1').classList.add('active');
    }
</script>
</body>
</html>