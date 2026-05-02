<?php
/*
 * Anında Tasarım - Link-in-Bio (Sosyal Medya / Influencer) Şablonu V1
 * Mertkal BİLİCİ tarafından geliştirildi
 */

$firma_adi = htmlspecialchars($page_data['company_name'] ?? '@kullaniciadi');
$logo_path = (!empty($page_data['logo'])) ? '/uploads/' . $page_data['logo'] : '';
$slogan = htmlspecialchars($page_data['slogan'] ?? 'Tüm linklerim burada!');
$brand_color = $page_data['brand_color'] ?? '#8b5cf6'; // Mor tonu

$links = $page_data['services'] ?? []; // Servisleri link olarak kullanıyoruz (Title = Buton adı, Desc = URL)
$socials = $page_data['brands'] ?? []; // Markaları sosyal ikonlar olarak kullanabiliriz
$seo_title = htmlspecialchars($page_data['seo_title'] ?? $firma_adi . ' | Linklerim');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= $seo_title ?></title>
    
    <?php if(!empty($page_data['google_analytics'])) echo $page_data['google_analytics']; ?>
    <?php if(!empty($page_data['meta_pixel'])) echo $page_data['meta_pixel']; ?>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        :root { --brand: <?= $brand_color ?>; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, rgba(20,20,20,1) 0%, var(--brand) 200%); /* Karanlık / Marka Rengi gradienti */
            color: #fff;
            display: flex;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .bio-container {
            width: 100%;
            max-width: 480px; /* Sadece mobil görünüm odaklı */
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255,255,255,0.2);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin-bottom: 20px;
        }
        
        .profile-icon {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .profile-name { font-size: 1.5rem; font-weight: 800; margin-bottom: 8px; letter-spacing: -0.5px; }
        .profile-bio { font-size: 1rem; color: rgba(255,255,255,0.7); margin-bottom: 40px; font-weight: 400; line-height: 1.5; }

        .links-wrapper { width: 100%; display: flex; flex-direction: column; gap: 15px; margin-bottom: 40px; }
        
        .link-btn {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            padding: 18px 20px;
            border-radius: 16px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.05rem;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .link-btn:hover { background: rgba(255,255,255,0.2); transform: scale(1.02); }
        .link-btn i { position: absolute; left: 20px; font-size: 1.2rem; opacity: 0.8; }

        .social-row { display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; }
        .social-icon { color: #fff; font-size: 1.8rem; transition: 0.3s; opacity: 0.8; text-decoration: none; }
        .social-icon:hover { opacity: 1; transform: translateY(-3px); }

        .watermark { margin-top: auto; padding-top: 40px; font-size: 0.8rem; color: rgba(255,255,255,0.3); font-weight: 600; }
        .watermark a { color: rgba(255,255,255,0.5); text-decoration: none; }
    </style>
</head>
<body>

    <div class="bio-container">
        <!-- Profil -->
        <?php if($logo_path): ?>
            <img src="<?= $logo_path ?>" alt="<?= $firma_adi ?>" class="profile-img">
        <?php else: ?>
            <div class="profile-icon"><i class="bi bi-person-check-fill"></i></div>
        <?php endif; ?>
        
        <h1 class="profile-name"><?= $firma_adi ?></h1>
        <p class="profile-bio"><?= $slogan ?></p>

        <!-- Linkler (Hizmetler Modülünden Çekiliyor) -->
        <div class="links-wrapper">
            <?php if(!empty($links)): foreach($links as $link): 
                // Description alanını URL olarak kullanalım. Değilse boş yönlendir.
                $url = filter_var($link['desc'], FILTER_VALIDATE_URL) ? htmlspecialchars($link['desc']) : '#';
            ?>
                <a href="<?= $url ?>" target="_blank" class="link-btn">
                    <?php if(!empty($link['icon'])): ?><i class="bi <?= htmlspecialchars($link['icon']) ?>"></i><?php endif; ?>
                    <?= htmlspecialchars($link['title']) ?>
                </a>
            <?php endforeach; else: ?>
                <a href="#" class="link-btn">Örnek Bağlantı 1</a>
                <a href="#" class="link-btn">Örnek Bağlantı 2</a>
            <?php endif; ?>
        </div>

        <!-- Sosyal İkonlar (Markalar Modülünden Çekilebilir veya Sabit İletişim) -->
        <div class="social-row">
            <?php if(!empty($page_data['phone'])): ?>
                <a href="https://wa.me/<?= preg_replace('/[^0-9\+]/', '', $page_data['phone']) ?>" target="_blank" class="social-icon"><i class="bi bi-whatsapp"></i></a>
            <?php endif; ?>
            <?php if(!empty($page_data['email'])): ?>
                <a href="mailto:<?= htmlspecialchars($page_data['email']) ?>" class="social-icon"><i class="bi bi-envelope-at-fill"></i></a>
            <?php endif; ?>
            <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
            <a href="#" class="social-icon"><i class="bi bi-tiktok"></i></a>
            <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
        </div>

        <!-- Alt Bilgi -->
        <div class="watermark">
            Powered by <a href="https://anindatasarim.com.tr" target="_blank">AnındaTasarım</a>
        </div>
    </div>

    <?php if(!empty($page_data['custom_widget'])) echo $page_data['custom_widget']; ?>
</body>
</html>