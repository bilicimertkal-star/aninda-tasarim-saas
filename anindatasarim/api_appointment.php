<?php
/*
 * Anında Tasarım - Randevu Formu API (SaaS Email Otomasyonlu)
 * Mertkal BİLİCİ tarafından geliştirildi
 */
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['page_id'])) {
    $page_id = (int)$_POST['page_id'];
    $name = strip_tags(trim($_POST['name'] ?? ''));
    $phone = strip_tags(trim($_POST['phone'] ?? ''));
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    if (!empty($name) && !empty($phone) && !empty($date)) {
        
        // 1. SİTE SAHİBİNİN BİLGİLERİNİ ÇEK
        $stmtPage = $db->prepare("SELECT p.page_data, u.email as owner_email FROM pages p JOIN users u ON p.user_id = u.id WHERE p.id = :pid");
        $stmtPage->execute([':pid' => $page_id]);
        $pageInfo = $stmtPage->fetch();
        
        $notes = "";

        if ($pageInfo) {
            $page_data = json_decode($pageInfo['page_data'], true);
            $form_fields = $page_data['form_fields'] ?? [];
            
            // 2. DİNAMİK FORM ALANLARINI NOT OLARAK ÇÖZÜMLE
            if (!empty($form_fields)) {
                foreach ($form_fields as $field) {
                    $field_hash = "custom_" . md5($field['label']);
                    if (isset($_POST[$field_hash]) && !empty($_POST[$field_hash])) {
                        $notes .= $field['label'] . ": " . strip_tags(trim($_POST[$field_hash])) . "\n";
                    }
                }
            }

            // 3. VERİTABANINA KAYDET (Appointments tablosu)
            // Eğer appointments tablosunda "notes" veya "message" kolonu yoksa, bunu genel mesajlar tablosuna da ekleyebiliriz,
            // ancak senin yapında appointments tablosu var. (Eğer notes kolonu yoksa sadece temel verileri yazarız)
            try {
                $stmt = $db->prepare("INSERT INTO appointments (page_id, customer_name, customer_phone, appt_date, appt_time) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([ $page_id, $name, $phone, $date, $time ]);
            } catch(PDOException $e) {
                // Alternatif olarak randevuyu da messages tablosuna atalım ki panelden rahat okunsun
                $full_msg = "RANDEVU TALEBİ\nTarih: $date - Saat: $time\n\nEk Notlar:\n$notes";
                $stmt = $db->prepare("INSERT INTO messages (page_id, sender_name, sender_phone, message, is_read) VALUES (?, ?, ?, ?, 0)");
                $stmt->execute([ $page_id, $name, $phone, $full_msg ]);
            }

            // 4. SİTE SAHİBİNE BİLDİRİM MAİLİ GÖNDER
            $owner_email = $page_data['email'] ?? $pageInfo['owner_email'];
            $company_name = $page_data['company_name'] ?? 'Siteniz';
            
            $to = $owner_email;
            $subject = "YENİ RANDEVU: {$company_name} Sitenizden Randevu Talebi Geldi!";
            $mail_content = "
            <html>
            <head><title>Yeni Randevu</title></head>
            <body style='font-family:sans-serif; line-height:1.6; color:#334155; background:#f8fafc; padding:20px;'>
                <div style='max-width:600px; margin:0 auto; background:#fff; padding:30px; border-radius:10px; border-top:4px solid #3b82f6;'>
                    <h2 style='color:#3b82f6; margin-top:0;'>Yeni Bir Randevu Talebiniz Var!</h2>
                    <p><strong>{$company_name}</strong> web siteniz üzerinden bir müşteri randevu oluşturdu.</p>
                    <div style='background:#eff6ff; padding:20px; border-radius:8px; margin:20px 0;'>
                        <p style='margin:0 0 10px 0;'><strong>Müşteri:</strong> {$name}</p>
                        <p style='margin:0 0 10px 0;'><strong>Telefon:</strong> {$phone}</p>
                        <p style='margin:0 0 10px 0;'><strong>Tarih & Saat:</strong> {$date} | {$time}</p>
                        <hr style='border:none; border-top:1px solid #bfdbfe; margin:15px 0;'>
                        <p style='margin:0;'><strong>Ek Bilgiler:</strong><br>" . nl2br(htmlspecialchars($notes)) . "</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            $headers = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\nFrom: AnındaTasarım Bildirim <no-reply@anindatasarim.com.tr>\r\n";
            @mail($to, $subject, $mail_content, $headers);
        }

        header("Location: " . $_SERVER['HTTP_REFERER'] . (strpos($_SERVER['HTTP_REFERER'], '?') !== false ? '&' : '?') . "appt=success");
        exit;
    }
}

header("Location: /");
exit;