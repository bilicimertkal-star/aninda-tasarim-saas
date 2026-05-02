<?php
/*
 * Anında Tasarım - Premium Emlak & Gayrimenkul Şablonu V1
 * Mertkal BİLİCİ tarafından geliştirildi
 */

$firma_adi = htmlspecialchars($page_data['company_name'] ?? 'Premium Emlak');
$logo_path = (!empty($page_data['logo'])) ? '/uploads/' . $page_data['logo'] : '';
$telefon = htmlspecialchars($page_data['phone'] ?? '');
$email = htmlspecialchars($page_data['email'] ?? '');
$adres = htmlspecialchars($page_data['address'] ?? '');
$tel_link = preg_replace('/[^0-9\+]/', '', $telefon);

$slogan = htmlspecialchars($page_data['slogan'] ?? 'Hayalinizdeki Eve Açılan Kapı');
$brand_color = $page_data['brand_color'] ?? '#b45309'; // Emlak için güven veren altın/amber
$about_us = htmlspecialchars($page_data['about_us'] ?? '');

$sliders = $page_data['sliders'] ?? [];
$properties = $page_data['products'] ?? []; // Emlak ilanları
$services = $page_data['services'] ?? [];

$seo_title = htmlspecialchars($page_data['seo_title'] ?? $firma_adi . ' | Lüks Konut ve Gayrimenkul');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $seo_title ?></title>
    
    <?php if(!empty($page_data['google_analytics'])) echo $page_data['google_analytics']; ?>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        :root { --brand: <?= $brand_color ?>; --dark: #111827; }
        body { font-family: 'Montserrat', sans-serif; background: #f9fafb; color: #374151; }
        h1, h2, .serif { font-family: 'Playfair Display', serif; }
        
        /* Navbar */
        .navbar { background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.03); padding: 15px 0; }
        .navbar-brand img { max-height: 50px; }
        .navbar-brand span { font-weight: 800; color: var(--dark); font-size: 1.5rem; letter-spacing: -1px; }
        .nav-link { font-weight: 600; color: var(--dark); font-size: 0.9rem; text-transform: uppercase; margin: 0 10px; transition: 0.3s; }
        .nav-link:hover { color: var(--brand); }
        .btn-brand { background: var(--brand); color: #fff; padding: 12px 25px; font-weight: 600; border: none; border-radius: 4px; transition: 0.3s; }
        .btn-brand:hover { background: var(--dark); color: #fff; }

        /* Hero */
        .hero { position: relative; height: 85vh; min-height: 600px; display: flex; align-items: center; }
        .hero::before { content: ''; position: absolute; inset: 0; background: rgba(17, 24, 39, 0.6); z-index: 1; }
        .hero-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .hero-content { position: relative; z-index: 2; color: #fff; max-width: 800px; }
        .hero-title { font-size: 4.5rem; font-weight: 600; line-height: 1.1; margin-bottom: 20px; text-shadow: 0 4px 20px rgba(0,0,0,0.5); }
        
        /* Search Box */
        .search-wrapper { position: relative; z-index: 10; margin-top: -60px; }
        .search-box { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        
        /* Property Card */
        .property-card { background: #fff; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb; transition: 0.4s; height: 100%; display: flex; flex-direction: column; }
        .property-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); border-color: var(--brand); }
        .p-img-box { position: relative; height: 250px; overflow: hidden; }
        .p-img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .property-card:hover .p-img { transform: scale(1.1); }
        .p-badge { position: absolute; top: 15px; left: 15px; background: var(--brand); color: #fff; padding: 5px 15px; font-weight: 700; font-size: 0.8rem; z-index: 2; border-radius: 4px; }
        .p-body { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; }
        .p-price { font-size: 1.5rem; font-weight: 800; color: var(--brand); margin-bottom: 10px; }
        .p-title { font-weight: 700; font-size: 1.2rem; color: var(--dark); margin-bottom: 15px; line-height: 1.3; }
        .p-desc { font-size: 0.9rem; color: #6b7280; margin-bottom: 20px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        
        /* Footer */
        footer { background: var(--dark); color: #9ca3af; padding: 80px 0 30px; margin-top: 60px; }
        .f-title { color: #fff; font-weight: 700; margin-bottom: 25px; text-transform: uppercase; font-size: 1.1rem; }

        @media (max-width: 991px) { .hero-title { font-size: 2.8rem; } }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <?php if($logo_path): ?> <img src="<?= $logo_path ?>" alt="<?= $firma_adi ?>">
                <?php else: ?> <span><?= explode(' ', $firma_adi)[0] ?> <i style="color: var(--brand); font-style: normal;">EMLAK</i></span> <?php endif; ?>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><i class="bi bi-list fs-1 text-dark"></i></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#anasayfa">Anasayfa</a></li>
                    <li class="nav-item"><a class="nav-link" href="#ilanlar">İlanlarımız</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kurumsal">Hakkımızda</a></li>
                </ul>
                <a href="#iletisim" class="btn-brand text-decoration-none d-none d-lg-block">Danışmana Ulaş</a>
            </div>
        </div>
    </nav>

    <section id="anasayfa" class="hero">
        <img src="<?= !empty($sliders[0]['image']) ? '/uploads/'.$sliders[0]['image'] : 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1920&q=80' ?>" class="hero-img" alt="Emlak Hero">
        <div class="container hero-content">
            <h1 class="hero-title"><?= htmlspecialchars($sliders[0]['title'] ?? $slogan) ?></h1>
            <p class="fs-5 mb-5 opacity-75"><?= htmlspecialchars($sliders[0]['desc'] ?? 'Size en uygun yaşam alanını veya en karlı yatırımı bulmak için uzman kadromuzla yanınızdayız.') ?></p>
        </div>
    </section>

    <!-- Arama Simülasyonu -->
    <div class="container search-wrapper">
        <div class="search-box">
            <div class="row g-3">
                <div class="col-md-3">
                    <select class="form-select form-select-lg bg-light border-0"><option>Satılık</option><option>Kiralık</option></select>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-lg bg-light border-0"><option>Konut Tipi</option><option>Daire</option><option>Villa</option></select>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control form-control-lg bg-light border-0" placeholder="İl, İlçe veya İlan No...">
                </div>
                <div class="col-md-2">
                    <button class="btn-brand w-100 h-100 fs-5"><i class="bi bi-search"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- İlanlar (Ürünler) -->
    <section id="ilanlar" class="py-5 mt-5">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <h6 style="color: var(--brand); font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Öne Çıkanlar</h6>
                    <h2 class="serif fw-bold m-0" style="font-size: 2.5rem; color: var(--dark);">Güncel Portföyümüz</h2>
                </div>
            </div>
            
            <div class="row g-4">
                <?php if(!empty($properties)): foreach($properties as $prop): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="property-card">
                        <div class="p-img-box">
                            <span class="p-badge"><?= htmlspecialchars($prop['category'] ?? 'Satılık') ?></span>
                            <?php if(!empty($prop['image'])): ?>
                                <img src="/uploads/<?= htmlspecialchars($prop['image']) ?>" class="p-img" alt="<?= htmlspecialchars($prop['name']) ?>">
                            <?php else: ?>
                                <div class="bg-dark text-white w-100 h-100 d-flex align-items-center justify-content-center"><i class="bi bi-house fs-1"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="p-body">
                            <div class="p-price">₺<?= htmlspecialchars($prop['price'] ?? 'İletişime Geçin') ?></div>
                            <h3 class="p-title"><?= htmlspecialchars($prop['name']) ?></h3>
                            <p class="p-desc"><?= htmlspecialchars($prop['desc']) ?></p>
                            
                            <div class="mt-auto border-top pt-3 d-flex justify-content-between align-items-center">
                                <a href="https://wa.me/<?= $tel_link ?>?text=Merhaba, <?= urlencode($prop['name']) ?> ilanınız için detaylı bilgi alabilir miyim?" target="_blank" class="text-decoration-none fw-bold" style="color: var(--brand);">İlan Detayı <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-house-door text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                    <h5 class="mt-3 text-muted">Şu an aktif ilan bulunmuyor.</h5>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Hizmetler -->
    <?php if(!empty($services)): ?>
    <section class="py-5" style="background: var(--dark); color: #fff;">
        <div class="container py-5">
            <div class="row g-4 text-center">
                <?php foreach(array_slice($services, 0, 4) as $srv): ?>
                <div class="col-md-3 col-6">
                    <i class="bi <?= htmlspecialchars($srv['icon']) ?> mb-3 d-block" style="font-size: 3rem; color: var(--brand);"></i>
                    <h5 class="fw-bold"><?= htmlspecialchars($srv['title']) ?></h5>
                    <p class="small opacity-75"><?= htmlspecialchars($srv['desc']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer / İletişim -->
    <footer id="iletisim">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <h3 class="serif text-white mb-4"><?= $firma_adi ?></h3>
                    <p style="line-height: 1.8; margin-bottom: 20px;"><?= nl2br($about_us ?: 'Güvenilir gayrimenkul danışmanlığı.') ?></p>
                    <a href="https://wa.me/<?= $tel_link ?>" class="btn-brand text-decoration-none d-inline-block mt-3"><i class="bi bi-whatsapp me-2"></i> WhatsApp Danışma Hattı</a>
                </div>
                <div class="col-lg-3 offset-lg-1">
                    <h4 class="f-title">İletişim</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="bi bi-telephone text-white me-2"></i> <?= $telefon ?></li>
                        <li class="mb-3"><i class="bi bi-envelope text-white me-2"></i> <?= $email ?></li>
                        <li class="mb-3"><i class="bi bi-geo-alt text-white me-2"></i> <?= $adres ?></li>
                    </ul>
                </div>
            </div>
            <div class="border-top mt-5 pt-4 text-center text-muted small" style="border-color: rgba(255,255,255,0.1) !important;">
                &copy; <?= date('Y') ?> <?= $firma_adi ?>. Altyapı: AnındaTasarım
            </div>
        </div>
    </footer>

    <?php if(!empty($page_data['custom_widget'])) echo $page_data['custom_widget']; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>