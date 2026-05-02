<?php
/*
 * Anında Tasarım - Admin Destek Masası (V2 - Modüler Yapı)
 * Mertkal BİLİCİ tarafından geliştirildi
 */
session_start();
require_once '../config/db.php';

// Admin yetki kontrolü
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }

// --- ADMİN CEVAPLAMA İŞLEMİ ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_ticket'])) {
    $ticket_id = (int)$_POST['ticket_id'];
    $reply_msg = trim($_POST['reply_message']);
    
    if (!empty($reply_msg)) {
        // Mesajı Ekle (sender_type = admin)
        $stmtM = $db->prepare("INSERT INTO ticket_messages (ticket_id, sender_type, message) VALUES (:tid, 'admin', :msg)");
        $stmtM->execute([':tid' => $ticket_id, ':msg' => $reply_msg]);
        
        // Ticket durumunu 'answered' (Yanıtlandı) yap
        $stmtU = $db->prepare("UPDATE tickets SET status = 'answered' WHERE id = :tid");
        $stmtU->execute([':tid' => $ticket_id]);
        
        header("Location: support.php?view=" . $ticket_id);
        exit;
    }
}

// --- ADMİN TİCKET KAPATMA İŞLEMİ ---
if (isset($_GET['close'])) {
    $close_id = (int)$_GET['close'];
    $stmtC = $db->prepare("UPDATE tickets SET status = 'closed' WHERE id = :tid");
    $stmtC->execute([':tid' => $close_id]);
    header("Location: support.php?view=" . $close_id);
    exit;
}

// Tüm Talepleri Çek (Açık olanlar üstte olacak şekilde)
$stmtList = $db->query("
    SELECT t.*, u.email as user_email 
    FROM tickets t 
    JOIN users u ON t.user_id = u.id 
    ORDER BY FIELD(t.status, 'open', 'answered', 'closed'), t.updated_at DESC
");
$tickets = $stmtList->fetchAll();

// Belirli bir talebi görüntülüyorsa
$active_ticket = null;
$messages = [];
if (isset($_GET['view'])) {
    $view_id = (int)$_GET['view'];
    $stmtView = $db->prepare("SELECT t.*, u.email as user_email FROM tickets t JOIN users u ON t.user_id = u.id WHERE t.id = :tid");
    $stmtView->execute([':tid' => $view_id]);
    $active_ticket = $stmtView->fetch();
    
    if ($active_ticket) {
        $stmtMsgs = $db->prepare("SELECT * FROM ticket_messages WHERE ticket_id = :tid ORDER BY created_at ASC");
        $stmtMsgs->execute([':tid' => $view_id]);
        $messages = $stmtMsgs->fetchAll();
    }
}

// Header Çağrısı (CSS, Menü ve Sidebar otomatik gelir)
require_once 'includes/header.php';
?>

<style>
    /* Bu sayfaya özel sohbet CSS'leri */
    .ticket-list-item { padding: 15px 20px; border-bottom: 1px solid #f1f5f9; text-decoration: none; display: block; transition: 0.2s; color: inherit; }
    .ticket-list-item:hover, .ticket-list-item.active { background: #f8fafc; border-left: 4px solid var(--brand); }
    
    .chat-container { display: flex; flex-direction: column; gap: 20px; max-height: 550px; overflow-y: auto; padding: 20px; background: #f8fafc; border-radius: 12px; margin-bottom: 20px; }
    .chat-bubble { max-width: 80%; padding: 15px 20px; border-radius: 20px; font-size: 15px; position: relative; line-height: 1.5; }
    .chat-admin { align-self: flex-end; background: var(--brand); color: white; border-bottom-right-radius: 5px; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2); }
    .chat-user { align-self: flex-start; background: #fff; border: 1px solid #e2e8f0; color: #1e293b; border-bottom-left-radius: 5px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
    .chat-time { font-size: 11px; opacity: 0.7; margin-top: 8px; display: block; text-align: right; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0 text-dark">Müşteri Destek Masası</h2>
        <p class="text-muted m-0 mt-1">Müşterilerden gelen sorunları, fatura ve kurulum taleplerini buradan yönetin.</p>
    </div>
</div>

<div class="row g-4">
    <!-- SOL: TÜM BİLETLER -->
    <div class="col-lg-4">
        <div class="card h-100 overflow-hidden shadow-sm border-0">
            <div class="card-header bg-white py-4 border-bottom">
                <h6 class="fw-bold m-0 text-uppercase text-secondary"><i class="bi bi-inbox-fill me-2"></i> Gelen Kutusu (<?= count($tickets) ?>)</h6>
            </div>
            <div class="card-body p-0" style="max-height: 650px; overflow-y: auto;">
                <?php if(count($tickets) > 0): foreach($tickets as $t): 
                    $status_badge = '';
                    if($t['status'] == 'open') $status_badge = '<span class="badge bg-danger rounded-pill px-2 py-1"><i class="bi bi-circle-fill small me-1"></i> Bekliyor</span>';
                    elseif($t['status'] == 'answered') $status_badge = '<span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1">Yanıtlandı</span>';
                    else $status_badge = '<span class="badge bg-secondary rounded-pill px-2 py-1">Kapalı</span>';
                ?>
                    <a href="support.php?view=<?= $t['id'] ?>" class="ticket-list-item <?= ($active_ticket && $active_ticket['id'] == $t['id']) ? 'active' : '' ?>">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="fw-bold text-dark text-truncate pe-2" style="font-size: 14.5px; max-width: 65%;"><?= htmlspecialchars($t['subject']) ?></div>
                            <?= $status_badge ?>
                        </div>
                        <div class="small text-muted d-flex justify-content-between align-items-center">
                            <span class="text-truncate fw-medium" style="max-width: 60%;"><i class="bi bi-person-circle me-1 opacity-50"></i> <?= explode('@', $t['user_email'])[0] ?></span>
                            <span style="font-size: 11px;"><i class="bi bi-clock me-1"></i><?= date('d.m H:i', strtotime($t['updated_at'])) ?></span>
                        </div>
                    </a>
                <?php endforeach; else: ?>
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-chat-square-text fs-1 opacity-25 d-block mb-3"></i>
                        <span class="fw-medium">Hiç destek talebi yok.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- SAĞ: SOHBET EKRANI -->
    <div class="col-lg-8">
        <div class="card h-100 p-4 shadow-sm border-0">
            <?php if($active_ticket): ?>
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <div>
                        <h4 class="fw-bold m-0 text-dark"><?= htmlspecialchars($active_ticket['subject']) ?></h4>
                        <div class="text-muted small mt-2 fw-medium">
                            <span class="bg-light px-2 py-1 rounded me-2"><i class="bi bi-person-badge me-1 text-primary"></i> <?= htmlspecialchars($active_ticket['user_email']) ?></span>
                            <span class="bg-light px-2 py-1 rounded"><i class="bi bi-hash"></i> TKT-<?= $active_ticket['id'] ?></span>
                        </div>
                    </div>
                    <?php if($active_ticket['status'] != 'closed'): ?>
                        <a href="support.php?close=<?= $active_ticket['id'] ?>" class="btn btn-outline-danger btn-sm rounded-pill fw-bold px-3" onclick="return confirm('Bu talebi kapatmak istediğinize emin misiniz?');"><i class="bi bi-lock-fill me-1"></i> Talebi Kapat</a>
                    <?php else: ?>
                        <span class="badge bg-secondary px-4 py-2 rounded-pill fs-6"><i class="bi bi-lock-fill me-1"></i> Talep Kapatıldı</span>
                    <?php endif; ?>
                </div>

                <div class="chat-container" id="chatBox">
                    <?php foreach($messages as $msg): ?>
                        <div class="chat-bubble <?= $msg['sender_type'] == 'admin' ? 'chat-admin' : 'chat-user' ?>">
                            <?php if($msg['sender_type'] == 'user'): ?>
                                <div class="fw-bold small text-secondary mb-2 border-bottom pb-1"><i class="bi bi-person-circle me-1"></i> Müşteri</div>
                            <?php endif; ?>
                            <?= nl2br(htmlspecialchars($msg['message'])) ?>
                            <span class="chat-time <?= $msg['sender_type'] == 'admin' ? 'text-white-50' : 'text-muted' ?>"><?= date('d M Y, H:i', strtotime($msg['created_at'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if($active_ticket['status'] != 'closed'): ?>
                    <form action="" method="POST" class="mt-3">
                        <input type="hidden" name="ticket_id" value="<?= $active_ticket['id'] ?>">
                        <div class="bg-white border p-2 rounded-4 shadow-sm position-relative">
                            <textarea name="reply_message" class="form-control border-0 bg-transparent mb-2" rows="3" placeholder="Müşteriye yanıtınızı buraya yazın..." required></textarea>
                            <div class="text-end border-top pt-2 pe-2">
                                <button type="submit" name="reply_ticket" class="btn btn-primary fw-bold px-4 rounded-pill shadow-sm"><i class="bi bi-send-fill me-2"></i> Yanıt Gönder</button>
                            </div>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-light border text-center text-muted fw-medium m-0"><i class="bi bi-info-circle me-2"></i> Bu talep kapatılmıştır. Yeni bir mesaj gönderilemez.</div>
                <?php endif; ?>

            <?php else: ?>
                <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted">
                    <i class="bi bi-headset opacity-25 mb-4" style="font-size: 5rem;"></i>
                    <h4 class="fw-bold text-dark">Destek Masası Beklemede</h4>
                    <p class="mb-0">Yanıtlamak istediğiniz bir talebi sol menüden seçin.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // Sohbet kutusunu her zaman son mesaja (en alta) kaydır
    const chatBox = document.getElementById('chatBox');
    if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
</script>

<?php 
// JS Dosyaları ve Kapanış Etiketleri
require_once 'includes/footer.php'; 
?>