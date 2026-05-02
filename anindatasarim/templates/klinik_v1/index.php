<?php
/*
 * Anında Tasarım - Premium Doktor & Klinik Şablonu V1
 * Mertkal BİLİCİ tarafından geliştirildi
 */

$firma_adi = htmlspecialchars($page_data['company_name'] ?? 'Özel Klinik');
$logo_path = (!empty($page_data['logo'])) ? '/uploads/' . $page_data['logo'] : '';
$telefon = htmlspecialchars($page_data['phone'] ?? '');
$email = htmlspecialchars($page_data['email'] ?? '');
$adres = htmlspecialchars($page_data['address'] ?? '');
$tel_link = preg_replace('/[^0-9\+]/', '', $telefon);

$slogan = htmlspecialchars($page_data['slogan'] ?? 'Sağlığınız ve Güzelliğiniz İçin Uzman Dokunuş');
$brand_color = $page_data['brand_color'] ?? '#0284c7'; // Güven veren klinik mavisi
$about_us = htmlspecialchars($page_data['about_us'] ?? '');

$sliders = $page_data['sliders'] ?? [];
$services = $page_data['services'] ?? [];
$gallery = $page_data['products'] ?? []; // Öncesi-Sonrası veya Tedaviler için
$testimonials = $page_data['testimonials'] ?? [];

$seo_title = htmlspecialchars($page_data['seo_title'] ?? $firma_adi . ' | Sağlık ve Estetik');
$is_appt_active = !empty($page_data['appt_enabled']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $seo_title ?></title>
    
    <?php if(!empty($page_data['google_analytics'])) echo $page_data['google_analytics']; ?>
    <?php if(!empty($page_data['meta_pixel'])) echo $page_data['meta_pixel']; ?>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        :root { --brand: <?= $brand_color ?>; --brand-light: <?= $brand_color ?>15; --text-dark: #1e293b; --text-muted: #64748b; }
        body { font-family: 'Outfit', sans-serif; color: var(--text-dark); background-color: #f8fafc; overflow-x: hidden; }
        h1, h2, h3, .serif { font-family: 'Cormorant Garamond', serif; }
        
        .navbar { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); padding: 15px 0; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
        .navbar-brand { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; font-weight: 700; color: var(--brand); }
        .nav-link { font-weight: 500; color: var(--text-dark); margin: 0 10px; transition: 0.3s; }
        .nav-link:hover { color: var(--brand); }
        
        .btn-brand { background: var(--brand); color: #fff; border-radius: 50px; padding: 12px 30px; font-weight: 600; border: none; transition: 0.3s; box-shadow: 0 10px 20px var(--brand-light); }
        .btn-brand:hover { background: #0f172a; color: #fff; transform: translateY(-2px); }

        .hero { position: relative; padding: 150px 0 100px; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); overflow: hidden; }
        .hero::after { content: ''; position: absolute; right: -10%; top: -10%; width: 500px; height: 500px; background: var(--brand); opacity: 0.05; border-radius: 50%; filter: blur(50px); }
        .hero-title { font-size: 4rem; font-weight: 700; color: var(--text-dark); line-height: 1.1; margin-bottom: 20px; }
        
        .service-card { background: #fff; padding: 40px 30px; border-radius: 20px; text-align: center; transition: 0.3s; box-shadow: 0 10px 30px rgba(0,0,0,0.02); height: 100%; border: 1px solid #f1f5f9; }
        .service-card:hover { transform: translateY(-10px); border-color: var(--brand); box-shadow: 0 20px 40px var(--brand-light); }
        .service-icon { width: 80px; height: 80px; border-radius: 50%; background: var(--brand-light); color: var(--brand); display: inline-flex; align-items: center; justify-content: center; font-size: 2rem; margin-bottom: 20px; }

        .gallery-card { border-radius: 20px; overflow: hidden; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .gallery-img { width: 100%; height: 350px; object-fit: cover; transition: 0.5s; }
        .gallery-card:hover .gallery-img { transform: scale(1.05); }
        .gallery-overlay { position: absolute; bottom: 0; left: 0; width: 100%; padding: 30px 20px 20px; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); color: #fff; }
        
        .testimonial-box { background: #fff; padding: 40px; border-radius: 20px; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .testimonial-box::before { content: '\F4B4'; font-family: 'bootstrap-icons'; position: absolute; top: 20px; right: 30px; font-size: 3rem; color: var(--brand-light); }

        footer { background: #0f172a; color: #94a3b8; padding: 80px 0 30px; }
        .footer-title { color: #fff; font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; margin-bottom: 25px; }

        @media (max-width: 991px) { .hero-title { font-size: 2.5rem; } .hero { text-align: center; } }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <?php if($logo_path): ?> <img src="<?= $logo_path ?>" alt="<?= $firma_adi ?>" style="max-height:45px;">
                <?php else: ?> <i class="bi bi-heart-pulse-fill me-2"></i> <?= $firma_adi ?> <?php endif; ?>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list fs-1 text-dark"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#anasayfa">Anasayfa</a></li>
                    <li class="nav-item"><a class="nav-link" href="#hakkimizda">Klinik</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tedaviler">Tedaviler</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galeri">Öncesi/Sonrası</a></li>
                </ul>
                <a href="#randevu" class="btn-brand d-none d-lg-block">Randevu Al</a>
            </div>
        </div>
    </nav>

    <section id="anasayfa" class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1 class="hero-title"><?= htmlspecialchars($sliders[0]['title'] ?? $slogan) ?></h1>
                    <p class="lead text-muted mb-5"><?= htmlspecialchars($sliders[0]['desc'] ?? 'Alanında uzman kadromuz ve modern tıbbi donanımımızla sağlığınız ve güzelliğiniz için buradayız.') ?></p>
                    <div class="d-flex gap-3 flex-wrap justify-content-center justify-content-lg-start">
                        <a href="#randevu" class="btn-brand"><i class="bi bi-calendar-check me-2"></i> Randevu Alın</a>
                        <a href="https://wa.me/<?= $tel_link ?>" target="_blank" class="btn-brand" style="background: #25D366;"><i class="bi bi-whatsapp me-2"></i> WhatsApp İletişim</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="<?= !empty($sliders[0]['image']) ? '/uploads/'.$sliders[0]['image'] : 'https://images.unsplash.com/photo-1638202993928-7267aad84c31?auto=format&fit=crop&w=800&q=80' ?>" class="img-fluid rounded-4 shadow-lg" alt="Klinik Görseli">
                </div>
            </div>
        </div>
    </section>

    <!-- Hakkımızda -->
    <section id="hakkimizda" class="py-5 my-5">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=600&q=80" class="img-fluid rounded-4" alt="Doktor">
                        <div class="position-absolute bottom-0 end-0 bg-white p-4 rounded-4 shadow-lg translate-middle-x mb-n4 d-none d-md-block">
                            <h3 class="serif text-brand fw-bold m-0">15+ Yıl</h3>
                            <span class="text-muted small fw-medium">Tıbbi Tecrübe</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 ps-lg-5">
                    <span class="text-uppercase fw-bold letter-spacing-1" style="color: var(--brand);">Hakkımızda</span>
                    <h2 class="serif display-5 fw-bold mb-4 mt-2">Neden Bizi Tercih Etmelisiniz?</h2>
                    <p class="text-muted fs-5 mb-4" style="line-height: 1.8;">
                        <?= nl2br($about_us ?: 'Kliniğimiz, en güncel tıbbi teknolojileri ve etik değerleri bir araya getirerek hastalarına en iyi hizmeti sunmayı amaçlamaktadır.') ?>
                    </p>
                    <ul class="list-unstyled row g-3 fw-medium">
                        <li class="col-sm-6"><i class="bi bi-check2-circle text-brand fs-5 me-2" style="color: var(--brand);"></i> Uzman Hekim Kadrosu</li>
                        <li class="col-sm-6"><i class="bi bi-check2-circle text-brand fs-5 me-2" style="color: var(--brand);"></i> Steril & Modern Ortam</li>
                        <li class="col-sm-6"><i class="bi bi-check2-circle text-brand fs-5 me-2" style="color: var(--brand);"></i> Kişiye Özel Tedavi</li>
                        <li class="col-sm-6"><i class="bi bi-check2-circle text-brand fs-5 me-2" style="color: var(--brand);"></i> 7/24 Sonrası Destek</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Tedaviler (Hizmetler) -->
    <?php if(!empty($services)): ?>
    <section id="tedaviler" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="text-uppercase fw-bold letter-spacing-1" style="color: var(--brand);">Uzmanlık Alanlarımız</span>
                <h2 class="serif display-5 fw-bold mt-2">Tedaviler & Hizmetler</h2>
            </div>
            <div class="row g-4">
                <?php foreach($services as $srv): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon"><i class="bi <?= htmlspecialchars($srv['icon']) ?>"></i></div>
                        <h4 class="serif fw-bold mb-3"><?= htmlspecialchars($srv['title']) ?></h4>
                        <p class="text-muted m-0"><?= htmlspecialchars($srv['desc']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Öncesi Sonrası Galeri (Ürünler) -->
    <?php if(!empty($gallery)): ?>
    <section id="galeri" class="py-5" style="background: #f8fafc;">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="serif display-5 fw-bold">Kliniğimizden Kareler</h2>
                <p class="text-muted">Tedavi süreçleri ve estetik sonuçlarımız.</p>
            </div>
            <div class="row g-4">
                <?php foreach($gallery as $item): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-card">
                        <?php if(!empty($item['image'])): ?>
                            <img src="/uploads/<?= htmlspecialchars($item['image']) ?>" class="gallery-img" alt="<?= htmlspecialchars($item['name']) ?>">
                        <?php else: ?>
                            <div class="bg-dark text-white d-flex align-items-center justify-content-center gallery-img"><i class="bi bi-image fs-1"></i></div>
                        <?php endif; ?>
                        <div class="gallery-overlay">
                            <span class="badge bg-primary mb-2"><?= htmlspecialchars($item['category'] ?? 'Tedavi') ?></span>
                            <h4 class="serif fw-bold m-0"><?= htmlspecialchars($item['name']) ?></h4>
                            <p class="small text-white-50 m-0 mt-1"><?= htmlspecialchars($item['desc']) ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Randevu & İletişim -->
    <section id="randevu" class="py-5 bg-white">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h2 class="serif display-5 fw-bold mb-4">Hemen Randevu Oluşturun</h2>
                    <p class="text-muted mb-5">Size uygun tarihi seçerek randevunuzu anında oluşturabilirsiniz. Ekibimiz onay için size geri dönüş yapacaktır.</p>
                    
                    <div class="d-flex align-items-center gap-4 mb-4">
                        <div class="bg-light p-3 rounded-circle text-brand fs-3" style="color: var(--brand);"><i class="bi bi-telephone-fill"></i></div>
                        <div>
                            <h6 class="fw-bold m-0 text-dark">Bizi Arayın</h6>
                            <a href="tel:<?= $tel_link ?>" class="text-muted text-decoration-none fs-5"><?= $telefon ?></a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-4">
                        <div class="bg-light p-3 rounded-circle text-brand fs-3" style="color: var(--brand);"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <h6 class="fw-bold m-0 text-dark">Adresimiz</h6>
                            <span class="text-muted"><?= $adres ?: 'Adres bilgisi eklenmedi.' ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="bg-light p-4 p-md-5 rounded-4 shadow-sm border border-white">
                        <h4 class="serif fw-bold mb-4">Randevu Formu</h4>
                        <form action="<?= $is_appt_active ? '/api_appointment.php' : '/api_message.php' ?>" method="POST">
                            <input type="hidden" name="page_id" value="<?= $current_page_id ?? 0 ?>">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Adınız Soyadınız" required></div>
                                <div class="col-md-6"><input type="text" name="phone" class="form-control" placeholder="Telefon Numaranız" required></div>
                            </div>
                            <?php if($is_appt_active): ?>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6"><input type="date" name="date" class="form-control" required></div>
                                    <div class="col-md-6"><input type="time" name="time" class="form-control" required></div>
                                </div>
                            <?php else: ?>
                                <textarea name="message" class="form-control mb-3" rows="4" placeholder="Şikayetiniz veya mesajınız..." required></textarea>
                            <?php endif; ?>
                            <button type="submit" class="btn-brand w-100 mt-2">Randevu Talebini Gönder</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <h3 class="serif fw-bold text-white mb-4"><?= $firma_adi ?></h3>
            <p class="text-muted mb-4 max-w-75 mx-auto">Sağlıklı bir gelecek, uzman ellerde başlar.</p>
            <div class="d-flex justify-content-center gap-3 mb-4">
                <a href="#" class="text-white opacity-50"><i class="bi bi-instagram fs-4"></i></a>
                <a href="#" class="text-white opacity-50"><i class="bi bi-facebook fs-4"></i></a>
            </div>
            <hr class="border-secondary opacity-25">
            <p class="small text-muted m-0">&copy; <?= date('Y') ?> <?= $firma_adi ?>. Tüm hakları saklıdır. Altyapı: AnındaTasarım</p>
        </div>
    </footer>

    <?php if(!empty($page_data['custom_widget'])) echo $page_data['custom_widget']; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>