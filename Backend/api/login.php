<?php
// Backend/api/login.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['status' => 'error', 'message' => 'Geçersiz istek metodu.'], 405);
}

// JSON olarak gelen veriyi al
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE); // Json'ı Diziye çevir

$email = filter_var(trim($input['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password = $input['password'] ?? '';

if (empty($email) || empty($password)) {
    jsonResponse(['status' => 'error', 'message' => 'E-posta ve şifre zorunludur.'], 400);
}

try {
    // Kullanıcıyı veritabanından e-posta adresi ile bul
    $stmt = $pdo->prepare("SELECT id, full_name, password_hash, role, is_verified FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        
        // E-posta doğrulama kontrolü
        if ($user['is_verified'] == 0) {
            jsonResponse([
                'status' => 'error', 
                'message' => 'Lütfen e-posta adresinizi doğrulayın.',
                'need_verification' => true,
                'email' => $email
            ], 403);
        }

        // Oturum bilgilerini ayarla
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];

        jsonResponse([
            'status' => 'success',
            'message' => 'Giriş başarılı.',
            'data' => [
                'user_id' => $user['id'],
                'full_name' => $user['full_name'],
                'role' => $user['role']
            ]
        ]);
    } else {
        jsonResponse(['status' => 'error', 'message' => 'E-posta veya şifre hatalı.'], 401);
    }
} catch (Exception $e) {
    error_log('Login error: ' . $e->getMessage());
    jsonResponse(['status' => 'error', 'message' => 'Sunucu hatası oluştu.'], 500);
}
?>
