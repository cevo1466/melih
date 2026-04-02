<?php
// Backend/api/mail_helper.php
// PHPMailer ile SMTP üzerinden e-posta gönderen yardımcı fonksiyon

require_once __DIR__ . '/../vendor/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * SMTP üzerinden e-posta gönderir.
 *
 * @param string $toEmail    Alıcı e-posta adresi
 * @param string $toName     Alıcı adı
 * @param string $subject    Konu
 * @param string $htmlBody   HTML içerik
 * @param string $textBody   Düz metin içerik (opsiyonel)
 * @param string $fromType   'noreply' veya 'info' — config'deki hangi hesaptan gönderilecek
 * @return array             ['success' => bool, 'error' => string|null]
 */
function sendMail($toEmail, $toName, $subject, $htmlBody, $textBody = '', $fromType = 'noreply') {
    $mail = new PHPMailer(true);

    try {
        // SMTP Ayarları
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Port       = SMTP_PORT;
        $mail->SMTPSecure = SMTP_SECURE === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        
        // Hata ayıklama modunu aç (Log dosyasına yazdırır, ekrana basıp JSON'ı bozmaz)
        $mail->SMTPDebug = SMTP::DEBUG_SERVER; 
        $mail->Debugoutput = 'error_log';

        // Gelişmiş SSL / Sertifika bypass ayarları (Self-Signed sertifika hatalarını çözer)
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        if ($fromType === 'info') {
            $mail->Username = SMTP_USER_INFO;
            $mail->Password = SMTP_PASS_INFO;
            $mail->setFrom(SMTP_USER_INFO, 'Zeta Pilates İletişim');
        } else {
            $mail->Username = SMTP_USER_NOREPLY;
            $mail->Password = SMTP_PASS_NOREPLY;
            $mail->setFrom(SMTP_USER_NOREPLY, 'Zeta Pilates');
        }

        $mail->addAddress($toEmail, $toName);
        $mail->addReplyTo(SMTP_USER_INFO, 'Zeta Pilates İletişim');

        // İçerik
        $mail->CharSet  = 'UTF-8';
        $mail->isHTML(true);
        $mail->Subject  = $subject;
        $mail->Body     = $htmlBody;
        $mail->AltBody  = $textBody ?: strip_tags($htmlBody);

        $mail->send();
        return ['success' => true, 'error' => null];

    } catch (Exception $e) {
        error_log("Mail send error to $toEmail: " . $mail->ErrorInfo);
        return ['success' => false, 'error' => $mail->ErrorInfo];
    }
}

/**
 * Doğrulama kodu e-postası için HTML şablon oluşturur.
 */
function buildVerificationEmail($fullName, $code) {
    return '
    <!DOCTYPE html>
    <html lang="tr">
    <head><meta charset="UTF-8"></head>
    <body style="margin:0;padding:0;background-color:#FAFAFA;font-family:Arial,Helvetica,sans-serif;">
        <div style="max-width:500px;margin:40px auto;background:#FFFFFF;border-radius:16px;overflow:hidden;border:1px solid #f0f0f0;">
            <div style="background:#1A1A1A;padding:30px;text-align:center;">
                <h1 style="margin:0;color:#FAFAFA;font-size:24px;letter-spacing:4px;">ZETA<span style="color:#D4AF37;font-size:32px;">.</span></h1>
            </div>
            <div style="padding:40px 30px;text-align:center;">
                <h2 style="color:#1A1A1A;font-size:20px;margin-bottom:10px;">E-posta Doğrulama</h2>
                <p style="color:#666;font-size:15px;line-height:1.6;">
                    Merhaba <strong>' . htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') . '</strong>,<br>
                    Zeta Pilates\'e kayıt olduğunuz için teşekkürler!
                </p>
                <div style="margin:30px 0;">
                    <div style="display:inline-block;background:#1A1A1A;color:#FFFFFF;font-size:32px;letter-spacing:12px;padding:16px 32px;border-radius:12px;font-weight:bold;">
                        ' . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . '
                    </div>
                </div>
                <p style="color:#999;font-size:13px;">Bu kod <strong>15 dakika</strong> geçerlidir.</p>
                <p style="color:#999;font-size:12px;margin-top:30px;border-top:1px solid #f0f0f0;padding-top:20px;">
                    Bu e-postayı siz talep etmediyseniz, lütfen dikkate almayın.
                </p>
            </div>
        </div>
    </body>
    </html>';
}
?>
