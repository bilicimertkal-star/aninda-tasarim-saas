<?php
/*
 * Anında Tasarım - Zeki Sayfa Yönetim Merkezi (Elite SaaS V5 - Contextual AI & Dev Mode)
 * Mertkal BİLİCİ tarafından geliştirildi
 */

session_start();
require_once '../config/db.php';

// Oturum & Güvenlik
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];
if (!isset($_GET['id'])) { header("Location: dashboard.php"); exit; }
$page_id = (int)$_GET['id'];

$main_domain = 'anindatasarim.com.tr';

// Kullanıcı planı (PRO özellikleri için)
$stmtUser = $db->prepare("SELECT plan_type FROM users WHERE id = :uid");
$stmtUser->execute([':uid' => $user_id]);
$is_pro = ($stmtUser->fetchColumn() === 'pro');

// Sayfa ve Şablon Bilgisini Çek (Zeki Arayüz İçin)
$stmt = $db->prepare("SELECT p.*, t.folder_path FROM pages p JOIN templates t ON p.template_id = t.id WHERE p.id = :id AND p.user_id = :uid");
$stmt->execute([':id' => $page_id, ':uid' => $user_id]);
$page = $stmt->fetch();
if (!$page) { die("Bu sayfayı düzenleme yetkiniz bulunmuyor."); }

$current_data = json_decode($page['page_data'], true);
$success_msg = "";
$folder = $page['folder_path'] ?? '';

// Önizleme Linki Oluşturucu
$site_url = !empty($page['custom_domain']) ? "http://".$page['custom_domain'] : "http://".$page['subdomain'].".".$main_domain;

// ==============================================================================
// 🧠 ZEKİ ARAYÜZ MİMARİSİ (ŞABLONA GÖRE DEĞİŞEN EDİTÖR)
// ==============================================================================
$ui = [
    'tab_products' => 'Vitrin & Portföy',
    'btn_add_product' => 'Yeni İçerik Ekle',
    'lbl_prod_name' => 'Başlık / İlan Adı',
    'lbl_prod_cat' => 'Kategori',
    'lbl_prod_price' => 'Fiyat (₺)',
    'lbl_prod_desc' => 'Detaylı Açıklama',
    'show_slider' => true,
    'show_services' => true,
    'show_banks' => true,
    'show_testimonials' => true,
    'show_appointment' => true,
    'show_brands' => true,
    'tab_brands' => 'Markalarımız'
];

switch ($folder) {
    case 'oto_galeri_v1':
        $ui['tab_products'] = 'Araç Vitrini';
        $ui['btn_add_product'] = 'Yeni Araç Ekle';
        $ui['lbl_prod_name'] = 'Araç Marka & Model (Örn: BMW 520i)';
        $ui['lbl_prod_cat'] = 'Vites / Yakıt Tipi';
        $ui['lbl_prod_price'] = 'Araç Fiyatı (₺)';
        $ui['lbl_prod_desc'] = 'Kilometre & Donanım Özellikleri';
        break;
    case 'emlak_v1':
        $ui['tab_products'] = 'Emlak İlanları';
        $ui['btn_add_product'] = 'Yeni İlan Ekle';
        $ui['lbl_prod_name'] = 'İlan Başlığı (Örn: Deniz Manzaralı 3+1)';
        $ui['lbl_prod_cat'] = 'Oda Sayısı / Konut Tipi';
        $ui['lbl_prod_price'] = 'İlan Fiyatı (₺)';
        $ui['lbl_prod_desc'] = 'Evin Özellikleri ve Konumu';
        break;
    case 'doktor_v1':
        $ui['tab_products'] = 'Öncesi / Sonrası';
        $ui['btn_add_product'] = 'Yeni Vaka Ekle';
        $ui['lbl_prod_name'] = 'Tedavi / İşlem Adı';
        $ui['lbl_prod_cat'] = 'İşlem Kategorisi (Estetik vb.)';
        $ui['lbl_prod_price'] = 'Ücret (Opsiyonel)';
        $ui['lbl_prod_desc'] = 'Uygulanan İşlem Detayları';
        break;
    case 'linkinbio_v1':
        $ui['tab_products'] = 'Bağlantılarım (Linkler)';
        $ui['btn_add_product'] = 'Yeni Link Ekle';
        $ui['lbl_prod_name'] = 'Buton Üzerindeki Yazı';
        $ui['lbl_prod_cat'] = 'İkon Kodu (bi-instagram vb.)';
        $ui['lbl_prod_price'] = 'Sıra No (Opsiyonel)';
        $ui['lbl_prod_desc'] = 'Yönlendirilecek URL (Link Adresi)';
        $ui['show_slider'] = false;
        $ui['show_services'] = false;
        $ui['show_banks'] = false;
        $ui['show_testimonials'] = false;
        $ui['show_appointment'] = false;
        $ui['tab_brands'] = 'Sosyal Medya İkonları';
        break;
    case 'qr_menu_v1':
        $ui['tab_products'] = 'Menü & Ürünler';
        $ui['btn_add_product'] = 'Yeni Ürün Ekle';
        $ui['lbl_prod_name'] = 'Yemek / İçecek Adı';
        $ui['lbl_prod_cat'] = 'Kategori (Tatlılar, Soğuk İçecek vb.)';
        $ui['lbl_prod_price'] = 'Porsiyon Fiyatı (₺)';
        $ui['lbl_prod_desc'] = 'İçindekiler / Alerjen Uyarısı';
        break;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. TEMEL BİLGİLER
    $updated_data = [
        'company_name' => trim($_POST['company_name'] ?? ''),
        'slogan'       => trim($_POST['slogan'] ?? ''),
        'phone'        => trim($_POST['phone'] ?? ''),
        'email'        => trim($_POST['email'] ?? ''),
        'address'      => trim($_POST['address'] ?? ''),
        'about_us'     => trim($_POST['about_us'] ?? ''),
        'brand_color'  => $_POST['brand_color'] ?? '#2563eb',
        'seo_title'    => trim($_POST['seo_title'] ?? ''),
        'seo_desc'     => trim($_POST['seo_desc'] ?? ''),
        'seo_keywords' => trim($_POST['seo_keywords'] ?? ''),
        'logo'         => $current_data['logo'] ?? '',
        'kvkk_status'  => isset($_POST['kvkk_status']) ? 1 : 0,
        'kvkk_text'    => trim($_POST['kvkk_text'] ?? 'Sitemizde size en iyi deneyimi sunabilmek için çerezler kullanılmaktadır.'),
        'about_us_en'  => trim($_POST['about_us_en'] ?? ''),
        'slogan_en'    => trim($_POST['slogan_en'] ?? '')
    ];

    // PRO Özellikleri Backend'de Koru
    if ($is_pro) {
        $updated_data['catalog_link']     = trim($_POST['catalog_link'] ?? '');
        $updated_data['google_analytics'] = trim($_POST['google_analytics'] ?? '');
        $updated_data['meta_pixel']       = trim($_POST['meta_pixel'] ?? '');
        $updated_data['custom_widget']    = trim($_POST['custom_widget'] ?? '');
        $updated_data['custom_css']       = trim($_POST['custom_css'] ?? '');
        $updated_data['custom_js']        = trim($_POST['custom_js'] ?? '');
        $updated_data['appt_enabled']     = isset($_POST['appt_enabled']) ? 1 : 0;
    } else {
        $updated_data['catalog_link']     = $current_data['catalog_link'] ?? '';
        $updated_data['google_analytics'] = $current_data['google_analytics'] ?? '';
        $updated_data['meta_pixel']       = $current_data['meta_pixel'] ?? '';
        $updated_data['custom_widget']    = $current_data['custom_widget'] ?? '';
        $updated_data['custom_css']       = $current_data['custom_css'] ?? '';
        $updated_data['custom_js']        = $current_data['custom_js'] ?? '';
        $updated_data['appt_enabled']     = $current_data['appt_enabled'] ?? 0;
    }

    // 2. LOGO YÜKLEME
    if (isset($_FILES['logo_file']) && $_FILES['logo_file']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['logo_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'svg', 'webp'])) {
            $new_logo_name = "logo_" . $page_id . "_" . time() . "." . $ext;
            if (move_uploaded_file($_FILES['logo_file']['tmp_name'], "../uploads/" . $new_logo_name)) {
                if (!empty($current_data['logo']) && file_exists("../uploads/" . $current_data['logo'])) {
                    unlink("../uploads/" . $current_data['logo']);
                }
                $updated_data['logo'] = $new_logo_name;
            }
        }
    }

    // 3. SLIDER YÖNETİMİ
    $sliders = [];
    if (isset($_POST['slider_title'])) {
        foreach ($_POST['slider_title'] as $idx => $s_title) {
            $s_img = $current_data['sliders'][$idx]['image'] ?? '';
            if (isset($_FILES['slider_img']['name'][$idx]) && $_FILES['slider_img']['error'][$idx] == 0) {
                $ext = strtolower(pathinfo($_FILES['slider_img']['name'][$idx], PATHINFO_EXTENSION));
                $new_img = "slider_" . $page_id . "_" . time() . "_" . $idx . "." . $ext;
                if (move_uploaded_file($_FILES['slider_img']['tmp_name'][$idx], "../uploads/" . $new_img)) {
                    if (!empty($s_img) && file_exists("../uploads/" . $s_img)) { unlink("../uploads/" . $s_img); }
                    $s_img = $new_img;
                }
            }
            if(empty(trim($s_title)) && empty($s_img)) continue;
            $sliders[] = ['title' => trim($s_title), 'desc' => trim($_POST['slider_desc'][$idx] ?? ''), 'image' => $s_img];
        }
    }
    $updated_data['sliders'] = $sliders;

    // 4. HİZMETLER MODÜLÜ
    $services = [];
    if (isset($_POST['srv_title'])) {
        foreach ($_POST['srv_title'] as $idx => $srv_title) {
            if (empty(trim($srv_title))) continue;
            $services[] = [
                'title' => trim($srv_title),
                'desc' => trim($_POST['srv_desc'][$idx] ?? ''),
                'icon' => trim($_POST['srv_icon'][$idx] ?? 'bi-star')
            ];
        }
    }
    $updated_data['services'] = $services;

    // 5. BANKA HESAPLARI
    $banks = [];
    if (isset($_POST['bank_name'])) {
        foreach ($_POST['bank_name'] as $idx => $b_name) {
            if (empty(trim($b_name))) continue;
            $banks[] = ['bank_name' => trim($b_name), 'iban' => trim($_POST['bank_iban'][$idx] ?? ''), 'owner' => trim($_POST['bank_owner'][$idx] ?? '')];
        }
    }
    $updated_data['banks'] = $banks;

    // 6. MARKALARIMIZ (ÇÖZÜM ORTAKLARI)
    $brands = [];
    if (isset($_POST['brand_name'])) {
        foreach ($_POST['brand_name'] as $idx => $br_name) {
            $b_img = $current_data['brands'][$idx]['image'] ?? '';
            if (isset($_FILES['brand_img']['name'][$idx]) && $_FILES['brand_img']['error'][$idx] == 0) {
                $ext = strtolower(pathinfo($_FILES['brand_img']['name'][$idx], PATHINFO_EXTENSION));
                $new_img = "brand_" . $page_id . "_" . time() . "_" . $idx . "." . $ext;
                if (move_uploaded_file($_FILES['brand_img']['tmp_name'][$idx], "../uploads/" . $new_img)) {
                    if (!empty($b_img) && file_exists("../uploads/" . $b_img)) { unlink("../uploads/" . $b_img); }
                    $b_img = $new_img;
                }
            }
            if(empty(trim($br_name)) && empty($b_img)) continue;
            $brands[] = ['name' => trim($br_name), 'image' => $b_img];
        }
    }
    $updated_data['brands'] = $brands;

    // 7. ZEKİ VİTRİN MODÜLÜ (Emlak, Galeri, Menü)
    $products = [];
    if (isset($_POST['prod_name'])) {
        foreach ($_POST['prod_name'] as $index => $p_name) {
            if (empty(trim($p_name))) continue; 
            $p_price = $_POST['prod_price'][$index] ?? '';
            $p_desc = $_POST['prod_desc'][$index] ?? '';
            $p_cat = $_POST['prod_cat'][$index] ?? 'Genel';
            $p_image = $current_data['products'][$index]['image'] ?? ''; 
            
            if (isset($_FILES['prod_img']['name'][$index]) && $_FILES['prod_img']['error'][$index] == 0) {
                $ext = strtolower(pathinfo($_FILES['prod_img']['name'][$index], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $new_img_name = "prod_" . $page_id . "_" . time() . "_" . $index . "." . $ext;
                    if (move_uploaded_file($_FILES['prod_img']['tmp_name'][$index], "../uploads/" . $new_img_name)) {
                        if (!empty($p_image) && file_exists("../uploads/" . $p_image)) { unlink("../uploads/" . $p_image); }
                        $p_image = $new_img_name;
                    }
                }
            }
            $products[] = ['name' => trim($p_name), 'price' => trim($p_price), 'desc' => trim($p_desc), 'category' => trim($p_cat), 'image' => $p_image];
        }
    }
    $updated_data['products'] = $products;

    // 8. MÜŞTERİ YORUMLARI
    $testimonials = [];
    if (isset($_POST['testi_name'])) {
        foreach ($_POST['testi_name'] as $idx => $t_name) {
            if (empty(trim($t_name))) continue;
            $testimonials[] = ['name' => trim($t_name), 'comment' => trim($_POST['testi_comment'][$idx] ?? ''), 'stars' => (int)($_POST['testi_stars'][$idx] ?? 5)];
        }
    }
    $updated_data['testimonials'] = $testimonials;

    // DİNAMİK MODÜLLER (PRO KORUMASI)
    if ($is_pro) {
        $blogs = [];
        if (isset($_POST['blog_title'])) {
            foreach ($_POST['blog_title'] as $idx => $b_title) {
                if (empty(trim($b_title))) continue;
                $existing_date = $current_data['blogs'][$idx]['date'] ?? date('d.m.Y');
                $blogs[] = ['title' => trim($b_title), 'content' => trim($_POST['blog_content'][$idx] ?? ''), 'date' => $existing_date];
            }
        }
        $updated_data['blogs'] = $blogs;

        $form_fields = [];
        if (isset($_POST['field_label'])) {
            foreach ($_POST['field_label'] as $idx => $label) {
                if (empty(trim($label))) continue;
                $form_fields[] = ['label' => trim($label), 'type' => $_POST['field_type'][$idx] ?? 'text', 'required' => isset($_POST['field_req'][$idx]) ? 1 : 0];
            }
        }
        $updated_data['form_fields'] = $form_fields;
    } else {
        $updated_data['blogs'] = $current_data['blogs'] ?? [];
        $updated_data['form_fields'] = $current_data['form_fields'] ?? [];
    }

    // VERİTABANINA YAZ
    $new_json = json_encode($updated_data, JSON_UNESCAPED_UNICODE);
    $updateStmt = $db->prepare("UPDATE pages SET page_data = :pdata WHERE id = :id");
    $updateStmt->execute([':pdata' => $new_json, ':id' => $page_id]);
    
    $success_msg = "Harika! Sitenizdeki tüm güncellemeler başarıyla yayınlandı.";
    $current_data = $updated_data; 
}

function getProLock($title, $desc) {
    return '
    <div class="pro-lock-overlay">
        <div class="pro-lock-content">
            <i class="bi bi-star-fill text-warning fs-1 mb-2" style="filter: drop-shadow(0 0 10px rgba(245,158,11,0.5));"></i>
            <h4 class="fw-bold var-text-dark">'.$title.'</h4>
            <p class="var-text-muted small">'.$desc.'</p>
            <a href="pricing.php" class="btn btn-warning fw-bold rounded-pill shadow-lg px-4 text-dark">Sınırları Kaldır</a>
        </div>
    </div>';
}
?>
<!DOCTYPE html>
<html lang="tr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaaS Editör | AnındaTasarım Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* CSS Variables for Dark/Light Mode */
        :root {
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --bg-input: #f8fafc;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --brand: #2563eb;
            --shadow-sm: 0 4px 15px rgba(0,0,0,0.03);
            --shadow-md: 0 10px 30px rgba(0,0,0,0.05);
        }

        [data-theme="dark"] {
            --bg-body: #09090b;
            --bg-card: #18181b;
            --bg-input: #09090b;
            --text-dark: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: #27272a;
            --shadow-sm: 0 4px 15px rgba(0,0,0,0.4);
            --shadow-md: 0 10px 30px rgba(0,0,0,0.6);
            --brand: #3b82f6;
        }

        body { background-color: var(--bg-body); font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-dark); transition: background-color 0.3s, color 0.3s; }
        
        .var-text-dark { color: var(--text-dark) !important; transition: 0.3s; }
        .var-text-muted { color: var(--text-muted) !important; transition: 0.3s;}
        .var-bg-card { background-color: var(--bg-card) !important; border-color: var(--border-color) !important; transition: 0.3s;}
        .var-bg-input { background-color: var(--bg-input) !important; color: var(--text-dark) !important; border-color: var(--border-color) !important; transition: 0.3s;}

        .card { background-color: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px; box-shadow: var(--shadow-md); transition: 0.3s; }
        .form-control, .form-select { background-color: var(--bg-input); color: var(--text-dark); border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 15px; font-weight: 500; transition: 0.3s; }
        .form-control:focus, .form-select:focus { background-color: var(--bg-input); color: var(--text-dark); border-color: var(--brand); box-shadow: 0 0 0 4px rgba(37,99,235,0.1); }
        .form-label { color: var(--text-dark); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.8;}
        
        .nav-pills .nav-link { color: var(--text-muted); font-weight: 600; border-radius: 12px; margin-bottom: 6px; padding: 12px 20px; transition: 0.3s; display: flex; align-items: center; justify-content: space-between; border: none; background: transparent; width: 100%; text-align: left; cursor: pointer; }
        .nav-pills .nav-link:hover { background-color: var(--bg-input); color: var(--text-dark); }
        .nav-pills .nav-link.active { background-color: var(--brand); color: #fff; box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3); }
        
        .dynamic-box { border: 2px dashed var(--border-color); padding: 20px; border-radius: 15px; margin-bottom: 20px; background-color: var(--bg-input); position: relative; transition: 0.3s; }
        .dynamic-box:hover { border-color: var(--text-muted); }
        
        .ai-btn { background: linear-gradient(135deg, #4f46e5 0%, #d946ef 100%); color: white; border: none; border-radius: 50px; font-weight: 800; transition: 0.3s; padding: 10px 20px; box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3); }
        .ai-btn:hover { transform: translateY(-2px); box-shadow: 0 15px 25px rgba(139, 92, 246, 0.5); color: white;}
        
        .theme-toggle { background: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-dark); width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; cursor: pointer; transition: 0.3s; box-shadow: var(--shadow-sm); }
        .theme-toggle:hover { background: var(--bg-input); transform: rotate(15deg); }

        /* PRO Lock CSS */
        .pro-locked-section { position: relative; overflow: hidden; border-radius: 15px; }
        .pro-locked-section > *:not(.pro-lock-overlay) { filter: blur(6px); opacity: 0.5; pointer-events: none; user-select: none; }
        .pro-lock-overlay { position: absolute; inset: 0; background: rgba(var(--bg-body), 0.5); backdrop-filter: blur(3px); z-index: 10; display: flex; align-items: center; justify-content: center; text-align: center; }
        .pro-lock-content { background: var(--bg-card); padding: 40px 30px; border-radius: 20px; box-shadow: var(--shadow-md); border: 1px solid var(--border-color); max-width: 400px; }
        
        .sticky-footer-bar { position: sticky; bottom: 0; background: var(--bg-card); padding: 20px; border-top: 1px solid var(--border-color); z-index: 100; margin: 40px -40px -40px -40px; border-radius: 0 0 20px 20px; box-shadow: 0 -10px 30px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

<div class="container-fluid py-4 px-md-5">
    
    <!-- Üst Kontrol Barı -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <a href="dashboard.php" class="btn border shadow-sm rounded-pill fw-bold var-bg-card var-text-dark px-4"><i class="bi bi-arrow-left me-2 text-primary"></i> Panele Dön</a>
            <button class="theme-toggle" id="themeBtn" title="Gece/Gündüz Modu"><i class="bi bi-sun-fill text-warning"></i></button>
        </div>
        <h4 class="fw-bold m-0 d-none d-xl-block var-text-dark" style="letter-spacing: -0.5px;">Gelişmiş SaaS Editörü</h4>
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?= $site_url ?>" target="_blank" class="btn border rounded-pill fw-bold var-bg-card var-text-dark shadow-sm px-4">
                <i class="bi bi-box-arrow-up-right me-1 text-success"></i> Sitemi Önizle
            </a>
            <button type="button" class="btn border rounded-pill fw-bold var-bg-card var-text-dark shadow-sm px-4 d-none d-md-block" data-bs-toggle="modal" data-bs-target="#guideModal">
                <i class="bi bi-lightbulb-fill me-1 text-warning"></i> Nasıl Çalışır?
            </button>
            <button type="button" class="btn ai-btn px-4" data-bs-toggle="modal" data-bs-target="#aiModal">
                <i class="bi bi-stars me-1"></i> AI Daktilo
            </button>
        </div>
    </div>
    
    <div class="row">
        <!-- ZEKİ SOL MENÜ -->
        <div class="col-xl-3 col-lg-4 mb-4">
            <div class="card p-3 mb-4 sticky-top" style="top: 20px; z-index: 10;">
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active text-start" data-bs-toggle="pill" data-bs-target="#tab-genel" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-building me-3 fs-5"></i> Firma Bilgileri</span></button>
                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-tasarim" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-palette me-3 fs-5"></i> Tasarım & Logo</span></button>
                    
                    <?php if($ui['show_slider']): ?>
                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-slider" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-images me-3 fs-5"></i> Slider Yönetimi</span></button>
                    <?php endif; ?>
                    
                    <?php if($ui['show_services']): ?>
                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-hizmet" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-tools me-3 fs-5"></i> Hizmetlerimiz</span></button>
                    <?php endif; ?>

                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-urunler" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-grid-1x2-fill me-3 fs-5 text-primary"></i> <?= $ui['tab_products'] ?></span></button>
                    
                    <?php if($ui['show_brands']): ?>
                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-marka" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-award me-3 fs-5"></i> <?= $ui['tab_brands'] ?></span></button>
                    <?php endif; ?>

                    <?php if($ui['show_testimonials']): ?>
                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-yorumlar" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-star me-3 fs-5"></i> Müşteri Yorumları</span></button>
                    <?php endif; ?>

                    <?php if($ui['show_banks']): ?>
                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-banka" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-bank me-3 fs-5"></i> Banka Hesapları</span></button>
                    <?php endif; ?>
                    
                    <!-- PRO SEKMELER -->
                    <div class="my-3 mx-3 text-uppercase fw-bold" style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 1px;">Gelişmiş Modüller</div>
                    
                    <?php if($ui['show_appointment']): ?>
                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-randevu" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-calendar-check me-3 fs-5"></i> Randevu Sistemi</span> <?= !$is_pro ? '<i class="bi bi-lock-fill text-warning ms-auto"></i>' : '' ?></button>
                    <?php endif; ?>

                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-form" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-ui-checks me-3 fs-5"></i> Form Builder</span> <?= !$is_pro ? '<i class="bi bi-lock-fill text-warning ms-auto"></i>' : '' ?></button>
                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-blog" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-journal-text me-3 fs-5"></i> Blog & Duyurular</span> <?= !$is_pro ? '<i class="bi bi-lock-fill text-warning ms-auto"></i>' : '' ?></button>
                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-gelistirici" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-code-slash me-3 fs-5"></i> Geliştirici & SEO</span> <?= !$is_pro ? '<i class="bi bi-lock-fill text-warning ms-auto"></i>' : '' ?></button>
                    <button class="nav-link text-start" data-bs-toggle="pill" data-bs-target="#tab-kvkk" type="button" role="tab"><span class="d-flex align-items-center"><i class="bi bi-shield-check me-3 fs-5"></i> KVKK & Çerez</span></button>
                </div>
            </div>
            
            <!-- SEO Health Checker -->
            <div class="card p-4 text-center d-none d-lg-block var-bg-card border-0 shadow-sm">
                <h6 class="fw-bold mb-3 var-text-dark">SEO Sağlık Puanı <i class="bi bi-info-circle info-icon text-muted" data-bs-toggle="tooltip" title="Bu puan Google sıralamanızı belirler. Ne kadar yüksek, o kadar iyi."></i></h6>
                <div class="score-circle mx-auto mb-3" id="seo-score" style="width: 80px; height: 80px; border-radius: 50%; border: 8px solid var(--border-color); display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 1.2rem; transition: 0.5s;">0%</div>
                <div class="progress mb-3 var-bg-input border-0" style="height: 8px; border-radius: 50px;">
                    <div id="seo-bar" class="progress-bar bg-danger" style="width: 0%"></div>
                </div>
                <ul class="text-start small var-text-muted list-unstyled mb-0" id="seo-feedback"></ul>
            </div>
        </div>
        
        <!-- SAĞ İÇERİK FORMU -->
        <div class="col-xl-9 col-lg-8">
            <div class="card p-4 p-md-5">
                <?php if($success_msg): ?> 
                    <div class="alert alert-success d-flex align-items-center rounded-3 mb-4 shadow-sm border-0 border-start border-success border-4 fw-bold">
                        <i class="bi bi-check-circle-fill fs-4 me-3"></i> <?= $success_msg ?>
                    </div> 
                <?php endif; ?>
                
                <form action="" method="POST" enctype="multipart/form-data" id="mainEditorForm">
                    <div class="tab-content" id="v-pills-tabContent">
                        
                        <!-- GENEL İÇERİK -->
                        <div class="tab-pane fade show active" id="tab-genel" role="tabpanel">
                            <h4 class="fw-bold mb-4 var-text-dark"><i class="bi bi-building text-primary me-2"></i> Firma & İletişim Bilgileri</h4>
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Firma / Marka Adı</label>
                                    <input type="text" name="company_name" id="check_name" class="form-control var-bg-input" value="<?= htmlspecialchars($current_data['company_name'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Kısa Slogan</label>
                                    <input type="text" name="slogan" id="check_slogan" class="form-control var-bg-input" value="<?= htmlspecialchars($current_data['slogan'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Telefon (WhatsApp)</label>
                                    <input type="text" name="phone" class="form-control var-bg-input" value="<?= htmlspecialchars($current_data['phone'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">E-Posta Adresi</label>
                                    <input type="email" name="email" class="form-control var-bg-input" value="<?= htmlspecialchars($current_data['email'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Açık Adres</label>
                                    <input type="text" name="address" class="form-control var-bg-input" value="<?= htmlspecialchars($current_data['address'] ?? '') ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Hakkımızda / Kurumsal Metin</label>
                                    <textarea name="about_us" id="check_about" class="form-control var-bg-input" rows="5"><?= htmlspecialchars($current_data['about_us'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- TASARIM -->
                        <div class="tab-pane fade" id="tab-tasarim" role="tabpanel">
                            <h4 class="fw-bold mb-4 var-text-dark"><i class="bi bi-palette text-primary me-2"></i> Görsel Kimlik</h4>
                            <div class="row mb-4 align-items-center p-4 rounded-4 dynamic-box border-0 shadow-sm">
                                <div class="col-md-3 text-center mb-3 mb-md-0">
                                    <?php if(!empty($current_data['logo'])): ?>
                                        <img src="../uploads/<?= $current_data['logo'] ?>" class="img-fluid rounded bg-white shadow-sm p-2" style="max-height: 100px;">
                                    <?php else: ?>
                                        <div class="p-4 bg-white border rounded text-muted"><i class="bi bi-image fs-1 opacity-50"></i><br>Logo Yok</div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-9">
                                    <label class="form-label">Şirket Logosu Yükle (PNG/SVG)</label>
                                    <input type="file" name="logo_file" class="form-control form-control-lg var-bg-input">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Site Ana Tema Rengi</label>
                                <div class="d-flex align-items-center gap-3">
                                    <input type="color" name="brand_color" class="form-control form-control-color border-0 shadow-sm p-1" style="width: 100px; height: 60px; border-radius: 12px; cursor: pointer;" value="<?= htmlspecialchars($current_data['brand_color'] ?? '#2563eb') ?>">
                                    <span class="var-text-muted small">Butonlar, ikonlar ve vurgular bu renge bürünür.</span>
                                </div>
                            </div>
                        </div>

                        <!-- SLIDER -->
                        <?php if($ui['show_slider']): ?>
                        <div class="tab-pane fade" id="tab-slider" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div><h4 class="fw-bold m-0 var-text-dark">Ana Slider (Vitrin)</h4></div>
                                <button type="button" class="btn btn-outline-primary fw-bold rounded-pill px-3" onclick="addSliderRow()"><i class="bi bi-plus-lg"></i> Yeni Slayt</button>
                            </div>
                            <div id="slider-container">
                                <?php 
                                $sliders = $current_data['sliders'] ?? [];
                                if(empty($sliders)) $sliders = [['title'=>'', 'desc'=>'', 'image'=>'']]; 
                                foreach($sliders as $sld): ?>
                                <div class="dynamic-box border-0 shadow-sm">
                                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Arka Plan Görseli</label>
                                            <input type="file" name="slider_img[]" class="form-control var-bg-input">
                                            <?php if(!empty($sld['image'])): ?><img src="../uploads/<?= $sld['image'] ?>" height="60" class="mt-2 rounded shadow-sm object-fit-cover w-100"><?php endif; ?>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label">Başlık</label>
                                            <input type="text" name="slider_title[]" class="form-control var-bg-input mb-3 fw-bold" value="<?= htmlspecialchars($sld['title']) ?>">
                                            <label class="form-label">Açıklama / Slogan</label>
                                            <input type="text" name="slider_desc[]" class="form-control var-bg-input" value="<?= htmlspecialchars($sld['desc']) ?>">
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- HİZMETLER -->
                        <?php if($ui['show_services']): ?>
                        <div class="tab-pane fade" id="tab-hizmet" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div><h4 class="fw-bold m-0 var-text-dark">Hizmetler / Özellikler</h4></div>
                                <button type="button" class="btn btn-outline-primary fw-bold rounded-pill px-3" onclick="addServiceRow()"><i class="bi bi-plus-lg"></i> Hizmet Ekle</button>
                            </div>
                            <div id="service-container">
                                <?php 
                                $services = $current_data['services'] ?? [];
                                foreach($services as $srv): ?>
                                <div class="dynamic-box shadow-sm border-0">
                                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                                    <div class="row g-3">
                                        <div class="col-md-3"><label class="form-label">İkon Sınıfı</label><input type="text" name="srv_icon[]" class="form-control var-bg-input" value="<?= htmlspecialchars($srv['icon']) ?>"></div>
                                        <div class="col-md-9"><label class="form-label">Hizmet Adı</label><input type="text" name="srv_title[]" class="form-control var-bg-input fw-bold" value="<?= htmlspecialchars($srv['title']) ?>"></div>
                                        <div class="col-12"><label class="form-label">Açıklama</label><input type="text" name="srv_desc[]" class="form-control var-bg-input" value="<?= htmlspecialchars($srv['desc']) ?>"></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- ZEKİ VİTRİN / PORTFÖY (EVRENSEL MODÜL) -->
                        <div class="tab-pane fade" id="tab-urunler" role="tabpanel">
                            <h4 class="fw-bold mb-2 var-text-dark"><?= $ui['tab_products'] ?></h4>
                            <div class="alert alert-info border-0 bg-primary bg-opacity-10 text-primary rounded-3 mb-4 d-flex align-items-start shadow-sm">
                                <i class="bi bi-lightning-charge-fill fs-4 me-3"></i>
                                <div>
                                    <strong class="d-block mb-1">Zeki İçerik Yönetimi</strong>
                                    <span class="small">Seçtiğiniz temaya göre buradaki alanlar otomatik yapılandırıldı. Sektörünüze özel verilerinizi güvenle ekleyebilirsiniz.</span>
                                </div>
                            </div>
                            
                            <!-- E-Katalog (PRO) -->
                            <div class="<?= !$is_pro ? 'pro-locked-section mb-5' : 'mb-5' ?>">
                                <?php if(!$is_pro) echo getProLock("E-Katalog Modülü", "PDF broşürlerinizi veya menülerinizi online olarak sergilemek için hesabınızı yükseltin."); ?>
                                <div class="dynamic-box border-0 shadow-sm m-0">
                                    <label class="form-label">E-Katalog Bağlantısı (URL / PDF)</label>
                                    <input type="url" name="catalog_link" class="form-control var-bg-input" placeholder="https://drive.google.com/..." value="<?= htmlspecialchars($current_data['catalog_link'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold m-0 var-text-dark">Liste</h5>
                                <button type="button" class="btn btn-primary fw-bold rounded-pill px-3 shadow-sm" onclick="addProductRow()"><i class="bi bi-plus-lg"></i> <?= $ui['btn_add_product'] ?></button>
                            </div>
                            <div id="product-container">
                                <?php 
                                $products = $current_data['products'] ?? [];
                                foreach($products as $prod): ?>
                                <div class="dynamic-box border-0 shadow-sm" style="border-left: 4px solid var(--brand) !important;">
                                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label">Görsel Yükle</label>
                                            <input type="file" name="prod_img[]" class="form-control var-bg-input">
                                            <?php if(!empty($prod['image'])): ?><img src="../uploads/<?= $prod['image'] ?>" class="rounded shadow-sm mt-2 object-fit-cover w-100" style="height:70px;"><?php endif; ?>
                                        </div>
                                        <div class="col-md-3"><label class="form-label"><?= $ui['lbl_prod_name'] ?></label><input type="text" name="prod_name[]" class="form-control var-bg-input fw-bold" value="<?= htmlspecialchars($prod['name']) ?>"></div>
                                        <div class="col-md-3"><label class="form-label"><?= $ui['lbl_prod_cat'] ?></label><input type="text" name="prod_cat[]" class="form-control var-bg-input text-primary" value="<?= htmlspecialchars($prod['category'] ?? '') ?>"></div>
                                        <div class="col-md-3"><label class="form-label"><?= $ui['lbl_prod_price'] ?></label><input type="text" name="prod_price[]" class="form-control var-bg-input text-success fw-bold" value="<?= htmlspecialchars($prod['price']) ?>"></div>
                                        <div class="col-12"><label class="form-label"><?= $ui['lbl_prod_desc'] ?></label><input type="text" name="prod_desc[]" class="form-control var-bg-input" value="<?= htmlspecialchars($prod['desc'] ?? '') ?>"></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- MARKALARIMIZ / PARTNERLER -->
                        <?php if($ui['show_brands']): ?>
                        <div class="tab-pane fade" id="tab-marka" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div><h4 class="fw-bold m-0 var-text-dark"><?= $ui['tab_brands'] ?></h4></div>
                                <button type="button" class="btn btn-outline-primary fw-bold rounded-pill px-3" onclick="addBrandRow()"><i class="bi bi-plus-lg"></i> Öğe Ekle</button>
                            </div>
                            <div id="brand-container" class="row g-3">
                                <?php 
                                $brands = $current_data['brands'] ?? [];
                                foreach($brands as $br): ?>
                                <div class="col-md-6">
                                    <div class="dynamic-box border-0 shadow-sm mb-0">
                                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-2" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                                        <div class="mb-3"><label class="form-label">Başlık / İsim</label><input type="text" name="brand_name[]" class="form-control var-bg-input fw-bold" value="<?= htmlspecialchars($br['name']) ?>"></div>
                                        <div class="d-flex gap-3 align-items-center">
                                            <div class="flex-grow-1"><label class="form-label">Logo / İkon Resmi</label><input type="file" name="brand_img[]" class="form-control var-bg-input"></div>
                                            <?php if(!empty($br['image'])): ?><img src="../uploads/<?= $br['image'] ?>" height="40" class="border rounded bg-white p-1 shadow-sm mt-4"><?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- BANKA HESAPLARI -->
                        <?php if($ui['show_banks']): ?>
                        <div class="tab-pane fade" id="tab-banka" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="fw-bold m-0 var-text-dark">Banka Hesap Bilgileri</h4>
                                <button type="button" class="btn btn-outline-primary btn-sm fw-bold rounded-pill px-3" onclick="addBankRow()">+ Hesap Ekle</button>
                            </div>
                            <div id="bank-container">
                                <?php 
                                $banks = $current_data['banks'] ?? [];
                                foreach($banks as $b): ?>
                                <div class="dynamic-box border-0 shadow-sm">
                                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                                    <div class="row g-3">
                                        <div class="col-md-4"><label class="form-label">Banka Adı</label><input type="text" name="bank_name[]" class="form-control var-bg-input fw-bold" value="<?= htmlspecialchars($b['bank_name']) ?>"></div>
                                        <div class="col-md-4"><label class="form-label">Alıcı</label><input type="text" name="bank_owner[]" class="form-control var-bg-input" value="<?= htmlspecialchars($b['owner']) ?>"></div>
                                        <div class="col-md-4"><label class="form-label">IBAN</label><input type="text" name="bank_iban[]" class="form-control var-bg-input font-monospace text-primary fw-bold" value="<?= htmlspecialchars($b['iban']) ?>"></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if($ui['show_testimonials']): ?>
                        <div class="tab-pane fade" id="tab-yorumlar" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="fw-bold m-0 var-text-dark">Müşteri Yorumları</h4>
                                <button type="button" class="btn btn-outline-primary fw-bold rounded-pill px-3" onclick="addTestiRow()">+ Yorum Ekle</button>
                            </div>
                            <div id="testi-container">
                                <?php 
                                $testimonials = $current_data['testimonials'] ?? [];
                                foreach($testimonials as $testi): ?>
                                <div class="dynamic-box border-0 shadow-sm">
                                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                                    <div class="row g-3">
                                        <div class="col-md-8"><label class="form-label">Müşteri Adı</label><input type="text" name="testi_name[]" class="form-control var-bg-input fw-bold" value="<?= htmlspecialchars($testi['name']) ?>"></div>
                                        <div class="col-md-4"><label class="form-label">Puan</label><select name="testi_stars[]" class="form-select var-bg-input text-warning fw-bold"><option value="5" <?= $testi['stars']==5?'selected':'' ?>>★★★★★</option><option value="4" <?= $testi['stars']==4?'selected':'' ?>>★★★★☆</option></select></div>
                                        <div class="col-12"><label class="form-label">Yorum Metni</label><textarea name="testi_comment[]" class="form-control var-bg-input" rows="2"><?= htmlspecialchars($testi['comment']) ?></textarea></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- PRO: RANDEVU -->
                        <?php if($ui['show_appointment']): ?>
                        <div class="tab-pane fade" id="tab-randevu" role="tabpanel">
                            <h4 class="fw-bold mb-4 var-text-dark">Online Randevu Modülü</h4>
                            <div class="<?= !$is_pro ? 'pro-locked-section' : '' ?>">
                                <?php if(!$is_pro) echo getProLock("Randevu Sistemi", "Ziyaretçilerinizin doğrudan siteniz üzerinden tarih ve saat seçerek randevu almasını sağlamak için yükseltin."); ?>
                                <div class="form-check form-switch p-5 dynamic-box border-0 shadow-sm d-flex align-items-center">
                                    <input class="form-check-input m-0 me-4" type="checkbox" role="switch" id="apptSwitch" name="appt_enabled" style="transform: scale(2); cursor: pointer;" <?= !empty($current_data['appt_enabled'])?'checked':'' ?>>
                                    <div>
                                        <label class="form-check-label fw-bold fs-5 var-text-dark" for="apptSwitch" style="cursor: pointer;">Randevu Modülünü Aktifleştir</label>
                                        <p class="text-muted m-0 small mt-1">Müşterileriniz iletişim formu yerine tarih ve saat seçerek randevu talebi oluşturur.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- PRO: FORM BUILDER -->
                        <div class="tab-pane fade" id="tab-form" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div><h4 class="fw-bold m-0 var-text-dark">Dinamik Form Tasarımcısı</h4></div>
                                <button type="button" class="btn btn-outline-primary fw-bold rounded-pill px-3" onclick="<?= $is_pro ? 'addNewField()' : 'showUpgradeModal()' ?>">+ Yeni Soru Ekle</button>
                            </div>
                            <div class="<?= !$is_pro ? 'pro-locked-section' : '' ?>">
                                <?php if(!$is_pro) echo getProLock("Özel Form Alanları", "Müşterilerinizden sadece isim/telefon değil, sektörünüze özel bilgiler (Adres, Araç Modeli vb.) almak için formunuzu tasarlayın."); ?>
                                <div id="form-builder-area">
                                    <?php 
                                    $fields = $current_data['form_fields'] ?? [];
                                    foreach($fields as $f): ?>
                                    <div class="dynamic-box border-0 shadow-sm" style="border-left: 4px solid #8b5cf6 !important;">
                                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                                        <div class="row g-3">
                                            <div class="col-md-5"><label class="form-label">Soru Başlığı (Etiket)</label><input type="text" name="field_label[]" class="form-control var-bg-input fw-bold" value="<?= htmlspecialchars($f['label']) ?>"></div>
                                            <div class="col-md-4"><label class="form-label">Yanıt Türü</label><select name="field_type[]" class="form-select var-bg-input text-primary fw-medium"><option value="text" <?= $f['type']=='text'?'selected':'' ?>>Kısa Metin</option><option value="textarea" <?= $f['type']=='textarea'?'selected':'' ?>>Uzun Paragraf</option></select></div>
                                            <div class="col-md-3 d-flex align-items-end pb-2"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="field_req[]" <?= $f['required']?'checked':'' ?>><label class="form-label ms-1 text-danger">Zorunlu Alan</label></div></div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- PRO: BLOG -->
                        <div class="tab-pane fade" id="tab-blog" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="fw-bold m-0 var-text-dark">Blog ve Duyurular</h4>
                                <button type="button" class="btn btn-outline-primary fw-bold rounded-pill px-3" onclick="<?= $is_pro ? 'addBlogRow()' : 'showUpgradeModal()' ?>">+ Yeni Yazı</button>
                            </div>
                            <div class="<?= !$is_pro ? 'pro-locked-section' : '' ?>">
                                <?php if(!$is_pro) echo getProLock("Blog ve Yayın Yönetimi", "Şirketinizden haberler, duyurular ve makaleler yayınlayarak Google'da (SEO) daha hızlı yükselin."); ?>
                                <div id="blog-container">
                                    <?php 
                                    $blogs = $current_data['blogs'] ?? [];
                                    foreach($blogs as $blog): ?>
                                    <div class="dynamic-box border-0 shadow-sm">
                                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                                        <div class="mb-3"><label class="form-label">Makale Başlığı</label><input type="text" name="blog_title[]" class="form-control var-bg-input fw-bold fs-5" value="<?= htmlspecialchars($blog['title']) ?>"></div>
                                        <div><label class="form-label">İçerik Metni</label><textarea name="blog_content[]" class="form-control var-bg-input" rows="5"><?= htmlspecialchars($blog['content'] ?? '') ?></textarea></div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- PRO: GELİŞTİRİCİ & SEO -->
                        <div class="tab-pane fade" id="tab-gelistirici" role="tabpanel">
                            <h4 class="fw-bold mb-4 var-text-dark">Geliştirici & SEO (Özel Kodlar)</h4>
                            <div class="<?= !$is_pro ? 'pro-locked-section' : '' ?>">
                                <?php if(!$is_pro) echo getProLock("Özel Kod ve Analitik Modülü", "Google aramalarında üst sıralara çıkın. İstediğiniz Custom CSS/JS kodunu sitenize gömerek tasarımı baştan aşağı manipüle edin."); ?>
                                
                                <!-- SEO ALANI -->
                                <div class="dynamic-box border-0 shadow-sm mb-4 p-4">
                                    <h5 class="fw-bold text-primary mb-4"><i class="bi bi-google me-2"></i> Arama Motoru Optimizasyonu (SEO)</h5>
                                    <div class="mb-4"><label class="form-label">Google Başlığı (Meta Title)</label><input type="text" name="seo_title" id="check_title" class="form-control var-bg-input fw-bold" value="<?= htmlspecialchars($current_data['seo_title'] ?? '') ?>"></div>
                                    <div class="mb-4"><label class="form-label">Açıklama (Meta Description)</label><textarea name="seo_desc" id="check_desc" class="form-control var-bg-input" rows="3"><?= htmlspecialchars($current_data['seo_desc'] ?? '') ?></textarea></div>
                                    <div class="mb-2"><label class="form-label">Anahtar Kelimeler (Virgülle ayırın)</label><input type="text" name="seo_keywords" id="check_key" class="form-control var-bg-input text-success" value="<?= htmlspecialchars($current_data['seo_keywords'] ?? '') ?>"></div>
                                </div>

                                <!-- CUSTOM CSS/JS & TRACKING (GELİŞTİRİCİ) -->
                                <div class="dynamic-box border-0 shadow-sm p-4 m-0" style="border-left: 4px solid #ef4444 !important;">
                                    <h5 class="fw-bold" style="color:#ef4444;"><i class="bi bi-code-slash me-2"></i> Geliştirici Özel Kod Ekleme</h5>
                                    <p class="text-muted small mb-4">Sitenize özel animasyonlar eklemek, renkleri manipüle etmek veya dış servisleri (Analytics, Pixel, Chat) bağlamak için bu alanı kullanın. Sadece profesyoneller içindir.</p>
                                    
                                    <div class="mb-4"><label class="form-label">Canlı Destek / Widget Kodu (HTML)</label><textarea name="custom_widget" class="form-control bg-dark text-white font-monospace border-0" rows="3"><?= htmlspecialchars($current_data['custom_widget'] ?? '') ?></textarea></div>
                                    <div class="mb-4"><label class="form-label">Özel CSS Kodları ( &lt;style&gt; etiketi kullanmadan yazın )</label><textarea name="custom_css" class="form-control var-bg-input font-monospace text-primary" rows="4" placeholder=".btn { border-radius: 0; }"><?= htmlspecialchars($current_data['custom_css'] ?? '') ?></textarea></div>
                                    <div class="mb-3"><label class="form-label">Özel Javascript ( &lt;script&gt; etiketi kullanmadan yazın )</label><textarea name="custom_js" class="form-control var-bg-input font-monospace text-warning" rows="4" placeholder="console.log('Siteme hoş geldiniz!');"><?= htmlspecialchars($current_data['custom_js'] ?? '') ?></textarea></div>
                                    
                                    <div class="row mt-4">
                                        <div class="col-md-6"><label class="form-label">Google Analytics G-Tag</label><input type="text" name="google_analytics" class="form-control var-bg-input font-monospace" placeholder="G-XXXXXXXXXX" value="<?= htmlspecialchars($current_data['google_analytics'] ?? '') ?>"></div>
                                        <div class="col-md-6"><label class="form-label">Meta (Facebook) Pixel ID</label><input type="text" name="meta_pixel" class="form-control var-bg-input font-monospace" placeholder="0000000000000" value="<?= htmlspecialchars($current_data['meta_pixel'] ?? '') ?>"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- KVKK -->
                        <div class="tab-pane fade" id="tab-kvkk" role="tabpanel">
                            <h4 class="fw-bold mb-4 var-text-dark">Yasal Çerez Bildirimi (KVKK)</h4>
                            <div class="form-check form-switch mb-4 p-4 dynamic-box border-0 shadow-sm d-flex align-items-center">
                                <input class="form-check-input m-0 me-3" type="checkbox" role="switch" id="kvkkSwitch" name="kvkk_status" style="transform: scale(1.5); cursor: pointer;" <?= (!empty($current_data['kvkk_status'])) ? 'checked' : '' ?>>
                                <label class="form-check-label fw-bold var-text-dark fs-6" for="kvkkSwitch" style="cursor:pointer;">Ziyaretçilere Çerez Uyarı Çubuğunu Göster</label>
                            </div>
                            <label class="form-label fw-bold">Gösterilecek Uyarı Metni</label>
                            <textarea name="kvkk_text" class="form-control var-bg-input" rows="3"><?= htmlspecialchars($current_data['kvkk_text'] ?? 'Sitemizde size en iyi deneyimi sunabilmek için çerezler kullanılmaktadır.') ?></textarea>
                        </div>

                    </div>
                    
                    <div class="sticky-footer-bar text-end">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-lg"><i class="bi bi-cloud-arrow-up-fill me-2"></i> DEĞİŞİKLİKLERİ YAYINA AL</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- UPGRADE (YÜKSELT) MODAL -->
<div class="modal fade" id="upgradeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden var-bg-card">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-rocket-takeoff me-2 text-warning"></i> Sınırları Kaldırma Vakti!</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-star-fill fs-1"></i>
                </div>
                <h4 class="fw-bold mb-3 var-text-dark">Bu Özellik PRO Pakete Özeldir</h4>
                <p class="var-text-muted mb-4">Tıkladığınız bu gelişmiş özellik sadece Premium üyelerimizin kullanımına açıktır. Müşterilerinize daha profesyonel hizmet vermek için hesabınızı hemen yükseltin.</p>
                <a href="pricing.php" class="btn btn-warning btn-lg rounded-pill fw-bold w-100 shadow-sm text-dark py-3">Özellikleri İncele</a>
            </div>
        </div>
    </div>
</div>

<!-- DAKTİLO EFEKTLİ AI ASİSTAN MODAL (WOW FAKTÖRÜ) -->
<div class="modal fade" id="aiModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg var-bg-card">
            <div class="modal-header border-0 p-4 pb-0">
                <h4 class="fw-bold var-text-dark m-0"><i class="bi bi-magic text-primary me-2"></i> Yapay Zeka İçerik Asistanı</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" id="aiCloseBtn"></button>
            </div>
            <div class="modal-body p-4">
                <?php if(!$is_pro): ?>
                    <div class="text-center py-3">
                        <i class="bi bi-lock-fill text-warning" style="font-size: 4rem;"></i>
                        <h5 class="fw-bold mt-3 var-text-dark">Sadece PRO Üyeler İçin</h5>
                        <p class="var-text-muted small mb-4">Yapay zeka asistanı, şirketinize özel slogan, SEO metinleri ve hakkımızda yazılarını sihirli bir şekilde yazar.</p>
                        <a href="pricing.php" class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm">Sınırları Kaldır</a>
                    </div>
                <?php else: ?>
                    <div id="aiSetupArea">
                        <p class="var-text-muted small mb-4">Sektörünüzü seçin, yapay zeka sitenizin "Hakkımızda, Slogan ve SEO" alanlarını saniyeler içinde daktilo edasıyla yazsın.</p>
                        <label class="form-label fw-bold">Hizmet Verdiğiniz Sektör</label>
                        <select id="aiSector" class="form-select form-select-lg var-bg-input mb-4 fw-bold text-primary">
                            <option value="kurumsal">🏢 Kurumsal / Şirket</option>
                            <option value="emlak">🏠 Gayrimenkul / Emlak</option>
                            <option value="galeri">🚗 Oto Galeri / Araç Kiralama</option>
                            <option value="doktor">🩺 Sağlık / Klinik / Estetik</option>
                            <option value="avukat">⚖️ Hukuk / Danışmanlık</option>
                            <option value="restoran">🍔 Restoran / Kafe</option>
                            <option value="influencer">📱 Sosyal Medya / Influencer</option>
                        </select>
                        <button type="button" id="aiGenerateBtn" class="btn ai-btn w-100 py-3 fs-5" onclick="runSmartAITypewriter()">İçerikleri Üret <i class="bi bi-stars ms-1"></i></button>
                    </div>
                    
                    <div id="aiLoadingArea" style="display: none;" class="text-center py-4">
                        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
                        <h5 class="fw-bold var-text-dark">Sihir Gerçekleşiyor...</h5>
                        <p class="var-text-muted small">Lütfen bekleyin, yapay zeka alanları harf harf dolduruyor.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- NASIL KULLANILIR REHBERİ -->
<div class="modal fade" id="guideModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg var-bg-card text-center p-4 p-md-5">
            <i class="bi bi-lightbulb-fill text-warning mb-3" style="font-size: 3rem;"></i>
            <h3 class="fw-bold var-text-dark">Akıllı Panele Hoşgeldiniz</h3>
            <p class="var-text-muted mb-4">Sistemimiz seçtiğiniz şablona göre sol taraftaki menüleri akıllıca düzenlemiştir. Vitrin bölümüne fotoğraflarınızı yükleyin, ayarlarınızı kaydedin ve sitenizi anında dünyaya açın!</p>
            <button class="btn btn-primary rounded-pill fw-bold px-5 py-2 shadow-sm" data-bs-dismiss="modal">Anladım, Harika!</button>
        </div>
    </div>
</div>

<!-- ZEKİ ARAYÜZ JS DEĞİŞKENLERİ -->
<script>
    const uiConfig = {
        lbl_prod_name: "<?= $ui['lbl_prod_name'] ?>",
        lbl_prod_cat: "<?= $ui['lbl_prod_cat'] ?>",
        lbl_prod_price: "<?= $ui['lbl_prod_price'] ?>",
        lbl_prod_desc: "<?= $ui['lbl_prod_desc'] ?>"
    };
</script>

<script>
// --- GECE/GÜNDÜZ MODU SİSTEMİ ---
const themeBtn = document.getElementById('themeBtn');
const htmlEl = document.documentElement;

if(localStorage.getItem('saas_theme') === 'dark') {
    htmlEl.setAttribute('data-theme', 'dark');
    themeBtn.innerHTML = '<i class="bi bi-sun-fill text-warning"></i>';
}

themeBtn.addEventListener('click', () => {
    if(htmlEl.getAttribute('data-theme') === 'dark') {
        htmlEl.setAttribute('data-theme', 'light');
        themeBtn.innerHTML = '<i class="bi bi-moon-stars-fill"></i>';
        localStorage.setItem('saas_theme', 'light');
    } else {
        htmlEl.setAttribute('data-theme', 'dark');
        themeBtn.innerHTML = '<i class="bi bi-sun-fill text-warning"></i>';
        localStorage.setItem('saas_theme', 'dark');
    }
});

// --- DİNAMİK EKLEME FONKSİYONLARI (Zeki Labellerla Beraber) ---
function addSliderRow() {
    const html = `<div class="dynamic-box border-0 shadow-sm"><button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button><div class="row g-3"><div class="col-md-4"><label class="form-label">Arka Plan</label><input type="file" name="slider_img[]" class="form-control var-bg-input"></div><div class="col-md-8"><label class="form-label">Başlık</label><input type="text" name="slider_title[]" class="form-control var-bg-input mb-3 fw-bold"><label class="form-label">Açıklama</label><input type="text" name="slider_desc[]" class="form-control var-bg-input"></div></div></div>`;
    document.getElementById('slider-container').insertAdjacentHTML('beforeend', html);
}
function addServiceRow() {
    const html = `<div class="dynamic-box shadow-sm border-0"><button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button><div class="row g-3"><div class="col-md-3"><label class="form-label">İkon Sınıfı</label><input type="text" name="srv_icon[]" class="form-control var-bg-input" placeholder="bi-check"></div><div class="col-md-9"><label class="form-label">Hizmet Adı</label><input type="text" name="srv_title[]" class="form-control var-bg-input fw-bold"></div><div class="col-12"><label class="form-label">Açıklama</label><input type="text" name="srv_desc[]" class="form-control var-bg-input"></div></div></div>`;
    document.getElementById('service-container').insertAdjacentHTML('beforeend', html);
}
function addBankRow() {
    const html = `<div class="dynamic-box border-0 shadow-sm"><button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button><div class="row g-3"><div class="col-md-4"><label class="form-label">Banka Adı</label><input type="text" name="bank_name[]" class="form-control var-bg-input fw-bold"></div><div class="col-md-4"><label class="form-label">Alıcı</label><input type="text" name="bank_owner[]" class="form-control var-bg-input"></div><div class="col-md-4"><label class="form-label">IBAN</label><input type="text" name="bank_iban[]" class="form-control var-bg-input font-monospace text-primary fw-bold"></div></div></div>`;
    document.getElementById('bank-container').insertAdjacentHTML('beforeend', html);
}
function addBrandRow() {
    const html = `<div class="col-md-6"><div class="dynamic-box border-0 shadow-sm mb-0"><button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-2" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button><div class="mb-3"><label class="form-label">Başlık / İsim</label><input type="text" name="brand_name[]" class="form-control var-bg-input fw-bold"></div><div><label class="form-label">Logo / İkon</label><input type="file" name="brand_img[]" class="form-control var-bg-input"></div></div></div>`;
    document.getElementById('brand-container').insertAdjacentHTML('beforeend', html);
}
function addProductRow() {
    const html = `<div class="dynamic-box border-0 shadow-sm" style="border-left: 4px solid var(--brand) !important;"><button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button><div class="row g-3"><div class="col-md-3"><label class="form-label">Görsel Yükle</label><input type="file" name="prod_img[]" class="form-control var-bg-input"></div><div class="col-md-3"><label class="form-label">${uiConfig.lbl_prod_name}</label><input type="text" name="prod_name[]" class="form-control var-bg-input fw-bold"></div><div class="col-md-3"><label class="form-label">${uiConfig.lbl_prod_cat}</label><input type="text" name="prod_cat[]" class="form-control var-bg-input text-primary"></div><div class="col-md-3"><label class="form-label">${uiConfig.lbl_prod_price}</label><input type="text" name="prod_price[]" class="form-control var-bg-input text-success fw-bold"></div><div class="col-12"><label class="form-label">${uiConfig.lbl_prod_desc}</label><input type="text" name="prod_desc[]" class="form-control var-bg-input"></div></div></div>`;
    document.getElementById('product-container').insertAdjacentHTML('beforeend', html);
}
function addTestiRow() {
    const html = `<div class="dynamic-box border-0 shadow-sm"><button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button><div class="row g-3"><div class="col-md-8"><label class="form-label">Müşteri Adı</label><input type="text" name="testi_name[]" class="form-control var-bg-input fw-bold"></div><div class="col-md-4"><label class="form-label">Puan</label><select name="testi_stars[]" class="form-select var-bg-input text-warning fw-bold"><option value="5">★★★★★</option><option value="4">★★★★☆</option></select></div><div class="col-12"><label class="form-label">Yorum Metni</label><textarea name="testi_comment[]" class="form-control var-bg-input" rows="2"></textarea></div></div></div>`;
    document.getElementById('testi-container').insertAdjacentHTML('beforeend', html);
}
function addNewField() {
    const html = `<div class="dynamic-box border-0 shadow-sm" style="border-left: 4px solid #8b5cf6 !important;"><button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button><div class="row g-3"><div class="col-md-5"><label class="form-label">Soru Başlığı (Etiket)</label><input type="text" name="field_label[]" class="form-control var-bg-input fw-bold text-dark"></div><div class="col-md-4"><label class="form-label">Yanıt Türü</label><select name="field_type[]" class="form-select var-bg-input text-primary fw-medium"><option value="text">Kısa Metin</option><option value="textarea">Uzun Paragraf</option></select></div><div class="col-md-3 d-flex align-items-end pb-2"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="field_req[]" checked><label class="form-label ms-1 text-danger">Zorunlu</label></div></div></div></div>`;
    document.getElementById('form-builder-area').insertAdjacentHTML('beforeend', html);
}
function addBlogRow() {
    const html = `<div class="dynamic-box border-0 shadow-sm"><button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" onclick="this.parentElement.remove()" style="filter: invert(1) grayscale(100%) brightness(200%);"></button><div class="mb-3"><label class="form-label">Makale Başlığı</label><input type="text" name="blog_title[]" class="form-control var-bg-input fw-bold fs-5 mb-3"></div><div><label class="form-label">İçerik Metni</label><textarea name="blog_content[]" class="form-control var-bg-input" rows="5"></textarea></div></div>`;
    document.getElementById('blog-container').insertAdjacentHTML('beforeend', html);
}

// --- PRO KORUMA JS FONKSİYONLARI ---
const isPro = <?= $is_pro ? 'true' : 'false' ?>;

function showUpgradeModal() {
    var myModal = new bootstrap.Modal(document.getElementById('upgradeModal'));
    myModal.show();
}

// --- DAKTİLO (TYPEWRITER) EFEKTLİ AKILLI AI (MÜTHİŞ WOW FAKTÖRÜ) ---
const aiPrompts = {
    'kurumsal': {
        slogan: "Sektörde Güven, Gelecekte İnovasyon.",
        about: "{company} olarak yılların verdiği tecrübe ile müşteri memnuniyetini en üst düzeyde tutmayı hedefliyoruz. Profesyonel ekibimiz ve yenilikçi çözümlerimizle sektördeki öncü konumumuzu koruyor, markanıza değer katıyoruz.",
        title: "{company} | Profesyonel Çözüm Ortağınız",
        desc: "{company} ile sektörün en yenilikçi ve güvenilir hizmetlerine ulaşın. Uzman kadromuzla yanınızdayız.",
        key: "kurumsal hizmetler, profesyonel danışmanlık, kurumsal web, {company}"
    },
    'emlak': {
        slogan: "Hayalinizdeki Yaşama Açılan Kapı.",
        about: "{company} olarak gayrimenkul sektöründe dürüstlük ve şeffaflık ilkeleriyle hareket ediyoruz. Satılık ve kiralık geniş portföyümüzle hayalinizdeki evi veya karlı yatırım fırsatlarını sizinle buluşturuyoruz.",
        title: "{company} | Lüks Konut ve Gayrimenkul Danışmanlığı",
        desc: "{company} ile hayalinizdeki evi bulun. Satılık ve kiralık lüks daireler, villalar ve ticari mülkler.",
        key: "emlak, gayrimenkul, satılık ev, kiralık villa, lüks konut, {company}"
    },
    'galeri': {
        slogan: "Prestijli Sürüş Keyfi İçin Doğru Adres.",
        about: "{company}, ikinci el ve sıfır araç pazarında güvenilir ticaretin merkezidir. Ekspertiz garantili, düşük kilometreli ve her bütçeye uygun geniş araç seçeneklerimizle hayalinizdeki aracı size sunuyoruz.",
        title: "{company} | İkinci El ve Sıfır Premium Araçlar",
        desc: "Ekspertiz garantili, düşük kilometreli 2. el ve sıfır araçlar {company} güvencesiyle sizleri bekliyor. Hemen inceleyin.",
        key: "oto galeri, ikinci el araç, satılık araba, sıfır otomobil, {company}"
    },
    'doktor': {
        slogan: "Sağlığınız ve Güzelliğiniz İçin Uzman Dokunuş.",
        about: "Kliniğimiz, en güncel tıbbi teknolojileri ve etik değerleri bir araya getirerek hastalarına uluslararası standartlarda sağlık hizmeti sunmaktadır. {company} olarak önceliğimiz sizin sağlığınız ve mutluluğunuzdur.",
        title: "{company} | Özel Klinik ve Sağlık Hizmetleri",
        desc: "Alanında uzman kadrosuyla {company}, sağlığınız ve estetiğiniz için modern tıbbi çözümler sunar. Hemen randevu alın.",
        key: "özel klinik, uzman doktor, estetik, sağlık merkezi, {company}"
    },
    'avukat': {
        slogan: "Adalet ve Güvenin Güçlü Temsilcisi.",
        about: "{company} Hukuk Bürosu olarak, müvekkillerimizin hukuki sorunlarına şeffaf, hızlı ve çözüm odaklı yaklaşımlar geliştiriyoruz. Alanında uzman ekibimizle profesyonel temsil sağlıyoruz.",
        title: "{company} | Hukuk ve Danışmanlık Bürosu",
        desc: "Hukuki süreçlerinizde {company} tecrübesine güvenin. Profesyonel avukat kadromuzla şeffaf ve sonuç odaklı hizmet veriyoruz.",
        key: "avukat, hukuk bürosu, hukuki danışmanlık, dava takibi, {company}"
    },
    'restoran': {
        slogan: "En Taze Malzemeler, Unutulmaz Lezzetler.",
        about: "{company} olarak mutfağımızda her gün en taze malzemeleri sevgiyle harmanlıyoruz. Geleneksel tarifleri modern dokunuşlarla birleştirerek misafirlerimize eşsiz bir gastronomi deneyimi yaşatıyoruz.",
        title: "{company} | Eşsiz Lezzet Durağı",
        desc: "Özenle hazırlanan menümüz ve sıcak atmosferimizle {company} sizleri bekliyor. Online menümüzü inceleyin.",
        key: "restoran, kafe, yemek siparişi, qr menü, lezzet durağı, {company}"
    },
    'influencer': {
        slogan: "Tüm sosyal medya hesaplarım ve favori ürünlerim tek bir yerde!",
        about: "Merhaba! Ben {company}. Moda, teknoloji ve yaşam tarzı üzerine içerikler üretiyorum. Aşağıdaki linklerden sosyal medya hesaplarıma, YouTube kanalıma ve işbirlikçilerime ait indirim kodlarına ulaşabilirsiniz.",
        title: "{company} | Resmi Profil",
        desc: "{company} resmi bağlantı sayfası. Sosyal medya, işbirlikleri ve daha fazlası için tıklayın.",
        key: "influencer, sosyal medya, tiktok, instagram, youtube, {company}"
    }
};

async function typewriterEffect(elementId, text, speed = 10) {
    const el = document.getElementById(elementId);
    el.value = ''; // Önce içi boşaltılır
    for (let i = 0; i < text.length; i++) {
        el.value += text.charAt(i);
        el.dispatchEvent(new Event('input')); // SEO barının dolması için input tetiklenir
        await new Promise(resolve => setTimeout(resolve, speed)); // Yazma hızı beklemesi
    }
}

async function runSmartAITypewriter() {
    const companyInput = document.getElementById('check_name');
    const sector = document.getElementById('aiSector').value;
    const closeBtn = document.getElementById('aiCloseBtn');
    
    if(!companyInput.value) { 
        alert('Lütfen AI sisteminin çalışması için arka plandaki "Firma Adı" kutusunu doldurun.'); 
        bootstrap.Modal.getInstance(document.getElementById('aiModal')).hide();
        companyInput.focus(); 
        return; 
    }
    
    document.getElementById('aiSetupArea').style.display = 'none';
    document.getElementById('aiLoadingArea').style.display = 'block';
    closeBtn.style.display = 'none'; // Kullanıcı müdahalesi engellenir
    
    const company = companyInput.value;
    const content = aiPrompts[sector];
    
    // UI Gizle ve Daktilo işlemine başla (Sekronize çalışması için await)
    bootstrap.Modal.getInstance(document.getElementById('aiModal')).hide();
    
    await typewriterEffect('check_slogan', content.slogan);
    await typewriterEffect('check_title', content.title.replace(/{company}/g, company));
    await typewriterEffect('check_desc', content.desc.replace(/{company}/g, company));
    await typewriterEffect('check_key', content.key.replace(/{company}/g, company), 5);
    await typewriterEffect('check_about', content.about.replace(/{company}/g, company), 5); // Uzun metin biraz daha hızlı yazılır
    
    // Temizlik ve geri dönüş
    document.getElementById('aiSetupArea').style.display = 'block';
    document.getElementById('aiLoadingArea').style.display = 'none';
    closeBtn.style.display = 'block';
}

function runSEOAnalysis() {
    let score = 0; let tips = "";
    const nameEl = document.getElementById('check_name');
    const sloganEl = document.getElementById('check_slogan');
    const aboutEl = document.getElementById('check_about');
    const titleEl = document.getElementById('check_title');
    const descEl = document.getElementById('check_desc');

    if(!nameEl) return;

    const name = nameEl.value.trim();
    const slogan = sloganEl.value.trim();
    const about = aboutEl.value.trim();
    const title = titleEl.value.trim();
    const desc = descEl.value.trim();

    if(name.length > 2) score += 20; else tips += "<li class='mb-2'><i class='bi bi-x-circle-fill text-danger me-1'></i> Firma adı eksik</li>";
    if(slogan.length > 5) score += 20; else tips += "<li class='mb-2'><i class='bi bi-x-circle-fill text-danger me-1'></i> Slogan girilmeli</li>";
    if(about.length > 50) score += 20; else tips += "<li class='mb-2'><i class='bi bi-x-circle-fill text-danger me-1'></i> Hakkımızda yazısı zayıf</li>";
    if(title.length > 10) score += 20; else tips += "<li class='mb-2'><i class='bi bi-exclamation-triangle-fill text-warning me-1'></i> Google başlığı kısa</li>";
    if(desc.length > 30) score += 20; else tips += "<li class='mb-2'><i class='bi bi-exclamation-triangle-fill text-warning me-1'></i> Meta açıklama yetersiz</li>";

    document.getElementById('seo-score').innerText = score + "%";
    document.getElementById('seo-bar').style.width = score + "%";
    
    if(score === 100) tips = "<li class='text-success'><i class='bi bi-patch-check-fill fs-5 me-1'></i> <b>Siteniz SEO açısından mükemmel!</b></li>";
    document.getElementById('seo-feedback').innerHTML = tips;
    
    const circle = document.getElementById('seo-score');
    if(score < 50) { document.getElementById('seo-bar').className = "progress-bar bg-danger"; circle.style.borderColor = "#ef4444"; circle.style.color = "#ef4444"; }
    else if(score < 90) { document.getElementById('seo-bar').className = "progress-bar bg-warning text-dark"; circle.style.borderColor = "#f59e0b"; circle.style.color = "#f59e0b"; }
    else { document.getElementById('seo-bar').className = "progress-bar bg-success"; circle.style.borderColor = "#10b981"; circle.style.color = "#10b981"; }
}

document.querySelectorAll('input, textarea').forEach(el => el.addEventListener('input', runSEOAnalysis));
window.onload = () => {
    runSEOAnalysis();
    const tooltips = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltips.map(t => new bootstrap.Tooltip(t));
};
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>