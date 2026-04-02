<?php
// Backend/api/resend_code.php
require_once 'config.php';
require_once 'mail_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['status' => 'error', 'message' => 'Geçersiz istek metodu.'], 405);
}

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

$email = filter_var(trim($input['email'] ?? ''), FILTER_SANITIZE_EMAIL);

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['status' => 'error', 'message' => 'Geçerli bir e-posta adresi girin.'], 400);
}

try {
    $stmt = $pdo->prepare("SELECT id, full_name, is_verified FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        // Güvenlik: Kullanıcı olsun olmasın aynı mesajı ver (email enumeration saldırısını engelle)
        jsonResponse(['status' => 'success', 'message' => 'Eğer bu e-posta kayıtlıysa, yeni bir doğrulama kodu gönderildi.']);
    }

    if ($user['is_verified'] == 1) {
        jsonResponse(['status' => 'error', 'message' => 'Bu hesap zaten doğrulanmış. Giriş yapabilirsiniz.'], 400);
    }

    // Yeni doğrulama kodu oluştur
    $verification_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $expires_at = date('Y-m-d H:i:s', strtotime('+15 minutes'));

    $updateStmt = $pdo->prepare("UPDATE users SET verification_code = ?, verification_expires_at = ? WHERE id = ?");
    $updateStmt->execute([$verification_code, $expires_at, $user['id']]);

    // E-posta gönder
    $htmlBody = buildVerificationEmail($user['full_name'], $verification_code);
    $textBody = "Merhaba {$user['full_name']},\n\nYeni doğrulama kodunuz: $verification_code\n\nBu kod 15 dakika geçerlidir.";

    $mailResult = sendMail($email, $user['full_name'], 'Zeta Pilates - Yeni Doğrulama Kodu', $htmlBody, $textBody);

    if (!$mailResult['success']) {
        error_log("Resend code email failed for $email: " . $mailResult['error']);
    }

    jsonResponse(['status' => 'success', 'message' => 'Yeni doğrulama kodu e-posta adresinize gönderildi.']);

} catch (Exception $e) {
    error_log('Resend code error: ' . $e->getMessage());
    jsonResponse(['status' => 'error', 'message' => 'Kod gönderilirken bir hata oluştu.'], 500);
}
?>
