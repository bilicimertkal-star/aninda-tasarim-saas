<?php
/*
 * Anında Tasarım - Veritabanı Bağlantı Dosyası
 * Mertkal BİLİCİ tarafından geliştirildi
 */

$host = 'localhost';
$dbname = 'anindatasarim_at';
$username = 'anindatasarim_at'; // Sunucuya geçildiğinde güncellenecek
$password = '2009Yagiz*'; // Sunucuya geçildiğinde güncellenecek

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Hata modunu exception olarak ayarlıyoruz ki hataları rahat yakalayalım
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Varsayılan fetch modunu object veya associative array yapabiliriz
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>