<?php
// Backend/api/user_data.php
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];

try {
    // Kullanıcının aktif paketlerini getir
    $stmt = $pdo->prepare("
        SELECT up.remaining_sessions, up.total_sessions_taken, p.name as package_name, p.type as package_type
        FROM user_packages up
        JOIN packages p ON up.package_id = p.id
        WHERE up.user_id = ? AND up.status = 'Active'
    ");
    $stmt->execute([$user_id]);
    $packages = $stmt->fetchAll();

    jsonResponse([
        'status' => 'success',
        'data' => [
            'packages' => $packages,
            'user' => [
                'full_name' => $_SESSION['full_name'],
                'role' => $_SESSION['role']
            ]
        ]
    ]);
} catch (Exception $e) {
    jsonResponse(['status' => 'error', 'message' => 'Veri alınırken hata oluştu.'], 500);
}
?>
