<?php
/*
 * Anında Tasarım - Premium Oto Galeri Şablonu V1
 * Mertkal BİLİCİ tarafından geliştirildi
 */

$firma_adi = htmlspecialchars($page_data['company_name'] ?? 'Premium Motors');
$logo_path = (!empty($page_data['logo'])) ? '/uploads/' . $page_data['logo'] : '';
$telefon = htmlspecialchars($page_data['phone'] ?? '');
$email = htmlspecialchars($page_data['email'] ?? '');
$adres = htmlspecialchars($page_data['address'] ?? '');
$tel_link = preg_replace('/[^0-9\+]/', '', $telefon);

$slogan = htmlspecialchars($page_data['slogan'] ?? 'Hayalinizdeki Araca Giden Yol.');
$brand_color = $page_data['brand_color'] ?? '#dc2626'; // Sportif kırmızı varsayılan
$about_us = htmlspecialchars($page_data['about_us'] ?? '');

$sliders = $page_data['sliders'] ?? [];
$cars = $page_data['products'] ?? [];
$brands = $page_data['brands'] ?? [];
$services = $page_data['services'] ?? [];

$seo_title = htmlspecialchars($page_data['seo_title'] ?? $firma_adi . ' | İkinci El ve Sıfır Araçlar');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $seo_title ?></title>
    
    <?php if(!empty($page_data['google_analytics'])) echo $page_data['google_analytics']; ?>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        :root {
            --brand: <?= $brand_color ?>;
            --dark-bg: #09090b;
            --card-bg: #18181b;
            --text-light: #f4f4f5;
            --text-muted: #a1a1aa;
        }

        body { font-family: 'Montserrat', sans-serif; background-color: var(--dark-bg); color: var(--text-light); }
        
        /* Navbar */
        .navbar { background: rgba(9, 9, 11, 0.9); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.05); padding: 15px 0; transition: 0.3s; }
        .navbar-brand img { max-height: 40px; }
        .navbar-brand span { font-weight: 900; font-size: 1.5rem; letter-spacing: -1px; text-transform: uppercase; color: #fff; }
        .navbar-brand span i { color: var(--brand); font-style: normal; }
        
        .nav-link { color: var(--text-light); font-weight: 600; font-size: 0.9rem; text-transform: uppercase; margin: 0 10px; transition: 0.3s; }
        .nav-link:hover { color: var(--brand); }
        
        .btn-brand { background: var(--brand); color: #fff; font-weight: 700; padding: 10px 25px; border-radius: 4px; text-transform: uppercase; font-size: 0.9rem; transition: 0.3s; border: 1px solid var(--brand); text-decoration: none; }
        .btn-brand:hover { background: transparent; color: var(--brand); box-shadow: 0 0 15px rgba(220, 38, 38, 0.3); }

        /* Hero Slider */
        .hero { position: relative; height: 80vh; min-height: 600px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .hero::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, var(--dark-bg) 0%, rgba(9,9,11,0.4) 100%); z-index: 1; }
        .carousel, .carousel-inner, .carousel-item { height: 100%; width: 100%; position: absolute; inset: 0; }
        .carousel-item img { width: 100%; height: 100%; object-fit: cover; }
        
        .hero-content { position: relative; z-index: 2; text-align: center; max-width: 800px; margin: 0 auto; padding: 0 20px; }
        .hero-title { font-size: 4rem; font-weight: 900; text-transform: uppercase; letter-spacing: -2px; margin-bottom: 20px; animation: fadeInUp 1s ease; }
        .hero-subtitle { font-size: 1.2rem; color: var(--text-muted); font-weight: 400; margin-bottom: 40px; animation: fadeInUp 1.2s ease; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        /* Arama / Filtre Barı (Görsel Simülasyon) */
        .search-bar { background: var(--card-bg); padding: 20px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); margin-top: -50px; position: relative; z-index: 10; box-shadow: 0 20px 40px rgba(0,0,0,0.5); }
        .search-bar select, .search-bar input { background: var(--dark-bg); border: 1px solid rgba(255,255,255,0.1); color: #fff; padding: 12px 15px; }
        .search-bar select:focus, .search-bar input:focus { border-color: var(--brand); box-shadow: none; }

        /* Araç Kartları */
        .section-title { font-size: 2.5rem; font-weight: 900; text-transform: uppercase; margin-bottom: 40px; display: inline-block; position: relative; }
        .section-title::after { content: ''; position: absolute; left: 0; bottom: -10px; width: 50px; height: 4px; background: var(--brand); }

        .car-card { background: var(--card-bg); border-radius: 8px; overflow: hidden; border: 1px solid rgba(255,255,255,0.05); transition: 0.3s; height: 100%; display: flex; flex-direction: column; }
        .car-card:hover { transform: translateY(-10px); border-color: rgba(255,255,255,0.2); box-shadow: 0 15px 30px rgba(0,0,0,0.3); }
        
        .car-img-wrapper { position: relative; height: 220px; overflow: hidden; }
        .car-img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .car-card:hover .car-img { transform: scale(1.05); }
        .car-badge { position: absolute; top: 15px; left: 15px; background: var(--brand); color: #fff; padding: 5px 12px; font-size: 0.8rem; font-weight: 800; border-radius: 4px; z-index: 2; text-transform: uppercase; }
        
        .car-body { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; }
        .car-brand { font-size: 0.85rem; color: var(--brand); font-weight: 700; text-transform: uppercase; margin-bottom: 5px; }
        .car-name { font-size: 1.25rem; font-weight: 800; margin-bottom: 15px; color: #fff; }
        
        .car-specs { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
        .spec-item { background: rgba(255,255,255,0.05); padding: 5px 10px; border-radius: 4px; font-size: 0.8rem; color: var(--text-muted); display: flex; align-items: center; gap: 5px; }
        .spec-item i { color: var(--text-light); }
        
        .car-desc { font-size: 0.9rem; color: var(--text-muted); margin-bottom: 20px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        
        .car-footer { border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px; margin-top: auto; display: flex; justify-content: space-between; align-items: center; }
        .car-price { font-size: 1.4rem; font-weight: 900; color: #fff; }
        .car-price span { font-size: 0.9rem; color: var(--text-muted); font-weight: 400; }

        /* Markalar */
        .brand-logo-box { background: var(--card-bg); padding: 20px; border-radius: 8px; text-align: center; border: 1px solid rgba(255,255,255,0.05); transition: 0.3s; }
        .brand-logo-box:hover { border-color: var(--brand); }
        .brand-logo-box img { max-height: 60px; filter: grayscale(100%) brightness(200%); opacity: 0.6; transition: 0.3s; }
        .brand-logo-box:hover img { filter: grayscale(0%) brightness(100%); opacity: 1; }

        /* Footer */
        footer { background: #000; padding: 80px 0 30px; border-top: 1px solid rgba(255,255,255,0.05); }
        .footer-heading { color: #fff; font-weight: 800; font-size: 1.2rem; text-transform: uppercase; margin-bottom: 25px; }
        .footer-links a { color: var(--text-muted); text-decoration: none; display: block; margin-bottom: 10px; transition: 0.3s; }
        .footer-links a:hover { color: var(--brand); padding-left: 5px; }
        .contact-list li { margin-bottom: 15px; color: var(--text-muted); display: flex; align-items: flex-start; gap: 10px; }
        .contact-list i { color: var(--brand); font-size: 1.2rem; }

        @media (max-width: 991px) {
            .hero-title { font-size: 2.5rem; }
            .search-bar { margin-top: 20px; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <?php if($logo_path): ?>
                    <img src="<?= $logo_path ?>" alt="<?= $firma_adi ?>">
                <?php else: ?>
                    <span><?= explode(' ', $firma_adi)[0] ?> <i>MOTORS</i></span>
                <?php endif; ?>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list text-white fs-1"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#anasayfa">Anasayfa</a></li>
                    <li class="nav-item"><a class="nav-link" href="#vitrin">Araç Vitrini</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kurumsal">Hakkımızda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#iletisim">İletişim</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <a href="https://wa.me/<?= $tel_link ?>" class="btn-brand d-none d-lg-block"><i class="bi bi-whatsapp me-2"></i> İletişime Geç</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Bölümü -->
    <section id="anasayfa" class="hero">
        <?php if(!empty($sliders)): ?>
        <div id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php foreach($sliders as $idx => $slide): ?>
                <div class="carousel-item <?= $idx == 0 ? 'active' : '' ?>">
                    <img src="<?= !empty($slide['image']) ? '/uploads/'.$slide['image'] : 'https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?auto=format&fit=crop&w=1920&q=80' ?>" alt="Oto Galeri">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php else: ?>
            <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1920&q=80" alt="Oto Galeri Hero" style="position:absolute; width:100%; height:100%; object-fit:cover; z-index:0;">
        <?php endif; ?>
        
        <div class="hero-content">
            <h1 class="hero-title"><?= htmlspecialchars($sliders[0]['title'] ?? $firma_adi) ?></h1>
            <p class="hero-subtitle"><?= htmlspecialchars($sliders[0]['desc'] ?? $slogan) ?></p>
            <a href="#vitrin" class="btn-brand px-5 py-3 fs-5">Tüm Araçları İncele</a>
        </div>
    </section>

    <!-- Arama / Filtre (UI Simülasyon) -->
    <div class="container">
        <div class="search-bar">
            <div class="row g-3">
                <div class="col-md-3">
                    <select class="form-select">
                        <option value="">Marka Seçin</option>
                        <option>Mercedes-Benz</option>
                        <option>BMW</option>
                        <option>Audi</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option value="">Kasa Tipi</option>
                        <option>Sedan</option>
                        <option>SUV</option>
                        <option>Spor</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Anahtar kelime...">
                </div>
                <div class="col-md-2">
                    <button class="btn-brand w-100 h-100 m-0"><i class="bi bi-search me-1"></i> Ara</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Araç Vitrini (Ürünler) -->
    <section id="vitrin" class="py-5 mt-5">
        <div class="container py-4">
            <h2 class="section-title">Araç Vitrini</h2>
            
            <div class="row g-4 mt-2">
                <?php if(!empty($cars)): foreach($cars as $car): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="car-card">
                        <div class="car-img-wrapper">
                            <span class="car-badge"><?= htmlspecialchars($car['category'] ?? 'Satılık') ?></span>
                            <?php if(!empty($car['image'])): ?>
                                <img src="/uploads/<?= $car['image'] ?>" class="car-img" alt="<?= htmlspecialchars($car['name']) ?>">
                            <?php else: ?>
                                <div class="bg-dark w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-car-front fs-1"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="car-body">
                            <div class="car-brand"><?= htmlspecialchars($car['category'] ?? 'Araç') ?></div>
                            <h3 class="car-name"><?= htmlspecialchars($car['name']) ?></h3>
                            
                            <!-- Araç Özellikleri (Simüle edilmiş veya Description'dan gelen) -->
                            <div class="car-specs">
                                <div class="spec-item"><i class="bi bi-calendar3"></i> 2023</div>
                                <div class="spec-item"><i class="bi bi-speedometer2"></i> 15.000 km</div>
                                <div class="spec-item"><i class="bi bi-fuel-pump"></i> Benzin</div>
                            </div>
                            
                            <p class="car-desc"><?= htmlspecialchars($car['desc']) ?></p>
                            
                            <div class="car-footer">
                                <div class="car-price">₺<?= htmlspecialchars($car['price'] ?? 'Fiyat Sorun') ?></div>
                                <a href="https://wa.me/<?= $tel_link ?>?text=Merhaba, <?= urlencode($car['name']) ?> aracı için bilgi almak istiyorum." target="_blank" class="btn-brand" style="padding: 8px 15px; font-size: 0.8rem;">Bilgi Al</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-car-front text-muted" style="font-size: 4rem; opacity: 0.5;"></i>
                    <h4 class="mt-3 text-muted">Şu an vitrinde araç bulunmuyor.</h4>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Kurumsal & Hizmetler -->
    <section id="kurumsal" class="py-5" style="background: rgba(255,255,255,0.02);">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title">Hakkımızda</h2>
                    <p class="lead" style="color: var(--brand); font-weight: 600;"><?= $slogan ?></p>
                    <div style="color: var(--text-muted); line-height: 1.8;">
                        <?= nl2br($about_us ?: 'Firma bilgilerinizi yönetim panelinden doldurunuz. Müşterilerinize güven veren bir metin eklemek satışlarınızı artıracaktır.') ?>
                    </div>
                    
                    <?php if(!empty($services)): ?>
                    <div class="row g-4 mt-3">
                        <?php foreach(array_slice($services, 0, 2) as $srv): ?>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-3">
                                <i class="bi <?= htmlspecialchars($srv['icon']) ?> fs-3" style="color: var(--brand);"></i>
                                <div>
                                    <h6 class="fw-bold text-white mb-1"><?= htmlspecialchars($srv['title']) ?></h6>
                                    <p class="small text-muted m-0"><?= htmlspecialchars($srv['desc']) ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1560958089-b8a1929cea89?auto=format&fit=crop&w=800&q=80" alt="Showroom" class="img-fluid rounded" style="border: 1px solid rgba(255,255,255,0.1);">
                        <div class="position-absolute bottom-0 start-0 translate-middle-x bg-brand p-4 rounded text-center d-none d-md-block" style="background: var(--brand); box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                            <h3 class="fw-bold text-white m-0">%100</h3>
                            <span class="text-white-50 fw-bold small text-uppercase">Güvenli Ticaret</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Markalar -->
    <?php if(!empty($brands)): ?>
    <section class="py-5">
        <div class="container py-4">
            <h6 class="text-center text-muted fw-bold text-uppercase mb-5 letter-spacing-1">Alım Satımını Yaptığımız Markalar</h6>
            <div class="row g-4 justify-content-center">
                <?php foreach($brands as $brand): ?>
                <div class="col-md-2 col-4">
                    <div class="brand-logo-box">
                        <?php if(!empty($brand['image'])): ?>
                            <img src="/uploads/<?= htmlspecialchars($brand['image']) ?>" alt="<?= htmlspecialchars($brand['name']) ?>" class="img-fluid">
                        <?php else: ?>
                            <span class="fw-bold text-muted"><?= htmlspecialchars($brand['name']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- İletişim Footer -->
    <footer id="iletisim">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <?php if($logo_path): ?>
                        <img src="<?= $logo_path ?>" alt="<?= $firma_adi ?>" style="max-height: 50px; margin-bottom: 20px;">
                    <?php else: ?>
                        <h4 class="text-white fw-bold mb-4 text-uppercase"><?= explode(' ', $firma_adi)[0] ?> <span style="color: var(--brand);">MOTORS</span></h4>
                    <?php endif; ?>
                    <p class="text-muted" style="line-height: 1.8;"><?= mb_strimwidth($about_us, 0, 150, "...") ?></p>
                </div>
                
                <div class="col-lg-4 footer-links">
                    <h5 class="footer-heading">Hızlı Erişim</h5>
                    <a href="#anasayfa">Anasayfa</a>
                    <a href="#vitrin">Araç Vitrini</a>
                    <a href="#kurumsal">Kurumsal Bilgiler</a>
                    <a href="https://wa.me/<?= $tel_link ?>">Hemen Satın Al</a>
                </div>
                
                <div class="col-lg-4">
                    <h5 class="footer-heading">İletişim Bilgileri</h5>
                    <ul class="list-unstyled contact-list m-0">
                        <li><i class="bi bi-geo-alt"></i> <span><?= $adres ?: 'Adres bilgisi eklenmedi.' ?></span></li>
                        <li><i class="bi bi-telephone"></i> <a href="tel:<?= $tel_link ?>" class="text-muted text-decoration-none"><?= $telefon ?: 'Telefon eklenmedi.' ?></a></li>
                        <li><i class="bi bi-envelope"></i> <a href="mailto:<?= $email ?>" class="text-muted text-decoration-none"><?= $email ?: 'E-posta eklenmedi.' ?></a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-top mt-5 pt-4 d-flex justify-content-between align-items-center" style="border-color: rgba(255,255,255,0.05) !important;">
                <p class="text-muted small m-0">&copy; <?= date('Y') ?> <?= $firma_adi ?>. Tüm hakları saklıdır.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-muted"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-muted"><i class="bi bi-facebook"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>