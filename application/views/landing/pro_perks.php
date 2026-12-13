<?php
$user_name = isset($user) ? $user->first_name . ' ' . $user->last_name : 'Pro Member';
?>

<div class="pp-wrap">

    <!-- ── HERO ── -->
    <div class="pp-hero">
        <div class="pp-hero-glow"></div>
        <div class="pp-hero-inner">
            <div class="pp-hero-badge">
                <i class="bi bi-patch-check-fill"></i> Premium Member
            </div>
            <h1 class="pp-hero-title">Welcome, <?= htmlspecialchars($user_name) ?> ✈️</h1>
            <p class="pp-hero-sub">Your Premium membership is active. All features are unlocked.</p>
            <div class="pp-hero-meta">
                <span><i class="bi bi-stars"></i> $4.99 / month</span>
                <span><i class="bi bi-shield-check"></i> Secure</span>
                <span><i class="bi bi-arrow-repeat"></i> Cancel anytime</span>
            </div>
        </div>
    </div>

    <!-- ── PERKS GRID ── -->
    <div class="pp-section">
        <h2 class="pp-section-title">Your Unlocked Features</h2>
        <div class="pp-grid">

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#1d4ed8,#4338ca)">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="pp-card-body">
                    <h3>Full Flight History</h3>
                    <p>View all your flight data with no time restrictions — all history unlocked.</p>
                </div>
            </div>

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#065f46,#059669)">
                    <i class="bi bi-map"></i>
                </div>
                <div class="pp-card-body">
                    <h3>Unlimited Trips</h3>
                    <p>Create and manage unlimited trips. Organize your travel however you like.</p>
                </div>
            </div>

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#92400e,#d97706)">
                    <i class="bi bi-grid-1x2"></i>
                </div>
                <div class="pp-card-body">
                    <h3>All Widgets</h3>
                    <p>Access all dashboard widgets — charts, maps, stats and more. No limits.</p>
                </div>
            </div>

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#0369a1,#0ea5e9)">
                    <i class="bi bi-cpu"></i>
                </div>
                <div class="pp-card-body">
                    <h3>API Flight Adding</h3>
                    <p>Add flights automatically via API — no manual input needed.</p>
                </div>
            </div>

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#6d28d9,#a78bfa)">
                    <i class="bi bi-image"></i>
                </div>
                <div class="pp-card-body">
                    <h3>10 Photos per Flight</h3>
                    <p>Upload up to 10 pictures per flight or trip. Capture every memory.</p>
                </div>
            </div>

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#be123c,#f43f5e)">
                    <i class="bi bi-google"></i>
                </div>
                <div class="pp-card-body">
                    <h3>Google Maps & Earth</h3>
                    <p>View your routes on Google Maps and Google Earth for a premium experience.</p>
                </div>
            </div>

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#0f766e,#14b8a6)">
                    <i class="bi bi-sliders"></i>
                </div>
                <div class="pp-card-body">
                    <h3>Unlimited Filters</h3>
                    <p>Filter your flights with unlimited criteria — find exactly what you need.</p>
                </div>
            </div>

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#854d0e,#ca8a04)">
                    <i class="bi bi-columns-gap"></i>
                </div>
                <div class="pp-card-body">
                    <h3>Customizable Columns</h3>
                    <p>Show/hide and reorder table columns to match your workflow.</p>
                </div>
            </div>

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#1e3a5f,#2563eb)">
                    <i class="bi bi-router"></i>
                </div>
                <div class="pp-card-body">
                    <h3>Actual Route Display</h3>
                    <p>See actual flight paths instead of curved lines on your map.</p>
                </div>
            </div>

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#166534,#22c55e)">
                    <i class="bi bi-shield-fill-check"></i>
                </div>
                <div class="pp-card-body">
                    <h3>Ad Free Experience</h3>
                    <p>No ads. Ever. A clean, distraction-free interface just for you.</p>
                </div>
            </div>

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#4c0519,#e11d48)">
                    <i class="bi bi-tag"></i>
                </div>
                <div class="pp-card-body">
                    <h3>Tagging</h3>
                    <p>Tag your flights and trips for easy categorization and search.</p>
                </div>
            </div>

            <div class="pp-card">
                <div class="pp-card-icon" style="background:linear-gradient(135deg,#312e81,#6366f1)">
                    <i class="bi bi-people"></i>
                </div>
                <div class="pp-card-body">
                    <h3>Travel Companion</h3>
                    <p>Add travel companions to your flights and trips.</p>
                </div>
            </div>

        </div>
    </div>

    <!-- ── BACK BUTTON ── -->
    <div class="pp-back">
        <a href="<?= base_url('dashboard') ?>" class="pp-back-btn">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>

</div>

<style>
/* ═══ PRO PERKS PAGE ══════════════════════════════════════ */
.pp-wrap {
    max-width: 960px;
    margin: 0 auto;
    padding: 2rem 1.25rem 4rem;
}

/* ── HERO ── */
.pp-hero {
    position: relative;
    background: linear-gradient(145deg, #0c1629 0%, #162040 50%, #1a2d5a 100%);
    border-radius: 20px;
    padding: 2.5rem 2rem;
    margin-bottom: 2.5rem;
    overflow: hidden;
    border: 1px solid #1e3a8a;
    box-shadow: 0 8px 32px rgba(37,99,235,0.2);
}
.pp-hero-glow {
    position: absolute;
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(37,99,235,0.2), transparent 70%);
    top: -80px; right: -60px;
    pointer-events: none;
}
.pp-hero-inner { position: relative; z-index: 1; }
.pp-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(5,150,105,0.2);
    border: 1px solid rgba(5,150,105,0.35);
    border-radius: 999px;
    padding: 5px 14px;
    font-size: 0.72rem;
    font-weight: 700;
    color: #6ee7b7;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 1rem;
}
.pp-hero-badge i { font-size: 0.75rem; }
.pp-hero-title {
    font-size: clamp(1.4rem, 3vw, 2rem);
    font-weight: 800;
    color: #fff;
    margin: 0 0 0.5rem;
    letter-spacing: -0.5px;
}
.pp-hero-sub {
    font-size: 0.9rem;
    color: rgba(255,255,255,0.5);
    margin: 0 0 1.25rem;
}
.pp-hero-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}
.pp-hero-meta span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.78rem;
    color: rgba(255,255,255,0.6);
    font-weight: 500;
}
.pp-hero-meta i { color: #6ee7b7; font-size: 0.75rem; }

/* ── SECTION ── */
.pp-section-title {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 1.25rem;
}

/* ── GRID ── */
.pp-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

/* ── CARD ── */
.pp-card {
    background: #fff;
    border: 1px solid #f1f3f7;
    border-radius: 14px;
    padding: 1.1rem;
    display: flex;
    align-items: flex-start;
    gap: 0.9rem;
    transition: box-shadow 0.2s, transform 0.2s;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.pp-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    transform: translateY(-2px);
}
.pp-card-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.pp-card-icon i { font-size: 1rem; color: #fff; }
.pp-card-body h3 {
    font-size: 0.875rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 4px;
}
.pp-card-body p {
    font-size: 0.78rem;
    color: #94a3b8;
    margin: 0;
    line-height: 1.5;
    max-width: 100%;
}

/* ── BACK ── */
.pp-back { text-align: center; }
.pp-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #64748b;
    text-decoration: none;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    padding: 0.6rem 1.2rem;
    transition: color 0.15s, border-color 0.15s;
}
.pp-back-btn:hover { color: #0f172a; border-color: #94a3b8; }

/* ── MOBILE ── */
@media (max-width: 600px) {
    .pp-hero { padding: 1.5rem 1.25rem; }
    .pp-grid { grid-template-columns: 1fr; }
}
</style>