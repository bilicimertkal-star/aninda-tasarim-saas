<?php
/*
 * Anında Tasarım - Otomasyon ve Zamanlanmış Görevler
 * Bu dosya cPanel Cron Job üzerinden her gece 00:00'da tetiklenmelidir.
 */

require_once __DIR__ . '/config/db.php';

// 1. Bitiş tarihi geçmiş ve hala "Pro" olan kullanıcıları tespit et
$query = $db->query("
    SELECT u.id, s.id as sub_id 
    FROM users u
    JOIN subscriptions s ON u.id = s.user_id
    WHERE u.plan_type = 'pro' 
    AND s.end_date < NOW() 
    AND s.payment_status = 'success'
");

$expired_users = $query->fetchAll();

foreach ($expired_users as $eu) {
    // Kullanıcıyı Freemium'a düşür
    $updateUser = $db->prepare("UPDATE users SET plan_type = 'freemium' WHERE id = :uid");
    $updateUser->execute([':uid' => $eu['id']]);

    // Abonelik kaydını 'expired' olarak işaretle
    $updateSub = $db->prepare("UPDATE subscriptions SET payment_status = 'expired' WHERE id = :sid");
    $updateSub->execute([':sid' => $eu['sub_id']]);

    // Opsiyonel: Kullanıcının sayfalarının özel domain (custom_domain) sütununu NULL yaparak sadece subdomain çalışmasını sağla
    $updatePages = $db->prepare("UPDATE pages SET custom_domain = NULL WHERE user_id = :uid");
    $updatePages->execute([':uid' => $eu['id']]);
}

echo count($expired_users) . " adet süresi biten kullanıcının paketi düşürüldü.\n";
?><?php
/*
 * Anında Tasarım - Otomatik Paket Yöneticisi (Cron Job Robotu)
 * Mertkal BİLİCİ tarafından geliştirildi
 * * DİKKAT: Bu dosyayı cPanel (veya sunucu) "Cron Jobs" bölümünden
 * günde 1 kez (Örneğin her gece 03:00'da) çalışacak şekilde ayarlayın.
 */

// Cron Job'ın dışarıdan tetiklenmesini engellemek için güvenlik (İsteğe bağlı şifre eklenebilir)
if (isset($_SERVER['HTTP_HOST'])) {
    die("Bu script sadece sunucu terminali üzerinden çalıştırılabilir.");
}

// Veritabanı bağlantısı
require_once dirname(__DIR__) . '/config/db.php';

$now = date('Y-m-d H:i:s');

// 1. Süresi dolmuş aktif PRO abonelikleri bulalım
$stmt = $db->prepare("
    SELECT s.id as sub_id, s.user_id, u.email 
    FROM subscriptions s
    JOIN users u ON s.user_id = u.id
    WHERE s.end_date < :now AND u.plan_type = 'pro'
");
$stmt->execute([':now' => $now]);
$expired_users = $stmt->fetchAll();

$downgraded_count = 0;

foreach ($expired_users as $user) {
    $uid = $user['user_id'];
    $email = $user['email'];

    // 2. Kullanıcıyı "Free" (Ücretsiz) pakete düşür
    $updateUser = $db->prepare("UPDATE users SET plan_type = 'free' WHERE id = :uid");
    $updateUser->execute([':uid' => $uid]);

    // 3. Aboneliğin durumunu "expired" olarak güncelle
    $updateSub = $db->prepare("UPDATE subscriptions SET payment_status = 'expired' WHERE id = :sid");
    $updateSub->execute([':sid' => $user['sub_id']]);

    // 4. Müşteriye "Paketiniz Bitti" uyarısını E-Posta at
    $to = $email;
    $subject = "AnındaTasarım - PRO Paket Süreniz Doldu ⚠️";
    $message = "
    <html>
    <head><title>Süreniz Doldu</title></head>
    <body style='font-family:sans-serif; line-height:1.6; color:#334155; background:#f8fafc; padding:20px;'>
        <div style='max-width:600px; margin:0 auto; background:#fff; padding:30px; border-radius:10px; border-top:4px solid #f59e0b;'>
            <h2 style='color:#f59e0b; margin-top:0;'>PRO Paket Süreniz Sona Erdi</h2>
            <p>Merhaba, AnındaTasarım sistemindeki PRO aboneliğinizin süresi dolmuştur.</p>
            <p>Hesabınız otomatik olarak <strong>Başlangıç (Free)</strong> planına düşürülmüştür. Bu durum, kendi özel alan adınızı (domain) kullanmanızı kısıtlayacak ve Premium şablonlara erişiminizi durduracaktır.</p>
            <br>
            <p>Sınırları tekrar kaldırmak ve kesintisiz hizmet almaya devam etmek için lütfen paketinizi yenileyin.</p>
            <br>
            <a href='https://anindatasarim.com.tr/views/pricing.php' style='display:inline-block; background:#f59e0b; color:#fff; padding:12px 25px; text-decoration:none; border-radius:50px; font-weight:bold;'>Hemen Yenile</a>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: AnındaTasarım <no-reply@anindatasarim.com.tr>\r\n";
    
    @mail($to, $subject, $message, $headers);

    $downgraded_count++;
}

// Log Çıktısı (Eğer sunucuda log dosyası tutuluyorsa burası okunur)
echo "[" . date('Y-m-d H:i:s') . "] Cron Job Tamamlandı. Toplam {$downgraded_count} hesabın süresi doldu ve Free pakete düşürüldü.\n";
?>