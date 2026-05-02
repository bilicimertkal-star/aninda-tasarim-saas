<?php
/*
 * Anında Tasarım - Premium SaaS Satış ve Tanıtım Sayfası (Vitrin)
 * Mertkal BİLİCİ tarafından geliştirildi
 */
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnındaTasarım | Saniyeler İçinde Web Sitenizi Kurun</title>
    <meta name="description" content="Yapay zeka destekli, kodlama gerektirmeyen web site mimarisi. İşletmenizi saniyeler içinde dijitale taşıyın.">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        :root { --primary: #3b82f6; --dark: #0f172a; --light-bg: #f8fafc; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--light-bg); color: #334155; overflow-x: hidden; scroll-behavior: smooth; }
        
        /* Navbar Glassmorphism */
        .navbar { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border-bottom: 1px solid rgba(0,0,0,0.05); transition: 0.3s; }
        .navbar.scrolled { box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 900; color: var(--dark); font-size: 1.5rem; letter-spacing: -0.5px; }
        .navbar-brand span { color: var(--primary); }
        
        .nav-link { font-weight: 600; color: var(--dark); transition: 0.3s; margin: 0 5px; }
        .nav-link:hover { color: var(--primary); }

        .btn-brand { background: var(--primary); color: #fff; border-radius: 50px; font-weight: 700; padding: 12px 28px; transition: 0.3s; border: none; box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3); }
        .btn-brand:hover { background: #2563eb; transform: translateY(-2px); color: #fff; box-shadow: 0 15px 25px rgba(59, 130, 246, 0.4); }
        
        .btn-outline-dark { border-radius: 50px; font-weight: 700; padding: 12px 28px; border: 2px solid #e2e8f0; transition: 0.3s; }
        .btn-outline-dark:hover { background: var(--dark); border-color: var(--dark); color: #fff; }

        /* Hero Section */
        .hero { min-height: 90vh; display: flex; align-items: center; position: relative; padding-top: 80px; overflow: hidden; }
        .hero-bg-blob { position: absolute; width: 600px; height: 600px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-radius: 50%; filter: blur(80px); top: -100px; right: -100px; z-index: -1; animation: pulse 6s infinite alternate; }
        @keyframes pulse { 0% { transform: scale(1); } 100% { transform: scale(1.1); } }
        
        .hero h1 { font-size: clamp(3rem, 5vw, 4.5rem); font-weight: 900; line-height: 1.1; letter-spacing: -2px; color: var(--dark); margin-bottom: 20px; animation: fadeInUp 0.8s ease; }
        .hero p { font-size: 1.25rem; color: #64748b; line-height: 1.6; margin-bottom: 40px; max-width: 600px; animation: fadeInUp 1s ease; }
        .hero .hero-actions { animation: fadeInUp 1.2s ease; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        /* Floating Interface Mockup */
        .hero-mockup { position: relative; z-index: 2; border-radius: 24px; box-shadow: 0 30px 60px rgba(0,0,0,0.1); border: 1px solid #fff; animation: float 5s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }

        /* Features Bento Grid */
        .bento-card { background: #fff; border-radius: 24px; padding: 40px; border: 1px solid #f1f5f9; box-shadow: 0 10px 30px rgba(0,0,0,0.02); transition: 0.4s; height: 100%; }
        .bento-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.06); border-color: #e2e8f0; }
        .icon-box { width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 24px; transition: 0.3s; }
        .bento-card:hover .icon-box { transform: scale(1.1); }
        
        /* Ribbon */
        .trusted-ribbon { border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; background: #fff; padding: 30px 0; }
        
        footer { background: var(--dark); color: #94a3b8; padding: 80px 0 30px; }
        footer .navbar-brand { color: #fff; }
        footer a { color: #94a3b8; text-decoration: none; transition: 0.2s; }
        footer a:hover { color: #fff; }

        /* Scroll Reveal */
        .reveal { opacity: 0; transform: translateY(50px); transition: all 0.8s ease; }
        .reveal.active { opacity: 1; transform: translateY(0); }

        @media (max-width: 991px) {
            .hero { text-align: center; padding-top: 60px; min-height: auto; padding-bottom: 60px; }
            .hero p { margin: 0 auto 30px auto; }
            .hero-mockup { margin-top: 50px; }
            .navbar-collapse { background: #fff; padding: 20px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); position: absolute; top: 100%; left: 10px; right: 10px; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top py-3" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="/">Anında<span>Tasarım</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list fs-1"></i>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-2">
                    <li class="nav-item"><a class="nav-link" href="#ozellikler">Özellikler</a></li>
                    <li class="nav-item"><a class="nav-link" href="views/pricing.php">Fiyatlandırma</a></li>
                    <li class="nav-item ms-lg-3"><a class="btn btn-outline-dark w-100 mb-2 mb-lg-0" href="views/login.php">Müşteri Girişi</a></li>
                    <li class="nav-item"><a class="btn btn-brand w-100" href="views/wizard.php">Ücretsiz Başla <i class="bi bi-arrow-right"></i></a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-bg-blob"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-4 fw-bold border border-primary border-opacity-25 shadow-sm">
                        ✨ Yeni Nesil Web & SaaS Altyapısı
                    </div>
                    <h1>İşletmenizi Saniyeler İçinde Dijitale Taşıyın.</h1>
                    <p>Sunucu, domain veya ajans maliyetleriyle uğraşmayın. Yapay zeka destekli sihirbazımızla sektörünüze uygun sitenizi bugün kurun, anında yayına alın.</p>
                    
                    <div class="hero-actions d-flex flex-column flex-sm-row gap-3 justify-content-lg-start justify-content-center">
                        <a href="views/wizard.php" class="btn btn-brand" style="padding: 16px 36px; font-size: 1.1rem;">Sitenizi Hemen Oluşturun</a>
                        <a href="#ozellikler" class="btn btn-outline-dark" style="padding: 16px 36px; font-size: 1.1rem;"><i class="bi bi-play-circle me-2"></i>Nasıl Çalışır?</a>
                    </div>
                    
                    <div class="hero-actions d-flex align-items-center gap-4 mt-5 text-muted small fw-bold justify-content-lg-start justify-content-center">
                        <span><i class="bi bi-check-circle-fill text-success fs-5 me-1 align-middle"></i> Kredi Kartı Gerekmez</span>
                        <span><i class="bi bi-check-circle-fill text-success fs-5 me-1 align-middle"></i> İptal Özgürlüğü</span>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block text-end">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Platform Arayüzü" class="img-fluid hero-mockup object-fit-cover w-100" style="height: 500px;">
                </div>
            </div>
        </div>
    </section>

    <div class="trusted-ribbon text-center reveal">
        <div class="container">
            <p class="text-muted fw-bold mb-4 text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Platformumuzun Sunduğu Ayrıcalıklar</p>
            <div class="row g-4 text-dark font-monospace fw-bold fs-5">
                <div class="col-md-3 col-6"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Saniyesinde Kurulum</div>
                <div class="col-md-3 col-6"><i class="bi bi-shield-lock-fill text-success me-2"></i>Ücretsiz SSL</div>
                <div class="col-md-3 col-6"><i class="bi bi-phone-fill text-primary me-2"></i>%100 Mobil Uyumlu</div>
                <div class="col-md-3 col-6"><i class="bi bi-robot me-2" style="color: #8b5cf6;"></i>Yapay Zeka Destekli</div>
            </div>
        </div>
    </div>

    <section id="ozellikler" class="py-5 my-5">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="fw-bold text-dark" style="font-size: 2.5rem; letter-spacing: -1px;">Güçlü Bir İşletme İçin Gereken Her Şey</h2>
                <p class="text-muted fs-5">Sadece bir web sitesi değil, eksiksiz bir dijital yönetim paneli sunuyoruz.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 reveal">
                    <div class="bento-card">
                        <div class="icon-box bg-primary bg-opacity-10 text-primary"><i class="bi bi-palette"></i></div>
                        <h4 class="fw-bold">Premium Şablonlar</h4>
                        <p class="text-muted mb-0">Sektörünüze özel hazırlanmış (Kurumsal, E-Ticaret, QR Menü vb.) profesyonel tasarımları tek tıkla sitenize uygulayın.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 reveal" style="transition-delay: 0.1s;">
                    <div class="bento-card">
                        <div class="icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-calendar-week"></i></div>
                        <h4 class="fw-bold">Online Randevu Sistemi</h4>
                        <p class="text-muted mb-0">Müşterilerinizin siteniz üzerinden 7/24 randevu oluşturmasını sağlayın. Randevularınızı gelişmiş panelden yönetin.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 reveal" style="transition-delay: 0.2s;">
                    <div class="bento-card">
                        <div class="icon-box bg-warning bg-opacity-10 text-warning"><i class="bi bi-qr-code-scan"></i></div>
                        <h4 class="fw-bold">Dinamik QR Menü</h4>
                        <p class="text-muted mb-0">Kafeler ve restoranlar için özel tasarlanmış QR menü modülü ile ürünlerinizi ve fiyatlarınızı saniyeler içinde güncelleyin.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 reveal">
                    <div class="bento-card">
                        <div class="icon-box text-dark" style="background: #e2e8f0;"><i class="bi bi-globe2"></i></div>
                        <h4 class="fw-bold">Özel Alan Adı (Domain)</h4>
                        <p class="text-muted mb-0">Pro pakete geçerek kendi "www.firmaniz.com" alan adınızı sitenize bağlayın ve tamamen kurumsal görünün.</p>
                    </div>
                </div>
                <div class="col-lg-8 col-md-12 reveal" style="transition-delay: 0.1s;">
                    <div class="bento-card" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #fff;">
                        <div class="row align-items-center h-100">
                            <div class="col-md-7">
                                <div class="badge bg-white text-dark mb-3 px-3 py-2 rounded-pill fw-bold"><i class="bi bi-stars text-warning me-1"></i> Yeni Özellik</div>
                                <h3 class="fw-bold mb-3">AI Metin Asistanı ile İçerik Üretin</h3>
                                <p class="text-white-50 mb-0">Sitenize ne yazacağınızı düşünmeyin. Sadece şirket adınızı girin, Yapay Zeka sizin için Hakkımızda metnini ve SEO uyumlu sloganları saniyeler içinde oluştursun.</p>
                            </div>
                            <div class="col-md-5 text-center mt-4 mt-md-0">
                                <i class="bi bi-robot" style="font-size: 7rem; opacity: 0.8; color: #8b5cf6; filter: drop-shadow(0 0 20px rgba(139, 92, 246, 0.4));"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-primary text-white text-center position-relative overflow-hidden reveal">
        <div class="container position-relative z-2 py-5 my-md-5">
            <h2 class="display-5 fw-bold mb-4">Dijitalde Yerinizi Alma Vakti Geldi</h2>
            <p class="fs-5 text-white-50 mb-5 mx-auto" style="max-width: 600px;">Hemen kaydolun ve işletmenizi büyütmeye başlayın. Herhangi bir kredi kartı veya taahhüt gerekmez.</p>
            <a href="views/wizard.php" class="btn btn-light text-primary btn-lg fw-bold rounded-pill px-5 py-3 shadow-lg" style="font-size: 1.2rem;">Şimdi Ücretsiz Başla <i class="bi bi-magic ms-2"></i></a>
        </div>
        <!-- BG Elements -->
        <div style="position: absolute; top: -50%; left: -10%; width: 400px; height: 400px; background: rgba(255,255,255,0.1); border-radius: 50%; filter: blur(50px);"></div>
        <div style="position: absolute; bottom: -50%; right: -10%; width: 500px; height: 500px; background: rgba(0,0,0,0.1); border-radius: 50%; filter: blur(60px);"></div>
    </section>

    <footer>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 pe-lg-5">
                    <a class="navbar-brand text-white fs-3 d-block mb-4 fw-bold text-decoration-none" href="/">Anında<span class="text-primary">Tasarım</span></a>
                    <p style="line-height: 1.8;">Türkiye'nin en yenilikçi ve hızlı SaaS tabanlı web site oluşturma platformu. Geleceği kodlamadan inşa edin.</p>
                </div>
                <div class="col-lg-2 col-6">
                    <h5 class="text-white mb-4 fw-bold">Platform</h5>
                    <ul class="list-unstyled d-flex flex-column gap-3">
                        <li><a href="#ozellikler">Özellikler</a></li>
                        <li><a href="views/pricing.php">Paketler & Fiyatlar</a></li>
                        <li><a href="views/wizard.php">Siteni Kur</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6">
                    <h5 class="text-white mb-4 fw-bold">Destek</h5>
                    <ul class="list-unstyled d-flex flex-column gap-3">
                        <li><a href="views/login.php">Müşteri Girişi</a></li>
                        <li><a href="#">S.S.S</a></li>
                        <li><a href="#">İletişim</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5 class="text-white mb-4 fw-bold">Kurumsal</h5>
                    <ul class="list-unstyled d-flex flex-column gap-3">
                        <li><a href="#">Hakkımızda</a></li>
                        <li><a href="#">Kullanım Sözleşmesi</a></li>
                        <li><a href="#">Gizlilik ve KVKK</a></li>
                    </ul>
                </div>
            </div>
            <hr class="mt-5 mb-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="d-flex flex-md-row flex-column justify-content-between align-items-center small">
                <p class="mb-0">&copy; <?= date('Y') ?> AnındaTasarım - Tüm Hakları Saklıdır.</p>
                <p class="mb-0 mt-2 mt-md-0 fw-medium">Geliştirici: Mertkal BİLİCİ</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar Scroll Etkisi
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.getElementById('mainNav').classList.add('scrolled');
            } else {
                document.getElementById('mainNav').classList.remove('scrolled');
            }
        });

        // Reveal Animasyonu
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
</body>
</html>