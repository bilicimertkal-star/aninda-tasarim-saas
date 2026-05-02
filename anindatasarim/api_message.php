<?php
/*
 * Anında Tasarım - İletişim Formu API (SaaS Email Otomasyonlu V3)
 * Mertkal BİLİCİ tarafından geliştirildi
 */
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['page_id'])) {
    $page_id = (int)$_POST['page_id'];
    $name = strip_tags(trim($_POST['name'] ?? ''));
    $phone = strip_tags(trim($_POST['phone'] ?? ''));
    $message_body = strip_tags(trim($_POST['message'] ?? ''));

    if (!empty($name) && !empty($phone)) {
        
        // 1. SİTE SAHİBİNİN BİLGİLERİNİ VE FORM AYARLARINI ÇEK
        $stmtPage = $db->prepare("SELECT p.page_data, u.email as owner_email FROM pages p JOIN users u ON p.user_id = u.id WHERE p.id = :pid");
        $stmtPage->execute([':pid' => $page_id]);
        $pageInfo = $stmtPage->fetch();
        
        $final_message = $message_body . "\n\n"; // Temel mesajla başla
        
        if ($pageInfo) {
            $page_data = json_decode($pageInfo['page_data'], true);
            $form_fields = $page_data['form_fields'] ?? [];
            
            // 2. DİNAMİK FORM ALANLARINI (CUSTOM FIELDS) ÇÖZÜMLE
            if (!empty($form_fields)) {
                $final_message .= "--- Ekstra Form Yanıtları ---\n";
                foreach ($form_fields as $field) {
                    $field_hash = "custom_" . md5($field['label']);
                    if (isset($_POST[$field_hash]) && !empty($_POST[$field_hash])) {
                        $answer = strip_tags(trim($_POST[$field_hash]));
                        $final_message .= $field['label'] . ": " . $answer . "\n";
                    }
                }
            }

            // 3. VERİTABANINA KAYDET
            $stmt = $db->prepare("INSERT INTO messages (page_id, sender_name, sender_phone, message, is_read) VALUES (:pid, :name, :phone, :msg, 0)");
            $stmt->execute([
                ':pid' => $page_id,
                ':name' => $name,
                ':phone' => $phone,
                ':msg' => trim($final_message)
            ]);

            // 4. SİTE SAHİBİNE BİLDİRİM MAİLİ GÖNDER (E-Posta Otomasyonu)
            $owner_email = $page_data['email'] ?? $pageInfo['owner_email']; // Site ayarlarındaki mail, yoksa hesap maili
            $company_name = $page_data['company_name'] ?? 'Siteniz';
            
            $to = $owner_email;
            $subject = "YENİ MESAJ: {$company_name} Sitenizden Bir Talep Var!";
            $mail_content = "
            <html>
            <head><title>Yeni Müşteri Mesajı</title></head>
            <body style='font-family:sans-serif; line-height:1.6; color:#334155; background:#f8fafc; padding:20px;'>
                <div style='max-width:600px; margin:0 auto; background:#fff; padding:30px; border-radius:10px; border-top:4px solid #10b981;'>
                    <h2 style='color:#10b981; margin-top:0;'>Yeni Bir Mesaj Aldınız!</h2>
                    <p><strong>{$company_name}</strong> isimli web sitenizin iletişim formu üzerinden yeni bir müşteri talebi geldi.</p>
                    <div style='background:#f1f5f9; padding:20px; border-radius:8px; margin:20px 0;'>
                        <p style='margin:0 0 10px 0;'><strong>Gönderen:</strong> {$name}</p>
                        <p style='margin:0 0 10px 0;'><strong>Telefon:</strong> {$phone}</p>
                        <hr style='border:none; border-top:1px solid #cbd5e1; margin:15px 0;'>
                        <p style='margin:0;'><strong>Mesaj Detayı:</strong><br>" . nl2br(htmlspecialchars($final_message)) . "</p>
                    </div>
                    <a href='https://anindatasarim.com.tr/views/login.php' style='display:inline-block; background:#1e293b; color:#fff; padding:12px 25px; text-decoration:none; border-radius:5px; font-weight:bold;'>Panele Git ve Yanıtla</a>
                </div>
            </body>
            </html>
            ";
            
            $headers = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\nFrom: AnındaTasarım Bildirim <no-reply@anindatasarim.com.tr>\r\n";
            @mail($to, $subject, $mail_content, $headers);
        }

        // İşlem bitince müşterinin sayfasına "msg=success" parametresiyle geri yolla
        header("Location: " . $_SERVER['HTTP_REFERER'] . (strpos($_SERVER['HTTP_REFERER'], '?') !== false ? '&' : '?') . "msg=success");
        exit;
    }
}

// Hata varsa veya direkt girildiyse ana sayfaya at
header("Location: /");
exit;