<?php
/*
 * Anında Tasarım - Sihirbaz İşlem Motoru (SaaS Core V3)
 * Mertkal BİLİCİ tarafından geliştirildi
 */
session_start();
require_once 'config/db.php';

// Sadece POST isteklerini kabul et
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: views/wizard.php");
    exit;
}

// 1. FORM VERİLERİNİ ALMA VE TEMİZLEME
$email = trim($_POST['email'] ?? '');
$password = $_POST['password_hash'] ?? '';
$company_name = trim($_POST['company_name'] ?? 'Yeni Proje');
$slogan = trim($_POST['slogan'] ?? '');
$subdomain = strtolower(trim($_POST['subdomain'] ?? ''));
$template_id = (int)($_POST['template_id'] ?? 1);

// Subdomain Temizliği (Sadece harf ve rakamlara izin ver, boşluk/türkçe karakterleri sil)
$subdomain = preg_replace('/[^a-z0-9]/', '', $subdomain);
if (empty($subdomain)) {
    $subdomain = 'site' . time();
}

// Subdomain Benzersizlik Kontrolü (Eğer başkası aldıysa sonuna rastgele sayı ekle)
$checkSub = $db->prepare("SELECT id FROM pages WHERE subdomain = :sub");
$checkSub->execute([':sub' => $subdomain]);
if ($checkSub->fetch()) {
    $subdomain .= rand(100, 999);
}

$is_pro = false;
$user_id = null;

// 2. KULLANICI YÖNETİMİ (Kayıtlı mı Yoksa Yeni mi?)
if (isset($_SESSION['user_id']) && $email === 'user@logged.in') {
    // Mevcut kullanıcı işlem yapıyor
    $user_id = $_SESSION['user_id'];
    $stmtUser = $db->prepare("SELECT plan_type FROM users WHERE id = :id");
    $stmtUser->execute([':id' => $user_id]);
    $is_pro = ($stmtUser->fetchColumn() === 'pro');
} else {
    // Yeni kullanıcı kaydı (Onboarding)
    if (empty($email) || empty($password)) {
        die("E-Posta ve Şifre zorunludur. Lütfen geri dönüp formu eksiksiz doldurun.");
    }
    
    // E-Posta daha önce kullanılmış mı?
    $stmtCheck = $db->prepare("SELECT id FROM users WHERE email = :email");
    $stmtCheck->execute([':email' => $email]);
    if ($stmtCheck->fetch()) {
        die("Bu e-posta adresi zaten sistemimizde kayıtlı. Lütfen önce giriş yapınız.");
    }
    
    // Yeni kullanıcıyı oluştur (Varsayılan: Free)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmtInsert = $db->prepare("INSERT INTO users (email, password, plan_type) VALUES (:email, :pass, 'free')");
    $stmtInsert->execute([':email' => $email, ':pass' => $hashed_password]);
    
    $user_id = $db->lastInsertId();
    $_SESSION['user_id'] = $user_id; // Otomatik giriş yaptır
    $is_pro = false;
}

// 3. SAAS GÜVENLİK DUVARI (Kota ve PRO Şablon Kontrolü)
if (!$is_pro) {
    // A) Limit Kontrolü
    $checkSites = $db->prepare("SELECT COUNT(*) FROM pages WHERE user_id = :uid");
    $checkSites->execute([':uid' => $user_id]);
    if ($checkSites->fetchColumn() >= 1) {
        header("Location: views/dashboard.php?error=limit_reached");
        exit;
    }
    
    // B) Premium Şablon Hırsızlığı Koruması (Örn: 2 ve 4 ID'li şablonlar Pro ise)
    $pro_templates = [2, 4];
    if (in_array($template_id, $pro_templates)) {
        // Free bir üye post isteğini manipüle edip Pro şablon göndermişse engelle
        header("Location: views/wizard.php?error=pro_required");
        exit;
    }
}

// 4. SİTE İSKELETİNİ OLUŞTURMA (JSON Hazırlığı)
// Düzenleme paneli (edit_page.php) hata vermesin diye boş dizilerle tam iskelet kurulur
$page_data = [
    'company_name' => $company_name,
    'slogan' => $slogan,
    'phone' => '',
    'email' => ($email !== 'user@logged.in') ? $email : '',
    'address' => '',
    'about_us' => $company_name . ' olarak sektördeki tecrübemiz ve uzman kadromuzla sizlere en iyi hizmeti sunmaktan gurur duyuyoruz.',
    'brand_color' => '#2563eb',
    'seo_title' => $company_name . ' | Kurumsal Web Sitesi',
    'seo_desc' => $company_name . ' - ' . $slogan,
    'seo_keywords' => strtolower(str_replace(' ', ', ', $company_name)),
    'sliders' => [
        ['title' => $company_name . ' Dünyasına Hoş Geldiniz', 'desc' => $slogan, 'image' => '']
    ],
    'services' => [],
    'products' => [],
    'testimonials' => [],
    'blogs' => [],
    'banks' => [],
    'brands' => [],
    'form_fields' => []
];

$json_data = json_encode($page_data, JSON_UNESCAPED_UNICODE);

// 5. SİTEYİ VERİTABANINA YAZ (İnşaat Tamamlandı)
$stmtPage = $db->prepare("INSERT INTO pages (user_id, template_id, subdomain, page_data) VALUES (:uid, :tid, :sub, :pdata)");
$stmtPage->execute([
    ':uid' => $user_id,
    ':tid' => $template_id,
    ':sub' => $subdomain,
    ':pdata' => $json_data
]);

$new_page_id = $db->lastInsertId();

// İşlem Bitti: Müşteriyi doğrudan kendi sitesinin yönetim paneline yönlendir.
header("Location: views/edit_page.php?id=" . $new_page_id . "&msg=created");
exit;