<?php
/*
 * Anında Tasarım - E-Posta Gönderim Modülü
 */

function sendWelcomeMail($to_email, $company_name) {
    $subject = "AnındaTasarım'a Hoş Geldiniz!";
    
    // HTML Mail İçeriği
    $message = "
    <html>
    <head>
      <title>Hoş Geldiniz</title>
    </head>
    <body style='font-family: Arial, sans-serif; color: #333;'>
      <h2>Tebrikler, $company_name siteniz anında yayında!</h2>
      <p>Aramıza katıldığınız için teşekkür ederiz. İşletmenizi dijitale taşımak için harika bir adım attınız.</p>
      <p>Sitenizi düzenlemek veya kendi alan adınızı bağlamak için dilediğiniz zaman <a href='https://anindatasarim.com.tr/views/login.php'>Müşteri Paneli</a>'ne giriş yapabilirsiniz.</p>
      <br>
      <p>Başarılar dileriz,<br><strong>AnındaTasarım Ekibi</strong></p>
    </body>
    </html>
    ";

    // E-posta başlıkları (HTML formatı ve Gönderen bilgisi)
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: AnındaTasarım <info@anindatasarim.com.tr>" . "\r\n";

    // Gönderimi sağla
    mail($to_email, $subject, $message, $headers);
}
?>