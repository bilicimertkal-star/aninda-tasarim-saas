<?php
/*
 * Anında Tasarım - Müşteri Destek (Ticket) Sistemi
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

// --- TABLOLARI OTOMATİK OLUŞTUR (SaaS Zekası) ---
$db->exec("CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    status ENUM('open', 'answered', 'closed') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$db->exec("CREATE TABLE IF NOT EXISTS ticket_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    sender_type ENUM('user', 'admin') NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Kullanıcı Bilgilerini Çek
$stmtUser = $db->prepare("SELECT email, plan_type FROM users WHERE id = :id");
$stmtUser->execute([':id' => $user_id]);
$currentUser = $stmtUser->fetch();
$is_pro = ($currentUser['plan_type'] == 'pro');

$msg = "";

// --- YENİ TİCKET OLUŞTURMA İŞLEMİ ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_ticket'])) {
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if (!empty($subject) && !empty($message)) {
        // Ticket başlığını kaydet
        $stmtT = $db->prepare("INSERT INTO tickets (user_id, subject, status) VALUES (:uid, :sub, 'open')");
        $stmtT->execute([':uid' => $user_id, ':sub' => $subject]);
        $new_ticket_id = $db->lastInsertId();
        
        // İlk mesajı kaydet
        $stmtM = $db->prepare("INSERT INTO ticket_messages (ticket_id, sender_type, message) VALUES (:tid, 'user', :msg)");
        $stmtM->execute([':tid' => $new_ticket_id, ':msg' => $message]);
        
        $msg = "Destek talebiniz başarıyla oluşturuldu. Uzmanlarımız en kısa sürede dönüş yapacaktır.";
        header("Location: support.php?view=" . $new_ticket_id . "&msg=created");
        exit;
    }
}

// --- TİCKET'A CEVAP YAZMA İŞLEMİ ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_ticket'])) {
    $ticket_id = (int)$_POST['ticket_id'];
    $reply_msg = trim($_POST['reply_message']);
    
    if (!empty($reply_msg)) {
        // Mesajı Ekle
        $stmtM = $db->prepare("INSERT INTO ticket_messages (ticket_id, sender_type, message) VALUES (:tid, 'user', :msg)");
        $stmtM->execute([':tid' => $ticket_id, ':msg' => $reply_msg]);
        
        // Ticket durumunu tekrar 'open' (Açık - Müşteri yanıtladı) yap
        $stmtU = $db->prepare("UPDATE tickets SET status = 'open' WHERE id = :tid AND user_id = :uid");
        $stmtU->execute([':tid' => $ticket_id, ':uid' => $user_id]);
        
        header("Location: support.php?view=" . $ticket_id);
        exit;
    }
}

// Tüm Talepleri Çek
$stmtList = $db->prepare("SELECT * FROM tickets WHERE user_id = :uid ORDER BY updated_at DESC");
$stmtList->execute([':uid' => $user_id]);
$tickets = $stmtList->fetchAll();

// Belirli bir talebi görüntülüyorsa detayları çek
$active_ticket = null;
$messages = [];
if (isset($_GET['view'])) {
    $view_id = (int)$_GET['view'];
    $stmtView = $db->prepare("SELECT * FROM tickets WHERE id = :tid AND user_id = :uid");
    $stmtView->execute([':tid' => $view_id, ':uid' => $user_id]);
    $active_ticket = $stmtView->fetch();
    
    if ($active_ticket) {
        $stmtMsgs = $db->prepare("SELECT * FROM ticket_messages WHERE ticket_id = :tid ORDER BY created_at ASC");
        $stmtMsgs->execute([':tid' => $view_id]);
        $messages = $stmtMsgs->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destek Merkezi | AnındaTasarım</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --bg: #f8fafc; --dark: #0f172a; --brand: #2563eb; --card-bg: #ffffff; }
        body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; }
        
        .navbar-custom { background-color: var(--card-bg); padding: 15px 0; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .brand { font-weight: 800; font-size: 1.5rem; text-decoration: none; color: var(--dark); letter-spacing: -0.5px; }
        .brand span { color: var(--brand); }

        .card { border: none; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
        .ticket-list-item { padding: 15px 20px; border-bottom: 1px solid #f1f5f9; text-decoration: none; display: block; transition: 0.3s; color: inherit; }
        .ticket-list-item:hover, .ticket-list-item.active { background: #f8fafc; border-left: 4px solid var(--brand); }
        
        .chat-container { display: flex; flex-direction: column; gap: 20px; max-height: 500px; overflow-y: auto; padding: 20px; background: #f8fafc; border-radius: 16px; margin-bottom: 20px; }
        .chat-bubble { max-width: 80%; padding: 15px 20px; border-radius: 20px; font-size: 15px; position: relative; }
        .chat-user { align-self: flex-end; background: var(--brand); color: white; border-bottom-right-radius: 5px; }
        .chat-admin { align-self: flex-start; background: #fff; border: 1px solid #e2e8f0; color: var(--dark); border-bottom-left-radius: 5px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
        
        .chat-time { font-size: 11px; opacity: 0.7; margin-top: 5px; display: block; text-align: right; }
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-headset text-primary me-2"></i>Destek Merkezi</h3>
            <p class="text-muted m-0">Teknik destek, fatura veya tasarım taleplerinizi buradan iletebilirsiniz.</p>
        </div>
        <button class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#newTicketModal">
            <i class="bi bi-plus-lg me-1"></i> Yeni Talep
        </button>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'created'): ?>
        <div class="alert alert-success fw-bold rounded-4 border-0 shadow-sm mb-4"><i class="bi bi-check-circle-fill me-2"></i> Destek talebiniz başarıyla oluşturuldu. Uzmanlarımız inceliyor.</div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- SOL TARAFI: TALEP LİSTESİ -->
        <div class="col-lg-4">
            <div class="card h-100 overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h6 class="fw-bold m-0 text-muted text-uppercase">Taleplerim (<?= count($tickets) ?>)</h6>
                </div>
                <div class="card-body p-0">
                    <?php if(count($tickets) > 0): foreach($tickets as $t): 
                        $status_badge = '';
                        if($t['status'] == 'open') $status_badge = '<span class="badge bg-warning text-dark">Yanıt Bekliyor</span>';
                        elseif($t['status'] == 'answered') $status_badge = '<span class="badge bg-success">Yanıtlandı</span>';
                        else $status_badge = '<span class="badge bg-secondary">Kapandı</span>';
                    ?>
                        <a href="support.php?view=<?= $t['id'] ?>" class="ticket-list-item <?= ($active_ticket && $active_ticket['id'] == $t['id']) ? 'active' : '' ?>">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark text-truncate" style="max-width: 60%;"><?= htmlspecialchars($t['subject']) ?></span>
                                <?= $status_badge ?>
                            </div>
                            <div class="small text-muted d-flex justify-content-between">
                                <span>#TKT-<?= $t['id'] ?></span>
                                <span><?= date('d.m.Y H:i', strtotime($t['updated_at'])) ?></span>
                            </div>
                        </a>
                    <?php endforeach; else: ?>
                        <div class="p-5 text-center text-muted">
                            <i class="bi bi-inbox fs-1 opacity-50"></i>
                            <p class="mt-2 fw-medium mb-0">Hiç destek talebiniz bulunmuyor.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- SAĞ TARAF: SOHBET / TALEP DETAYI -->
        <div class="col-lg-8">
            <div class="card h-100 p-4">
                <?php if($active_ticket): ?>
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                        <div>
                            <h5 class="fw-bold m-0"><?= htmlspecialchars($active_ticket['subject']) ?></h5>
                            <small class="text-muted">Talep No: #TKT-<?= $active_ticket['id'] ?></small>
                        </div>
                        <?php if($active_ticket['status'] == 'closed'): ?>
                            <span class="badge bg-secondary px-3 py-2 rounded-pill"><i class="bi bi-lock-fill me-1"></i> Bu talep kapatıldı</span>
                        <?php endif; ?>
                    </div>

                    <div class="chat-container" id="chatBox">
                        <?php foreach($messages as $msg): ?>
                            <div class="chat-bubble <?= $msg['sender_type'] == 'user' ? 'chat-user' : 'chat-admin' ?>">
                                <?php if($msg['sender_type'] == 'admin'): ?>
                                    <div class="fw-bold small text-primary mb-1"><i class="bi bi-headset me-1"></i> Destek Ekibi</div>
                                <?php endif; ?>
                                <?= nl2br(htmlspecialchars($msg['message'])) ?>
                                <span class="chat-time text-white-50"><?= date('d M Y, H:i', strtotime($msg['created_at'])) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if($active_ticket['status'] != 'closed'): ?>
                        <form action="" method="POST" class="mt-3">
                            <input type="hidden" name="ticket_id" value="<?= $active_ticket['id'] ?>">
                            <div class="input-group input-group-lg shadow-sm rounded-4 overflow-hidden">
                                <input type="text" name="reply_message" class="form-control border-0 bg-light fs-6" placeholder="Bir yanıt yazın..." required autocomplete="off">
                                <button type="submit" name="reply_ticket" class="btn btn-primary fw-bold px-4"><i class="bi bi-send-fill"></i></button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-secondary text-center border-0 small fw-medium m-0"><i class="bi bi-info-circle me-1"></i> Bu destek talebi kapatılmıştır. Yeni bir sorununuz varsa lütfen yeni talep oluşturun.</div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted">
                        <i class="bi bi-chat-square-dots opacity-25" style="font-size: 5rem;"></i>
                        <h5 class="fw-bold mt-3 text-dark">Destek Masası</h5>
                        <p>Detayları görmek için soldaki listeden bir talep seçin veya yeni oluşturun.</p>
                        <button class="btn btn-outline-primary rounded-pill fw-bold mt-2" data-bs-toggle="modal" data-bs-target="#newTicketModal">Yeni Talep Oluştur</button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- YENİ TİCKET MODALI -->
<div class="modal fade" id="newTicketModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i> Yeni Destek Talebi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Konu Başlığı</label>
                    <input type="text" name="subject" class="form-control form-control-lg bg-light" placeholder="Örn: Özel Domain Bağlama Sorunu" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Mesajınız / Sorununuz</label>
                    <textarea name="message" class="form-control bg-light" rows="5" placeholder="Size daha hızlı yardımcı olabilmemiz için sorununuzu detaylıca açıklayınız..." required></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-light fw-bold rounded-pill px-4" data-bs-dismiss="modal">İptal</button>
                <button type="submit" name="create_ticket" class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm">Talebi Gönder <i class="bi bi-send ms-1"></i></button>
            </div>
        </form>
    </div>
</div>

<script>
    // Sohbet kutusunu her zaman en alta (son mesaja) kaydır
    const chatBox = document.getElementById('chatBox');
    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>