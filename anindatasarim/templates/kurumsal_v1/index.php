<?php
/*
 * Anında Tasarım - Kurumsal Şablon V1 (Ultra Premium Single-Page Edition)
 * Mertkal BİLİCİ tarafından geliştirildi
 */

$firma_adi = htmlspecialchars($page_data['company_name'] ?? 'Kurumsal Firma');
$logo_path = (!empty($page_data['logo'])) ? '/uploads/' . $page_data['logo'] : '';
$telefon = htmlspecialchars($page_data['phone'] ?? '');
$email = htmlspecialchars($page_data['email'] ?? '');
$adres = htmlspecialchars($page_data['address'] ?? '');
$tel_link = preg_replace('/[^0-9\+]/', '', $telefon);
$brand_color = $page_data['brand_color'] ?? '#2563eb';

// Modüller
$sliders = $page_data['sliders'] ?? [];
$services = $page_data['services'] ?? [];
$banks = $page_data['banks'] ?? [];
$brands = $page_data['brands'] ?? [];
$products = $page_data['products'] ?? [];
$blogs = $page_data['blogs'] ?? [];
$form_fields = $page_data['form_fields'] ?? [];
$catalog_link = $page_data['catalog_link'] ?? '';
$is_appt_active = !empty($page_data['appt_enabled']);

// SEO
$seo_title = !empty($page_data['seo_title']) ? htmlspecialchars($page_data['seo_title']) : $firma_adi . ' | Kurumsal Web Sitesi';
$seo_desc = !empty($page_data['seo_desc']) ? htmlspecialchars($page_data['seo_desc']) : '';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $seo_title ?></title>
    <meta name="description" content="<?= $seo_desc ?>">
    
    <?php if(!empty($page_data['google_analytics'])) echo $page_data['google_analytics']; ?>
    <?php if(!empty($page_data['meta_pixel'])) echo $page_data['meta_pixel']; ?>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root { 
            --brand: <?= $brand_color ?>; 
            --dark: #0f172a; 
            --text-main: #334155; 
            --text-muted: #64748b; 
            --bg-light: #f8fafc;
        }
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-main); background: var(--bg-light); scroll-behavior: smooth; }
        
        /* Topbar */
        .topbar { background: var(--dark); color: #e2e8f0; padding: 10px 0; font-size: 13px; font-weight: 500; }
        .topbar a { color: #e2e8f0; text-decoration: none; margin-right: 20px; transition: 0.3s; }
        .topbar a:hover { color: var(--brand); }
        .topbar i { color: var(--brand); margin-right: 6px; font-size: 15px; }

        /* Navbar */
        .navbar { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 15px 0; transition: 0.3s; }
        .navbar-brand img { max-height: 50px; }
        .navbar-brand span { font-weight: 800; color: var(--dark); font-size: 26px; letter-spacing: -1px; }
        .nav-link { font-weight: 600; color: var(--dark); font-size: 15px; margin: 0 12px; transition: 0.3s; position: relative; }
        .nav-link::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 2px; background: var(--brand); transition: 0.3s; }
        .nav-link:hover { color: var(--brand); }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        
        .btn-brand { background: var(--brand); color: #fff; font-weight: 700; padding: 12px 28px; border-radius: 50px; transition: 0.3s; text-decoration: none; display: inline-block; border: 2px solid var(--brand); }
        .btn-brand:hover { background: transparent; color: var(--brand); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .btn-brand-outline { background: transparent; color: var(--brand); border: 2px solid var(--brand); font-weight: 700; padding: 12px 28px; border-radius: 50px; transition: 0.3s; display: inline-block; }
        .btn-brand-outline:hover { background: var(--brand); color: #fff; }

        /* Hero Slider */
        .carousel-item { height: calc(100vh - 120px); min-height: 600px; position: relative; background: var(--dark); }
        .carousel-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(90deg, rgba(15,23,42,0.9) 0%, rgba(15,23,42,0.4) 100%); z-index: 1; }
        .carousel-item img { object-fit: cover; height: 100%; width: 100%; }
        .carousel-caption { bottom: 0; top: 0; left: 0; right: 0; text-align: left; z-index: 2; display: flex; align-items: center; padding: 0 8%; }
        .carousel-content { max-width: 800px; }
        .carousel-content h2 { font-size: 4.5rem; font-weight: 800; line-height: 1.1; letter-spacing: -2px; margin-bottom: 25px; text-transform: capitalize; animation: fadeInUp 1s ease; color: #fff; }
        .carousel-content p { font-size: 1.2rem; font-weight: 400; color: #e2e8f0; margin-bottom: 40px; animation: fadeInUp 1.2s ease; line-height: 1.6; }
        
        @keyframes fadeInUp { from { transform: translateY(40px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* Sections */
        .section-padding { padding: 100px 0; }
        .section-title { font-weight: 800; font-size: 2.5rem; color: var(--dark); letter-spacing: -1px; margin-bottom: 20px; }
        .section-subtitle { color: var(--brand); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 14px; display: block; margin-bottom: 10px; }

        /* Hizmetler */
        .service-card { background: #fff; padding: 40px 30px; border-radius: 20px; border: 1px solid #f1f5f9; transition: 0.4s; height: 100%; position: relative; overflow: hidden; z-index: 1; }
        .service-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 0; background: var(--brand); transition: 0.4s; z-index: -1; opacity: 0.03; }
        .service-card:hover::before { height: 100%; }
        .service-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); border-color: var(--brand); }
        .service-icon { width: 70px; height: 70px; background: rgba(37, 99, 235, 0.1); color: var(--brand); display: flex; align-items: center; justify-content: center; font-size: 32px; border-radius: 16px; margin-bottom: 25px; transition: 0.3s; }
        .service-card:hover .service-icon { background: var(--brand); color: #fff; }
        .service-card h4 { font-weight: 800; color: var(--dark); font-size: 1.3rem; margin-bottom: 15px; }

        /* Ürünler / Katalog */
        .product-card { background: #fff; border-radius: 20px; overflow: hidden; border: 1px solid #f1f5f9; transition: 0.3s; }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
        .product-img { width: 100%; height: 250px; object-fit: cover; }
        .product-body { padding: 25px; }
        .product-cat { font-size: 12px; font-weight: 700; color: var(--brand); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; display: block; }
        .product-title { font-weight: 800; font-size: 1.2rem; color: var(--dark); margin-bottom: 10px; }
        .product-price { font-size: 1.5rem; font-weight: 800; color: var(--brand); }

        /* Haberler / Blog */
        .blog-card { background: #fff; border-radius: 20px; padding: 30px; border: 1px solid #f1f5f9; transition: 0.3s; height: 100%; }
        .blog-card:hover { border-color: var(--brand); box-shadow: 0 15px 30px rgba(0,0,0,0.04); }
        .blog-date { font-size: 13px; font-weight: 700; color: var(--text-muted); background: var(--bg-light); padding: 6px 15px; border-radius: 50px; display: inline-block; margin-bottom: 20px; }

        /* Banka Hesapları */
        .bank-card { background: #fff; border-left: 5px solid var(--brand); padding: 25px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.02); margin-bottom: 20px; }
        .bank-card h5 { font-weight: 800; color: var(--dark); margin-bottom: 5px; }
        .bank-card .iban { font-family: monospace; font-size: 1.1rem; color: var(--brand); font-weight: 700; background: var(--bg-light); padding: 12px 15px; border-radius: 8px; margin-top: 15px; display: block; border: 1px solid #e2e8f0; }

        /* Form Controls */
        .form-control { padding: 15px 20px; border-radius: 12px; border: 1px solid #e2e8f0; background: #fff; transition: 0.3s; font-size: 15px; }
        .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }

        /* Footer */
        footer { background: var(--dark); color: #cbd5e1; padding: 80px 0 30px; }
        footer h5 { color: #fff; font-weight: 800; margin-bottom: 30px; font-size: 1.2rem; }
        .footer-links a { color: #cbd5e1; text-decoration: none; display: block; margin-bottom: 12px; font-weight: 500; transition: 0.3s; }
        .footer-links a:hover { color: var(--brand); padding-left: 8px; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 30px; margin-top: 50px; font-size: 14px; text-align: center; }

        /* Reveal Animation */
        .reveal { opacity: 0; transform: translateY(50px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal.active { opacity: 1; transform: translateY(0); }

        @media (max-width: 991px) {
            .carousel-item { height: 500px; }
            .carousel-content h2 { font-size: 2.5rem; }
            .section-title { font-size: 2rem; }
        }
    </style>
</head>
<body>

<!-- Topbar -->
<div class="topbar d-none d-lg-block">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <?php if($email): ?><a href="mailto:<?= $email ?>"><i class="bi bi-envelope-fill"></i> <?= $email ?></a><?php endif; ?>
            <?php if($telefon): ?><a href="tel:<?= $tel_link ?>"><i class="bi bi-telephone-fill"></i> <?= $telefon ?></a><?php endif; ?>
        </div>
        <div class="d-flex gap-3">
            <a href="#"><i class="bi bi-facebook"></i> Facebook</a>
            <a href="#"><i class="bi bi-instagram"></i> Instagram</a>
            <a href="#"><i class="bi bi-linkedin"></i> LinkedIn</a>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <?php if($logo_path): ?> <img src="<?= $logo_path ?>" alt="<?= $firma_adi ?>">
            <?php else: ?> <span><?= $firma_adi ?></span> <?php endif; ?>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list fs-1"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="#anasayfa">Anasayfa</a></li>
                <li class="nav-item"><a class="nav-link" href="#hakkimizda">Kurumsal</a></li>
                <?php if(!empty($services)): ?><li class="nav-item"><a class="nav-link" href="#hizmetler">Hizmetler</a></li><?php endif; ?>
                <?php if(!empty($products)): ?><li class="nav-item"><a class="nav-link" href="#urunler">Katalog</a></li><?php endif; ?>
                <?php if(!empty($blogs)): ?><li class="nav-item"><a class="nav-link" href="#haberler">Haberler</a></li><?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="#iletisim">İletişim</a></li>
            </ul>
            <div class="d-flex gap-3 align-items-center">
                <?php if($catalog_link): ?>
                    <a href="<?= $catalog_link ?>" target="_blank" class="fw-bold text-dark text-decoration-none d-none d-xl-block"><i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> E-Katalog</a>
                <?php endif; ?>
                <a href="#iletisim" class="btn-brand">Bize Ulaşın</a>
            </div>
        </div>
    </div>
</nav>

<!-- Slider Hero -->
<section id="anasayfa">
    <?php if(!empty($sliders)): ?>
    <div id="mainSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php foreach($sliders as $idx => $slide): ?>
            <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                <div class="carousel-overlay"></div>
                <img src="<?= !empty($slide['image']) ? '/uploads/'.$slide['image'] : 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80' ?>" alt="Slider">
                <div class="carousel-caption">
                    <div class="carousel-content">
                        <h2><?= htmlspecialchars($slide['title']) ?></h2>
                        <p><?= htmlspecialchars($slide['desc']) ?></p>
                        <div class="mt-4">
                            <a href="#hakkimizda" class="btn-brand me-3">Bizi Tanıyın</a>
                            <a href="#iletisim" class="btn-brand-outline text-white border-white hover-white">Teklif İsteyin</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if(count($sliders) > 1): ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
        <?php endif; ?>
    </div>
    <?php else: ?>
        <div class="bg-dark text-white text-center py-5" style="height: 60vh; display:flex; flex-direction:column; justify-content:center;">
            <h1 class="display-3 fw-bold"><?= $firma_adi ?></h1>
            <p class="fs-4"><?= htmlspecialchars($page_data['slogan'] ?? '') ?></p>
        </div>
    <?php endif; ?>
</section>

<!-- Kurumsal / Hakkımızda -->
<section id="hakkimizda" class="section-padding bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <span class="section-subtitle">Hakkımızda</span>
                <h2 class="section-title">Güven, Kalite ve Yenilikçi Vizyon.</h2>
                <p class="lead mb-4" style="color: var(--brand); font-weight: 500;">"<?= htmlspecialchars($page_data['slogan'] ?? '') ?>"</p>
                <div class="mb-5" style="font-size: 1.1rem; line-height: 1.8; color: var(--text-muted);">
                    <?= nl2br(htmlspecialchars($page_data['about_us'] ?? 'Firma profilinizi yönetim panelinden doldurunuz.')) ?>
                </div>
                
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light p-3 rounded-circle text-brand fs-4"><i class="bi bi-patch-check-fill"></i></div>
                            <h6 class="fw-bold m-0">Sektörel Tecrübe</h6>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light p-3 rounded-circle text-brand fs-4"><i class="bi bi-headset"></i></div>
                            <h6 class="fw-bold m-0">7/24 Destek</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 reveal">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-4 shadow-lg w-100" style="height: 500px; object-fit: cover;" alt="Kurumsal">
                    <div class="position-absolute bottom-0 start-0 bg-brand text-white p-4 rounded-4 shadow-lg ms-4 mb-4 d-none d-sm-block text-center">
                        <h2 class="display-5 fw-bold m-0">100%</h2>
                        <span class="text-uppercase small fw-bold">Müşteri Memnuniyeti</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hizmetler -->
<?php if(!empty($services)): ?>
<section id="hizmetler" class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-subtitle">Neler Yapıyoruz?</span>
            <h2 class="section-title">Ayrıcalıklı Hizmetlerimiz</h2>
        </div>
        <div class="row g-4">
            <?php foreach($services as $srv): ?>
            <div class="col-lg-4 col-md-6 reveal">
                <div class="service-card">
                    <div class="service-icon"><i class="bi <?= htmlspecialchars($srv['icon']) ?>"></i></div>
                    <h4><?= htmlspecialchars($srv['title']) ?></h4>
                    <p class="text-muted m-0"><?= htmlspecialchars($srv['desc']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Ürünler / Katalog -->
<?php if(!empty($products)): ?>
<section id="urunler" class="section-padding bg-white">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-subtitle">Katalog</span>
            <h2 class="section-title">Öne Çıkan Ürünlerimiz</h2>
        </div>
        <div class="row g-4">
            <?php foreach($products as $prod): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 reveal">
                <div class="product-card h-100">
                    <?php if(!empty($prod['image'])): ?>
                        <img src="/uploads/<?= htmlspecialchars($prod['image']) ?>" class="product-img" alt="<?= htmlspecialchars($prod['name']) ?>">
                    <?php else: ?>
                        <div class="product-img bg-light d-flex align-items-center justify-content-center"><i class="bi bi-box fs-1 text-muted"></i></div>
                    <?php endif; ?>
                    <div class="product-body">
                        <span class="product-cat"><?= htmlspecialchars($prod['category'] ?? 'Genel') ?></span>
                        <h5 class="product-title"><?= htmlspecialchars($prod['name']) ?></h5>
                        <p class="text-muted small mb-3"><?= htmlspecialchars($prod['desc']) ?></p>
                        <?php if(!empty($prod['price'])): ?>
                            <div class="product-price">₺<?= htmlspecialchars($prod['price']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if($catalog_link): ?>
        <div class="text-center mt-5 reveal">
            <a href="<?= $catalog_link ?>" target="_blank" class="btn-brand"><i class="bi bi-download me-2"></i> Tüm Kataloğu İndir</a>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- Markalarımız -->
<?php if(!empty($brands)): ?>
<section id="markalar" class="py-5 bg-light border-top border-bottom">
    <div class="container reveal">
        <h6 class="text-center text-muted fw-bold text-uppercase tracking-wider mb-5">Güvenilir Çözüm Ortaklarımız</h6>
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-5">
            <?php foreach($brands as $br): ?>
            <div class="text-center">
                <?php if(!empty($br['image'])): ?>
                    <img src="/uploads/<?= htmlspecialchars($br['image']) ?>" alt="<?= htmlspecialchars($br['name']) ?>" style="max-height: 60px; filter: grayscale(100%); opacity: 0.6; transition: 0.3s;" onmouseover="this.style.filter='grayscale(0%)'; this.style.opacity='1';" onmouseout="this.style.filter='grayscale(100%)'; this.style.opacity='0.6';">
                <?php else: ?>
                    <h5 class="fw-bold text-muted m-0"><?= htmlspecialchars($br['name']) ?></h5>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Blog / Haberler -->
<?php if(!empty($blogs)): ?>
<section id="haberler" class="section-padding bg-white">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-subtitle">Medyada Biz</span>
            <h2 class="section-title">Haberler & Duyurular</h2>
        </div>
        <div class="row g-4">
            <?php foreach($blogs as $blog): ?>
            <div class="col-lg-4 col-md-6 reveal">
                <div class="blog-card">
                    <span class="blog-date"><i class="bi bi-calendar3 me-2"></i><?= htmlspecialchars($blog['date']) ?></span>
                    <h3 class="fw-bold text-dark"><?= htmlspecialchars($blog['title']) ?></h3>
                    <p class="text-muted m-0"><?= nl2br(htmlspecialchars($blog['content'])) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- İletişim & Banka Hesapları -->
<section id="iletisim" class="section-padding bg-light">
    <div class="container">
        <div class="row g-5">
            <!-- İletişim Formu -->
            <div class="col-lg-7 reveal">
                <span class="section-subtitle">Bize Ulaşın</span>
                <h2 class="section-title mb-4">Projenizi Birlikte İnşa Edelim</h2>
                <div class="bg-white p-5 rounded-4 shadow-sm">
                    <?php if(isset($_GET['msg'])): ?>
                        <div class="alert alert-success fw-bold"><i class="bi bi-check-circle-fill me-2"></i> Mesajınız iletildi. En kısa sürede döneceğiz.</div>
                    <?php endif; ?>
                    <form action="/api_message.php" method="POST">
                        <input type="hidden" name="page_id" value="<?= $current_page_id ?? 0 ?>">
                        <div class="row g-4 mb-4">
                            <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Adınız Soyadınız" required></div>
                            <div class="col-md-6"><input type="text" name="phone" class="form-control" placeholder="Telefon Numaranız" required></div>
                        </div>

                        <!-- Dinamik Form Builder -->
                        <?php if(!empty($form_fields)): ?>
                            <div class="row g-4 mb-4">
                            <?php foreach($form_fields as $field): $f_name = "custom_" . md5($field['label']); ?>
                                <div class="col-12">
                                    <?php if($field['type'] == 'textarea'): ?>
                                        <textarea name="<?= $f_name ?>" class="form-control" rows="3" placeholder="<?= htmlspecialchars($field['label']) ?>" <?= $field['required'] ? 'required' : '' ?>></textarea>
                                    <?php else: ?>
                                        <input type="text" name="<?= $f_name ?>" class="form-control" placeholder="<?= htmlspecialchars($field['label']) ?>" <?= $field['required'] ? 'required' : '' ?>>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <textarea name="message" class="form-control mb-4" rows="4" placeholder="Mesajınız..." required></textarea>
                        <button type="submit" class="btn-brand w-100 py-3 fs-5 border-0">Gönder</button>
                    </form>
                </div>
            </div>

            <!-- Bilgiler & Banka -->
            <div class="col-lg-5 reveal">
                <div class="mb-5">
                    <h4 class="fw-bold mb-4">İletişim Bilgileri</h4>
                    <div class="d-flex mb-4">
                        <div class="bg-white text-brand p-3 rounded-3 shadow-sm me-4 fs-4"><i class="bi bi-geo-alt-fill"></i></div>
                        <div><h6 class="fw-bold mb-1">Açık Adres</h6><span class="text-muted"><?= $adres ?: 'Adres bilgisi girilmedi.' ?></span></div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="bg-white text-brand p-3 rounded-3 shadow-sm me-4 fs-4"><i class="bi bi-telephone-fill"></i></div>
                        <div><h6 class="fw-bold mb-1">Telefon</h6><a href="tel:<?= $tel_link ?>" class="text-muted text-decoration-none"><?= $telefon ?></a></div>
                    </div>
                    <div class="d-flex">
                        <div class="bg-white text-brand p-3 rounded-3 shadow-sm me-4 fs-4"><i class="bi bi-envelope-fill"></i></div>
                        <div><h6 class="fw-bold mb-1">E-Posta</h6><a href="mailto:<?= $email ?>" class="text-muted text-decoration-none"><?= $email ?></a></div>
                    </div>
                </div>

                <?php if(!empty($banks)): ?>
                <h4 class="fw-bold mb-4">Banka Hesaplarımız</h4>
                <div class="d-flex flex-column gap-3">
                    <?php foreach($banks as $b): ?>
                    <div class="bank-card">
                        <h5><?= htmlspecialchars($b['bank_name']) ?></h5>
                        <p class="mb-0 small text-muted">Alıcı: <strong><?= htmlspecialchars($b['owner']) ?></strong></p>
                        <span class="iban"><?= htmlspecialchars($b['iban']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <h3 class="fw-bold text-white mb-4"><?= $firma_adi ?></h3>
                <p class="mb-4" style="line-height: 1.8;"><?= mb_strimwidth(htmlspecialchars($page_data['about_us'] ?? ''), 0, 180, "...") ?></p>
                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-outline-light rounded-circle px-2 py-1"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-light rounded-circle px-2 py-1"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-outline-light rounded-circle px-2 py-1"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 footer-links">
                <h5>Hızlı Menü</h5>
                <a href="#anasayfa">Anasayfa</a>
                <a href="#hakkimizda">Hakkımızda</a>
                <?php if(!empty($services)): ?><a href="#hizmetler">Hizmetlerimiz</a><?php endif; ?>
                <?php if(!empty($products)): ?><a href="#urunler">Katalog</a><?php endif; ?>
                <a href="#iletisim">İletişim</a>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>İletişim</h5>
                <p class="mb-3 d-flex"><i class="bi bi-telephone text-brand me-3 fs-5"></i> <?= $telefon ?></p>
                <p class="mb-3 d-flex"><i class="bi bi-envelope text-brand me-3 fs-5"></i> <?= $email ?></p>
                <p class="mb-0 d-flex"><i class="bi bi-geo-alt text-brand me-3 fs-5"></i> <?= $adres ?></p>
            </div>
            <div class="col-lg-3">
                <h5>E-Bülten</h5>
                <p class="small">Güncel haberler ve kampanyalar için bültenimize abone olun.</p>
                <div class="input-group mt-3">
                    <input type="email" class="form-control border-0" placeholder="E-Posta Adresiniz">
                    <button class="btn btn-brand border-0 rounded-end" style="border-radius: 0 12px 12px 0;"><i class="bi bi-send"></i></button>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="m-0">&copy; <?= date('Y') ?> <?= $firma_adi ?>. Tüm Hakları Saklıdır.</p>
        </div>
    </div>
</footer>

<!-- Yüzen WhatsApp -->
<?php if($telefon): ?>
<a href="https://wa.me/<?= $tel_link ?>" target="_blank" style="position: fixed; bottom: 30px; left: 30px; background: #25D366; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; box-shadow: 0 10px 20px rgba(37,211,102,0.3); z-index: 1000; transition: 0.3s;">
    <i class="bi bi-whatsapp"></i>
</a>
<?php endif; ?>

<!-- KVKK & Widget -->
<?php if(!empty($page_data['custom_widget'])) echo $page_data['custom_widget']; ?>

<?php if(!empty($page_data['kvkk_status'])): ?>
<div id="kvkkCookieBar" style="position: fixed; bottom: 0; left: 0; width: 100%; background: #0f172a; color: #fff; padding: 15px 5%; display: none; justify-content: space-between; align-items: center; z-index: 9999; border-top: 3px solid var(--brand);">
    <p style="margin: 0; font-size: 14px;"><?= htmlspecialchars($page_data['kvkk_text']) ?></p>
    <button onclick="acceptCookies()" style="background: var(--brand); color: #fff; border: none; padding: 10px 30px; font-weight: 700; border-radius: 8px;">Kabul Et</button>
</div>
<script>
    if (!localStorage.getItem('kvkkAccepted')) { document.getElementById('kvkkCookieBar').style.display = 'flex'; }
    function acceptCookies() { localStorage.setItem('kvkkAccepted', '1'); document.getElementById('kvkkCookieBar').style.display = 'none'; }
</script>
<?php endif; ?>

<!-- Scroll Animations -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const reveals = document.querySelectorAll(".reveal");
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) { entry.target.classList.add("active"); }
            });
        }, { threshold: 0.1 });
        reveals.forEach(reveal => observer.observe(reveal));
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>