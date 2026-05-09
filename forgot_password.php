<?php
require_once 'includes/db_connect.php';
require_once 'includes/theme_toggle_loader.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$themeCfg = getThemeToggleConfig();
$themeOptions = $themeCfg['user_toggle_themes'] ?? ['violet', 'red'];
$themeDefault = $themeCfg['default_theme'] ?? $themeOptions[0];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Recovery - BIBAV</title>
    <script>
        window.BibavThemeOptions = <?= json_encode(array_values($themeOptions)) ?>;
        window.BibavThemeDefaultTheme = <?= json_encode($themeDefault) ?>;
        (function () {
            try {
                var savedTheme = localStorage.getItem('bibav_theme_mode');
                var allowed = window.BibavThemeOptions || ['violet', 'red'];
                var fallback = window.BibavThemeDefaultTheme || allowed[0];
                if (!allowed.includes(savedTheme)) savedTheme = fallback;
                document.documentElement.setAttribute('data-theme', savedTheme);
            } catch (e) {}
        })();
    </script>
    <style>
        html, body { background: var(--bg-obsidian, #010107) !important; color: var(--text-primary, #fff) !important; }
        .auth-island { border-radius: 40px; box-shadow: 0 40px 100px rgba(0, 0, 0, 0.8), inset 0 0 0 1px rgba(255, 255, 255, 0.1); animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1); pointer-events: auto !important; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .loading-spinner {
            width: 24px; height: 24px;
            border: 3px solid rgba(255,255,255,0.1);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            display: inline-block;
            vertical-align: middle;
            margin-right: 10px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>

<body data-theme="<?= htmlspecialchars($themeDefault, ENT_QUOTES, 'UTF-8') ?>">
    <div class="nebula-bg"></div>

    <nav class="glass-nav" style="border-radius: 20px; top: 16px; height: 60px;">
        <a href="index.php" class="logo" style="font-size: 1.2rem;">
            <span class="logo-accent">BIBAV</span>
        </a>
        <a href="login.php" class="btn btn-outline-glass" style="padding: 6px 16px; font-size: 0.8rem;">BACK TO LOGIN</a>
    </nav>

    <div class="auth-wrapper">
        <div class="auth-island glass-card">
            <div class="auth-header">
                <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(0, 210, 255, 0.1); border: 1px solid var(--neon-blue); display: flex; align-items: center; justify-content: center; margin: 0 auto 24px auto; box-shadow: 0 0 30px rgba(0, 210, 255, 0.2);">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--neon-blue)" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                </div>
                <h1 class="auth-title">Reset Password</h1>
                <p class="auth-subtitle">No worries. Enter your email below and we'll send you a link to reset your password.</p>
            </div>

            <div id="statusMsg" style="display:none; padding:16px; border-radius:12px; margin-bottom:32px; text-align:center; font-size:0.85rem; font-family:'Outfit', sans-serif; border: 1px solid transparent;">
            </div>

            <form id="recoveryForm">
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" id="email" class="form-input" placeholder="id@bibav.com" required>
                </div>

                <button type="submit" id="submitBtn" class="btn btn-primary" style="width:100%; height: 56px; font-size: 1.1rem; margin-top: 16px;">
                    SEND RESET LINK
                </button>
            </form>

            <p class="auth-footer" style="padding-top:16px;">
                Remembered your password?
                <a href="login.php" class="auth-link" style="font-size: 1rem; border-bottom: 2px solid var(--neon-cyan); padding-bottom: 2px;">
                    Log In
                </a>
            </p>
        </div>
    </div>

    <!-- Firebase Recovery Logic -->
    <script type="module">
        import { resetPassword } from './js/firebase_auth_handler.js';

        const recoveryForm = document.getElementById('recoveryForm');
        const statusMsg = document.getElementById('statusMsg');
        const submitBtn = document.getElementById('submitBtn');

        recoveryForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            statusMsg.style.display = 'none';
            
            const email = document.getElementById('email').value;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="loading-spinner"></span> SENDING...';

            const res = await resetPassword(email);
            
            statusMsg.style.display = 'block';
            statusMsg.innerHTML = res.message;
            if (res.success) {
                statusMsg.style.background = 'rgba(16,185,129,0.1)';
                statusMsg.style.border = '1px solid #10b981';
                submitBtn.innerHTML = 'CHECK YOUR EMAIL';
            } else {
                statusMsg.style.background = 'rgba(255,42,109,0.1)';
                statusMsg.style.border = '1px solid var(--neon-magenta)';
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'TRY AGAIN';
            }
        });
    </script>
    <script src="js/theme_toggle.js?v=<?= time() ?>"></script>
</body>

</html>