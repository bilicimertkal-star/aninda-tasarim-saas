<?php
/*
 * Anında Tasarım - Avukat & Hukuk Şablonu (Multi-Page Elite Edition V2)
 * Mertkal BİLİCİ tarafından kurumsal vizyonla geliştirildi.
 */

$firma_adi = htmlspecialchars($page_data['company_name'] ?? 'Hukuk & Danışmanlık');
$logo_path = (!empty($page_data['logo'])) ? '/uploads/' . $page_data['logo'] : '';
$telefon = htmlspecialchars($page_data['phone'] ?? '');
$tel_link = preg_replace('/[^0-9\+]/', '', $telefon);
$brand_color = $page_data['brand_color'] ?? '#1a2b4c'; // Noble Navy

// Çoklu Dil ve Metinler
$lang = $_GET['lang'] ?? 'tr';
$display_slogan = ($lang === 'en' && !empty($page_data['slogan_en'])) ? $page_data['slogan_en'] : ($page_data['slogan'] ?? 'Adalet ve Güvenin Simgesi');
$display_about = ($lang === 'en' && !empty($page_data['about_us_en'])) ? $page_data['about_us_en'] : ($page_data['about_us'] ?? '');

$blogs = $page_data['blogs'] ?? [];
$testimonials = $page_data['testimonials'] ?? [];
$form_fields = $page_data['form_fields'] ?? [];
$is_appt_active = !empty($page_data['appt_enabled']);

// SANAL YÖNLENDİRİCİ (MULTI-PAGE MİMARİSİ)
$current_route = $_GET['p'] ?? 'home';

// Sayfa başlığını rotaya göre ayarla
$page_titles = [
    'home' => 'Anasayfa',
    'kurumsal' => 'Hakkımızda',
    'uzmanlik' => 'Çalışma Alanlarımız',
    'yayinlar' => 'Hukuki Makaleler',
    'iletisim' => 'İletişim & Randevu'
];
$active_title = $page_titles[$current_route] ?? 'Anasayfa';
$site_title = htmlspecialchars($page_data['seo_title'] ?? $firma_adi) . ' | ' . $active_title;
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $site_title ?></title>
    
    <?php if(!empty($page_data['google_analytics'])) echo $page_data['google_analytics']; ?>
    <?php if(!empty($page_data['meta_pixel'])) echo $page_data['meta_pixel']; ?>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        :root { 
            --gold: #c5a059; 
            --gold-hover: #b38f4d;
            --navy: <?= $brand_color ?>; 
            --soft-white: #fafafa;
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --glass: rgba(255, 255, 255, 0.95);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--soft-white); color: var(--text-dark); line-height: 1.7; overflow-x: hidden; }
        h1, h2, h3, h4, h5, .serif { font-family: 'Playfair Display', serif; }

        /* --- PRESTİJLİ NAVBAR --- */
        .nav-header {
            position: fixed; top: 0; width: 100%; z-index: 1000; 
            background: var(--glass); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,0,0,0.05); box-shadow: 0 4px 30px rgba(0,0,0,0.03);
            transition: 0.3s;
        }
        .top-bar { background: var(--navy); color: rgba(255,255,255,0.8); padding: 8px 5%; font-size: 13px; display: flex; justify-content: space-between; align-items: center; }
        .top-bar a { color: rgba(255,255,255,0.8); text-decoration: none; transition: 0.3s; }
        .top-bar a:hover { color: var(--gold); }
        
        .nav-container { display: flex; justify-content: space-between; align-items: center; padding: 15px 5%; max-width: 1400px; margin: 0 auto; }
        .logo { font-size: 26px; font-weight: 900; color: var(--navy); text-decoration: none; display: flex; align-items: center; gap: 12px; letter-spacing: -0.5px; }
        .logo img { max-height: 50px; }
        
        .nav-links { display: flex; gap: 35px; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--navy); font-weight: 500; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; position: relative; }
        .nav-links a::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -5px; left: 0; background-color: var(--gold); transition: 0.3s; }
        .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }
        .nav-links a:hover, .nav-links a.active { color: var(--gold); }

        .btn-gold { background: var(--gold); color: #fff; padding: 12px 30px; text-decoration: none; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; transition: 0.4s; border: 1px solid var(--gold); display: inline-block; text-align: center; }
        .btn-gold:hover { background: var(--gold-hover); color: #fff; border-color: var(--gold-hover); box-shadow: 0 10px 20px rgba(197, 160, 89, 0.2); }
        .btn-navy { background: var(--navy); color: #fff; border-color: var(--navy); }
        .btn-navy:hover { background: #111827; color: #fff; }

        /* Mobile Menu */
        .menu-toggle { display: none; font-size: 28px; color: var(--navy); cursor: pointer; background: none; border: none; }

        /* --- SAYFA BAŞLIKLARI (INNER HERO) --- */
        .page-header { background: linear-gradient(rgba(26, 43, 76, 0.9), rgba(26, 43, 76, 0.9)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1920&q=80') center/cover; padding: 180px 5% 100px; text-align: center; color: #fff; }
        .page-header h1 { font-size: 48px; margin-bottom: 15px; }
        .page-header .breadcrumb { color: var(--gold); font-size: 14px; text-transform: uppercase; letter-spacing: 2px; }

        /* --- GENEL BÖLÜM TASARIMI --- */
        .section { padding: 100px 5%; max-width: 1200px; margin: 0 auto; }
        .section-title { font-size: 42px; color: var(--navy); margin-bottom: 20px; position: relative; padding-bottom: 20px; text-align: center; }
        .section-title::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 60px; height: 3px; background: var(--gold); }
        .section-subtitle { text-align: center; color: var(--text-muted); font-size: 18px; max-width: 700px; margin: 0 auto 60px; font-style: italic; }

        /* --- BENTO GRID & KARTLAR --- */
        .bento-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .bento-card { background: #fff; padding: 40px; border: 1px solid #f3f4f6; transition: 0.4s; border-top: 4px solid transparent; }
        .bento-card:hover { transform: translateY(-10px); border-top-color: var(--gold); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        .bento-card i { font-size: 40px; color: var(--gold); display: block; margin-bottom: 20px; }
        .bento-card h3 { font-size: 22px; color: var(--navy); margin-bottom: 15px; }

        /* --- FORM ALANLARI (DİNAMİK) --- */
        .contact-wrapper { display: flex; flex-wrap: wrap; background: #fff; box-shadow: 0 20px 50px rgba(0,0,0,0.05); }
        .contact-info-box { background: var(--navy); color: #fff; padding: 60px; flex: 1; min-width: 300px; }
        .contact-form-box { padding: 60px; flex: 2; min-width: 300px; }
        .form-control { width: 100%; padding: 15px 20px; border: 1px solid #e5e7eb; border-radius: 0; margin-bottom: 20px; font-family: 'Inter'; font-size: 15px; background: #f9fafb; transition: 0.3s; }
        .form-control:focus { border-color: var(--gold); outline: none; background: #fff; box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.1); }

        /* --- FOOTER --- */
        footer { background: #111827; color: rgba(255,255,255,0.6); padding: 80px 5% 30px; margin-top: 60px; }
        .footer-grid { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 50px; margin-bottom: 50px; }
        .footer-grid h4 { color: #fff; margin-bottom: 25px; font-size: 22px; }
        .footer-links a { color: rgba(255,255,255,0.6); text-decoration: none; display: block; margin-bottom: 12px; transition: 0.3s; }
        .footer-links a:hover { color: var(--gold); transform: translateX(5px); }

        /* Yüzen WhatsApp */
        .float-wa { position: fixed; bottom: 30px; left: 30px; background: #25D366; color: #fff; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; box-shadow: 0 10px 20px rgba(37, 211, 102, 0.3); z-index: 1000; transition: 0.3s; text-decoration: none; }
        .float-wa:hover { transform: scale(1.1); color: #fff; }

        @media (max-width: 991px) {
            .nav-links { display: none; position: absolute; top: 100%; left: 0; width: 100%; background: #fff; flex-direction: column; padding: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
            .nav-links.show { display: flex; }
            .nav-links a { width: 100%; text-align: left; padding: 10px 0; border-bottom: 1px solid #f3f4f6; }
            .menu-toggle { display: block; }
            .top-bar { display: none; }
            .page-header { padding: 140px 5% 60px; }
        }

        .fade-in { animation: fadeIn 1s ease forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<!-- Gelişmiş Multi-Page Navbar -->
<header class="nav-header">
    <div class="top-bar d-none d-lg-flex">
        <div><i class="bi bi-geo-alt text-gold me-2" style="color: var(--gold)"></i> Hukuki Danışmanlık ve Avukatlık Hizmetleri</div>
        <div class="d-flex gap-4">
            <a href="tel:<?= $tel_link ?>"><i class="bi bi-telephone text-gold me-1" style="color: var(--gold)"></i> <?= $telefon ?></a>
            <a href="?lang=tr" class="<?= $lang=='tr'?'text-white':'' ?>">TR</a>
            <a href="?lang=en" class="<?= $lang=='en'?'text-white':'' ?>">EN</a>
        </div>
    </div>
    <div class="nav-container">
        <a href="?p=home" class="logo serif">
            <?php if($logo_path): ?> <img src="<?= $logo_path ?>" alt="<?= $firma_adi ?>">
            <?php else: ?> <?= strtoupper($firma_adi) ?> <?php endif; ?>
        </a>
        
        <nav class="nav-links" id="navLinks">
            <a href="?p=home" class="<?= $current_route == 'home' ? 'active' : '' ?>">Anasayfa</a>
            <a href="?p=kurumsal" class="<?= $current_route == 'kurumsal' ? 'active' : '' ?>">Hakkımızda</a>
            <a href="?p=uzmanlik" class="<?= $current_route == 'uzmanlik' ? 'active' : '' ?>">Çalışma Alanlarımız</a>
            <?php if(!empty($blogs)): ?><a href="?p=yayinlar" class="<?= $current_route == 'yayinlar' ? 'active' : '' ?>">Makaleler</a><?php endif; ?>
            <a href="?p=iletisim" class="<?= $current_route == 'iletisim' ? 'active' : '' ?>">İletişim</a>
            <a href="?p=iletisim" class="btn-gold d-lg-none mt-3">Randevu Al</a>
        </nav>

        <div class="d-flex align-items-center gap-3">
            <a href="?p=iletisim" class="btn-gold d-none d-lg-inline-block" style="padding: 10px 25px; font-size: 13px;"><?= $is_appt_active ? 'Online Randevu' : 'Hemen Ara' ?></a>
            <button class="menu-toggle" onclick="document.getElementById('navLinks').classList.toggle('show')"><i class="bi bi-list"></i></button>
        </div>
    </div>
</header>

<main style="min-height: 70vh;">

<?php if ($current_route == 'home'): ?>
    <!-- ================== ANASAYFA ================== -->
    <div class="page-header" style="height: 100vh; display: flex; flex-direction: column; justify-content: center; padding-top: 0;">
        <h1 class="fade-in serif" style="font-size: clamp(3rem, 6vw, 5.5rem); max-width: 1000px; margin: 0 auto 20px;">Hukukta <span style="color: var(--gold); font-style: italic;">Tecrübe</span>, <br>Temsilde Güven.</h1>
        <p class="fade-in" style="font-size: 1.5rem; color: #e5e7eb; max-width: 700px; margin: 0 auto 40px; animation-delay: 0.2s;">"<?= $display_slogan ?>"</p>
        <div class="fade-in" style="animation-delay: 0.4s;">
            <a href="?p=iletisim" class="btn-gold me-3">Hukuki Destek Al</a>
            <a href="?p=kurumsal" class="btn-gold btn-navy">Büromuzu Tanıyın</a>
        </div>
    </div>

    <div class="section fade-in">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h6 style="color: var(--gold); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 15px;">Biz Kimiz?</h6>
                <h2 class="serif" style="font-size: 38px; color: var(--navy); margin-bottom: 25px;">Kökten Geleceğe Uzanan Hukuk Anlayışı</h2>
                <p style="color: var(--text-muted); font-size: 18px; margin-bottom: 30px;"><?= mb_strimwidth(htmlspecialchars($display_about), 0, 250, "...") ?></p>
                <a href="?p=kurumsal" class="btn-gold btn-navy" style="padding: 10px 25px; font-size: 13px;">Devamını Oku <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=800&q=80" alt="Hukuk Bürosu" style="width: 100%; border-radius: 8px; box-shadow: -20px 20px 0 var(--gold);">
            </div>
        </div>
    </div>

<?php elseif ($current_route == 'kurumsal'): ?>
    <!-- ================== KURUMSAL (HAKKIMIZDA) ================== -->
    <div class="page-header fade-in">
        <div class="breadcrumb">Anasayfa / Kurumsal</div>
        <h1 class="serif">Hakkımızda</h1>
    </div>
    <div class="section fade-in" style="max-width: 900px;">
        <h2 class="section-title">Büromuzun Vizyonu</h2>
        <div style="font-size: 18px; line-height: 2; color: #4b5563;">
            <p class="mb-4"><strong style="color: var(--navy); font-size: 22px;">"<?= $display_slogan ?>"</strong></p>
            <?= nl2br(htmlspecialchars($display_about)) ?>
        </div>
    </div>

<?php elseif ($current_route == 'uzmanlik'): ?>
    <!-- ================== UZMANLIK ALANLARI ================== -->
    <div class="page-header fade-in">
        <div class="breadcrumb">Anasayfa / Uzmanlıklar</div>
        <h1 class="serif">Çalışma Alanlarımız</h1>
    </div>
    <div class="section fade-in">
        <p class="section-subtitle">Müvekkillerimize ulusal ve uluslararası standartlarda, şeffaf ve sonuç odaklı hukuki danışmanlık hizmeti sunuyoruz.</p>
        <div class="bento-grid">
            <div class="bento-card">
                <i class="bi bi-bank"></i>
                <h3 class="serif">Ceza Hukuku</h3>
                <p class="text-muted">Soruşturma ve kovuşturma evrelerinde profesyonel savunma stratejileri ve hukuki temsil.</p>
            </div>
            <div class="bento-card">
                <i class="bi bi-people"></i>
                <h3 class="serif">Aile Hukuku</h3>
                <p class="text-muted">Boşanma, velayet, nafaka ve mal paylaşımı davalarında hassas ve çözüm odaklı yaklaşım.</p>
            </div>
            <div class="bento-card">
                <i class="bi bi-briefcase"></i>
                <h3 class="serif">Ticaret Hukuku</h3>
                <p class="text-muted">Şirket danışmanlığı, ticari sözleşmelerin hazırlanması ve ticari uyuşmazlıkların çözümü.</p>
            </div>
            <div class="bento-card">
                <i class="bi bi-house-door"></i>
                <h3 class="serif">Gayrimenkul Hukuku</h3>
                <p class="text-muted">Tapu iptal, tescil, kiralama hukuku ve gayrimenkul alım-satım süreçlerinde danışmanlık.</p>
            </div>
            <div class="bento-card">
                <i class="bi bi-file-earmark-text"></i>
                <h3 class="serif">İş Hukuku</h3>
                <p class="text-muted">İşçi ve işveren uyuşmazlıkları, iş sözleşmeleri ve iş kazalarından doğan tazminat davaları.</p>
            </div>
            <div class="bento-card" style="background: var(--navy); color: #fff;">
                <i class="bi bi-shield-check" style="color: var(--gold);"></i>
                <h3 class="serif" style="color: #fff;">İdare & Vergi</h3>
                <p style="color: rgba(255,255,255,0.7);">Kamu kurumları ile yaşanan uyuşmazlıklarda iptal ve tam yargı davalarının titizlikle takibi.</p>
            </div>
        </div>
    </div>

<?php elseif ($current_route == 'yayinlar'): ?>
    <!-- ================== MAKALELER (BLOG) ================== -->
    <div class="page-header fade-in">
        <div class="breadcrumb">Anasayfa / Yayınlar</div>
        <h1 class="serif">Hukuki Makaleler</h1>
    </div>
    <div class="section fade-in">
        <div class="bento-grid">
            <?php foreach($blogs as $blog): ?>
            <div class="bento-card">
                <div style="color: var(--gold); font-weight: 600; font-size: 13px; margin-bottom: 10px; letter-spacing: 1px;"><i class="bi bi-calendar3 me-2"></i><?= $blog['date'] ?></div>
                <h3 class="serif" style="font-size: 24px; margin-bottom: 15px; line-height: 1.3;"><?= htmlspecialchars($blog['title']) ?></h3>
                <p class="text-muted" style="font-size: 15px;"><?= nl2br(htmlspecialchars($blog['content'])) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php elseif ($current_route == 'iletisim'): ?>
    <!-- ================== İLETİŞİM & RANDEVU ================== -->
    <div class="page-header fade-in">
        <div class="breadcrumb">Anasayfa / Bize Ulaşın</div>
        <h1 class="serif"><?= $is_appt_active ? 'Randevu Talebi' : 'İletişim Formu' ?></h1>
    </div>
    <div class="section fade-in">
        <div class="contact-wrapper">
            <div class="contact-info-box">
                <h3 class="serif mb-4" style="color: #fff; font-size: 32px;">Büromuza Ulaşın</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 40px;">Hukuki süreçlerinizde profesyonel destek almak için aşağıdaki bilgilerden bize ulaşabilir veya formu doldurabilirsiniz.</p>
                
                <div class="d-flex align-items-start gap-3 mb-4">
                    <i class="bi bi-telephone text-gold" style="color: var(--gold); font-size: 24px;"></i>
                    <div>
                        <div style="font-size: 13px; color: rgba(255,255,255,0.5); text-transform: uppercase;">Danışma Hattı</div>
                        <a href="tel:<?= $tel_link ?>" style="color: #fff; text-decoration: none; font-size: 20px; font-weight: 600;"><?= $telefon ?></a>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-envelope text-gold" style="color: var(--gold); font-size: 24px;"></i>
                    <div>
                        <div style="font-size: 13px; color: rgba(255,255,255,0.5); text-transform: uppercase;">E-Posta</div>
                        <div style="color: #fff; font-size: 16px; font-weight: 500;">info@<?= strtolower(str_replace(' ', '', $firma_adi)) ?>.com</div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-box">
                <h3 class="serif mb-4" style="color: var(--navy);">Mesaj Gönderin</h3>
                <?php if(isset($_GET['msg']) || isset($_GET['appt'])): ?>
                    <div style="background: #ecfdf5; color: #059669; padding: 15px; border-left: 4px solid #059669; margin-bottom: 25px; font-weight: 600;">Talebiniz büromuza başarıyla iletilmiştir. En kısa sürede dönüş sağlanacaktır.</div>
                <?php endif; ?>

                <form action="<?= $is_appt_active ? '/api_appointment.php' : '/api_message.php' ?>" method="POST">
                    <input type="hidden" name="page_id" value="<?= $current_page_id ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Adınız Soyadınız" required></div>
                        <div class="col-md-6"><input type="text" name="phone" class="form-control" placeholder="Telefon Numaranız" required></div>
                    </div>

                    <!-- DİNAMİK FORM BUILDER ALANLARI -->
                    <?php if(!empty($form_fields)): ?>
                        <div class="row g-3 mt-1">
                        <?php foreach($form_fields as $field): 
                            $field_name = "custom_" . md5($field['label']);
                        ?>
                            <div class="col-12">
                                <?php if($field['type'] == 'textarea'): ?>
                                    <textarea name="<?= $field_name ?>" class="form-control" rows="3" placeholder="<?= htmlspecialchars($field['label']) ?>" <?= $field['required'] ? 'required' : '' ?>></textarea>
                                <?php else: ?>
                                    <input type="text" name="<?= $field_name ?>" class="form-control" placeholder="<?= htmlspecialchars($field['label']) ?>" <?= $field['required'] ? 'required' : '' ?>>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if($is_appt_active): ?>
                        <div class="row g-3 mt-1">
                            <div class="col-md-6"><input type="date" name="date" class="form-control" required></div>
                            <div class="col-md-6"><input type="time" name="time" class="form-control" required></div>
                        </div>
                    <?php else: ?>
                        <textarea name="message" class="form-control mt-3" placeholder="Hukuki destek almak istediğiniz konuyu özetleyiniz..." rows="4" required></textarea>
                    <?php endif; ?>
                    
                    <button type="submit" class="btn-gold w-100 mt-4 border-0" style="font-size: 16px;">Talebi İlet</button>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

</main>

<footer>
    <div class="footer-grid">
        <div>
            <h4 class="serif"><?= $firma_adi ?></h4>
            <p style="margin-bottom: 20px;">Hak ve adaleti sağlamak adına tutkuyla çalışıyoruz. Kurumsal değerlerimizle müvekkillerimizin yanındayız.</p>
            <div style="display: flex; gap: 15px;">
                <a href="#" style="font-size: 20px;"><i class="bi bi-linkedin"></i></a>
                <a href="#" style="font-size: 20px;"><i class="bi bi-twitter"></i></a>
            </div>
        </div>
        <div>
            <h4>Hızlı Erişim</h4>
            <div class="footer-links">
                <a href="?p=home">Anasayfa</a>
                <a href="?p=kurumsal">Hakkımızda</a>
                <a href="?p=uzmanlik">Çalışma Alanlarımız</a>
                <a href="?p=iletisim">İletişim</a>
            </div>
        </div>
        <div>
            <h4>Yasal Uyarı</h4>
            <p style="font-size: 13px; line-height: 1.8;">Bu web sitesi, Türkiye Barolar Birliği meslek kurallarına ve reklam yasağı yönetmeliğine uygun olarak tasarlanmıştır. Sitedeki bilgiler hukuki tavsiye niteliği taşımaz.</p>
        </div>
    </div>
    <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 25px; text-align: center; font-size: 13px; margin-top: 20px;">
        &copy; <?= date('Y') ?> <?= $firma_adi ?>. Tüm hakları saklıdır. <br>
        <span style="opacity: 0.4;">Altyapı: AnındaTasarım</span>
    </div>
</footer>

<!-- Yüzen WhatsApp Butonu -->
<a href="https://wa.me/<?= $tel_link ?>" target="_blank" class="float-wa" title="WhatsApp ile İletişime Geç">
    <i class="bi bi-whatsapp"></i>
</a>

<!-- Özel Widget -->
<?php if(!empty($page_data['custom_widget'])) echo $page_data['custom_widget']; ?>

<!-- KVKK Çubuğu -->
<?php if(!empty($page_data['kvkk_status'])): ?>
<div id="kvkkCookieBar" style="position: fixed; bottom: 0; left: 0; width: 100%; background: #111827; color: #fff; padding: 15px 5%; display: none; justify-content: space-between; align-items: center; z-index: 9999; border-top: 2px solid var(--gold);">
    <p style="margin: 0; font-size: 13px; max-width: 80%;"><?= htmlspecialchars($page_data['kvkk_text']) ?></p>
    <button onclick="acceptCookies()" style="background: var(--gold); color: #fff; border: none; padding: 8px 25px; font-weight: 600; cursor: pointer;">Anladım</button>
</div>
<script>
    if (!localStorage.getItem('kvkkAccepted')) { document.getElementById('kvkkCookieBar').style.display = 'flex'; }
    function acceptCookies() { localStorage.setItem('kvkkAccepted', '1'); document.getElementById('kvkkCookieBar').style.display = 'none'; }
</script>
<?php endif; ?>

</body>
</html>