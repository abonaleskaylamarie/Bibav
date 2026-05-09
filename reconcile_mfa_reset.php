<?php
/**
 * MFA RECONCILIATION & RESET TOOL (V2.1)
 * INDUSTRIAL FORENSIC SECURITY SUITE
 * 
 * Purpose: Emergency reset and re-synchronization of Google Authenticator TOTP secrets.
 * Use case: When device clock drift or database migration invalidates existing QR codes.
 */
require_once 'includes/db_connect.php';
require_once 'includes/totp_helper.php';
require_once 'includes/theme_toggle_loader.php';
require_once 'includes/icons.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$themeCfg = getThemeToggleConfig();
$themeOptions = $themeCfg['user_toggle_themes'] ?? ['violet', 'red'];
$themeDefault = $themeCfg['default_theme'] ?? $themeOptions[0];

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $email = $_POST['email'] ?? '';

    if ($action === 'reset' && !empty($email)) {
        try {
            // Generate NEW sovereign secret
            $newSecret = TOTPHelper::generateSecret();
            $stmt = $pdo->prepare("UPDATE users SET mfa_secret = ?, mfa_enrolled = 0 WHERE email = ?");
            $stmt->execute([$newSecret, $email]);
            
            if ($stmt->rowCount() > 0) {
                $message = "CRITICAL: MFA Secret for $email has been purged and re-provisioned.";
                $messageType = 'success';
            } else {
                $message = "IDENTITY FAILURE: No node found for $email.";
                $messageType = 'warning';
            }
        } catch (Exception $e) {
            $message = "ENGINE ERROR: " . $e->getMessage();
            $messageType = 'error';
        }
    }
}

$userData = null;
$searchEmail = $_GET['email'] ?? ($_POST['email'] ?? '');
if (!empty($searchEmail)) {
    $stmt = $pdo->prepare("SELECT email, first_name, last_name, mfa_secret, mfa_enrolled FROM users WHERE email = ?");
    $stmt->execute([$searchEmail]);
    $userData = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MFA Reconciliation - BIBAV Industrial</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <script src="js/qrcode.min.js"></script>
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
            overflow-x: hidden;
        }

        .nebula-bg {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 50% 50%, rgba(0, 210, 255, 0.05), transparent 70%);
            z-index: -1;
        }

        .reconcile-container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .industrial-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            position: relative;
            overflow: hidden;
        }

        .industrial-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 4px;
            background: linear-gradient(90deg, var(--neon-blue), var(--neon-magenta));
        }

        .header-icon {
            width: 64px; height: 64px;
            border-radius: 16px;
            background: rgba(0, 210, 255, 0.1);
            border: 1px solid var(--neon-blue);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px auto;
            box-shadow: 0 0 20px rgba(0, 210, 255, 0.2);
        }

        .title {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .subtitle {
            text-align: center;
            color: #888;
            font-size: 0.85rem;
            margin-bottom: 32px;
        }

        .search-box {
            position: relative;
            margin-bottom: 24px;
        }

        .form-input {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 14px 16px;
            color: #fff;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            border-color: var(--neon-blue);
            box-shadow: 0 0 15px rgba(0, 210, 255, 0.1);
            outline: none;
        }

        .btn-search {
            position: absolute;
            right: 8px; top: 8px;
            background: var(--neon-blue);
            border: none;
            border-radius: 8px;
            padding: 6px 16px;
            color: #000;
            font-weight: 600;
            font-size: 0.75rem;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .btn-search:hover { transform: scale(1.05); }

        .user-node {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 24px;
            margin-top: 24px;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .node-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .status-badge {
            font-size: 0.65rem;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            font-weight: 700;
        }

        .status-enrolled { background: rgba(5, 255, 161, 0.1); color: var(--neon-cyan); border: 1px solid var(--neon-cyan); }
        .status-pending { background: rgba(255, 42, 109, 0.1); color: var(--neon-magenta); border: 1px solid var(--neon-magenta); }

        .qr-wrapper {
            background: #fff;
            padding: 12px;
            border-radius: 16px;
            width: 200px;
            height: 200px;
            margin: 20px auto;
            box-shadow: 0 0 30px rgba(0,0,0,0.3);
        }

        .btn-reset {
            width: 100%;
            background: linear-gradient(135deg, var(--neon-magenta), #c026d3);
            border: none;
            border-radius: 12px;
            padding: 16px;
            color: #fff;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            margin-top: 16px;
            transition: all 0.3s ease;
        }

        .btn-reset:hover {
            box-shadow: 0 0 20px rgba(255, 42, 109, 0.3);
            transform: translateY(-2px);
        }

        .alert {
            padding: 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 24px;
            text-align: center;
        }

        .alert-success { background: rgba(5, 255, 161, 0.1); border: 1px solid var(--neon-cyan); color: var(--neon-cyan); }
        .alert-warning { background: rgba(255, 171, 0, 0.1); border: 1px solid #ffab00; color: #ffab00; }
        .alert-error { background: rgba(255, 42, 109, 0.1); border: 1px solid var(--neon-magenta); color: var(--neon-magenta); }

        .key-display {
            font-family: 'JetBrains Mono', monospace;
            background: #000;
            padding: 8px;
            border-radius: 4px;
            color: var(--neon-cyan);
            font-size: 0.75rem;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="nebula-bg"></div>

    <div class="reconcile-container">
        <div class="industrial-card">
            <div class="header-icon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--neon-blue)" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="M12 8v4"></path>
                    <path d="M12 16h.01"></path>
                </svg>
            </div>
            <h1 class="title">MFA Reconcile</h1>
            <p class="subtitle">Emergency Multi-Factor Authentication Synchronization</p>

            <?php if ($message): ?>
                <div class="alert alert-<?= $messageType ?>"><?= $message ?></div>
            <?php endif; ?>

            <form action="" method="GET">
                <div class="search-box">
                    <input type="email" name="email" class="form-input" placeholder="User Email Identity..." value="<?= htmlspecialchars($searchEmail) ?>" required>
                    <button type="submit" class="btn-search">AUDIT</button>
                </div>
            </form>

            <?php if ($userData): ?>
                <div class="user-node">
                    <div class="node-header">
                        <div>
                            <div style="font-size: 1rem; font-weight: 600;"><?= htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']) ?></div>
                            <div style="font-size: 0.75rem; color: #666;"><?= htmlspecialchars($userData['email']) ?></div>
                        </div>
                        <div class="status-badge <?= $userData['mfa_enrolled'] ? 'status-enrolled' : 'status-pending' ?>">
                            <?= $userData['mfa_enrolled'] ? 'Active' : 'Unverified' ?>
                        </div>
                    </div>

                    <?php if ($userData['mfa_secret']): ?>
                        <div id="qrCode" class="qr-wrapper"></div>
                        <div class="key-display">
                            SECRET: <?= $userData['mfa_secret'] ?>
                        </div>
                        <script>
                            new QRCode(document.getElementById("qrCode"), {
                                text: "<?= TOTPHelper::getQRCodeUri($userData['email'], $userData['mfa_secret']) ?>",
                                width: 176,
                                height: 176,
                                colorDark : "#000000",
                                colorLight : "#ffffff",
                                correctLevel : QRCode.CorrectLevel.H
                            });
                        </script>
                    <?php else: ?>
                        <div class="alert alert-warning" style="margin-top:20px;">No MFA secret provisioned for this account.</div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <input type="hidden" name="email" value="<?= htmlspecialchars($userData['email']) ?>">
                        <input type="hidden" name="action" value="reset">
                        <button type="submit" class="btn-reset">
                            RESET & RE-PROVISION
                        </button>
                    </form>
                </div>
            <?php elseif ($searchEmail): ?>
                <div class="alert alert-error">IDENTITY NOT FOUND IN LOCAL AUDIT LOGS.</div>
            <?php endif; ?>
            
            <div style="text-align:center; margin-top:32px;">
                <a href="login.php" style="color:var(--neon-blue); font-size:0.75rem; text-decoration:none; opacity:0.6;">RETURN TO TERMINAL GATEWAY</a>
            </div>
        </div>
    </div>
</body>
</html>
