<?php
// Backend/api/verify_email.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['status' => 'error', 'message' => 'Geçersiz istek metodu.'], 405);
}

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

$email = filter_var(trim($input['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$code = trim($input['code'] ?? '');

if (empty($email) || empty($code)) {
    jsonResponse(['status' => 'error', 'message' => 'E-posta ve kod zorunludur.'], 400);
}

try {
    $stmt = $pdo->prepare("SELECT id, verification_code, verification_expires_at FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        jsonResponse(['status' => 'error', 'message' => 'Kullanıcı bulunamadı.'], 404);
    }

    if (!hash_equals($user['verification_code'], $code)) {
        jsonResponse(['status' => 'error', 'message' => 'Geçersiz doğrulama kodu.'], 400);
    }

    if (strtotime($user['verification_expires_at']) < time()) {
        jsonResponse(['status' => 'error', 'message' => 'Doğrulama kodunun süresi dolmuş.'], 400);
    }

    // Doğrula
    $updateStmt = $pdo->prepare("UPDATE users SET is_verified = 1, verification_code = NULL, verification_expires_at = NULL WHERE id = ?");
    $updateStmt->execute([$user['id']]);

    jsonResponse(['status' => 'success', 'message' => 'E-posta adresiniz başarıyla doğrulandı. Giriş yapabilirsiniz.']);

} catch (Exception $e) {
    error_log('Verify email error: ' . $e->getMessage());
    jsonResponse(['status' => 'error', 'message' => 'Doğrulama sırasında bir hata oluştu.'], 500);
}
?>
