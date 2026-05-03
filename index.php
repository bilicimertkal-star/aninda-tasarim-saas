<?php
/*
 * Anında Tasarım - Akıllı Router (Master Yönlendirici - PRO V2)
 * Mertkal BİLİCİ tarafından geliştirildi
 */

require_once 'config/db.php';

// 1. Ziyaret Edilen Adresi Tanımla
$host = strtolower($_SERVER['HTTP_HOST']); 
$main_domain = 'anindatasarim.com.tr';

// 2. Ana Domaine Mi Girildi?
if ($host === $main_domain || $host === 'www.' . $main_domain || $host === 'localhost') {
    if (file_exists('main_site.php')) {
        require_once 'main_site.php';
    } elseif (file_exists('views/main_site.php')) {
        require_once 'views/main_site.php';
    } else {
        die("<div style='text-align:center; padding:50px;'><h1>Sistem Kurulum Aşamasında</h1></div>");
    }
    exit;
}

// 3. Subdomain veya Custom Domain Ayrıştırması (Güvenli Regex)
$subdomain = '';
if (strpos($host, $main_domain) !== false) {
    // anindatasarim.com.tr içeriyorsa subdomaindir
    $subdomain = str_replace(['.' . $main_domain, 'www.'], '', $host);
}

// 4. Veritabanında Siteyi Ara (Abonelik Kontrolü Dahil)
// Sadece is_active = 1 olanları değil, artık tüm sayfaları çekiyoruz ki, süresi bitenlere özel hata gösterelim.
$stmt = $db->prepare("
    SELECT p.*, t.folder_path, u.plan_type, s.end_date 
    FROM pages p 
    JOIN templates t ON p.template_id = t.id 
    JOIN users u ON p.user_id = u.id
    LEFT JOIN subscriptions s ON u.id = s.user_id
    WHERE (p.subdomain = :host_sub OR p.custom_domain = :host_full OR p.custom_domain = :host_www)
    ORDER BY s.end_date DESC
    LIMIT 1
");

$stmt->execute([
    ':host_sub'  => $subdomain,
    ':host_full' => $host,
    ':host_www'  => 'www.' . $host
]);

$page = $stmt->fetch();

if ($page) {
    
    // --- 🚨 ABONELİK SÜRESİ KONTROLÜ (SUSPEND MANTIĞI) ---
    // Eğer müşteri Freemium değilse ve abonelik süresi geçmişse siteyi kilitle!
    $is_expired = false;
    if ($page['plan_type'] == 'pro' && !empty($page['end_date'])) {
        if (strtotime($page['end_date']) < time()) {
            $is_expired = true;
        }
    }

    if ($page['is_active'] == 0 || $is_expired) {
        die("
        <div style='font-family:sans-serif; text-align:center; padding:10%; background:#f8fafc; min-height:100vh;'>
            <h1 style='color:#ef4444; font-size:3rem;'>Web Sitesi Duraklatıldı</h1>
            <p style='font-size:1.2rem; color:#64748b;'>Bu işletmenin AnındaTasarım abonelik süresi dolmuş veya site geçici olarak yayından kaldırılmıştır.</p>
            <a href='https://{$main_domain}' style='display:inline-block; margin-top:20px; padding:10px 25px; background:#2563eb; color:#fff; text-decoration:none; border-radius:50px; font-weight:bold;'>AnındaTasarım'a Git</a>
        </div>");
    }

    // --- İSTATİSTİK KAYIT MODÜLÜ (Unique IP Control) ---
    $ip = $_SERVER['REMOTE_ADDR'];
    $today = date('Y-m-d');
    
    $checkView = $db->prepare("SELECT id FROM page_views WHERE page_id = :pid AND ip_address = :ip AND view_date = :vdate");
    $checkView->execute([':pid' => $page['id'], ':ip' => $ip, ':vdate' => $today]);
    
    if (!$checkView->fetch()) {
        $insView = $db->prepare("INSERT INTO page_views (page_id, ip_address, view_date) VALUES (:pid, :ip, :vdate)");
        $insView->execute([':pid' => $page['id'], ':ip' => $ip, ':vdate' => $today]);
    }

    // --- VERİ HAZIRLAMA VE ŞABLON YÜKLEME ---
    $page_data = json_decode($page['page_data'], true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $page_data = []; 
    }

    $current_page_id = $page['id'];
    $template_file = 'templates/' . $page['folder_path'] . '/index.php';

    if (file_exists($template_file)) {
        require_once $template_file;
        exit;
    } else {
        die("Şablon bulunamadı.");
    }

} else {
    // Kayıt yoksa Ana Siteye yolla
    header("Location: https://www." . $main_domain . "?error=notfound");
    exit;
}