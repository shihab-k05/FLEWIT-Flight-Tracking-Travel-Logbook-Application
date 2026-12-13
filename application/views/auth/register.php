<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — FLEWIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.1/dist/sweetalert2.min.css">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: "DM Sans", Helvetica, sans-serif;
            min-height: 100vh;
            background: #f0f4f8;
            display: flex;
            flex-direction: column;
        }

        a { text-decoration: none; color: inherit; }

        /* ── PAGE WRAPPER ───────────────────────────────────────── */
        .page-wrap {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .auth-row {
            display: flex;
            flex: 1;
            min-height: 100vh;
        }

        /* ── LEFT PANEL ─────────────────────────────────────────── */
        .auth-left {
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
            padding: 48px 56px;
            background: #f0f4f8;
            overflow: hidden;
        }

        .hex-map {
            position: absolute;
            inset: 0;
            top: 280px;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background-image: url('<?= base_url('assets/icons/bg-map.png') ?>');
            /* background-size: 780px; */
            /* background-position: bottom; */
            background-repeat: no-repeat;
        }

        .auth-left-content {
            position: relative;
            z-index: 2;
        }

        .auth-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 48px;
        }
        .auth-logo img {
            height: 45px;
            width: auto;
        }

        .auth-headline {
            font-size: x-large;
            font-weight: 600;
            background: linear-gradient(140deg, rgba(1, 103, 186, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgb(10, 66, 187) 57%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .auth-subline {
            font-size: 14px;
            color: #626262;
            line-height: 1.7;
            max-width: 390px;
        }

        /* Flight path illustration */
        .flight-path-wrap {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            top: -100px;
            z-index: 1;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .flight-path-wrap img {
            width: 55%;
            object-fit: cover;
        }
        .flight-path-wrap .flight-icon {
            position: absolute;
            width: 48px;
            top: 45.5%;
        }

        /* ── RIGHT PANEL ────────────────────────────────────────── */
        .auth-right {
            width: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            background: #ffffff;
            padding: 48px 64px;
            overflow-y: auto;
        }

        .auth-card {
            width: 100%;
            max-width: 630px;
        }

        .auth-card-title {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(140deg, rgba(1, 103, 186, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgb(10, 66, 187) 57%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 6px;
        }

        .auth-card-sub {
            font-size: 14px;
            color: #626262;
            margin-bottom: 28px;
        }

        /* Error banner */
        .auth-error {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff5f5;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 600;
        }

        /* ── FORM LAYOUT ────────────────────────────────────────── */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0;
            margin-bottom: 15px ;
            position: relative;
        }

        /* Floating label style — same as login page */
        .form-group label {
            position: absolute;
            left: 16px;
            top: 16px;
            font-size: 13px;
            font-weight: 500;
            color: #b8c0d4;
            pointer-events: none;
            transition: all 0.25s ease;
            transform-origin: left center;
            background: white;
            padding: 0 4px;
            line-height: 1;
            z-index: 2;
        }

        .form-group label span.required {
            color: #1a3faa;
            margin-left: 2px;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 16px 44px 12px 16px;
            border-radius: 10px;
            border: 1.5px solid #d8dff0;
            font-family: "DM Sans", Helvetica, sans-serif;
            font-size: 14px;
            color: #1a2340;
            background: #ffffff;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }

        .form-group input:focus {
            border-color: #3859bf;
            box-shadow: 0 0 0 3px rgba(26, 63, 170, .08);
        }

        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label {
            top: -8px;
            font-size: 11px;
            color: #3655b0;
            font-weight: 600;
        }

        .form-group input::placeholder { color: transparent; }

        /* Input with icon on right */
        .input-wrap {
            position: relative;
        }
        .input-wrap input {
            width: 100%;
            padding: 16px 44px 12px 16px;
            border-radius: 10px;
            border: 1.5px solid #d8dff0;
            font-family: "DM Sans", Helvetica, sans-serif;
            font-size: 14px;
            color: #1a2340;
            background: #ffffff;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .input-wrap input:focus {
            border-color: #3859bf;
            box-shadow: 0 0 0 3px rgba(26, 63, 170, .08);
        }
        .input-wrap input:focus + label,
        .input-wrap input:not(:placeholder-shown) + label {
            top: -8px;
            font-size: 11px;
            color: #3655b0;
            font-weight: 600;
        }
        .input-wrap input::placeholder { color: transparent; }
        .input-wrap label {
            position: absolute;
            left: 16px;
            top: 16px;
            font-size: 13px;
            font-weight: 500;
            color: #b8c0d4;
            pointer-events: none;
            transition: all 0.25s ease;
            background: white;
            padding: 0 4px;
            line-height: 1;
            z-index: 2;
        }

        .status-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 15px;
            display: none;
            pointer-events: none;
            z-index: 3;
        }

        /* pw toggle */
        .pw-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #8a93a8;
            font-size: 16px;
            padding: 0;
            line-height: 1;
            display: flex;
            align-items: center;
            z-index: 3;
        }
        .pw-toggle:hover { color: #1a3faa; }

        /* input states */
        .input-wrap input.error   { border-color: #ef4444 !important; box-shadow: 0 0 0 3px rgba(239,68,68,.08) !important; }
        .input-wrap input.success { border-color: #10b981 !important; box-shadow: 0 0 0 3px rgba(16,185,129,.08) !important; }
        .form-group input.error   { border-color: #ef4444 !important; box-shadow: 0 0 0 3px rgba(239,68,68,.08) !important; }
        .form-group input.success { border-color: #10b981 !important; box-shadow: 0 0 0 3px rgba(16,185,129,.08) !important; }

        /* Feedback text */
        .field-feedback {
            font-size: 12px;
            font-weight: 600;
            /* min-height: 16px; */
            display: flex;
            align-items: center;
            gap: 4px;
            margin-top: 4px;
        }
        .field-feedback.available { color: #10b981; }
        .field-feedback.taken     { color: #ef4444; }
        .field-feedback.checking  { color: #8a93a8; }

        /* ── PASSWORD RULES LIST ────────────────────────────────── */
        .pw-rules {
            list-style: none;
            margin-top: 10px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .pw-rules li {
            font-size: 12.5px;
            color: #626262;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .pw-rules li .rule-icon {
            font-size: 13px;
            width: 16px;
            flex-shrink: 0;
        }
        .pw-rules li.rule-ok   { color: #10b981; }
        .pw-rules li.rule-fail { color: #ef4444; }
        .pw-rules li.rule-ok   .rule-icon::before { content: "\F26E"; font-family: "bootstrap-icons"; }
        .pw-rules li:not(.rule-ok):not(.rule-fail) .rule-icon::before,
        .pw-rules li.rule-fail .rule-icon::before  { content: "\F62A"; font-family: "bootstrap-icons"; }

        /* ── CHECKBOXES ─────────────────────────────────────────── */
        .check-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }
        .check-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            cursor: pointer;
        }
        .check-item input[type="checkbox"] {
            width: 17px;
            height: 17px;
            border: 1.5px solid #d8dff0;
            border-radius: 4px;
            cursor: pointer;
            accent-color: #1a3faa;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .check-item span {
            font-size: 13.5px;
            color: #626262;
            line-height: 1.5;
        }
        .check-item span a {
            color: #1a5fc8;
            font-weight: 600;
            text-decoration: none;
        }
        .check-item span a:hover { text-decoration: underline; }

        /* ── SUBMIT BUTTON ──────────────────────────────────────── */
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(140deg, rgba(1, 103, 186, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgb(10, 66, 187) 57%);
            color: white;
            border: none;
            border-radius: 10px;
            font-family: "DM Sans", Helvetica, sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: .3px;
            transition: background .2s, box-shadow .2s, transform .15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 14px;
        }
        .btn-submit:hover {
            background: #1535a0;
            box-shadow: 0 6px 20px rgba(26, 63, 170, .28);
            transform: translateY(-1px);
        }
        .btn-submit:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
        }

        /* Already have account */
        .auth-links {
            text-align: center;
            margin-bottom: 28px;
            font-size: 14px;
            color: #626262;
        }
        .auth-links a {
            background: linear-gradient(140deg, rgba(1, 103, 186, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgb(10, 66, 187) 57%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
        }

        /* Divider */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 0 0 24px 0;
            color: #626262;
            font-size: 13px;
            font-weight: 500;
        }
        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e4e8f4;
        }

        /* Google button */
        .btn-google {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 20px;
            background: white;
            color: #3a4460;
            border: 1.5px solid #d8dff0;
            border-radius: 10px;
            font-family: "DM Sans", Helvetica, sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: border-color .2s, box-shadow .2s, transform .15s;
            text-decoration: none;
        }
        .btn-google:hover {
            border-color: #4285F4;
            box-shadow: 0 4px 14px rgba(66, 133, 244, .15);
            transform: translateY(-1px);
            color: #1a2340;
        }
        .btn-google img {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .auth-left { display: none; }
            .auth-right { width: 100%; padding: 40px 28px; }
            .auth-row { min-height: auto; }
        }
        @media (max-width: 480px) {
            .form-row { grid-template-columns: 1fr; }
        }

        /* ══════════════════════════════════════════════════════════
           FOOTER — identical to login page
        ══════════════════════════════════════════════════════════ */
        .footer {
            position: relative;
            background: linear-gradient(140deg, rgba(0, 113, 206, 0.8) 4%, rgba(0, 90, 182, 1) 30%, rgba(6, 47, 135, 1) 57%);
            overflow: hidden;
            height: 176px;
        }

        .footer::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,.07) 1px, transparent 1px);
            background-size: 20px 20px;
            pointer-events: none;
            z-index: 0;
        }

        .footer::after {
            content: '';
            position: absolute;
            right: 0; top: 0;
            width: 60%; height: 100%;
            background: radial-gradient(ellipse 80% 80% at 80% 50%, rgba(0,40,130,.35) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .footer-inner {
            position: relative;
            z-index: 1;
            max-width: 1440px;
            margin: auto;
            padding: 40px 125px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 24px;
            height: 100%;
        }

        .footer-inner::after {
            content: "";
            position: absolute;
            top: 0; right: 100px;
            width: 50%; height: 110%;
            background-image: url("<?= base_url('assets/css/map-2.png') ?>");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: right center;
            z-index: -1;
        }

        .footer-left { display: flex; flex-direction: column; }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
            text-decoration: none;
            width: 127.97px;
            height: 32px;
        }

        .footer-links {
            display: flex;
            align-items: center;
            gap: 28px;
            flex-wrap: wrap;
        }

        .footer-link {
            font-size: 14px;
            font-weight: 400;
            color: rgba(250, 252, 254, 1);
            text-decoration: none;
        }
        .footer-link:hover { color: white; }

        .footer-right {
            display: flex;
            align-items: center;
            margin-top: 42px;
        }

        .footer-social-label {
            font-size: 14px;
            color: #ffffff;
            font-weight: 400;
            white-space: nowrap;
            margin-right: 10px;
        }

        .footer-social-btn {
            width: 40px; height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            text-decoration: none;
        }
        .footer-social-btn:hover {
            background: rgba(255,255,255,.28);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="page-wrap">

    <!-- ── AUTH ROW ──────────────────────────────────────────────── -->
    <div class="auth-row">

        <!-- LEFT PANEL -->
        <div class="auth-left">
            <div class="hex-map"></div>

            <div class="flight-path-wrap">
                <img class="flight-icon" src="<?= base_url('assets/icons/flight-icon.svg') ?>" alt="Flight">
                <img src="<?= base_url('assets/icons/flight-line-2.svg') ?>" alt="Flight path">
            </div>

            <div class="auth-left-content">
                <div class="auth-logo">
                    <img src="<?= base_url('assets/icons/flewlt-logo.png') ?>" alt="FLEWIT Logo">
                </div>
                <div class="auth-headline">Insert tagline here</div>
                <div class="auth-subline">Join thousands of aviation enthusiasts tracking flights, earning badges, and exploring the world.</div>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="auth-right">
            <div class="auth-card">

                <div class="auth-card-title">Create an Account</div>
                <div class="auth-card-sub">Join FLEWIT — it's free, always.</div>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="auth-error">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <?= $this->session->flashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form id="registerForm">

                    <!-- First Name + Last Name -->
                    <div class="form-row">
                        <div class="form-group">
                            <input type="text" name="first_name" id="firstNameInput"
                                required placeholder=" " autocomplete="given-name">
                            <label>First Name <span class="required">*</span></label>
                        </div>
                        <div class="form-group">
                            <input type="text" name="last_name" id="lastNameInput"
                                required placeholder=" " autocomplete="family-name">
                            <label>Last Name <span class="required">*</span></label>
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="form-group">
                        <div class="input-wrap">
                            <input type="text" name="username" id="usernameInput"
                                required placeholder=" " autocomplete="username"
                                autocorrect="off" autocapitalize="off" spellcheck="false">
                            <label>Username <span class="required">*</span></label>
                            <span class="status-icon" id="usernameIcon"></span>
                        </div>
                        <div class="field-feedback" id="usernameFeedback"></div>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <div class="input-wrap">
                            <input type="email" name="email" id="emailInput"
                                required placeholder=" " autocomplete="email">
                            <label>Email Address <span class="required">*</span></label>
                            <span class="status-icon" id="emailIcon"></span>
                        </div>
                        <div class="field-feedback" id="emailFeedback"></div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <div class="input-wrap">
                            <input type="password" name="password" id="passwordInput"
                                required placeholder=" " autocomplete="new-password">
                            <label>Password <span class="required">*</span></label>
                            <button type="button" class="pw-toggle" id="pwToggle1" aria-label="Toggle password">
                                <i class="bi bi-eye-slash" id="pwIcon1"></i>
                            </button>
                        </div>
                        <!-- Password rules checklist -->
                        <ul class="pw-rules" id="pwRules">
                            <li id="rule-length"><span class="rule-icon"></span> Should be at least 8 characters</li>
                            <li id="rule-number"><span class="rule-icon"></span> 1 number</li>
                            <li id="rule-special"><span class="rule-icon"></span> 1 special character</li>
                            <li id="rule-upper"><span class="rule-icon"></span> 1 uppercase letter</li>
                        </ul>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <div class="input-wrap">
                            <input type="password" name="password_confirm" id="confirmInput"
                                required placeholder=" " autocomplete="new-password">
                            <label>Confirm Password <span class="required">*</span></label>
                            <button type="button" class="pw-toggle" id="pwToggle2" aria-label="Toggle confirm password">
                                <i class="bi bi-eye-slash" id="pwIcon2"></i>
                            </button>
                        </div>
                        <div class="field-feedback" id="confirmFeedback"></div>
                    </div>

                    <!-- Checkboxes -->
                    <div class="check-group">
                        <label class="check-item">
                            <input type="checkbox" name="newsletter" id="newsletterCheck">
                            <span>I would like to join the newsletter.</span>
                        </label>
                        <label class="check-item">
                            <input type="checkbox" name="terms" id="termsCheck" required>
                            <span>I accept the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-submit" id="registerBtn">
                        Create Account
                    </button>

                </form>

                <div class="auth-links">
                    Already have an account? <a href="<?= site_url('Auth/login') ?>">Sign In</a>
                </div>

                <div class="auth-divider">or</div>

                <?php if (version_compare(PHP_VERSION, '8.1.0', '>=')): ?>
                    <a href="<?= base_url('auth/google_login') ?>" class="btn-google">
                        <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google">
                        Sign up with Google
                    </a>
                <?php else: ?>
                    <div class="btn-google" style="opacity: 0.6; cursor: not-allowed;" title="Google login requires PHP 8.1.0 or higher">
                        <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google">
                        Sign up with Google (Unavailable)
                    </div>
                <?php endif; ?>

            </div>
        </div>

    </div><!-- /.auth-row -->

    <!-- ══ FOOTER ════════════════════════════════════════════════ -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-left">
                <a href="<?= base_url() ?>" class="footer-logo">
                    <img style="width: 127.97px; height: 32px;" src="<?= base_url() ?>assets/icons/flewlt-footer-logo.png" alt="FLEWIT">
                </a>
                <div class="footer-links">
                    <a href="#" class="footer-link">Help/Support</a>
                    <a href="#" class="footer-link">FAQs</a>
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms &amp; Conditions</a>
                </div>
            </div>
            <div class="footer-right">
                <span class="footer-social-label">Follow us on social media</span>
                <a href="#" class="footer-social-btn" title="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" class="footer-social-btn" title="Instagram"><i class="bi bi-instagram"></i></a>
            </div>
        </div>
    </footer>

</div><!-- /.page-wrap -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.1/dist/sweetalert2.all.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

// ── PASSWORD TOGGLE ───────────────────────────────────────────
function makeToggle(btnId, iconId, inputId) {
    document.getElementById(btnId).addEventListener('click', function () {
        const inp  = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (inp.type === 'password') {
            inp.type = 'text';
            icon.className = 'bi bi-eye';
        } else {
            inp.type = 'password';
            icon.className = 'bi bi-eye-slash';
        }
    });
}
makeToggle('pwToggle1', 'pwIcon1', 'passwordInput');
makeToggle('pwToggle2', 'pwIcon2', 'confirmInput');


// ── PASSWORD RULES ────────────────────────────────────────────
$('#passwordInput').on('input', function () {
    const val = this.value;

    function setRule(id, ok) {
        const li = document.getElementById(id);
        li.classList.toggle('rule-ok',   ok);
        li.classList.toggle('rule-fail', val.length > 0 && !ok);
    }

    setRule('rule-length',  val.length >= 8);
    setRule('rule-number',  /[0-9]/.test(val));
    setRule('rule-special', /[^A-Za-z0-9]/.test(val));
    setRule('rule-upper',   /[A-Z]/.test(val));

    // Re-trigger confirm check
    if ($('#confirmInput').val()) $('#confirmInput').trigger('input');
});


// ── CONFIRM PASSWORD ──────────────────────────────────────────
$('#confirmInput').on('input', function () {
    const pw  = $('#passwordInput').val();
    const cpw = this.value;
    const inp = $(this);
    const fb  = $('#confirmFeedback');

    inp.removeClass('success error');
    fb.attr('class', 'field-feedback').html('');
    if (!cpw) return;

    if (pw === cpw) {
        fb.attr('class', 'field-feedback available').html('<i class="bi bi-check-circle-fill"></i> Passwords match');
        inp.addClass('success');
    } else {
        fb.attr('class', 'field-feedback taken').html('<i class="bi bi-x-circle-fill"></i> Passwords do not match');
        inp.addClass('error');
    }
});


// ── USERNAME LIVE CHECK ───────────────────────────────────────
let usernameTimer, usernameOk = false;

$('#usernameInput').on('input', function () {
    const val  = this.value.trim();
    const inp  = $(this);
    const fb   = $('#usernameFeedback');
    const icon = $('#usernameIcon');

    clearTimeout(usernameTimer);
    usernameOk = false;
    inp.removeClass('success error');
    icon.hide().html('');
    fb.attr('class', 'field-feedback').html('');

    if (!val) return;

    if (val.length < 3) {
        fb.attr('class', 'field-feedback taken').html('<i class="bi bi-x-circle-fill"></i> At least 3 characters required');
        inp.addClass('error');
        icon.html('<i class="bi bi-x-circle-fill" style="color:#ef4444"></i>').show();
        return;
    }
    if (!/^[a-zA-Z0-9._]+$/.test(val)) {
        fb.attr('class', 'field-feedback taken').html('<i class="bi bi-x-circle-fill"></i> Only letters, numbers, . and _ allowed');
        inp.addClass('error');
        icon.html('<i class="bi bi-x-circle-fill" style="color:#ef4444"></i>').show();
        return;
    }

    fb.attr('class', 'field-feedback checking').html('<i class="bi bi-arrow-repeat"></i> Checking...');
    icon.html('<i class="bi bi-arrow-repeat" style="color:#8a93a8"></i>').show();

    usernameTimer = setTimeout(function () {
        $.post('<?= site_url("Auth/check_username") ?>', { username: val }, function (res) {
            if (res.available) {
                fb.attr('class', 'field-feedback available').html('<i class="bi bi-check-circle-fill"></i> ' + val + ' is available');
                inp.removeClass('error').addClass('success');
                icon.html('<i class="bi bi-check-circle-fill" style="color:#10b981"></i>').show();
                usernameOk = true;
            } else {
                fb.attr('class', 'field-feedback taken').html('<i class="bi bi-x-circle-fill"></i> ' + val + ' is already taken');
                inp.removeClass('success').addClass('error');
                icon.html('<i class="bi bi-x-circle-fill" style="color:#ef4444"></i>').show();
            }
        }, 'json').fail(function () { fb.attr('class', 'field-feedback').html(''); icon.hide(); });
    }, 500);
});


// ── EMAIL LIVE CHECK ──────────────────────────────────────────
let emailTimer, emailOk = false;

$('#emailInput').on('input', function () {
    const val  = this.value.trim();
    const inp  = $(this);
    const fb   = $('#emailFeedback');
    const icon = $('#emailIcon');

    clearTimeout(emailTimer);
    emailOk = false;
    inp.removeClass('success error');
    icon.hide().html('');
    fb.attr('class', 'field-feedback').html('');

    if (!val) return;

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
        fb.attr('class', 'field-feedback taken').html('<i class="bi bi-x-circle-fill"></i> Enter a valid email address');
        inp.addClass('error');
        icon.html('<i class="bi bi-x-circle-fill" style="color:#ef4444"></i>').show();
        return;
    }

    fb.attr('class', 'field-feedback checking').html('<i class="bi bi-arrow-repeat"></i> Checking...');
    icon.html('<i class="bi bi-arrow-repeat" style="color:#8a93a8"></i>').show();

    emailTimer = setTimeout(function () {
        $.post('<?= site_url("Auth/check_email") ?>', { email: val }, function (res) {
            if (res.available) {
                fb.attr('class', 'field-feedback available').html('<i class="bi bi-check-circle-fill"></i> Email is available');
                inp.removeClass('error').addClass('success');
                icon.html('<i class="bi bi-check-circle-fill" style="color:#10b981"></i>').show();
                emailOk = true;
            } else {
                fb.attr('class', 'field-feedback taken').html('<i class="bi bi-x-circle-fill"></i> Email already registered — <a href="<?= site_url('Auth/login') ?>" style="color:#1a5fc8;font-weight:700;">Sign in?</a>');
                inp.removeClass('success').addClass('error');
                icon.html('<i class="bi bi-x-circle-fill" style="color:#ef4444"></i>').show();
            }
        }, 'json').fail(function () { fb.attr('class', 'field-feedback').html(''); icon.hide(); });
    }, 500);
});


// ── FORM SUBMIT ───────────────────────────────────────────────
$('#registerForm').submit(function (e) {
    e.preventDefault();

    // Terms must be accepted
    if (!$('#termsCheck').is(':checked')) {
        Swal.fire({ icon: 'warning', title: 'Terms Required', text: 'Please accept the Terms of Service and Privacy Policy to continue.', confirmButtonColor: '#1a3faa' });
        return;
    }

    const pw  = $('#passwordInput').val();
    const cpw = $('#confirmInput').val();

    if (pw !== cpw) {
        Swal.fire({ icon: 'error', title: "Passwords don't match", text: 'Please make sure both passwords are the same.', confirmButtonColor: '#ef4444' });
        return;
    }

    const username = $('#usernameInput').val().trim();
    if (username.length >= 3 && !usernameOk) {
        Swal.fire({ icon: 'error', title: 'Username not available', text: 'Please choose a different username.', confirmButtonColor: '#ef4444' });
        $('#usernameInput').focus();
        return;
    }

    const email = $('#emailInput').val().trim();
    if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) && !emailOk) {
        Swal.fire({ icon: 'error', title: 'Email not available', text: 'This email is already registered. Try signing in.', confirmButtonColor: '#ef4444' });
        $('#emailInput').focus();
        return;
    }

    const btn = $('#registerBtn');
    btn.prop('disabled', true).text('Creating account...');

    $.ajax({
        url:      '<?= site_url("Auth/register") ?>',
        type:     'POST',
        data:     $(this).serialize() + '&ajax=1',
        dataType: 'json',
        success: function (res) {
            if (res.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Account Created! 🎉',
                    text: res.message || 'Welcome to FLEWIT! Redirecting...',
                    confirmButtonColor: '#1a3faa',
                    timer: 2500,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    allowOutsideClick: false
                }).then(() => { window.location.href = res.redirect; });
            } else {
                Swal.fire({ icon: 'error', title: 'Registration Failed', text: res.message || 'Something went wrong.', confirmButtonColor: '#ef4444' });
                btn.prop('disabled', false).text('Create Account');
            }
        },
        error: function () {
            Swal.fire({ icon: 'error', title: 'Something went wrong', text: 'Please try again.', confirmButtonColor: '#ef4444' });
            btn.prop('disabled', false).text('Create Account');
        }
    });
});

</script>
</body>
</html>