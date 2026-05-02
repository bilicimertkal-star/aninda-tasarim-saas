<?php
/*
 * Anında Tasarım - Admin Header & Sidebar
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// Hangi sayfada olduğumuzu bulalım (Menüde aktif linki yakalamak için)
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Süper Admin | AnındaTasarım</title>
    
    <!-- Modern Fontlar ve Kütüphaneler -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        :root { --sidebar-bg: #0f172a; --main-bg: #f8fafc; --brand: #3b82f6; }
        body { background-color: var(--main-bg); font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; overflow-x: hidden; }
        
        /* Sidebar Styling */
        .sidebar { background: var(--sidebar-bg); min-height: 100vh; color: #fff; padding: 20px 0; position: fixed; width: 250px; z-index: 1000; box-shadow: 4px 0 20px rgba(0,0,0,0.05); }
        .sidebar .brand { font-weight: 800; font-size: 1.5rem; letter-spacing: -0.5px; }
        .sidebar .nav-link { color: #cbd5e1; padding: 14px 25px; display: flex; align-items: center; transition: 0.3s; text-decoration: none; font-weight: 500; font-size: 0.95rem; }
        .sidebar .nav-link:hover { background: #1e293b; color: #fff; }
        .sidebar .nav-link.active { background: #1e293b; color: #fff; border-right: 4px solid var(--brand); font-weight: 700; }
        
        /* Main Content Styling */
        .main-content { margin-left: 250px; padding: 40px 50px; min-height: 100vh; }
        
        /* Ortak Elementler */
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .stat-card { background: #fff; padding: 25px; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .icon-box { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 15px; }
        
        .table thead th { background-color: transparent; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; color: #94a3b8; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; }
        .table td { vertical-align: middle; border-bottom: 1px solid #f1f5f9; padding: 15px 10px; font-weight: 500; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="px-4 mb-4 mt-2">
        <h4 class="brand text-white mb-0">Anında<span class="text-primary">Tasarım</span></h4>
        <small class="text-white-50 fw-medium" style="font-size: 12px;">Süper Admin Paneli</small>
    </div>
    <nav class="nav flex-column mt-4">
        <a href="index.php" class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>"><i class="bi bi-grid-1x2 me-3 fs-5"></i> Platform Özeti</a>
        <a href="users.php" class="nav-link <?= ($current_page == 'users.php') ? 'active' : '' ?>"><i class="bi bi-people me-3 fs-5"></i> Müşteriler</a>
        <a href="templates.php" class="nav-link <?= ($current_page == 'templates.php') ? 'active' : '' ?>"><i class="bi bi-palette me-3 fs-5"></i> Şablon Havuzu</a>
        <a href="settings.php" class="nav-link <?= ($current_page == 'settings.php') ? 'active' : '' ?>"><i class="bi bi-tags me-3 fs-5"></i> Fiyatlar & Paketler</a>
        <a href="support.php" class="nav-link <?= ($current_page == 'support.php') ? 'active' : '' ?>"><i class="bi bi-headset me-3 fs-5"></i> Destek Masası</a>
        
        <hr class="border-secondary opacity-25 mx-4 my-4">
        
        <a href="login.php?action=logout" class="nav-link text-danger"><i class="bi bi-power me-3 fs-5"></i> Güvenli Çıkış</a>
    </nav>
</div>

<!-- Ana İçerik Başlangıcı -->
<div class="main-content">