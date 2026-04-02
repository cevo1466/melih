<?php
// Backend/api/register.php
require_once 'config.php';
require_once 'mail_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['status' => 'error', 'message' => 'Geçersiz istek metodu.'], 405);
}

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

$full_name = htmlspecialchars(trim($input['full_name'] ?? ''), ENT_QUOTES, 'UTF-8');
$email = filter_var(trim($input['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password = $input['password'] ?? '';

if (empty($full_name) || empty($email) || empty($password)) {
    jsonResponse(['status' => 'error', 'message' => 'Ad Soyad, E-posta ve Şifre zorunludur.'], 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['status' => 'error', 'message' => 'Geçerli bir e-posta adresi girin.'], 400);
}

if (strlen($password) < 6) {
    jsonResponse(['status' => 'error', 'message' => 'Şifreniz en az 6 karakter olmalıdır.'], 400);
}

try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        jsonResponse(['status' => 'error', 'message' => 'Bu e-posta adresi ile zaten bir hesap mevcut.'], 409);
    }

    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    // 6 haneli doğrulama kodu oluştur (kriptografik olarak güvenli)
    $verification_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $expires_at = date('Y-m-d H:i:s', strtotime('+15 minutes'));

    $insertStmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role, verification_code, verification_expires_at) VALUES (?, ?, ?, 'student', ?, ?)");
    $insertStmt->execute([$full_name, $email, $password_hash, $verification_code, $expires_at]);

    // PHPMailer ile SMTP üzerinden e-posta gönder
    $htmlBody = buildVerificationEmail($full_name, $verification_code);
    $textBody = "Merhaba $full_name,\n\nZeta Pilates doğrulama kodunuz: $verification_code\n\nBu kod 15 dakika geçerlidir.";

    $mailResult = sendMail($email, $full_name, 'Zeta Pilates Doğrulama Kodu', $htmlBody, $textBody);

    if (!$mailResult['success']) {
        error_log("Verification email failed for $email: " . $mailResult['error']);
    }

    jsonResponse([
        'status' => 'success',
        'message' => 'Kayıt başarılı! Lütfen e-postanıza gelen doğrulama kodunu girin.',
        'data' => [
            'email' => $email
        ]
    ], 201);

} catch (Exception $e) {
    error_log('Register error: ' . $e->getMessage());
    jsonResponse(['status' => 'error', 'message' => 'Kayıt olurken sunucu hatası oluştu.'], 500);
}
?>
