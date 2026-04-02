<?php
// Backend/api/schedule.php
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];

try {
    // Kullanıcının gelecekteki derslerini getir
    $stmt = $pdo->prepare("
        SELECT class_date, class_time, class_type, status
        FROM schedules
        WHERE user_id = ? AND class_date >= CURDATE()
        ORDER BY class_date ASC, class_time ASC
    ");
    $stmt->execute([$user_id]);
    $schedules = $stmt->fetchAll();

    jsonResponse([
        'status' => 'success',
        'data' => $schedules
    ]);
} catch (Exception $e) {
    jsonResponse(['status' => 'error', 'message' => 'Ders programı alınırken hata oluştu.'], 500);
}
?>
