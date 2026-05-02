<?php
/*
 * Anında Tasarım - Özel Domain (Alan Adı) Bağlama Modülü V2
 * Mertkal BİLİCİ tarafından geliştirildi
 */

session_start();
require_once '../config/db.php';

// Oturum ve Yetki Kontrolü
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];
if (!isset($_GET['id'])) { header("Location: dashboard.php"); exit; }
$page_id = (int)$_GET['id'];

// Sunucu IP Adresi (DNS Yönlendirmesi için - Buraya kendi sunucu IP'ni yazmalısın)
$server_ip = "192.168.1.100"; // ÖRNEK IP

// Kullanıcı planını al (Sadece PRO olanlar domain bağlayabilir)
$stmtUser = $db->prepare("SELECT plan_type FROM users WHERE id = :uid");
$stmtUser->execute([':uid' => $user_id]);
$is_pro = ($stmtUser->fetchColumn() === 'pro');

// Sayfa Sahipliği Kontrolü
$stmt = $db->prepare("SELECT * FROM pages WHERE id = :id AND user_id = :uid");
$stmt->execute([':id' => $page_id, ':uid' => $user_id]);
$page = $stmt->fetch();
if (!$page) { die("Bu sayfayı yönetme yetkiniz bulunmuyor."); }

$msg = "";
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $is_pro) {
    // Domain formatını temizleme (http, https ve sondaki / işaretlerini atar)
    $custom_domain = strtolower(trim($_POST['custom_domain']));
    $custom_domain = preg_replace('#^https?://#', '', $custom_domain);
    $custom_domain = rtrim($custom_domain, '/');

    if (empty($custom_domain)) {
        // Domaini kaldırma işlemi
        $update = $db->prepare("UPDATE pages SET custom_domain = NULL WHERE id = :id");
        $update->execute([':id' => $page_id]);
        $msg = "Özel alan adı bağlantısı kaldırıldı. Siteniz artık alt alan adından çalışacak.";
        $page['custom_domain'] = null;
    } else {
        // Domain benzersiz mi kontrol et (Başka bir kullanıcı aynı domaini ekleyemez)
        $checkSub = $db->prepare("SELECT id FROM pages WHERE custom_domain = :cdomain AND id != :id");
        $checkSub->execute([':cdomain' => $custom_domain, ':id' => $page_id]);
        
        if ($checkSub->fetch()) {
            $error_msg = "Bu alan adı sistemde başka bir proje tarafından kullanılıyor.";
        } else {
            // Başarılı kayıt
            $update = $db->prepare("UPDATE pages SET custom_domain = :cdomain WHERE id = :id");
            $update->execute([':cdomain' => $custom_domain, ':id' => $page_id]);
            $msg = "Alan adınız sisteme başarıyla tanımlandı! Lütfen DNS ayarlarınızı yapmayı unutmayın.";
            $page['custom_domain'] = $custom_domain;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Özel Alan Adı (Domain) | AnındaTasarım</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --bg: #f4f7fe; --brand: #2563eb; --dark: #0f172a; --card-bg: #ffffff; }
        body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; }
        
        .card { border: none; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); background: var(--card-bg); }
        .icon-circle { width: 70px; height: 70px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 28px; }
        
        .pro-lock { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border-radius: 20px; padding: 40px 30px; text-align: center; position: relative; overflow: hidden; color: white; }
        .pro-lock::before { content: ''; position: absolute; right: -50px; top: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%; }
        
        .dns-table { background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; }
        .dns-table th { background: #f8fafc; font-size: 13px; text-transform: uppercase; color: #64748b; font-weight: 700; border-bottom: 1px solid #e2e8f0; padding: 15px 20px; }
        .dns-table td { padding: 18px 20px; border-bottom: 1px solid #e2e8f0; font-family: monospace; font-size: 15px; color: var(--dark); font-weight: 600; vertical-align: middle; }
        .dns-table tr:last-child td { border-bottom: none; }
        
        .current-url { background: #eff6ff; border: 1px dashed #93c5fd; color: #1e40af; padding: 15px 25px; border-radius: 12px; display: inline-flex; align-items: center; gap: 15px; font-weight: 600; margin-bottom: 30px; }
        
        .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 mx-auto" style="max-width: 800px;">
        <a href="dashboard.php" class="btn btn-white border shadow-sm rounded-pill fw-bold bg-white text-dark px-4 py-2"><i class="bi bi-arrow-left me-1 text-primary"></i> Panele Dön</a>
    </div>

    <div class="card shadow-sm mx-auto" style="max-width: 800px;">
        <div class="card-header bg-white py-5 border-bottom-0 text-center rounded-top-4">
            <div class="icon-circle bg-primary bg-opacity-10 text-primary mb-3">
                <i class="bi bi-globe2"></i>
            </div>
            <h2 class="fw-bold mb-2 text-dark">Özel Alan Adı (Domain)</h2>
            <p class="text-muted m-0">Projenizi kendi alan adınız (www.firmaniz.com) üzerinden yayınlayarak kurumsal kimliğinizi tamamlayın.</p>
        </div>
        
        <div class="card-body p-4 p-md-5 pt-0">
            
            <?php if(!$is_pro): ?>
                <div class="pro-lock shadow-sm mb-4">
                    <i class="bi bi-star-fill text-warning mb-3 d-block" style="font-size: 3rem;"></i>
                    <h3 class="fw-bold mb-3">Bu Özellik PRO Pakete Özeldir</h3>
                    <p class="text-white-50 mb-4 max-w-75 mx-auto">Sitenizin linkinde "anindatasarim.com.tr" yazmasını istemiyorsanız ve kendi <strong>.com, .net, .com.tr</strong> alan adınızı bağlamak istiyorsanız hesabınızı yükseltin.</p>
                    <a href="pricing.php" class="btn btn-warning btn-lg fw-bold px-5 shadow-sm rounded-pill text-dark">Sınırları Kaldır</a>
                </div>
            <?php else: ?>
                
                <?php if($msg): ?> 
                    <div class="alert alert-success d-flex align-items-center fw-bold border-0 rounded-3 shadow-sm mb-4"><i class="bi bi-check-circle-fill me-3 fs-4"></i> <?= $msg ?></div> 
                <?php endif; ?>
                <?php if($error_msg): ?> 
                    <div class="alert alert-danger d-flex align-items-center fw-bold border-0 rounded-3 shadow-sm mb-4"><i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i> <?= $error_msg ?></div> 
                <?php endif; ?>

                <div class="text-center">
                    <div class="current-url">
                        <i class="bi bi-link-45deg fs-3"></i>
                        <div class="text-start">
                            <span class="d-block small text-opacity-75">Mevcut Sistem Adresiniz</span>
                            <a href="http://<?= $page['subdomain'] ?>.anindatasarim.com.tr" target="_blank" class="text-decoration-none">
                                <?= $page['subdomain'] ?>.anindatasarim.com.tr <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <form action="" method="POST" class="mb-5">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Alan Adınız (Domain)</label>
                        <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-light text-muted border-end-0 fw-medium">https://</span>
                            <input type="text" name="custom_domain" class="form-control border-start-0 ps-0 fw-bold text-dark" placeholder="www.siteniz.com" value="<?= htmlspecialchars($page['custom_domain'] ?? '') ?>">
                        </div>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Bağlamak istediğiniz domaini başındaki <b>www</b> dahil olacak şekilde yazın. Bağlantıyı koparmak için boş bırakıp kaydedin.</div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-3 fw-bold fs-5 rounded-pill shadow-sm"><i class="bi bi-link-45deg me-2"></i> Domaini Sisteme Tanımla</button>
                </form>

                <hr class="my-5 border-secondary border-opacity-25">

                <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-hdd-network text-primary me-2"></i>DNS Yönlendirme Rehberi</h5>
                <p class="text-muted small mb-4">Alan adınızı yukarıdan sisteme tanımladıktan sonra, domaini satın aldığınız firmanın (Natro, Turhost, GoDaddy vb.) paneline girerek aşağıdaki 2 adet DNS (Zone) kaydını oluşturmalısınız.</p>
                
                <div class="dns-table mb-4 shadow-sm">
                    <table class="table table-borderless mb-0">
                        <thead>
                            <tr>
                                <th>Kayıt Türü</th>
                                <th>İsim / Host</th>
                                <th>Hedef / Değer (Value)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill">CNAME</span></td>
                                <td>www</td>
                                <td>anindatasarim.com.tr</td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-dark bg-opacity-10 text-dark border border-dark border-opacity-25 px-3 py-2 rounded-pill">A Kaydı</span></td>
                                <td>@ <span class="text-muted small fw-normal">(veya Boş)</span></td>
                                <td class="text-primary"><?= $server_ip ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-light border border-info border-opacity-25 bg-info bg-opacity-10 d-flex align-items-start rounded-4 p-4">
                    <i class="bi bi-info-circle-fill text-info fs-3 me-3"></i>
                    <div>
                        <strong class="d-block text-dark mb-1">Önemli Bilgilendirme</strong>
                        <span class="small text-muted" style="line-height: 1.6;">DNS yönlendirmelerinin dünya genelinde yansıması ve sitenizin açılması 1 ile 24 saat arasında sürebilir. Bu işlem sunucu tarafında tam otomatiktir, bizim tarafımızda ekstra bir onay gerekmez.</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>