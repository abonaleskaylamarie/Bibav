<?php
require_once 'includes/db_connect.php';
require_once 'includes/auth.php';
require_once 'includes/theme_toggle_loader.php';
require_once 'includes/icons.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if already logged in
if (isLoggedIn()) {
    $role = $_SESSION['role'] ?? 'customer';
    if ($role === 'superadmin') header("Location: admin/index.php");
    elseif ($role === 'admin') header("Location: staff/index.php");
    else header("Location: customer/index.php");
    exit;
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
    <title>Login - BIBAV</title>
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
        html, body { background: var(--bg-obsidian) !important; color: var(--text-primary) !important; }
        .auth-island { 
            background: var(--glass-bg); 
            backdrop-filter: var(--glass-blur);
            border: 1px solid var(--glass-border);
            border-radius: 40px; 
            box-shadow: var(--apple-glass-shadow); 
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1); 
            pointer-events: auto !important; 
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        /* MFA Overlay and UI */
        #mfaOverlay { display: none; margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--glass-border); }
        .mfa-code-input {
            letter-spacing: 12px;
            font-size: 1.5rem;
            text-align: center;
            font-family: 'Orbitron', sans-serif;
            background: rgba(var(--theme-primary-rgb), 0.1) !important;
            border-color: var(--neon-cyan) !important;
            color: var(--neon-cyan) !important;
        }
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
    <script src="js/qrcode.min.js"></script>
</head>

<body data-theme="<?= htmlspecialchars($themeDefault, ENT_QUOTES, 'UTF-8') ?>">
    <div class="nebula-bg"></div>

    <nav class="glass-nav" style="border-radius: 20px; top: 16px; height: 60px;">
        <a href="index.php" class="logo" style="font-size: 1.2rem;">
            <span class="logo-accent">BIBAV</span>
        </a>
        <a href="index.php" class="btn btn-outline-glass" style="padding: 6px 16px; font-size: 0.8rem;">BACK</a>
    </nav>

    <div class="auth-wrapper">
        <div class="auth-island glass-card">
            <div class="auth-header">
                <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(0, 210, 255, 0.1); border: 1px solid var(--neon-blue); display: flex; align-items: center; justify-content: center; margin: 0 auto 24px auto; box-shadow: 0 0 30px rgba(0, 210, 255, 0.2);">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--neon-blue)" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                </div>
                <h1 class="auth-title">Account Login</h1>
                <p class="auth-subtitle">Welcome back. Please enter your credentials.</p>
            </div>

            <div id="authError" style="display:none; background:rgba(255,42,109,0.08); border:1px solid var(--neon-magenta); padding:16px; border-radius:12px; margin-bottom:32px; text-align:center; font-size:0.85rem; font-family:'Outfit', sans-serif;">
            </div>

            <form id="loginForm">
                <div id="loginStep">
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" id="email" class="form-input" placeholder="id@bibav.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" id="password" class="form-input" placeholder="••••••••" required>
                    </div>
                    <button type="submit" id="submitBtn" class="btn btn-primary" style="width:100%; height: 56px; font-size: 1.1rem; margin-top: 16px;">
                        LOGIN
                    </button>
                    <div style="text-align:center; margin-top:20px;">
                        <a href="forgot_password.php" class="auth-link" style="font-size:0.85rem; color:var(--dash-text-muted);">Forgot your password? (Reset Password)</a>
                    </div>
                </div>

                <div id="mfaOverlay">
                    <div style="text-align:center; margin-bottom:20px;">
                        <div style="font-size:0.75rem; color:var(--neon-cyan); text-transform:uppercase; letter-spacing:2px; margin-bottom:10px;">Verification Required</div>
                        <p style="color:var(--text-dim); font-size:0.85rem;">Enter the 6-digit code from Google Authenticator.</p>
                    </div>
                    <div class="form-group">
                        <input type="text" id="mfaCode" class="form-input mfa-code-input" maxlength="6" placeholder="000000">
                    </div>
                    <button type="button" id="verifyMfaBtn" class="btn btn-primary" style="width:100%; height: 56px; background: linear-gradient(135deg, var(--neon-cyan), var(--neon-blue));">
                        VERIFY & LOGIN
                    </button>
                    <button type="button" onclick="location.reload()" class="btn btn-outline-glass" style="width:100%; margin-top:20px; height:48px; font-size:0.8rem;">
                        CANCEL
                    </button>
                </div>

                <!-- Mandatory Setup Overlay -->
                <div id="mfaSetupOverlay" style="display:none;">
                    <div style="text-align:center; margin-bottom:24px;">
                        <div style="font-size:0.75rem; color:var(--neon-magenta); text-transform:uppercase; letter-spacing:2px; margin-bottom:10px;">Security Setup Required</div>
                        <p style="color:var(--text-dim); font-size:0.85rem;">Mandatory Google Authenticator link required for BIBAV Access.</p>
                    </div>
                    
                    <div id="setupQrDisplay" style="width:180px; height:180px; background:#fff; padding:10px; border-radius:16px; margin:0 auto 20px auto; box-shadow:0 0 30px rgba(var(--theme-primary-rgb), 0.15);"></div>
                    
                    <div id="manualKeyBox" style="display:none; text-align:center; margin-bottom:20px; padding:12px; background:rgba(255,255,255,0.05); border-radius:12px;">
                        <div style="font-size:0.6rem; color:var(--dash-text-muted); text-transform:uppercase; margin-bottom:4px;">Manual Setup Key</div>
                        <div id="manualKeyValue" style="font-family:monospace; color:var(--neon-cyan); letter-spacing:1px; font-size:0.9rem;"></div>
                    </div>

                    <div class="form-group" style="margin-bottom:16px;">
                        <input type="text" id="mfaSetupCode" class="form-input mfa-code-input" maxlength="6" placeholder="000000">
                    </div>

                    <button type="button" id="finalizeSetupBtn" class="btn btn-primary" style="width:100%; height:56px; background:linear-gradient(135deg, var(--neon-magenta), var(--neon-blue));">
                        FINALIZE SECURITY SYNC
                    </button>
                    
                    <button type="button" onclick="document.getElementById('manualKeyBox').style.display='block'; this.style.display='none';" class="btn btn-outline-glass" style="width:100%; margin-top:12px; font-size:0.7rem; height:40px;">
                        CAN'T SCAN QR? (MANUAL KEY)
                    </button>
                </div>
            </form>

            <p class="auth-footer" id="registerFooter">
                Don't have an account?
                <a href="register.php" class="auth-link" style="border-bottom: 2px solid var(--neon-cyan); padding-bottom: 2px;">Register Account</a>
            </p>
        </div>
    </div>

    <!-- Firebase Auth Logic -->
    <script type="module">
        import { loginUser, verifyMfaCode, enrollMfa, finalizeMfaEnrollment } from './js/firebase_auth_handler.js?v=<?= time() ?>';

        const loginForm = document.getElementById('loginForm');
        const loginStep = document.getElementById('loginStep');
        const authHeader = document.querySelector('.auth-header');
        const mfaOverlay = document.getElementById('mfaOverlay');
        const mfaSetupOverlay = document.getElementById('mfaSetupOverlay');
        const mfaRecoveryOverlay = document.getElementById('mfaRecoveryOverlay');
        const mfaRecoveryInputOverlay = document.getElementById('mfaRecoveryInputOverlay');
        const authError = document.getElementById('authError');
        const submitBtn = document.getElementById('submitBtn');
        const registerFooter = document.getElementById('registerFooter');
        
        let mfaResolver = null;
        let totpSecret = null;
        let activeUser = null;

        const showError = (msg, email = null) => {
            authError.innerHTML = msg;
            authError.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'LOGIN';

            // Security Bridge: Report failure to Activity Logs
            if (email) {
                fetch('api/log_failed_login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email: email, reason: msg })
                }).catch(err => console.error("Security Bridge Offline:", err));
            }
        };

        const bridgeToSession = async (user) => {
            const idToken = await user.getIdToken();
            const response = await fetch('api/verify_firebase_token.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    email: user.email,
                    uid: user.uid,
                    idToken: idToken,
                    name: user.displayName
                })
            });
            const result = await response.json();
            if (result.success) {
                // Cloud Sync Bridge (V31.1): Force identity alignment if Admin changed data
                if (result.sync_needed) {
                    try {
                        console.log("Cloud Identity Sync Required: Aligning Firebase Console...");
                        const dbEmailRes = await fetch('api/get_current_email.php');
                        const dbData = await dbEmailRes.json();
                        if (dbData.email && dbData.email !== user.email) {
                            await user.updateEmail(dbData.email);
                            await fetch('api/clear_sync_flag.php'); // Mark as resolved
                            console.log("Cloud Identity Harmonized.");
                        }
                    } catch (syncErr) {
                        console.warn("Cloud Sync Deferred: ", syncErr.message);
                    }
                }
                window.location.href = result.redirect;
            } else {
                showError(result.message);
            }
        };

        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            authError.style.display = 'none';
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="loading-spinner"></span> LOGGING IN...';

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            const res = await loginUser(email, password);
            if (res.success) {
                activeUser = res.user;
                // Account Protection Enforcer: Check local enrollment status
                const setupRes = await enrollMfa(activeUser);
                
                if (setupRes.success) {
                    if (setupRes.enrolled) {
                        // User is already secured: Show verification gate
                        loginStep.style.display = 'none';
                        authHeader.style.display = 'none';
                        registerFooter.style.display = 'none';
                        mfaOverlay.style.display = 'block';
                    } else {
                        // Forcing Initial MFA Setup (FREE Forever)
                        const totpSecret = setupRes.totpSecret;
                        document.getElementById('setupQrDisplay').innerHTML = "";
                        new QRCode(document.getElementById('setupQrDisplay'), { text: setupRes.otpauthUri, width: 160, height: 160 });
                        document.getElementById('manualKeyValue').innerText = totpSecret.secretKey;
                        
                        loginStep.style.display = 'none';
                        authHeader.style.display = 'none';
                        registerFooter.style.display = 'none';
                        mfaSetupOverlay.style.display = 'block';
                    }
                } else {
                    showError("Local Security Hub initialization failed: " + setupRes.message);
                }
            } else {
                showError(res.message, email);
            }
        });

        document.getElementById('verifyMfaBtn').addEventListener('click', async () => {
            const code = document.getElementById('mfaCode').value;
            if (!code || code.length !== 6) {
                showError("Please enter a valid 6-digit code.");
                return;
            }

            const res = await verifyMfaCode(activeUser, code);
            if (res.success) {
                // Bridge to Session is handled by verify_local.php, but we redirect here
                window.location.href = res.redirect;
            } else {
                showError(res.message, document.getElementById('email').value);
            }
        });

        document.getElementById('finalizeSetupBtn').addEventListener('click', async () => {
            const code = document.getElementById('mfaSetupCode').value;
            if (!code || code.length !== 6) {
                showError("Verification code must be 6 digits.");
                return;
            }

            const res = await finalizeMfaEnrollment(activeUser, null, code);
            if (res.success) {
                // Bridge successful, enter dashboard
                location.reload(); 
            } else {
                showError(res.message);
            }
        });
    </script>
    <script src="js/theme_toggle.js?v=<?= time() ?>"></script>
</body>

</html>