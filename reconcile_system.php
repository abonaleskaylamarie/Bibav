<?php
/**
 * DB SCHEMA RECONCILIATION & SYNC TOOL (V3.2)
 * INDUSTRIAL FORENSIC SECURITY SUITE
 * 
 * Purpose: Automatically align local database schema with current application requirements.
 * Fixes: "Engine Failure", "Unknown column", and activity logging bugs on new deployments.
 */
require_once 'includes/db_connect.php';
require_once 'includes/theme_toggle_loader.php';
require_once 'includes/icons.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$themeCfg = getThemeToggleConfig();
$themeOptions = $themeCfg['user_toggle_themes'] ?? ['violet', 'red'];
$themeDefault = $themeCfg['default_theme'] ?? $themeOptions[0];

$results = [];

function checkAndFixColumn($pdo, $table, $column, $definition, &$results) {
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
        if ($stmt->rowCount() === 0) {
            $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
            $results[] = ["status" => "success", "msg" => "Fixed: Added missing column `$column` to table `$table`."];
        } else {
            $results[] = ["status" => "info", "msg" => "Aligned: Column `$column` exists in table `$table`."];
        }
    } catch (Exception $e) {
        $results[] = ["status" => "error", "msg" => "Failed: Table `$table` or column `$column` check failed: " . $e->getMessage()];
    }
}

// 1. Ensure activity_logs table exists and is fully provisioned
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `activity_logs` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) DEFAULT NULL,
        `action` varchar(255) NOT NULL,
        `description` text,
        `ip_address` varchar(45) DEFAULT NULL,
        `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `target_email` varchar(255) DEFAULT NULL,
        `details` longtext DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    $results[] = ["status" => "success", "msg" => "Table `activity_logs` is provisioned."];
} catch (Exception $e) {
    $results[] = ["status" => "error", "msg" => "Failed to create `activity_logs`: " . $e->getMessage()];
}

// Check forensic columns in activity_logs
checkAndFixColumn($pdo, 'activity_logs', 'target_email', 'VARCHAR(255) DEFAULT NULL', $results);
checkAndFixColumn($pdo, 'activity_logs', 'details', 'LONGTEXT DEFAULT NULL', $results);

// 2. Ensure users table has MFA and Cloud Identity columns
checkAndFixColumn($pdo, 'users', 'mfa_secret', 'VARCHAR(255) DEFAULT NULL', $results);
checkAndFixColumn($pdo, 'users', 'mfa_enrolled', 'TINYINT(1) DEFAULT 0', $results);
checkAndFixColumn($pdo, 'users', 'master_pin_hash', 'VARCHAR(255) DEFAULT NULL', $results);
checkAndFixColumn($pdo, 'users', 'firebase_uid', 'VARCHAR(255) DEFAULT NULL', $results);
checkAndFixColumn($pdo, 'users', 'last_mfa_preview', 'TIMESTAMP NULL DEFAULT NULL', $results);

// 3. Ensure messaging tables have forensic integrity columns
checkAndFixColumn($pdo, 'messages', 'is_forensic', 'TINYINT(1) DEFAULT 0', $results);
checkAndFixColumn($pdo, 'message_group_members', 'joined_at', 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP', $results);

// 4. Ensure master_settings table exists for theme consistency
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `master_settings` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `setting_key` varchar(100) NOT NULL,
        `setting_value` text,
        PRIMARY KEY (`id`),
        UNIQUE KEY `setting_key` (`setting_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
} catch (Exception $e) { /* Ignore */ }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Reconcile - BIBAV Industrial</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <style>
        :root {
            --neon-blue: #00d2ff;
            --neon-magenta: #ff2a6d;
            --neon-cyan: #05ffa1;
            --bg-obsidian: #0a0a0f;
            --glass-bg: rgba(15, 15, 25, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            background: var(--bg-obsidian);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .reconcile-card {
            width: 100%;
            max-width: 700px;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .status-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .status-item {
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .status-success { border-left: 4px solid var(--neon-cyan); color: var(--neon-cyan); }
        .status-info { border-left: 4px solid var(--neon-blue); color: var(--neon-blue); opacity: 0.8; }
        .status-warning { border-left: 4px solid #ffab00; color: #ffab00; }
        .status-error { border-left: 4px solid var(--neon-magenta); color: var(--neon-magenta); }

        .btn-finish {
            width: 100%;
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-cyan));
            border: none;
            border-radius: 12px;
            padding: 16px;
            color: #000;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 40px;
            transition: all 0.3s ease;
        }

        .btn-finish:hover { transform: translateY(-2px); box-shadow: 0 0 20px rgba(0, 210, 255, 0.3); }
    </style>
</head>
<body>
    <div class="reconcile-card">
        <div class="header">
            <div style="width: 64px; height: 64px; background: rgba(0, 210, 255, 0.1); border: 1px solid var(--neon-blue); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--neon-blue)" stroke-width="2">
                    <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path>
                </svg>
            </div>
            <h1 style="font-size: 1.8rem; margin: 0; text-transform: uppercase; letter-spacing: 2px;">System Alignment</h1>
            <p style="color: #888; font-size: 0.9rem;">Reconciling Local Database with Security Engine V3.2</p>
        </div>

        <div class="status-list">
            <?php foreach ($results as $res): ?>
                <div class="status-item status-<?= $res['status'] ?>">
                    <?php if ($res['status'] === 'success'): ?>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <?php elseif ($res['status'] === 'error'): ?>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    <?php else: ?>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    <?php endif; ?>
                    <?= htmlspecialchars($res['msg']) ?>
                </div>
            <?php endforeach; ?>
        </div>

        <button onclick="location.href='login.php'" class="btn-finish">RETURN TO TERMINAL</button>
    </div>
</body>
</html>
