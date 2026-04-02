<?php
// Backend/api/test_mail.php
// SMTP Hata ayıklama testi

require_once 'config.php';
require_once 'mail_helper.php';

// Debug çıktılarını ekrana basması için error_reporting'i açalım
error_reporting(E_ALL);
ini_set('display_errors', 1);

function debugMail($toEmail, $toName, $subject, $htmlBody, $fromType = 'noreply') {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // SMTP Ayarları
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = ($fromType === 'info') ? SMTP_USER_INFO : SMTP_USER_NOREPLY;
        $mail->Password   = ($fromType === 'info') ? SMTP_PASS_INFO : SMTP_PASS_NOREPLY;
        $mail->SMTPSecure = SMTP_SECURE === 'ssl' ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        // DEBUG SEVİYESİ - 2: Client ve Server mesajları
        $mail->SMTPDebug = 2; 

        if ($fromType === 'info') {
            $mail->setFrom(SMTP_USER_INFO, 'Zeta Pilates Test');
        } else {
            $mail->setFrom(SMTP_USER_NOREPLY, 'Zeta Pilates Test');
        }

        $mail->addAddress($toEmail, $toName);
        $mail->CharSet  = 'UTF-8';
        $mail->isHTML(true);
        $mail->Subject  = "DEBUG: " . $subject;
        $mail->Body     = $htmlBody;

        echo "<pre>";
        echo "Sending mail to: $toEmail\n";
        echo "SMTP Host: " . SMTP_HOST . "\n";
        echo "SMTP Port: " . SMTP_PORT . "\n";
        echo "SMTP Secure: " . SMTP_SECURE . "\n";
        echo "SMTP User: " . $mail->Username . "\n";
        echo "---------------------------------\n";
        
        $mail->send();
        echo "---------------------------------\n";
        echo "Mail SENT successfully!\n";
        echo "</pre>";

    } catch (PHPMailer\PHPMailer\Exception $e) {
        echo "---------------------------------\n";
        echo "Mail FAILED!\n";
        echo "Error: " . $mail->ErrorInfo . "\n";
        echo "</pre>";
    }
}

// Test çalıştırma (Kendi e-postanızı buraya yazabilirsiniz veya bir test adresi kullanabilirsiniz)
if (isset($_GET['email'])) {
    $testEmail = $_GET['email'];
    debugMail($testEmail, "Test User", "SMTP Connection Test", "<h1>Bu bir test e-postasıdır.</h1><p>SMTP ayarları doğrulanıyor.</p>");
} else {
    echo "Lütfen test için bir e-posta adresi belirtin: test_mail.php?email=ornek@domain.com";
}
?>
