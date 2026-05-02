<?php
/*
 * Anında Tasarım - Admin Şablon Yönetimi
 * Mertkal BİLİCİ tarafından geliştirildi
 */
session_start();
require_once '../config/db.php';
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }

// Şablon Ekleme
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_tpl'])) {
    $name = trim($_POST['name']);
    $folder = trim($_POST['folder']);
    $ins = $db->prepare("INSERT INTO templates (name, folder_path) VALUES (?, ?)");
    $ins->execute([$name, $folder]);
    header("Location: templates.php?msg=added");
    exit;
}

$templates = $db->query("SELECT * FROM templates")->fetchAll();

// Header Çağrısı (CSS, Menü ve Sidebar otomatik gelir)
require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0 text-dark">Şablon Havuzu</h2>
        <p class="text-muted m-0 mt-1">Sistemdeki tüm temaları (Müşterilerin seçeceği şablonları) buradan yönetebilirsiniz.</p>
    </div>
    <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#addTplModal">
        <i class="bi bi-plus-lg me-1"></i> Yeni Şablon Tanımla
    </button>
</div>

<?php if(isset($_GET['msg']) && $_GET['msg'] == 'added'): ?>
    <div class="alert alert-success d-flex align-items-center fw-bold border-0 shadow-sm rounded-3 mb-4">
        <i class="bi bi-check-circle-fill fs-4 me-3"></i> Şablon başarıyla sisteme eklendi!
    </div>
<?php endif; ?>

<div class="row g-4">
    <?php foreach($templates as $t): ?>
    <div class="col-md-4 col-xl-3">
        <div class="card stat-card h-100 p-4 border border-light">
            <div class="d-flex align-items-center mb-4">
                <div class="icon-box bg-primary bg-opacity-10 text-primary mb-0 me-3">
                    <i class="bi bi-layout-text-window fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold m-0 text-dark"><?= htmlspecialchars($t['name']) ?></h6>
                    <small class="text-muted font-monospace" style="font-size: 0.75rem;">/templates/<?= htmlspecialchars($t['folder_path']) ?></small>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-auto">
                <span class="badge bg-light text-secondary border fw-medium px-2 py-1">ID: <?= $t['id'] ?></span>
                <button class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold"><i class="bi bi-trash me-1"></i> Kaldır</button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Şablon Ekleme Modalı -->
<div class="modal fade" id="addTplModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-palette me-2 text-primary"></i> Yeni Şablon Tanımla</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Görünen Ad</label>
                    <input type="text" name="name" class="form-control form-control-lg bg-light" placeholder="Örn: Modern Avukat Teması" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Klasör Adı</label>
                    <input type="text" name="folder" class="form-control form-control-lg bg-light font-monospace" placeholder="avukat_v2" required>
                    <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Şablon dosyalarınızın (index.php) bulunduğu klasörün tam adını girmelisiniz. (Boşluksuz)</div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-light fw-bold rounded-pill px-4" data-bs-dismiss="modal">İptal</button>
                <button type="submit" name="add_tpl" class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm">Sisteme Kaydet</button>
            </div>
        </form>
    </div>
</div>

<?php 
// JS Dosyaları ve Kapanış Etiketleri
require_once 'includes/footer.php'; 
?>