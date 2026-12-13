<?php
// views/landing/pro_modal.php
$is_pro = !empty($is_pro) && $is_pro === true;
?>

<!-- ═══ PRO MODAL ════════════════════════════════════════ -->
<div id="gpModal" class="gp-backdrop" role="dialog" aria-modal="true" aria-labelledby="gpModalTitle">
    <div class="gp-panel">

        <!-- Header -->
        <div class="gp-header">
            <div class="gp-header-left">
                <div class="gp-header-icon">
                    <i class="bi bi-stars"></i>
                </div>
                <div>
                    <h2 id="gpModalTitle">
                        <?= $is_pro ? 'You are Pro Member' : 'Upgrade to Pro' ?>
                    </h2>
                    <p class="gp-header-sub">
                        <?= $is_pro ? 'All premium features are unlocked.' : 'Unlock everything. Cancel anytime.' ?>
                    </p>
                </div>
            </div>
            <button class="gp-close" id="gpCloseBtn" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <!-- Plan Cards -->
        <div class="gp-plans">

            <!-- FREE -->
            <div class="gp-plan gp-plan--free">
                <div class="gp-plan-head">
                    <span class="gp-badge" id="freePlanBadge">
                        <?= $is_pro ? 'Previous Plan' : 'Current Plan' ?>
                    </span>
                    <h3>Free</h3>
                    <div class="gp-price">
                        <span class="gp-price-amount">$0</span>
                        <span class="gp-price-period">/ forever</span>
                    </div>
                    <p class="gp-plan-desc">Basic access with limited features.</p>
                </div>
            </div>

            <!-- PRO -->
            <div class="gp-plan gp-plan--pro">
                <?php if (!$is_pro): ?>
                    <div class="gp-popular-ribbon">Most Popular</div>
                <?php endif; ?>
                <div class="gp-plan-head">
                    <span class="gp-badge gp-badge--pro" id="proPlanBadge">
                        <i class="bi bi-stars"></i>
                        <?= $is_pro ? 'Active Plan' : 'Pro' ?>
                    </span>
                    <h3>Premium</h3>
                    <div class="gp-price">
                        <span class="gp-price-amount">$4.99</span>
                        <span class="gp-price-period">/ month</span>
                    </div>
                    <p class="gp-plan-desc" id="proPlanDesc">
                        <?= $is_pro ? 'Premium is active. All features unlocked.' : 'Full access. All features. Zero limits.' ?>
                    </p>
                </div>
            </div>

        </div>

        <!-- Comparison Table -->
        <div class="gp-table-wrap">
            <table class="gp-table">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <th><i class="bi bi-person-fill"></i> Free</th>
                        <th class="gp-th-pro"><i class="bi bi-stars"></i> Premium</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Data Viewable</td><td class="gp-neutral">18 months</td><td class="gp-yes">All</td></tr>
                    <tr><td>Flights Entered</td><td class="gp-yes"><i class="bi bi-check-lg"></i></td><td class="gp-yes"><i class="bi bi-check-lg"></i></td></tr>
                    <tr><td>Trips Functionality</td><td class="gp-no"><i class="bi bi-x-lg"></i></td><td class="gp-yes">Unlimited</td></tr>
                    <tr><td>Widgets (chart &amp; map)</td><td class="gp-neutral">3 Widgets</td><td class="gp-yes">All</td></tr>
                    <tr><td>Adding Flights</td><td class="gp-neutral">Manual input</td><td class="gp-yes">via API</td></tr>
                    <tr><td>Auto Update Aircraft Reg.</td><td class="gp-no"><i class="bi bi-x-lg"></i></td><td class="gp-yes"><i class="bi bi-check-lg"></i></td></tr>
                    <tr><td>Meal Choice</td><td class="gp-no"><i class="bi bi-x-lg"></i></td><td class="gp-yes"><i class="bi bi-check-lg"></i></td></tr>
                    <tr><td>Ticket Price</td><td class="gp-no"><i class="bi bi-x-lg"></i></td><td class="gp-yes"><i class="bi bi-check-lg"></i></td></tr>
                    <tr><td>Travel Companion</td><td class="gp-no"><i class="bi bi-x-lg"></i></td><td class="gp-yes"><i class="bi bi-check-lg"></i></td></tr>
                    <tr><td>Adding Pictures</td><td class="gp-no"><i class="bi bi-x-lg"></i></td><td class="gp-yes">10 per flight/trip</td></tr>
                    <tr><td>Tagging</td><td class="gp-no"><i class="bi bi-x-lg"></i></td><td class="gp-yes"><i class="bi bi-check-lg"></i></td></tr>
                    <tr><td>Open Sourced Map</td><td class="gp-yes"><i class="bi bi-check-lg"></i></td><td class="gp-yes"><i class="bi bi-check-lg"></i></td></tr>
                    <tr><td>Google Maps / Earth</td><td class="gp-no"><i class="bi bi-x-lg"></i></td><td class="gp-yes"><i class="bi bi-check-lg"></i></td></tr>
                    <tr><td>Ad Free</td><td class="gp-no"><i class="bi bi-x-lg"></i></td><td class="gp-yes"><i class="bi bi-check-lg"></i></td></tr>
                    <tr><td>Filtering</td><td class="gp-neutral">1 filter</td><td class="gp-yes">Unlimited</td></tr>
                    <tr><td>Customizable Columns</td><td class="gp-no"><i class="bi bi-x-lg"></i></td><td class="gp-yes"><i class="bi bi-check-lg"></i></td></tr>
                    <tr><td>Route Display</td><td class="gp-neutral">Curved</td><td class="gp-yes">Actual</td></tr>
                    <tr><td>Import Capabilities</td><td class="gp-yes"><i class="bi bi-check-lg"></i></td><td class="gp-yes"><i class="bi bi-check-lg"></i></td></tr>
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="gp-footer">
            <div class="gp-footer-trust">
                <i class="bi bi-shield-check"></i> Secure payment &nbsp;·&nbsp;
                <i class="bi bi-arrow-repeat"></i> Cancel anytime
            </div>
            <div class="gp-footer-actions">
                <button class="gp-btn-cancel" id="gpCancelBtn">
                    <?= $is_pro ? 'Close' : 'Maybe later' ?>
                </button>
                <button class="gp-btn-upgrade <?= $is_pro ? 'gp-btn--already-pro' : '' ?>" id="gpUpgradeBtn">
                    <?php if ($is_pro): ?>
                        <i class="bi bi-patch-check-fill"></i> You are Pro Member
                    <?php else: ?>
                        <i class="bi bi-stars"></i> Upgrade to Premium
                    <?php endif; ?>
                </button>
            </div>
        </div>

    </div>
</div>

<style>
.gp-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(8,12,26,0.6);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 1rem;
}
.gp-backdrop.open { display: flex; }
.gp-panel {
    background: #fff;
    border-radius: 20px;
    width: 100%;
    max-width: 700px;
    max-height: 90vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 0 0 1px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.08), 0 32px 72px rgba(0,0,0,0.18);
    animation: gpSlideIn 0.3s cubic-bezier(0.16,1,0.3,1);
}
@keyframes gpSlideIn {
    from { opacity:0; transform:translateY(20px) scale(0.96); }
    to   { opacity:1; transform:translateY(0) scale(1); }
}
.gp-header { display:flex; align-items:center; justify-content:space-between; padding:1.25rem 1.5rem; border-bottom:1px solid #f1f3f7; flex-shrink:0; gap:1rem; }
.gp-header-left { display:flex; align-items:center; gap:0.75rem; }
.gp-header-icon { width:38px; height:38px; border-radius:10px; background:linear-gradient(135deg,#fef3c7,#fde68a); border:1px solid #fcd34d; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.gp-header-icon i { font-size:1.1rem; color:#d97706; }
.gp-header-left h2 { font-size:1rem; font-weight:700; color:#0f172a; margin:0 0 2px; line-height:1.2; }
.gp-header-sub { font-size:0.75rem; color:#94a3b8; margin:0; }
.gp-close { background:#f8fafc; border:1px solid #e2e8f0; border-radius:9px; width:34px; height:34px; cursor:pointer; display:flex; align-items:center; justify-content:center; color:#94a3b8; font-size:0.75rem; flex-shrink:0; transition:background 0.15s,color 0.15s; }
.gp-close:hover { background:#f1f5f9; color:#0f172a; }
.gp-plans { display:grid; grid-template-columns:1fr 1fr; gap:12px; padding:1.25rem 1.5rem; border-bottom:1px solid #f1f3f7; flex-shrink:0; }
.gp-plan { padding:1rem 1.125rem; border-radius:14px; position:relative; overflow:hidden; }
.gp-plan--free { background:#f8fafc; border:1.5px solid #e2e8f0; }
.gp-plan--pro { background:linear-gradient(145deg,#0c1629,#162040,#1a2d5a); border:1.5px solid #1e3a8a; box-shadow:0 4px 24px rgba(37,99,235,0.2); }
.gp-plan--pro h3,.gp-plan--pro .gp-price-amount,.gp-plan--pro .gp-price-period { color:#fff !important; }
.gp-plan--pro .gp-plan-desc { color:rgba(255,255,255,0.5) !important; }
.gp-popular-ribbon { position:absolute; top:10px; right:-22px; background:linear-gradient(90deg,#f59e0b,#fbbf24); color:#7c2d12; font-size:0.6rem; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; padding:3px 28px; transform:rotate(35deg); transform-origin:top right; }
.gp-badge { display:inline-flex; align-items:center; gap:4px; font-size:0.65rem; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; padding:3px 9px; border-radius:999px; background:#e2e8f0; color:#64748b; margin-bottom:0.6rem; }
.gp-badge--pro { background:rgba(245,158,11,0.18); color:#d97706; border:1px solid rgba(245,158,11,0.3); }
.gp-plan h3 { font-size:1.05rem; font-weight:700; color:#0f172a; margin:0 0 0.3rem; }
.gp-price { display:flex; align-items:baseline; gap:3px; margin-bottom:0.4rem; }
.gp-price-amount { font-size:1.7rem; font-weight:800; color:#0f172a; line-height:1; letter-spacing:-0.5px; }
.gp-price-period { font-size:0.78rem; color:#94a3b8; font-weight:500; }
.gp-plan-desc { font-size:0.72rem; color:#94a3b8; margin:0; line-height:1.4; }
.gp-table-wrap { overflow-y:auto; flex:1; padding:0 1.5rem; scrollbar-width:thin; scrollbar-color:#e2e8f0 transparent; }
.gp-table { width:100%; border-collapse:collapse; font-size:0.845rem; }
.gp-table thead th { position:sticky; top:0; background:#fff; padding:0.8rem 0.6rem; text-align:center; font-weight:700; color:#64748b; border-bottom:2px solid #f1f3f7; font-size:0.72rem; text-transform:uppercase; letter-spacing:0.06em; z-index:1; }
.gp-table thead th:first-child { text-align:left; padding-left:0; width:50%; }
.gp-th-pro { color:#2563eb !important; background:#eff6ff !important; }
.gp-table tbody td { padding:0.6rem; border-bottom:1px solid #f8f9fb; color:#374151; text-align:center; vertical-align:middle; }
.gp-table tbody td:first-child { text-align:left; font-weight:500; color:#1e293b; padding-left:0; font-size:0.83rem; }
.gp-table tbody tr:last-child td { border-bottom:none; }
.gp-table tbody td:nth-child(3) { background:rgba(239,246,255,0.5); }
.gp-yes { color:#16a34a; font-weight:600; font-size:0.82rem; }
.gp-no { color:#cbd5e1; font-size:0.85rem; }
.gp-neutral { color:#64748b; font-size:0.78rem; font-weight:500; }
.gp-footer { padding:1rem 1.5rem; border-top:1px solid #f1f3f7; display:flex; align-items:center; justify-content:space-between; gap:0.75rem; flex-shrink:0; background:#fafbfd; }
.gp-footer-trust { font-size:0.72rem; color:#94a3b8; display:flex; align-items:center; gap:4px; }
.gp-footer-trust i { color:#10b981; font-size:0.7rem; }
.gp-footer-actions { display:flex; align-items:center; gap:8px; }
.gp-btn-cancel { background:transparent; border:1.5px solid #e2e8f0; border-radius:10px; padding:0.65rem 1.1rem; font-size:0.85rem; font-weight:500; color:#94a3b8; cursor:pointer; transition:border-color 0.15s,color 0.15s; }
.gp-btn-cancel:hover { border-color:#cbd5e1; color:#64748b; }
.gp-btn-upgrade { background:linear-gradient(135deg,#1d4ed8,#4338ca); color:#fff; border:none; border-radius:10px; padding:0.7rem 1.4rem; font-size:0.9rem; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px; box-shadow:0 4px 14px rgba(37,99,235,0.35); transition:box-shadow 0.2s,transform 0.15s,filter 0.2s; white-space:nowrap; position:relative; overflow:hidden; }
.gp-btn-upgrade i { color:#fbbf24; font-size:0.85rem; }
.gp-btn-upgrade:hover:not(.gp-btn--already-pro) { filter:brightness(1.08); box-shadow:0 6px 22px rgba(37,99,235,0.45); transform:translateY(-1px); }
.gp-btn-upgrade.gp-btn--already-pro { background:linear-gradient(135deg,#065f46,#047857,#059669); box-shadow:0 4px 14px rgba(5,150,105,0.35); cursor:default; }
.gp-btn-upgrade.gp-btn--already-pro::before { content:''; position:absolute; top:0; left:-80%; width:55%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,0.18),transparent); animation:gpProShimmer 3s ease-in-out infinite; }
@keyframes gpProShimmer { 0%{left:-80%} 50%,100%{left:130%} }
.gp-btn-upgrade.gp-btn--already-pro i { color:#6ee7b7; }
.gp-btn-upgrade.gp-btn--already-pro:hover { filter:none; transform:none; }
@media (max-width:600px) {
    .gp-backdrop { align-items:flex-end; padding:0; }
    .gp-panel { max-height:95vh; border-radius:20px 20px 0 0; }
    .gp-plans { grid-template-columns:1fr; }
    .gp-footer { flex-direction:column; align-items:stretch; }
    .gp-footer-trust { justify-content:center; }
    .gp-footer-actions { flex-direction:column; }
    .gp-btn-upgrade,.gp-btn-cancel { width:100%; justify-content:center; }
}
</style>
<script>
(function () {
    var GP_BASE = '<?= base_url() ?>';
    var modal   = document.getElementById('gpModal');

    window.openProModal = function () {
        if (modal) { modal.classList.add('open'); document.body.style.overflow = 'hidden'; }
    };

    window.closeProModal = function () {
        if (modal) { modal.classList.remove('open'); document.body.style.overflow = ''; }
    };

    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeProModal();
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeProModal();
    });

    var closeBtn = document.getElementById('gpCloseBtn');
    if (closeBtn) closeBtn.addEventListener('click', closeProModal);

    var cancelBtn = document.getElementById('gpCancelBtn');
    if (cancelBtn) cancelBtn.addEventListener('click', closeProModal);

    var upgradeBtn = document.getElementById('gpUpgradeBtn');
    if (upgradeBtn) {
        upgradeBtn.addEventListener('click', function () {
            if (upgradeBtn.classList.contains('gp-btn--already-pro')) {
                closeProModal();
                return;
            }
            buyPremiumNow();
        });
    }

    window.buyPremiumNow = function () {
        closeProModal();

        Swal.fire({
            title: 'Confirm Upgrade',
            html: '<div style="font-size:14px;color:#64748b;line-height:1.8;">Activate <strong>Premium Membership</strong> for<div style="font-size:2rem;font-weight:800;color:#1d4ed8;margin:8px 0 2px;letter-spacing:-1px;">$4.99</div><div style="font-size:12px;color:#94a3b8;">per month &nbsp;·&nbsp; cancel anytime</div></div>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-stars"></i>&nbsp; Yes, Upgrade Now',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#1d4ed8',
            cancelButtonColor: '#e2e8f0',
            reverseButtons: true,
            customClass: { cancelButton: 'gp-swal-cancel' }
        }).then(function (result) {
            if (!result.isConfirmed) return;

            Swal.fire({
                title: 'Activating Premium...',
                text: 'Please wait',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: function () { Swal.showLoading(); }
            });

            $.ajax({
                url: GP_BASE + 'landing/upgrade_pro',
                type: 'POST',
                dataType: 'json',
                data: {
                    '<?= $this->security->get_csrf_token_name() ?>': '<?= $this->security->get_csrf_hash() ?>'
                },
                // ✅ SIRF YE SUCCESS CALLBACK BADLA HAI
                success: function (res) {
                    if (res.status === 'success' || res.status === 'already_pro') {
                        Swal.fire({
                            icon: 'success',
                            title: '🎉 Welcome to Pro!',
                            html: '<div style="font-size:14px;color:#64748b;line-height:1.7;">Your <strong>Premium membership</strong> is now active.<br>All features are unlocked.</div>',
                            confirmButtonText: 'Awesome!',
                            confirmButtonColor: '#16a34a',
                            allowOutsideClick: false
                        }).then(function () {
                            window.location.reload(); // ✅ Reload
                        });
                    } else {
                        Swal.fire({ icon:'error', title:'Something went wrong', text: res.message || 'Please try again.', confirmButtonColor:'#1d4ed8' });
                    }
                },
                error: function () {
                    Swal.fire({ icon:'error', title:'Connection Error', text:'Could not reach the server. Please try again.', confirmButtonColor:'#1d4ed8' });
                }
            });
        });
    };
})();
</script>

<style>
.gp-swal-cancel { color:#64748b !important; }
</style>