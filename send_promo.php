<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die('Unauthorized');
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Point directly to your existing PHPMailer-master folder
require 'C:/xampp2/htdocs/richiamo system/PHPMailer-master/src/Exception.php';
require 'C:/xampp2/htdocs/richiamo system/PHPMailer-master/src/PHPMailer.php';
require 'C:/xampp2/htdocs/richiamo system/PHPMailer-master/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_blast'])) {
    $subject  = trim($_POST['subject']);
    $message  = nl2br(htmlspecialchars(trim($_POST['message'])));
    $cta_link = trim($_POST['cta_link'] ?? '');
    $cta_text = trim($_POST['cta_text'] ?? 'Shop Cookies & Crumbs →');

    $subs = $conn->query("SELECT full_name, email FROM users WHERE subscribe_ads = 1");

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'cookiescrumbs.hq@gmail.com';
        $mail->Password   = 'slpzdnrxknkwnrnc';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('cookiescrumbs.hq@gmail.com', 'Cookies & Crumbs');
        $mail->isHTML(true);
        $mail->Subject = $subject;

        // Handle optional image upload (embedded via CID so it displays properly in Gmail)
        $imageHtml = '';
        if (isset($_FILES['promo_image']) && $_FILES['promo_image']['error'] === UPLOAD_ERR_OK) {
            $tmpPath  = $_FILES['promo_image']['tmp_name'];
            $fileName = $_FILES['promo_image']['name'];
            $mail->addEmbeddedImage($tmpPath, 'promo_banner', $fileName);
            $imageHtml = "<img src='cid:promo_banner' alt='Cookies & Crumbs' style='width: 100%; max-width: 500px; border-radius: 14px; margin-bottom: 16px; display: block;'>";
        }

        // Handle optional link button
        $buttonHtml = '';
        if (!empty($cta_link) && filter_var($cta_link, FILTER_VALIDATE_URL)) {
            $safeLink = htmlspecialchars($cta_link, ENT_QUOTES, 'UTF-8');
            $safeText = htmlspecialchars($cta_text ?: 'Shop Now →', ENT_QUOTES, 'UTF-8');
            $buttonHtml = "
              <div style='margin: 20px 0;'>
                <a href='$safeLink' style='display: inline-block; background: #F47A8A; color: #ffffff; text-decoration: none; font-weight: bold; font-size: 13px; padding: 12px 24px; border-radius: 999px;'>
                  $safeText
                </a>
              </div>
            ";
        }

        $mail->Body = "
          <div style='font-family: Plus Jakarta Sans, sans-serif; color: #52301C; max-width: 560px; margin: 0 auto; padding: 24px; border: 2px solid #F9C5D1; border-radius: 20px; background: #FFF9F5;'>
            <h2 style='margin-top: 0; color: #52301C;'>Cookies &amp; Crumbs Update</h2>
            $imageHtml
            <p style='font-size: 14px; line-height: 1.6;'>$message</p>
            $buttonHtml
            <hr style='border: none; border-top: 1px solid #F9C5D1; margin: 20px 0;'>
            <p style='font-size: 12px; color: #8D5B4C; margin-bottom: 0;'>
              Use code <strong style='color: #F47A8A;'>CRUMBS15</strong> for 15% off your next order!
            </p>
          </div>
        ";

        $count = 0;
        while ($row = $subs->fetch_assoc()) {
            $mail->addBCC($row['email'], $row['full_name']);
            $count++;
        }

        if ($count > 0) {
            $mail->send();
        }
        header("Location: admin.php?sent=$count");
        exit;
    } catch (Exception $e) {
        echo "Email failed to send: {$mail->ErrorInfo}";
    }
}