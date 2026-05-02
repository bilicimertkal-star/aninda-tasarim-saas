<?php
/*
 * Anında Tasarım - Dinamik QR Menü Şablonu V2 (App-Like UI & Cart System)
 * Mertkal BİLİCİ tarafından geliştirildi
 */

$firma_adi = htmlspecialchars($page_data['company_name'] ?? 'Lezzet Durağı');
$logo_path = (!empty($page_data['logo'])) ? '/uploads/' . $page_data['logo'] : '';
$telefon = htmlspecialchars($page_data['phone'] ?? '');
$slogan = htmlspecialchars($page_data['slogan'] ?? 'En taze malzemeler, eşsiz lezzetler...');
$brand_color = $page_data['brand_color'] ?? '#ea580c'; // İştah açıcı turuncu tonu
$tel_link = preg_replace('/[^0-9\+]/', '', $telefon);

// PRO Özellikler (Admin panelindeki custom alanlardan veya varsayılan ayarlardan çekilebilir)
$wifi_name = $page_data['wifi_name'] ?? 'Misafir_Ag';
$wifi_pass = $page_data['wifi_pass'] ?? '12345678';
$is_pro = true; // Sistemin pro özelliklerini aktif etmek için

// URL'den Masa Numarasını Al (Örn: qr.site.com?masa=5)
$masa_no = htmlspecialchars($_GET['masa'] ?? '');
$masa_text = $masa_no ? "Masa: " . $masa_no : "Paket / Gel Al";

// Ürünleri Kategorilere Göre Grupla
$products = $page_data['products'] ?? [];
$categories = [];
foreach($products as $p) {
    $cat = !empty(trim($p['category'])) ? trim($p['category']) : 'Diğer';
    $categories[$cat][] = $p;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title><?= $firma_adi ?> | QR Menü</title>
    <meta name="theme-color" content="<?= $brand_color ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        :root {
            --brand: <?= $brand_color ?>;
            --brand-light: <?= $brand_color ?>15;
            --bg-main: #f8fafc;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --card-bg: #ffffff;
            --safe-bottom: env(safe-area-inset-bottom, 20px);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-dark);
            max-width: 500px; /* Sadece mobil uygulama hissi için */
            margin: 0 auto;
            position: relative;
            min-height: 100vh;
            background-image: url('data:image/svg+xml,%3Csvg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="%23e2e8f0" fill-opacity="0.4" fill-rule="evenodd"%3E%3Ccircle cx="3" cy="3" r="3"/%3E%3Cg%3E%3C/svg%3E');
            padding-bottom: calc(80px + var(--safe-bottom)); /* Bottom Bar Boşluğu */
            box-shadow: 0 0 50px rgba(0,0,0,0.1);
        }

        /* --- HEADER & RESTORAN BİLGİSİ --- */
        .app-header {
            background: #fff;
            padding: 20px 20px 15px;
            border-bottom-left-radius: 24px;
            border-bottom-right-radius: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            position: relative;
            z-index: 10;
        }
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .res-info { display: flex; align-items: center; gap: 12px; }
        .res-logo { width: 50px; height: 50px; border-radius: 12px; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .res-icon-logo { width: 50px; height: 50px; border-radius: 12px; background: var(--brand-light); color: var(--brand); display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .res-title { font-weight: 800; font-size: 1.1rem; line-height: 1.2; margin: 0; }
        .res-desc { font-size: 0.75rem; color: var(--text-muted); margin: 0; }
        
        .table-badge { background: var(--text-dark); color: #fff; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; gap: 5px; }

        /* ARAMA ÇUBUĞU */
        .search-bar { background: var(--bg-main); border-radius: 14px; padding: 12px 15px; display: flex; align-items: center; gap: 10px; margin-top: 15px; border: 1px solid transparent; transition: 0.3s; }
        .search-bar:focus-within { border-color: var(--brand); background: #fff; box-shadow: 0 0 0 4px var(--brand-light); }
        .search-bar input { border: none; background: transparent; width: 100%; outline: none; font-family: inherit; font-size: 0.9rem; font-weight: 500; }
        .search-bar i { color: var(--text-muted); }

        /* --- KATEGORİLER (YAPIŞKAN) --- */
        .category-wrapper { position: sticky; top: 0; background: rgba(248, 250, 252, 0.95); backdrop-filter: blur(10px); z-index: 99; padding: 15px 0 10px; border-bottom: 1px solid rgba(0,0,0,0.03); }
        .category-nav { display: flex; gap: 10px; padding: 0 20px; overflow-x: auto; scrollbar-width: none; }
        .category-nav::-webkit-scrollbar { display: none; }
        .cat-btn { background: #fff; color: var(--text-muted); border: 1px solid #e2e8f0; border-radius: 12px; padding: 8px 16px; font-weight: 700; font-size: 0.85rem; white-space: nowrap; transition: 0.3s; text-decoration: none; }
        .cat-btn.active { background: var(--brand); color: #fff; border-color: var(--brand); box-shadow: 0 4px 12px var(--brand-light); }

        /* --- ÜRÜN LİSTESİ --- */
        .menu-content { padding: 15px 20px; }
        .category-section { margin-bottom: 35px; scroll-margin-top: 80px; }
        .cat-title { font-weight: 900; font-size: 1.25rem; margin-bottom: 15px; color: var(--text-dark); display: flex; align-items: center; gap: 8px; }
        
        .product-card { background: #fff; border-radius: 16px; padding: 12px; margin-bottom: 15px; display: flex; gap: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); border: 1px solid rgba(0,0,0,0.02); }
        .product-img { width: 90px; height: 90px; border-radius: 12px; object-fit: cover; background: var(--bg-main); flex-shrink: 0; }
        .product-no-img { width: 90px; height: 90px; border-radius: 12px; background: var(--brand-light); color: var(--brand); display: flex; align-items: center; justify-content: center; font-size: 2rem; flex-shrink: 0; }
        
        .product-info { flex-grow: 1; display: flex; flex-direction: column; justify-content: center; }
        .p-name { font-weight: 800; font-size: 1rem; margin-bottom: 4px; line-height: 1.2; }
        .p-desc { font-size: 0.75rem; color: var(--text-muted); margin-bottom: 10px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4; }
        .p-bottom { display: flex; justify-content: space-between; align-items: center; margin-top: auto; }
        .p-price { font-weight: 900; font-size: 1.15rem; color: var(--brand); }
        
        .add-btn { background: var(--bg-main); color: var(--text-dark); width: 32px; height: 32px; border-radius: 8px; border: none; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; transition: 0.2s; cursor: pointer; }
        .add-btn:active { transform: scale(0.9); background: var(--brand); color: #fff; }

        /* --- APP BOTTOM TAB BAR --- */
        .bottom-nav { position: fixed; bottom: 0; left: 50%; transform: translateX(-50%); width: 100%; max-width: 500px; background: #fff; border-top-left-radius: 24px; border-top-right-radius: 24px; box-shadow: 0 -5px 20px rgba(0,0,0,0.05); display: flex; justify-content: space-around; padding: 15px 20px calc(15px + var(--safe-bottom)); z-index: 1000; }
        .nav-item { display: flex; flex-direction: column; align-items: center; gap: 4px; color: var(--text-muted); text-decoration: none; font-size: 0.7rem; font-weight: 700; transition: 0.3s; position: relative; border: none; background: transparent; cursor: pointer;}
        .nav-item i { font-size: 1.4rem; transition: 0.3s; }
        .nav-item.active { color: var(--brand); }
        .nav-item.active i { transform: translateY(-3px); }
        
        .cart-badge { position: absolute; top: -5px; right: -5px; background: #ef4444; color: #fff; font-size: 10px; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid #fff; opacity: 0; transition: 0.3s; }
        .cart-badge.show { opacity: 1; transform: scale(1.1); }

        /* --- MODALS (Sepet, Wi-Fi, Garson) --- */
        .app-modal { position: fixed; top: 0; left: 50%; transform: translateX(-50%); width: 100%; max-width: 500px; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; display: flex; flex-direction: column; justify-content: flex-end; opacity: 0; pointer-events: none; transition: 0.3s; }
        .app-modal.active { opacity: 1; pointer-events: auto; }
        
        .modal-content { background: #fff; border-top-left-radius: 24px; border-top-right-radius: 24px; padding: 25px 20px calc(20px + var(--safe-bottom)); transform: translateY(100%); transition: 0.4s cubic-bezier(0.16, 1, 0.3, 1); max-height: 85vh; display: flex; flex-direction: column;}
        .app-modal.active .modal-content { transform: translateY(0); }
        
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-title { font-weight: 800; font-size: 1.2rem; m-0;}
        .close-btn { background: #f1f5f9; border: none; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--text-dark); cursor: pointer; }

        /* Sepet İçeriği */
        .cart-items { overflow-y: auto; flex-grow: 1; margin-bottom: 20px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
        .c-info { display: flex; flex-direction: column; }
        .c-name { font-weight: 700; font-size: 0.95rem; }
        .c-price { color: var(--brand); font-weight: 800; font-size: 0.9rem; }
        .c-controls { display: flex; align-items: center; gap: 10px; background: var(--bg-main); border-radius: 8px; padding: 4px; }
        .c-btn { border: none; background: #fff; width: 24px; height: 24px; border-radius: 6px; font-weight: bold; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        
        .cart-footer { border-top: 2px dashed #e2e8f0; padding-top: 15px; }
        .cart-total { display: flex; justify-content: space-between; font-weight: 900; font-size: 1.25rem; margin-bottom: 15px; }
        .btn-order { background: var(--brand); color: #fff; width: 100%; border: none; padding: 16px; border-radius: 16px; font-weight: 800; font-size: 1.1rem; display: flex; justify-content: center; gap: 10px; align-items: center; box-shadow: 0 10px 20px var(--brand-light); }

        .empty-cart { text-align: center; padding: 40px 0; color: var(--text-muted); }
        .empty-cart i { font-size: 3rem; opacity: 0.3; margin-bottom: 10px; display: block; }

        /* Özellik Kartları (WiFi vb) */
        .feature-box { background: var(--bg-main); padding: 20px; border-radius: 16px; text-align: center; margin-bottom: 15px; border: 1px solid #e2e8f0; }
        .feature-box h4 { font-weight: 800; margin-bottom: 5px; }
        .feature-box p { font-family: monospace; font-size: 1.2rem; font-weight: 700; color: var(--brand); letter-spacing: 2px; background: #fff; padding: 10px; border-radius: 8px; border: 1px dashed var(--brand); display: inline-block;}
    </style>
</head>
<body>

    <!-- 1. HEADER KISMI -->
    <header class="app-header">
        <div class="header-top">
            <div class="res-info">
                <?php if($logo_path): ?>
                    <img src="<?= $logo_path ?>" class="res-logo" alt="<?= $firma_adi ?>">
                <?php else: ?>
                    <div class="res-icon-logo"><i class="bi bi-shop"></i></div>
                <?php endif; ?>
                <div>
                    <h1 class="res-title"><?= $firma_adi ?></h1>
                    <p class="res-desc"><?= $slogan ?></p>
                </div>
            </div>
            <div class="table-badge"><i class="bi bi-geo-alt-fill text-warning"></i> <?= $masa_no ? "Masa $masa_no" : "Gel-Al" ?></div>
        </div>
        
        <div class="search-bar">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" placeholder="Yemek veya içecek ara..." onkeyup="filterMenu()">
        </div>
    </header>

    <!-- 2. KATEGORİLER (YAPIŞKAN) -->
    <?php if(!empty($categories)): ?>
    <div class="category-wrapper">
        <div class="category-nav" id="catNav">
            <a href="#cat-all" class="cat-btn active" onclick="setActiveCat(this)">Tümü</a>
            <?php foreach(array_keys($categories) as $index => $catName): ?>
                <a href="#cat-<?= $index ?>" class="cat-btn" onclick="setActiveCat(this)"><?= htmlspecialchars($catName) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- 3. MENÜ İÇERİĞİ -->
    <main class="menu-content" id="cat-all">
        <?php if(!empty($categories)): ?>
            <?php foreach($categories as $catName => $items): 
                $catIndex = array_search($catName, array_keys($categories));
            ?>
            <div class="category-section" id="cat-<?= $catIndex ?>">
                <h2 class="cat-title"><i class="bi bi-bookmark-star-fill" style="color: var(--brand);"></i> <?= htmlspecialchars($catName) ?></h2>
                
                <?php foreach($items as $prod): 
                    // Sepete eklenecek verileri hazırlama
                    $p_name = htmlspecialchars($prod['name']);
                    $p_price = (float)($prod['price'] ?? 0);
                ?>
                <div class="product-card item-card">
                    <?php if(!empty($prod['image'])): ?>
                        <img src="../uploads/<?= $prod['image'] ?>" class="product-img" alt="<?= $p_name ?>">
                    <?php else: ?>
                        <div class="product-no-img"><i class="bi bi-cup-hot"></i></div>
                    <?php endif; ?>
                    
                    <div class="product-info">
                        <div class="p-name"><?= $p_name ?></div>
                        <div class="p-desc"><?= htmlspecialchars($prod['desc']) ?></div>
                        <div class="p-bottom">
                            <div class="p-price">₺<?= number_format($p_price, 2, ',', '.') ?></div>
                            <button class="add-btn" onclick="addToCart('<?= addslashes($p_name) ?>', <?= $p_price ?>)">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-menu-button-wide opacity-25" style="font-size: 5rem;"></i>
                <p class="fw-bold mt-3">Menü henüz hazır değil.</p>
            </div>
        <?php endif; ?>
    </main>

    <!-- 4. ALT APP NAVİGASYONU -->
    <nav class="bottom-nav">
        <a href="#" class="nav-item active" onclick="closeAllModals()"><i class="bi bi-house-door-fill"></i>Menü</a>
        
        <?php if($is_pro): ?>
            <button class="nav-item" onclick="openModal('waiterModal')"><i class="bi bi-bell-fill"></i>Garson</button>
            <button class="nav-item" onclick="openModal('wifiModal')"><i class="bi bi-wifi"></i>Wi-Fi</button>
        <?php endif; ?>
        
        <button class="nav-item" onclick="openModal('cartModal')">
            <i class="bi bi-basket3-fill"></i>Sepet
            <span class="cart-badge" id="cartCount">0</span>
        </button>
    </nav>

    <!-- 5. MODALS (Sepet, Wi-Fi, Garson) -->
    
    <!-- SEPET MODALI -->
    <div class="app-modal" id="cartModal">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="bi bi-basket3 me-2 text-brand" style="color: var(--brand);"></i>Sipariş Sepetim</h4>
                <button class="close-btn" onclick="closeModal('cartModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="cart-items" id="cartItemsList">
                <!-- JS ile Doldurulacak -->
                <div class="empty-cart"><i class="bi bi-cart-x"></i> Sepetiniz boş. Menüden ürün ekleyin.</div>
            </div>
            <div class="cart-footer">
                <div class="cart-total">
                    <span class="text-muted">Toplam Tutar:</span>
                    <span style="color: var(--brand);">₺<span id="cartTotalPrice">0.00</span></span>
                </div>
                <button class="btn-order" onclick="sendWhatsAppOrder()"><i class="bi bi-whatsapp"></i> Siparişi Gönder</button>
            </div>
        </div>
    </div>

    <!-- GARSON MODALI (PRO) -->
    <div class="app-modal" id="waiterModal">
        <div class="modal-content" style="max-height: 50vh;">
            <div class="modal-header">
                <h4 class="modal-title"><i class="bi bi-bell-fill me-2 text-warning"></i>Garson Çağır</h4>
                <button class="close-btn" onclick="closeModal('waiterModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="text-center p-3">
                <i class="bi bi-person-raised-hand text-muted opacity-50" style="font-size: 4rem;"></i>
                <h5 class="fw-bold mt-3 mb-2">Masaya Servis İste</h5>
                <p class="text-muted small mb-4">Bir sorunuz varsa veya hesap istemek için tek tıkla garson çağırabilirsiniz.</p>
                
                <div class="d-flex flex-column gap-3">
                    <button class="btn-order" style="background: var(--text-dark);" onclick="callWaiter('Hesap Lütfen')"><i class="bi bi-receipt"></i> Hesap İste</button>
                    <button class="btn-order bg-secondary" onclick="callWaiter('Garson Çağrısı')"><i class="bi bi-person"></i> Garson Çağır</button>
                </div>
            </div>
        </div>
    </div>

    <!-- WI-FI MODALI (PRO) -->
    <div class="app-modal" id="wifiModal">
        <div class="modal-content" style="max-height: 40vh;">
            <div class="modal-header">
                <h4 class="modal-title"><i class="bi bi-wifi me-2 text-primary"></i>İnternet Bağlantısı</h4>
                <button class="close-btn" onclick="closeModal('wifiModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="feature-box mt-2">
                <h6 class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Ağ Adı (SSID)</h6>
                <h4><?= htmlspecialchars($wifi_name) ?></h4>
            </div>
            <div class="feature-box">
                <h6 class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Wi-Fi Şifresi</h6>
                <p id="wifiPass" onclick="copyWifi()" style="cursor:pointer; margin:0;" title="Kopyalamak için tıklayın"><?= htmlspecialchars($wifi_pass) ?></p>
                <div class="small text-success mt-2 fw-bold" id="copyMsg" style="display:none;"><i class="bi bi-check-circle"></i> Şifre kopyalandı!</div>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT GÜCÜ (SEPET & ARAMA) -->
    <script>
        // Müşteri verileri
        const phone = "<?= $tel_link ?>";
        const tableNo = "<?= $masa_no ?>";
        let cart = [];

        // --- ARAMA İŞLEMİ ---
        function filterMenu() {
            let input = document.getElementById('searchInput').value.toLowerCase();
            let items = document.querySelectorAll('.item-card');
            
            items.forEach(item => {
                let text = item.querySelector('.p-name').innerText.toLowerCase();
                if (text.includes(input)) {
                    item.style.display = "flex";
                } else {
                    item.style.display = "none";
                }
            });
        }

        // --- AKTİF KATEGORİ DEĞİŞTİRME ---
        function setActiveCat(element) {
            document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
            element.classList.add('active');
            closeAllModals();
        }

        // --- SEPET İŞLEMLERİ ---
        function addToCart(name, price) {
            let existing = cart.find(item => item.name === name);
            if(existing) {
                existing.qty++;
            } else {
                cart.push({name: name, price: price, qty: 1});
            }
            updateCartUI();
            
            // Sepet Butonu Zıplama Animasyonu
            let badge = document.getElementById('cartCount');
            badge.style.transform = 'scale(1.5)';
            setTimeout(() => badge.style.transform = 'scale(1.1)', 200);
        }

        function changeQty(index, amount) {
            cart[index].qty += amount;
            if(cart[index].qty <= 0) {
                cart.splice(index, 1);
            }
            updateCartUI();
        }

        function updateCartUI() {
            let list = document.getElementById('cartItemsList');
            let badge = document.getElementById('cartCount');
            let totalEl = document.getElementById('cartTotalPrice');
            
            if(cart.length === 0) {
                list.innerHTML = '<div class="empty-cart"><i class="bi bi-cart-x"></i> Sepetiniz boş. Menüden ürün ekleyin.</div>';
                badge.classList.remove('show');
                totalEl.innerText = "0.00";
                return;
            }

            let html = '';
            let total = 0;
            let totalQty = 0;

            cart.forEach((item, index) => {
                let itemTotal = item.price * item.qty;
                total += itemTotal;
                totalQty += item.qty;

                html += `
                <div class="cart-item">
                    <div class="c-info">
                        <span class="c-name">${item.name}</span>
                        <span class="c-price">₺${item.price.toFixed(2)}</span>
                    </div>
                    <div class="c-controls">
                        <button class="c-btn" onclick="changeQty(${index}, -1)">-</button>
                        <span class="fw-bold px-2">${item.qty}</span>
                        <button class="c-btn" onclick="changeQty(${index}, 1)">+</button>
                    </div>
                </div>`;
            });

            list.innerHTML = html;
            badge.innerText = totalQty;
            badge.classList.add('show');
            totalEl.innerText = total.toFixed(2);
        }

        function sendWhatsAppOrder() {
            if(cart.length === 0) { alert("Sepetiniz boş!"); return; }
            if(!phone) { alert("İşletme telefonu tanımlı değil."); return; }
            
            let msg = `*YENİ SİPARİŞ*\n`;
            if(tableNo) msg += `*Masa Numarası:* ${tableNo}\n`;
            else msg += `*Sipariş Türü:* Paket / Gel Al\n`;
            
            msg += `------------------\n`;
            let total = 0;
            cart.forEach(item => {
                msg += `${item.qty}x ${item.name} (₺${(item.price * item.qty).toFixed(2)})\n`;
                total += (item.price * item.qty);
            });
            msg += `------------------\n`;
            msg += `*TOPLAM TUTAR: ₺${total.toFixed(2)}*`;

            let url = `https://wa.me/${phone}?text=${encodeURIComponent(msg)}`;
            window.open(url, '_blank');
        }

        function callWaiter(type) {
            if(!phone) { alert("İşletme telefonu tanımlı değil."); return; }
            let msg = `*DİKKAT*\n`;
            if(tableNo) msg += `*Masa ${tableNo}* için ${type} talebi var!`;
            else msg += `Bir müşteri ${type} talep ediyor!`;
            
            let url = `https://wa.me/${phone}?text=${encodeURIComponent(msg)}`;
            window.open(url, '_blank');
        }

        // --- MODAL İŞLEMLERİ ---
        function openModal(id) {
            closeAllModals(); // Açık olanı kapat
            document.getElementById(id).classList.add('active');
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }
        function closeAllModals() {
            document.querySelectorAll('.app-modal').forEach(m => m.classList.remove('active'));
            document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
        }

        function copyWifi() {
            const pass = document.getElementById('wifiPass').innerText;
            navigator.clipboard.writeText(pass).then(() => {
                document.getElementById('copyMsg').style.display = 'block';
                setTimeout(() => { document.getElementById('copyMsg').style.display = 'none'; }, 2000);
            });
        }
    </script>
</body>
</html>