<style>
    /* ── TOKENS ─────────────────────────────────────────────────── */
    :root {
        --blue-1:     #2563eb;
        --blue-2:     #1e40af;
        --indigo:     #4f46e5;
        --ink:        #0a0f1e;
        --ink-2:      #1e2740;
        --muted:      #64748b;
        --border:     #e4e8f0;
        --bg:         #f4f6fb;
        --card:       #ffffff;
        --green:      #10b981;
        --red:        #ef4444;
        --red-dark:   #dc2626;

        --grad-brand: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #7c3aed 100%);
        --grad-red:   linear-gradient(135deg, #ef4444, #dc2626);
        --blue-glow:  rgba(37,99,235,.20);
        --red-glow:   rgba(239,68,68,.25);
        --shadow-sm:  0 2px 14px rgba(10,15,30,.07);
        --shadow-md:  0 8px 32px rgba(10,15,30,.11);
        --r-md:       18px;
        --r-lg:       24px;
    }

    body { background: var(--bg); font-family: 'Manrope', sans-serif; color: var(--ink); }
    a    { text-decoration: none; color: inherit; }

    /* ── WRAPPER ────────────────────────────────────────────────── */
    .account-wrapper {
        padding: 8px 0 48px;
    }

    /* ── PAGE HEADER ────────────────────────────────────────────── */
    .page-header { margin-bottom: 24px; }

    .page-header h1 {
        font-family: 'Clash Display', sans-serif;
        font-size: clamp(24px, 5vw, 32px);
        font-weight: 700;
        background: var(--grad-brand);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -.3px;
        margin-bottom: 6px;
        display: flex; align-items: center; gap: 10px;
    }

    .page-header p { font-size: 14px; color: var(--muted); font-weight: 500; }

    /* ── ACCOUNT CARD ───────────────────────────────────────────── */
    .account-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--r-lg);
        padding: 28px 32px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: .22s ease;
    }
    .account-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0;
        height: 3px; background: var(--grad-brand);
    }
    .account-card:hover { box-shadow: var(--shadow-md); }

    /* ── CARD TITLE ─────────────────────────────────────────────── */
    .card-title {
        font-family: 'Clash Display', sans-serif;
        font-size: 17px; font-weight: 700;
        color: var(--ink); margin-bottom: 4px;
        display: flex; align-items: center; gap: 8px;
    }
    .card-title i { color: var(--blue-1); font-size: 17px; }

    .card-subtitle {
        font-size: 13px; color: var(--muted);
        margin-bottom: 22px;
    }

    /* ── AVATAR SECTION ─────────────────────────────────────────── */
    .avatar-section {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 20px 0;
        margin-bottom: 22px;
        border-top: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
    }

    .avatar {
        width: 72px; height: 72px;
        background: var(--grad-brand);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 28px; color: white; flex-shrink: 0;
        box-shadow: 0 6px 20px var(--blue-glow);
    }

    .avatar-info { display: flex; flex-direction: column; gap: 3px; }

    .avatar-name {
        font-family: 'Clash Display', sans-serif;
        font-size: 18px; font-weight: 700; color: var(--ink);
    }

    .avatar-role {
        font-size: 12.5px; color: var(--muted); font-weight: 500;
    }

    .avatar-badge {
        display: inline-flex; align-items: center; gap: 5px;
        background: rgba(16,185,129,.10); color: var(--green);
        font-size: 11px; font-weight: 700;
        padding: 3px 10px; border-radius: 20px;
        width: fit-content; margin-top: 2px;
    }

    /* ── FORM GROUPS ────────────────────────────────────────────── */
    .form-group {
        display: flex; flex-direction: column;
        gap: 6px; margin-bottom: 18px;
    }
    .form-group:last-of-type { margin-bottom: 0; }

    .form-group label {
        font-size: 12px; font-weight: 700; color: var(--muted);
        text-transform: uppercase; letter-spacing: .5px;
    }

    .form-group input {
        width: 100%;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1.5px solid var(--border);
        font-family: 'Manrope', sans-serif;
        font-size: 14px; color: var(--ink);
        background: var(--bg);
        transition: .22s; outline: none;
        box-sizing: border-box;
    }
    .form-group input:focus {
        border-color: var(--blue-1); background: white;
        box-shadow: 0 0 0 3px rgba(37,99,235,.10);
    }
    .form-group input::placeholder { color: #b0bac9; }
    .form-group input[readonly] {
        background: #f1f5f9; cursor: not-allowed;
        color: var(--muted); border-style: dashed;
    }

    /* ── FORM ROW ───────────────────────────────────────────────── */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    /* ── FORM ACTIONS ───────────────────────────────────────────── */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding-top: 22px;
        border-top: 1px solid var(--border);
        margin-top: 22px;
        flex-wrap: wrap;
    }

    .btn-primary-gradient {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--grad-brand); color: white; border: none;
        padding: 11px 24px; border-radius: 40px;
        font-family: 'Manrope', sans-serif; font-size: 14px; font-weight: 700;
        cursor: pointer; box-shadow: 0 4px 16px var(--blue-glow); transition: .22s ease;
    }
    .btn-primary-gradient:hover { transform: translateY(-2px); box-shadow: 0 8px 24px var(--blue-glow); color: white; }

    .btn-secondary-light {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--card); border: 1.5px solid var(--border);
        color: var(--ink-2); padding: 11px 22px; border-radius: 40px;
        font-family: 'Manrope', sans-serif; font-size: 14px; font-weight: 600;
        cursor: pointer; transition: .22s ease; text-decoration: none;
    }
    .btn-secondary-light:hover { background: var(--bg); border-color: var(--blue-1); color: var(--blue-1); }

    /* ── SETTINGS LINKS GRID ────────────────────────────────────── */
    .links-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 28px;
        margin-top: 4px;
    }

    .links-section h3 {
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .6px;
        margin-bottom: 12px;
    }

    .links-section a {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink-2);
        padding: 10px 12px;
        border-radius: 10px;
        margin-bottom: 4px;
        transition: .2s;
    }
    .links-section a i {
        font-size: 15px; color: var(--muted);
        width: 20px; text-align: center;
        transition: .2s;
    }
    .links-section a:hover {
        background: rgba(37,99,235,.06);
        color: var(--blue-1);
        padding-left: 16px;
    }
    .links-section a:hover i { color: var(--blue-1); }

    .links-section a.danger { color: var(--red); }
    .links-section a.danger i { color: var(--red); }
    .links-section a.danger:hover { background: rgba(239,68,68,.06); color: var(--red-dark); }

    /* ── ACCOUNT ACTIONS CARD ───────────────────────────────────── */
    .account-actions-row {
        display: flex; gap: 12px; flex-wrap: wrap;
        align-items: center;
    }

    .btn-signout {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--card); border: 1.5px solid var(--border);
        color: var(--ink-2); padding: 11px 22px; border-radius: 40px;
        font-family: 'Manrope', sans-serif; font-size: 14px; font-weight: 600;
        cursor: pointer; transition: .22s ease; text-decoration: none;
    }
    .btn-signout:hover { background: var(--bg); border-color: var(--blue-1); color: var(--blue-1); }

    .btn-delete {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--grad-red); color: white; border: none;
        padding: 11px 22px; border-radius: 40px;
        font-family: 'Manrope', sans-serif; font-size: 14px; font-weight: 700;
        cursor: pointer; box-shadow: 0 4px 16px var(--red-glow);
        transition: .22s ease; text-decoration: none;
    }
    .btn-delete:hover { transform: translateY(-2px); box-shadow: 0 8px 24px var(--red-glow); color: white; }

    /* Danger zone label */
    .danger-label {
        font-size: 12px; color: var(--red); font-weight: 600;
        background: rgba(239,68,68,.08);
        padding: 4px 12px; border-radius: 20px;
        display: inline-flex; align-items: center; gap: 5px;
        margin-bottom: 16px;
        width: fit-content;
    }

    /* ── ANIMATIONS ─────────────────────────────────────────────── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .anim { animation: fadeUp .4s ease both; }
    .d1 { animation-delay: .04s; } .d2 { animation-delay: .10s; }
    .d3 { animation-delay: .16s; } .d4 { animation-delay: .22s; }

    /* ── RESPONSIVE ─────────────────────────────────────────────── */
    @media (max-width: 768px) {
        .account-card { padding: 20px; }
        .form-row { grid-template-columns: 1fr; }
        .form-actions { flex-direction: column; }
        .form-actions button,
        .form-actions a { width: 100%; justify-content: center; }
        .links-grid { grid-template-columns: 1fr; gap: 20px; }
        .avatar-section { flex-direction: column; text-align: center; }
        .avatar-badge { margin: 2px auto 0; }
    }

    /* ── Toggle switch ──────────────────────────────────────── */
    .fl-toggle { position:relative; display:inline-block; width:48px; height:26px; cursor:pointer; }
    .fl-toggle input { opacity:0; width:0; height:0; }
    .fl-toggle-slider { position:absolute; inset:0; background:var(--border); border-radius:13px; transition:.2s; }
    .fl-toggle-slider::before { content:''; position:absolute; width:20px; height:20px; left:3px; bottom:3px; background:white; border-radius:50%; transition:.2s; box-shadow:0 1px 4px rgba(0,0,0,.2); }
    .fl-toggle input:checked + .fl-toggle-slider { background:var(--blue-1); }
    .fl-toggle input:checked + .fl-toggle-slider::before { transform:translateX(22px); }
</style>


<div class="account-wrapper">

    <!-- ═══ HEADER ═══════════════════════════════════════════════ -->
    <div class="page-header anim d1">
        <h1><i class="bi bi-person-circle"></i> Account Settings</h1>
        <p>Manage your profile and preferences</p>
    </div>


    <!-- ═══ PERSONAL DETAILS CARD ════════════════════════════════ -->
    <div class="account-card anim d2">

        <div class="card-title">
            <i class="bi bi-person-fill"></i> Personal Details
        </div>
        <div class="card-subtitle">Update your profile information</div>

        <!-- Avatar -->
        <div class="avatar-section">
            <div class="avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="avatar-info">
                <div class="avatar-name"><?= $this->session->userdata('username') ?></div>
                <div class="avatar-role">FLEWLT Member</div>
                <span class="avatar-badge">
                    <i class="bi bi-shield-check"></i> Verified Account
                </span>
            </div>
        </div>

        <!-- Form -->
        <form method="post" action="<?= base_url('account/update') ?>">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username"
                       value="<?= $user->username ?>"
                       placeholder="Enter username"
                       readonly
                       style="background:#f1f5f9; cursor:not-allowed;">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name"
                           value="<?= $user->first_name ?>"
                           placeholder="Enter first name">
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name"
                           value="<?= $user->last_name ?>"
                           placeholder="Enter last name">
                </div>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email"
                       value="<?= $user->email ?>"
                       placeholder="Enter email address">
            </div>

            <div class="form-actions">
                <button type="reset" class="btn-secondary-light">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
                <button type="submit" class="btn-primary-gradient">
                    <i class="bi bi-check-circle-fill"></i> Save Changes
                </button>
            </div>

        </form>
    </div>


    <!-- ═══ PREFERENCES CARD ═════════════════════════════════════ -->
    <div class="account-card anim d3">

        <div class="card-title">
            <i class="bi bi-gear-fill"></i> Preferences & Settings
        </div>
        <div class="card-subtitle">Manage your app settings and data</div>

        <div class="links-grid">

            <div class="links-section">
                <h3>Account</h3>
                <a href="#"><i class="bi bi-key-fill"></i> Change Password</a>
                <a href="#"><i class="bi bi-shield-fill"></i> Security Settings</a>
            </div>

            <div class="links-section">
                <h3>Preferences</h3>
                <a href="#"><i class="bi bi-rulers"></i> Units (Metric / Imperial)</a>
                <a href="#"><i class="bi bi-calendar3"></i> Date Format</a>
            </div>

            <!-- ── Step-by-step form toggle ── -->
            <div class="links-section" style="grid-column:1/-1;">
                <h3>Flight Form Style</h3>
                <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border);">
                    <div>
                        <div style="font-size:14px;font-weight:600;color:var(--ink);margin-bottom:3px;">Step-by-step flight form</div>
                        <div style="font-size:12px;color:var(--muted);">Split Add &amp; Edit flight into 4 guided steps instead of one long form</div>
                    </div>
                    <label class="fl-toggle" style="flex-shrink:0;margin-left:20px;">
                        <input type="checkbox" id="stepFormToggle"
                               <?= $this->session->userdata('fl_step_form') ? 'checked' : '' ?>
                               onchange="saveStepFormPref(this.checked)">
                        <span class="fl-toggle-slider"></span>
                    </label>
                </div>
            </div>

            <div class="links-section">
                <h3>Data Management</h3>
                <a href="#"><i class="bi bi-upload"></i> Import Flights</a>
                <a href="#"><i class="bi bi-download"></i> Export Data</a>
            </div>

            <div class="links-section">
                <h3>Support</h3>
                <a href="#"><i class="bi bi-question-circle-fill"></i> Help & FAQs</a>
                <a href="#"><i class="bi bi-chat-dots-fill"></i> Contact Support</a>
            </div>

        </div>
    </div>

    <!-- ═══ APP LANGUAGE CARD ═══════════════════════════════════ -->
<div class="account-card anim d3" style="animation-delay:.19s;">
 
    <div class="card-title">
        <i class="bi bi-translate"></i> App Language
    </div>
    <div class="card-subtitle">Choose the language for the entire app</div>
 
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;">
 
        <!-- Current language badge -->
        <div style="display:flex; align-items:center; gap:12px;">
            <div id="lang-flag-display" style="width:40px; height:40px; border-radius:12px; display:flex; align-items:center; justify-content:center; background:#f1f5f9; flex-shrink:0;">
                <?php
                    $cur = $user->language_code ?? 'en';
                    foreach ($languages as $l) {
                        if ($l['code'] === $cur) {
                            if ($l['flag'] && strpos($l['flag'], '.') !== false) {
                                echo '<img src="' . base_url($l['flag']) . '" style="width:100%; height:100%; object-fit:cover; border-radius:10px;" alt="' . htmlspecialchars($l['name']) . '">';
                            } else {
                                echo '<span style="font-size:20px; line-height:1;">' . ($l['flag'] ?: '🌐') . '</span>';
                            }
                            break;
                        }
                    }
                ?>
            </div>
            <div>
                <div style="font-size:15px; font-weight:700; color:var(--ink);" id="lang-name-display">
                    <?php
                        foreach ($languages as $l) {
                            if ($l['code'] === $cur) { echo htmlspecialchars($l['name']); break; }
                        }
                    ?>
                </div>
                <div style="font-size:12px; color:var(--muted);">Currently selected</div>
            </div>
        </div>
 
        <!-- Dropdown selector -->
        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            <select id="langSelector"
                    onchange="saveLanguage(this.value)"
                    style="padding:10px 16px; border-radius:12px; border:1.5px solid var(--border);
                           font-family:'Manrope',sans-serif; font-size:14px; color:var(--ink);
                           background:var(--bg); outline:none; cursor:pointer; min-width:180px;">
                <?php foreach ($languages as $lang): ?>
                <option value="<?= $lang['code'] ?>"
                        data-flag="<?= htmlspecialchars($lang['flag']) ?>"
                        data-name="<?= htmlspecialchars($lang['name']) ?>"
                        <?= ($lang['code'] === $cur) ? 'selected' : '' ?>>
                    <?php if ($lang['flag'] && strpos($lang['flag'], '.') !== false): ?>
                        <?= htmlspecialchars($lang['name']) ?>
                    <?php else: ?>
                        <?= $lang['flag'] ?: '🌐' ?> <?= htmlspecialchars($lang['name']) ?>
                    <?php endif; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
 
    </div>
 
    <!-- Toast feedback (inline, not global) -->
    <div id="lang-toast" style="display:none; margin-top:14px; padding:10px 16px;
         background:rgba(16,185,129,.10); border:1px solid rgba(16,185,129,.25);
         border-radius:10px; font-size:13px; font-weight:600; color:var(--green);
         display:none; align-items:center; gap:8px;">
        <i class="bi bi-check-circle-fill"></i>
        <span id="lang-toast-msg">Language updated!</span>
    </div>
 
</div>


    <!-- ═══ ACCOUNT ACTIONS CARD ══════════════════════════════════ -->
    <div class="account-card anim d4">

        <div class="card-title">
            <i class="bi bi-door-open-fill"></i> Account Actions
        </div>
        <div class="card-subtitle">Sign out or permanently delete your account</div>

        <div class="danger-label">
            <i class="bi bi-exclamation-triangle-fill"></i> Danger Zone
        </div>

        <div class="account-actions-row">
            <a href="<?= base_url('logout') ?>" class="btn-signout">
                <i class="bi bi-box-arrow-right"></i> Sign Out
            </a>
            <a href="#"
               class="btn-delete"
               onclick="return confirm('Are you sure? This action cannot be undone.');">
                <i class="bi bi-trash-fill"></i> Delete Account
            </a>
        </div>

    </div>

</div>

<script>
function saveStepFormPref(enabled) {
    fetch('<?= base_url("account/save_step_form_pref") ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded',
                   'X-Requested-With': 'XMLHttpRequest' },
        body: 'enabled=' + (enabled ? '1' : '0')
    }).then(function(r){ return r.json(); }).then(function(res){
        // Show a small toast
        var toast = document.createElement('div');
        toast.textContent = enabled ? 'Step-by-step form enabled' : 'Step-by-step form disabled';
        toast.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:#232326;color:white;padding:10px 20px;border-radius:8px;font-size:13px;font-weight:500;z-index:9999;opacity:1;transition:opacity .4s;';
        document.body.appendChild(toast);
        setTimeout(function(){ toast.style.opacity='0'; setTimeout(function(){ toast.remove(); }, 400); }, 2000);
    });
}
</script>

<script>
function saveLanguage(code) {
    fetch('<?= base_url("account/save_language") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'language_code=' + encodeURIComponent(code)
    })
    .then(r => r.json())
    .then(res => {
        if (res.status === 'success') {
            var sel = document.getElementById('langSelector');
            var opt = sel.options[sel.selectedIndex];
            var flag = opt.getAttribute('data-flag');
            var name = opt.getAttribute('data-name');
            
            // Update flag display - check if it's an image or emoji
            var flagDisplay = document.getElementById('lang-flag-display');
            if (flag && flag.indexOf('.') !== -1) {
                // It's an image path
                flagDisplay.innerHTML = '<img src="<?= base_url() ?>' + flag + '" style="width:100%; height:100%; object-fit:cover; border-radius:10px;" alt="' + name + '">';
            } else {
                // It's text/emoji
                flagDisplay.innerHTML = '<span style="font-size:20px; line-height:1;">' + (flag || '🌐') + '</span>';
            }
            
            document.getElementById('lang-name-display').textContent = name;

            // Show toast
            var toast = document.getElementById('lang-toast');
            document.getElementById('lang-toast-msg').textContent = res.lang_name + ' selected — page will refresh...';
            toast.style.display = 'flex';

            // Reload so all labels re-render in new language
            setTimeout(function() { location.reload(); }, 1200);
        }
    });
}
</script>