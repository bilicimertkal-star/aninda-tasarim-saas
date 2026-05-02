<?php
/*
 * Anında Tasarım - Akıllı Router (Master Yönlendirici)
 * Mertkal BİLİCİ tarafından geliştirildi
 */

require_once 'config/db.php';

// 1. Ziyaret Edilen Adresi ve Ana Domaini Tanımla
$host = strtolower($_SERVER['HTTP_HOST']); // Küçük harfe çevirerek standart sağla
$main_domain = 'anindatasarim.com.tr';

// 2. DURUM: Ziyaretçi doğrudan ana satış sitemize mi geldi?
// Eğer lokalde çalışıyorsanız (localhost) veya ana domaine direkt girildiyse main_site'ı aç.
if ($host === $main_domain || $host === 'www.' . $main_domain || $host === 'localhost') {
    if (file_exists('main_site.php')) {
        require_once 'main_site.php';
    } elseif (file_exists('views/main_site.php')) {
        require_once 'views/main_site.php';
    } else {
        die("<div style='font-family:sans-serif; text-align:center; padding:50px;'><h1>Sistem Kurulum Aşamasında</h1><p>Ana site vitrini (main_site.php) bulunamadı.</p></div>");
    }
    exit;
}

// 3. DURUM: Müşteri Sayfası Algılama Mantığı
// Gelen host'tan subdomaini ayıkla
$subdomain = str_replace('.' . $main_domain, '', $host);
$subdomain = str_replace('www.', '', $subdomain); // www.firma.com gelirse temizle

// Veritabanında hem subdomaini hem de özel domaini kontrol et
$stmt = $db->prepare("
    SELECT p.*, t.folder_path 
    FROM pages p 
    JOIN templates t ON p.template_id = t.id 
    WHERE (p.subdomain = :host_sub OR p.custom_domain = :host_full OR p.custom_domain = :host_www) 
    AND p.is_active = 1
    LIMIT 1
");

$stmt->execute([
    ':host_sub'  => $subdomain,
    ':host_full' => $host,
    ':host_www'  => 'www.' . $host
]);

$page = $stmt->fetch();

if ($page) {
    // --- İSTATİSTİK KAYIT MODÜLÜ (Unique IP Control) ---
    $ip = $_SERVER['REMOTE_ADDR'];
    $today = date('Y-m-d');
    
    // Aynı IP bugün bu sayfayı zaten ziyaret etti mi?
    $checkView = $db->prepare("SELECT id FROM page_views WHERE page_id = :pid AND ip_address = :ip AND view_date = :vdate");
    $checkView->execute([':pid' => $page['id'], ':ip' => $ip, ':vdate' => $today]);
    
    if (!$checkView->fetch()) {
        $insView = $db->prepare("INSERT INTO page_views (page_id, ip_address, view_date) VALUES (:pid, :ip, :vdate)");
        $insView->execute([':pid' => $page['id'], ':ip' => $ip, ':vdate' => $today]);
    }

    // --- VERİ HAZIRLAMA VE ŞABLON YÜKLEME ---
    $page_data = json_decode($page['page_data'], true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $page_data = []; // JSON bozuksa hata vermemesi için boş dizi ata
    }

    $current_page_id = $page['id'];
    $template_file = 'templates/' . $page['folder_path'] . '/index.php';

    // Şablon dosyası mevcut mu?
    if (file_exists($template_file)) {
        // Şablonun içindeki formların çalışması için değişkenleri deklare edip şablonu çağırıyoruz
        require_once $template_file;
        exit;
    } else {
        die("
        <div style='font-family:sans-serif; text-align:center; padding:50px; background:#f8fafc; color:#334155; min-height:100vh;'>
            <h1 style='color:#ef4444; font-size:3rem; margin-bottom:10px;'>404 - Şablon Hatası</h1>
            <p style='font-size:1.2rem;'>Bu site için seçilen tema dosyaları sunucuda bulunamadı veya taşınmış olabilir.</p>
            <p>Lütfen AnındaTasarım yönetim panelinizden şablonunuzu güncelleyiniz.</p>
        </div>");
    }

} else {
    // 4. DURUM: Hiçbir kayıt bulunamadıysa (Müşteri aidatı ödemedi iptal oldu veya domain yanlış)
    // Doğrudan ana satış sitemize yönlendir.
    header("Location: https://www." . $main_domain . "?error=notfound");
    exit;
}