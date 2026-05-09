<?php
require_once 'includes/db_connect.php';
require_once 'includes/auth.php';
require_once 'includes/theme_toggle_loader.php';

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
    <title>Register - BIBAV</title>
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
        .auth-island { max-width: 600px; border-radius: 40px; box-shadow: 0 40px 100px rgba(0, 0, 0, 0.8), inset 0 0 0 1px rgba(255, 255, 255, 0.1); animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1); pointer-events: auto !important; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .password-requirements { font-size: 0.75rem; color: var(--text-dim); margin-top: 8px; line-height: 1.4; }
        .requirement-item { display: flex; align-items: center; gap: 6px; margin-bottom: 2px; }
        .requirement-item.valid { color: var(--neon-cyan); }
        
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
        <a href="index.php" class="btn btn-outline-glass" style="padding: 6px 16px; font-size: 0.8rem;">BACK</a>
    </nav>

    <div class="auth-wrapper" style="padding: 100px 0;">
        <div class="auth-island glass-card">
            <div class="auth-header">
                <div style="width: 80px; height: 80px; border-radius: 24px; background: rgba(138, 43, 226, 0.1); border: 1px solid var(--neon-purple); display: flex; align-items: center; justify-content: center; margin: 0 auto 24px auto; box-shadow: 0 0 30px rgba(138, 43, 226, 0.2);">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--neon-purple)" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                </div>
                <h1 class="auth-title">Register</h1>
                <p class="auth-subtitle">Join the BIBAV community and start procuring today.</p>
            </div>

            <div id="statusMsg" style="display:none; padding:16px; border-radius:12px; margin-bottom:32px; text-align:center; font-size:0.85rem; font-family:'Outfit', sans-serif; border: 1px solid transparent;">
            </div>

            <form id="registerForm">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">First Name</label>
                        <input type="text" id="first_name" class="form-input" placeholder="First" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name</label>
                        <input type="text" id="last_name" class="form-input" placeholder="Last" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" id="email" class="form-input" placeholder="id@bibav.com" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" id="password" class="form-input" placeholder="••••••••" required>
                    <div class="password-requirements" id="passRequirements">
                        <div class="requirement-item" data-req="len">• At least 8 characters</div>
                        <div class="requirement-item" data-req="mix">• Uppercase & Lowercase letters</div>
                        <div class="requirement-item" data-req="num">• Numbers</div>
                        <div class="requirement-item" data-req="spec">• Special characters</div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nearest Office Branch</label>
                    <select id="branch" class="form-input" required style="cursor: pointer;">
                        <option value="TAYTAY">BIBAV TAYTAY (Rizal)</option>
                        <option value="PASIG">BIBAV PASIG (Metro Manila)</option>
                    </select>
                </div>

                <button type="submit" id="submitBtn" class="btn btn-primary" style="width:100%; height: 56px; font-size: 1.1rem; margin-top: 16px;">
                    CREATE ACCOUNT
                </button>
            </form>

            <p class="auth-footer">
                Already have an account?
                <a href="login.php" class="auth-link" style="font-size: 1rem; border-bottom: 2px solid var(--neon-cyan); padding-bottom: 2px;">Login</a>
            </p>
        </div>
    </div>

    <!-- Firebase Registration Logic -->
    <script type="module">
        import { auth, validatePasswordStrength } from './js/firebase_auth_handler.js';
        import { createUserWithEmailAndPassword, deleteUser, updateProfile } from "https://www.gstatic.com/firebasejs/12.12.0/firebase-auth.js";

        const registerForm = document.getElementById('registerForm');
        const statusMsg = document.getElementById('statusMsg');
        const submitBtn = document.getElementById('submitBtn');
        const passwordInput = document.getElementById('password');

        const showStatus = (msg, type = 'error') => {
            statusMsg.innerHTML = msg;
            statusMsg.style.display = 'block';
            statusMsg.style.background = type === 'error' ? 'rgba(255,42,109,0.1)' : 'rgba(16,185,129,0.1)';
            statusMsg.style.border = type === 'error' ? '1px solid var(--neon-magenta)' : '1px solid #10b981';
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'CREATE ACCOUNT';
        };

        passwordInput.addEventListener('input', () => {
            const val = passwordInput.value;
            const res = validatePasswordStrength(val);
        });

        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            statusMsg.style.display = 'none';
            
            const first_name = document.getElementById('first_name').value;
            const last_name = document.getElementById('last_name').value;
            const email = document.getElementById('email').value;
            const password = passwordInput.value;
            const branch = document.getElementById('branch').value;

            // 1. Validate Strength
            const strength = validatePasswordStrength(password);
            if (!strength.valid) {
                showStatus(strength.message);
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="loading-spinner"></span> REGISTERING...';

            let firebaseUser = null;
            try {
                // 2. Create in Firebase
                const userCredential = await createUserWithEmailAndPassword(auth, email, password);
                firebaseUser = userCredential.user;

                // Sync Display Name to Firebase Cloud
                await updateProfile(firebaseUser, {
                    displayName: first_name + ' ' + last_name
                });

                // 3. Save to MySQL
                const response = await fetch('api/register_sync.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        uid: firebaseUser.uid,
                        email: email,
                        first_name: first_name,
                        last_name: last_name,
                        branch: branch
                    })
                });

                const result = await response.json();
                if (result.success) {
                    showStatus("Account created successfully! Redirecting...", 'success');
                    setTimeout(() => window.location.href = result.redirect, 1500);
                } else {
                    await deleteUser(firebaseUser);
                    showStatus(result.message);
                }

            } catch (error) {
                showStatus(error.message);
            }
        });
    </script>
    <script src="js/theme_toggle.js?v=<?= time() ?>"></script>
</body>

</html>