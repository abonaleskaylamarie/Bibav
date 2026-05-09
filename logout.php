<?php
// logout.php
require_once 'includes/db_connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

// Log logout event before destroying session
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $name = $_SESSION['name'] ?? 'Unknown';
    $role = $_SESSION['role'] ?? 'unknown';
    $login_time = $_SESSION['login_time'] ?? null;
    
    $duration = $login_time ? round((time() - strtotime($login_time)) / 60, 1) . ' minutes' : 'N/A';
    
    $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
    $stmt->execute([$uid]);
    $email = $stmt->fetchColumn() ?: 'unknown';
    
    $pdo->prepare("INSERT INTO activity_logs (user_id, action, description, ip_address, target_email, details) VALUES (?, ?, ?, ?, ?, ?)")
        ->execute([
            $uid,
            'Logout',
            $name . ' (' . ucfirst($role) . ') logged out. Session duration: ' . $duration,
            $ip,
            $email,
            json_encode(['role' => $role, 'logout_time' => date('Y-m-d H:i:s'), 'session_duration' => $duration, 'login_time' => $login_time])
        ]);
}

session_unset();
session_destroy();
header("Location: login.php");
exit;
?>
