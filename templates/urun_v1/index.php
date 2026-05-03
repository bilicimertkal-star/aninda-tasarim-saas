<?php
/*
 * Anında Tasarım - Premium Ürün Vitrini V3
 * Mertkal BİLİCİ tarafından geliştirildi
 */

$firma_adi = htmlspecialchars($page_data['company_name'] ?? 'Mağaza Adı');
$logo_path = (!empty($page_data['logo'])) ? '/uploads/' . $page_data['logo'] : '';
$telefon = htmlspecialchars($page_data['phone'] ?? '');
$clean_phone = preg_replace('/[^0-9]/', '', $telefon);
$brand_color = $page_data['brand_color'] ?? '#2563eb';

// SEO & Paket Kontrolü
global $db;
$stmtUser = $db->prepare("SELECT plan_type FROM users WHERE id = ?");
$stmtUser->execute([$page['user_id']]);
$is_pro = ($stmtUser->fetchColumn() === 'pro');

$products = $page_data['products'] ?? [];
$categories = array_unique(array_column($products, 'category'));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $firma_adi ?> | Online Katalog</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        /* =============================================
           DESIGN TOKENS
        ============================================= */
        :root {
            --brand: <?= $brand_color ?>;
            --brand-rgb: 37, 99, 235;
            --ink: #0a0a0f;
            --ink-soft: #6b6b80;
            --surface: #f5f4f0;
            --white: #ffffff;
            --border: rgba(0,0,0,0.07);
            --radius-card: 20px;
            --radius-btn: 100px;
            --font-display: 'Syne', sans-serif;
            --font-body: 'DM Sans', sans-serif;
            --transition: 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-body);
            background: var(--surface);
            color: var(--ink);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* =============================================
           NAV
        ============================================= */
        .nav {
            position: sticky; top: 0; z-index: 100;
            background: rgba(245, 244, 240, 0.85);
            backdrop-filter: blur(20px) saturate(1.5);
            -webkit-backdrop-filter: blur(20px) saturate(1.5);
            border-bottom: 1px solid var(--border);
            padding: 0 clamp(16px, 5vw, 60px);
            height: 68px;
            display: flex; align-items: center; justify-content: space-between;
        }

        .nav-brand {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
            font-family: var(--font-display);
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.5px;
        }

        .nav-brand img { height: 36px; object-fit: contain; }

        .nav-cta {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--ink);
            color: var(--white);
            text-decoration: none;
            font-family: var(--font-body);
            font-weight: 500;
            font-size: 0.875rem;
            padding: 10px 22px;
            border-radius: var(--radius-btn);
            transition: var(--transition);
            border: 1.5px solid var(--ink);
        }

        .nav-cta:hover {
            background: #25D366;
            border-color: #25D366;
            color: var(--white);
            transform: translateY(-1px);
        }

        .nav-cta i { font-size: 1.1em; }

        /* =============================================
           HERO
        ============================================= */
        .hero {
            position: relative;
            background: var(--ink);
            padding: clamp(60px, 10vw, 110px) clamp(16px, 5vw, 60px) clamp(80px, 14vw, 140px);
            overflow: hidden;
            border-radius: 0 0 32px 32px;
        }

        /* Noise texture overlay */
        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            opacity: 0.5;
            pointer-events: none;
        }

        /* Brand color glow blobs */
        .hero-blob {
            position: absolute;
            border-radius: 50%;
            background: var(--brand);
            filter: blur(100px);
            opacity: 0.15;
            pointer-events: none;
        }
        .hero-blob-1 { width: 500px; height: 500px; top: -200px; right: -100px; }
        .hero-blob-2 { width: 300px; height: 300px; bottom: -100px; left: 5%; opacity: 0.1; }

        .hero-inner { position: relative; max-width: 800px; }

        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            color: rgba(255,255,255,0.7);
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 100px;
            margin-bottom: 24px;
        }

        .hero-eyebrow::before {
            content: '';
            width: 6px; height: 6px;
            background: var(--brand);
            border-radius: 50%;
            display: inline-block;
        }

        .hero-title {
            font-family: var(--font-display);
            font-size: clamp(2.4rem, 6vw, 4.5rem);
            font-weight: 800;
            color: var(--white);
            line-height: 1.05;
            letter-spacing: -2px;
            margin-bottom: 20px;
        }

        .hero-title span {
            color: transparent;
            -webkit-text-stroke: 1.5px rgba(255,255,255,0.4);
        }

        .hero-slogan {
            color: rgba(255,255,255,0.5);
            font-size: 1.1rem;
            font-weight: 300;
            line-height: 1.6;
            max-width: 480px;
        }

        /* Stats row */
        .hero-stats {
            display: flex; gap: 40px;
            margin-top: 48px;
        }

        .hero-stat-num {
            display: block;
            font-family: var(--font-display);
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--white);
            letter-spacing: -1px;
        }

        .hero-stat-label {
            display: block;
            font-size: 0.78rem;
            color: rgba(255,255,255,0.4);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-top: 2px;
        }

        /* =============================================
           SEARCH & FILTER AREA
        ============================================= */
        .filter-section {
            padding: 0 clamp(16px, 5vw, 60px);
            margin-top: -36px;
            position: relative;
            z-index: 10;
        }

        .search-wrap {
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.04);
            padding: 6px 6px 6px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1.5px solid var(--border);
            max-width: 600px;
        }

        .search-wrap i {
            color: var(--ink-soft);
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .search-wrap input {
            flex: 1;
            border: none;
            outline: none;
            font-family: var(--font-body);
            font-size: 1rem;
            color: var(--ink);
            background: transparent;
            padding: 8px 0;
        }

        .search-wrap input::placeholder { color: #b0b0be; }

        .search-wrap button {
            background: var(--ink);
            color: var(--white);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-family: var(--font-body);
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: var(--transition);
            white-space: nowrap;
        }

        .search-wrap button:hover { background: var(--brand); }

        /* Category pills */
        .filter-pills {
            display: flex; gap: 8px;
            overflow-x: auto;
            padding: 24px 0 8px;
            scrollbar-width: none;
        }
        .filter-pills::-webkit-scrollbar { display: none; }

        .pill {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 20px;
            border-radius: 100px;
            border: 1.5px solid var(--border);
            background: var(--white);
            font-family: var(--font-body);
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--ink-soft);
            cursor: pointer;
            white-space: nowrap;
            transition: var(--transition);
            user-select: none;
        }

        .pill:hover { border-color: var(--ink); color: var(--ink); }

        .pill.active {
            background: var(--ink);
            border-color: var(--ink);
            color: var(--white);
        }

        .pill .count {
            background: rgba(255,255,255,0.15);
            border-radius: 100px;
            padding: 1px 7px;
            font-size: 0.75rem;
        }

        .pill:not(.active) .count {
            background: var(--surface);
            color: var(--ink-soft);
        }

        /* =============================================
           SECTION HEADER
        ============================================= */
        .section-header {
            padding: 0 clamp(16px, 5vw, 60px);
            display: flex; align-items: baseline; gap: 16px;
            margin: 32px 0 24px;
        }

        .section-title {
            font-family: var(--font-display);
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .result-count {
            font-size: 0.875rem;
            color: var(--ink-soft);
        }

        /* =============================================
           PRODUCT GRID
        ============================================= */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
            padding: 0 clamp(16px, 5vw, 60px);
        }

        /* Product Card */
        .product-card {
            background: var(--white);
            border-radius: var(--radius-card);
            border: 1.5px solid var(--border);
            overflow: hidden;
            display: flex; flex-direction: column;
            transition: var(--transition);
            position: relative;
        }

        .product-card:hover {
            border-color: rgba(var(--brand-rgb), 0.4);
            box-shadow: 0 16px 48px rgba(0,0,0,0.08), 0 0 0 1px rgba(var(--brand-rgb), 0.15);
            transform: translateY(-6px);
        }

        /* Image */
        .card-img-wrap {
            position: relative;
            aspect-ratio: 4/3;
            overflow: hidden;
            background: #eeecea;
        }

        .card-img-wrap img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover .card-img-wrap img { transform: scale(1.07); }

        .card-no-img {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
            color: #c8c5bf;
            font-size: 2.5rem;
        }

        /* Category tag on image */
        .card-cat {
            position: absolute;
            top: 12px; left: 12px;
            background: rgba(10,10,15,0.75);
            backdrop-filter: blur(8px);
            color: rgba(255,255,255,0.9);
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 100px;
        }

        /* Discount badge */
        .card-discount {
            position: absolute;
            top: 12px; right: 12px;
            background: #ef4444;
            color: #fff;
            font-family: var(--font-display);
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 100px;
        }

        /* Card body */
        .card-body {
            padding: 18px 18px 20px;
            display: flex; flex-direction: column;
            flex: 1;
        }

        .card-name {
            font-family: var(--font-display);
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -0.3px;
            color: var(--ink);
            margin-bottom: 6px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .card-desc {
            font-size: 0.825rem;
            color: var(--ink-soft);
            line-height: 1.55;
            flex: 1;
            margin-bottom: 16px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Price */
        .card-price-row {
            display: flex; align-items: flex-end; gap: 8px;
            margin-bottom: 14px;
        }

        .price-now {
            font-family: var(--font-display);
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .price-old {
            font-size: 0.85rem;
            color: #b0b0be;
            text-decoration: line-through;
            padding-bottom: 2px;
        }

        /* CTA */
        .card-cta {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%;
            padding: 12px;
            border-radius: 14px;
            background: var(--ink);
            color: var(--white);
            font-family: var(--font-body);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            border: 1.5px solid var(--ink);
        }

        .card-cta:hover {
            background: #25D366;
            border-color: #25D366;
            color: var(--white);
            transform: translateY(-1px);
        }

        .card-cta i { font-size: 1.1em; }

        /* Empty State */
        .empty-state {
            grid-column: 1/-1;
            text-align: center;
            padding: 80px 20px;
        }

        .empty-state i {
            font-size: 3rem;
            color: #d0cec8;
            display: block;
            margin-bottom: 16px;
        }

        .empty-state p {
            color: var(--ink-soft);
            font-size: 1.05rem;
        }

        /* No-results (hidden by default) */
        #noResults {
            display: none;
            grid-column: 1/-1;
            text-align: center;
            padding: 60px 20px;
            color: var(--ink-soft);
        }

        /* =============================================
           FOOTER
        ============================================= */
        .site-footer {
            margin-top: 80px;
            border-top: 1.5px solid var(--border);
            padding: clamp(40px, 6vw, 72px) clamp(16px, 5vw, 60px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 24px;
        }

        .footer-brand {
            font-family: var(--font-display);
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--ink);
        }

        .footer-contact {
            display: flex; gap: 12px;
        }

        .footer-icon {
            width: 44px; height: 44px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%;
            border: 1.5px solid var(--border);
            background: var(--white);
            color: var(--ink);
            font-size: 1.1rem;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-icon:hover {
            background: #25D366;
            border-color: #25D366;
            color: var(--white);
            transform: scale(1.08);
        }

        .footer-copy {
            font-size: 0.8rem;
            color: var(--ink-soft);
        }

        /* =============================================
           FREEMIUM BAR
        ============================================= */
        .freemium-bar {
            background: var(--ink);
            color: rgba(255,255,255,0.65);
            text-align: center;
            padding: 14px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .freemium-bar a {
            color: var(--brand);
            font-weight: 700;
            text-decoration: none;
        }

        /* =============================================
           ANIMATIONS
        ============================================= */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .hero-inner { animation: fadeUp 0.6s ease both; }
        .filter-section { animation: fadeUp 0.6s 0.15s ease both; }

        .product-card {
            animation: fadeUp 0.5s ease both;
        }

        /* Stagger via nth-child — up to 12 cards */
        <?php for($i=1;$i<=12;$i++): ?>
        .product-card:nth-child(<?= $i ?>) { animation-delay: <?= 0.05*$i ?>s; }
        <?php endfor; ?>

        /* =============================================
           RESPONSIVE
        ============================================= */
        @media (max-width: 600px) {
            .hero-stats { gap: 24px; }
            .hero-stat-num { font-size: 1.4rem; }
            .products-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .card-body { padding: 14px 14px 16px; }
            .price-now { font-size: 1.2rem; }
            .site-footer { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

<!-- ======================== NAV ======================== -->
<nav class="nav">
    <a href="#" class="nav-brand">
        <?php if($logo_path): ?>
            <img src="<?= $logo_path ?>" alt="<?= $firma_adi ?>">
        <?php else: ?>
            <?= $firma_adi ?>
        <?php endif; ?>
    </a>
    <a href="https://wa.me/<?= $clean_phone ?>" class="nav-cta">
        <i class="bi bi-whatsapp"></i> Destek
    </a>
</nav>

<!-- ======================== HERO ======================== -->
<section class="hero">
    <div class="hero-blob hero-blob-1"></div>
    <div class="hero-blob hero-blob-2"></div>
    <div class="hero-inner">
        <div class="hero-eyebrow">Yeni Sezon Koleksiyonu</div>
        <h1 class="hero-title"><?= $firma_adi ?><br><span>Online Katalog</span></h1>
        <p class="hero-slogan"><?= htmlspecialchars($page_data['slogan'] ?? 'Tüm ürünlerimizi keşfedin ve WhatsApp üzerinden kolayca sipariş verin.') ?></p>
        <div class="hero-stats">
            <div>
                <span class="hero-stat-num"><?= count($products) ?>+</span>
                <span class="hero-stat-label">Ürün</span>
            </div>
            <div>
                <span class="hero-stat-num"><?= count($categories) ?></span>
                <span class="hero-stat-label">Kategori</span>
            </div>
            <div>
                <span class="hero-stat-num">%20</span>
                <span class="hero-stat-label">İndirim</span>
            </div>
        </div>
    </div>
</section>

<!-- ======================== FILTER ======================== -->
<div class="filter-section">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" id="productSearch" placeholder="Ürün ara..." oninput="filterProducts()">
        <button onclick="clearSearch()"><i class="bi bi-x"></i> Temizle</button>
    </div>

    <div class="filter-pills">
        <button class="pill active" onclick="setCategory('all', this)">
            Tüm Ürünler <span class="count"><?= count($products) ?></span>
        </button>
        <?php foreach($categories as $cat): if(!empty($cat)):
            $cat_count = count(array_filter($products, fn($p) => ($p['category'] ?? '') === $cat));
        ?>
            <button class="pill" onclick="setCategory('<?= htmlspecialchars($cat) ?>', this)">
                <?= htmlspecialchars($cat) ?> <span class="count"><?= $cat_count ?></span>
            </button>
        <?php endif; endforeach; ?>
    </div>
</div>

<!-- ======================== PRODUCTS ======================== -->
<div class="section-header">
    <h2 class="section-title">Ürünler</h2>
    <span class="result-count" id="resultCount"><?= count($products) ?> ürün</span>
</div>

<div class="products-grid" id="productsGrid">

    <?php if(empty($products)): ?>
        <div class="empty-state">
            <i class="bi bi-bag-x"></i>
            <p>Henüz ürün eklenmemiş.</p>
        </div>
    <?php else: ?>
        <?php foreach($products as $prod):
            $wa_text = urlencode("Merhaba, " . $prod['name'] . " hakkında bilgi alabilir miyim?");
            $cat_val  = !empty($prod['category']) ? htmlspecialchars($prod['category']) : 'Genel';
            $old_price = number_format($prod['price'] * 1.2, 0, ',', '.');
            $new_price = number_format($prod['price'], 0, ',', '.');
        ?>
        <div class="product-card product-item"
             data-category="<?= $cat_val ?>"
             data-name="<?= strtolower(htmlspecialchars($prod['name'])) ?>">

            <div class="card-img-wrap">
                <span class="card-cat"><?= $cat_val ?></span>
                <span class="card-discount">-20%</span>
                <?php if(!empty($prod['image'])): ?>
                    <img src="/uploads/<?= htmlspecialchars($prod['image']) ?>" alt="<?= htmlspecialchars($prod['name']) ?>" loading="lazy">
                <?php else: ?>
                    <div class="card-no-img"><i class="bi bi-image"></i></div>
                <?php endif; ?>
            </div>

            <div class="card-body">
                <p class="card-name"><?= htmlspecialchars($prod['name']) ?></p>
                <p class="card-desc"><?= htmlspecialchars($prod['desc'] ?? '') ?></p>

                <div class="card-price-row">
                    <span class="price-now">₺<?= $new_price ?></span>
                    <span class="price-old">₺<?= $old_price ?></span>
                </div>

                <a href="https://wa.me/<?= $clean_phone ?>?text=<?= $wa_text ?>" target="_blank" class="card-cta">
                    <i class="bi bi-whatsapp"></i> Sipariş Ver
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div id="noResults">
        <i class="bi bi-search" style="font-size:2.5rem; display:block; margin-bottom:12px; color:#d0cec8;"></i>
        Aradığınız ürün bulunamadı.
    </div>
</div>

<!-- ======================== FOOTER ======================== -->
<footer class="site-footer">
    <div class="footer-brand"><?= $firma_adi ?></div>
    <div class="footer-contact">
        <a href="tel:<?= $clean_phone ?>" class="footer-icon" title="Ara"><i class="bi bi-telephone-fill"></i></a>
        <a href="https://wa.me/<?= $clean_phone ?>" class="footer-icon" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
    </div>
    <p class="footer-copy">&copy; <?= date('Y') ?> <?= $firma_adi ?> — Tüm hakları saklıdır.</p>
</footer>

<?php if(!$is_pro): ?>
<div class="freemium-bar">
    🚀 Bu site <a href="https://anindatasarim.com.tr">AnındaTasarım</a> ile saniyeler içinde oluşturuldu.
</div>
<?php endif; ?>

<!-- ======================== JS ======================== -->
<script>
    let currentCategory = 'all';

    function setCategory(cat, btn) {
        currentCategory = cat;
        document.querySelectorAll('.pill').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        filterProducts();
    }

    function clearSearch() {
        document.getElementById('productSearch').value = '';
        filterProducts();
    }

    function filterProducts() {
        const searchTerm = document.getElementById('productSearch').value.toLowerCase().trim();
        const items = document.querySelectorAll('.product-item');
        let visible = 0;

        items.forEach(item => {
            const name     = item.getAttribute('data-name') || '';
            const category = item.getAttribute('data-category') || '';

            const matchSearch   = name.includes(searchTerm);
            const matchCategory = (currentCategory === 'all' || category === currentCategory);

            const show = matchSearch && matchCategory;
            item.style.display = show ? '' : 'none';
            if(show) visible++;
        });

        // Update count
        const countEl = document.getElementById('resultCount');
        if(countEl) countEl.textContent = visible + ' ürün';

        // No results message
        const noRes = document.getElementById('noResults');
        if(noRes) noRes.style.display = visible === 0 ? 'block' : 'none';
    }
</script>

</body>
</html>
