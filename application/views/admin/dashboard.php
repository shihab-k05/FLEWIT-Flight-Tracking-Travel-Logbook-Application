<style>
    /* ============================================
       STAT CARDS
    ============================================ */
    .stat-card {
        background: #ffffff;
        border: 1px solid #e8edf5;
        border-radius: 18px;
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s cubic-bezier(.4,0,.2,1);
        position: relative;
        overflow: hidden;
        animation: cardIn 0.5s ease both;
    }
    .stat-card:nth-child(1) { animation-delay: 0.05s; }
    .stat-card:nth-child(2) { animation-delay: 0.10s; }
    .stat-card:nth-child(3) { animation-delay: 0.15s; }
    .stat-card:nth-child(4) { animation-delay: 0.20s; }

    @keyframes cardIn {
        from { opacity: 0; transform: translateY(22px) scale(0.97); }
        to   { opacity: 1; transform: translateY(0)    scale(1);    }
    }

    /* Decorative circle on top-right */
    .stat-card::after {
        content: '';
        position: absolute;
        top: -28px; right: -28px;
        width: 90px; height: 90px;
        border-radius: 50%;
        background: var(--card-color, #6366f1);
        opacity: 0.06;
        transition: transform 0.4s ease, opacity 0.3s ease;
    }
    .stat-card:hover::after {
        transform: scale(1.8);
        opacity: 0.10;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 36px rgba(99,102,241,0.12);
        border-color: transparent;
    }

    /* ── Icon ── */
    .stat-icon {
        width: 54px; height: 54px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
        position: relative; z-index: 1;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .stat-card:hover .stat-icon {
        transform: rotate(-8deg) scale(1.12);
        box-shadow: 0 6px 18px color-mix(in srgb, var(--card-color,#6366f1) 35%, transparent);
    }

    /* ── Text ── */
    .stat-info { position: relative; z-index: 1; }
    .stat-label {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-bottom: 5px;
    }
    .stat-value {
        font-size: 28px;
        font-weight: 800;
        color: #1e293b;
        line-height: 1;
    }
    .stat-sub {
        font-size: 12px;
        color: #22c55e;
        margin-top: 5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ============================================
       SECTION HEADER
    ============================================ */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        animation: cardIn 0.5s ease 0.25s both;
    }
    .section-title {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
    }
    .section-link {
        font-size: 13px;
        color: #6366f1;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: gap 0.2s ease;
    }
    .section-link:hover { gap: 9px; }

    /* ============================================
       TABLE CARD
    ============================================ */
    .data-table-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e8edf5;
        overflow: hidden;
        box-shadow: 0 2px 16px rgba(99,102,241,0.06);
        animation: cardIn 0.5s ease 0.30s both;
    }
    .data-table-card table { margin: 0; }
    .data-table-card thead th {
        background: #f8faff;
        color: #94a3b8;
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
        border-bottom: 1px solid #e8edf5;
        border-top: none;
        padding: 14px 18px;
        font-weight: 700;
    }
    .data-table-card tbody td {
        border-color: #f1f5f9;
        padding: 13px 18px;
        font-size: 14px;
        vertical-align: middle;
        color: #334155;
    }
    .data-table-card tbody tr {
        transition: background 0.2s ease;
    }
    .data-table-card tbody tr:hover {
        background: #f8faff;
    }

    /* ── Passenger Avatar ── */
    .passenger-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .p-avatar {
        width: 32px; height: 32px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 800; color: #fff;
        flex-shrink: 0;
    }

    /* ── Flight Chip ── */
    .flight-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f0f4ff;
        color: #6366f1;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* ── Route ── */
    .route-text {
        font-weight: 600;
        color: #475569;
        font-size: 13px;
        letter-spacing: 0.3px;
    }

    /* ── Badges ── */
    .badge-pill {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }
    .badge-active    { background: #dcfce7; color: #16a34a; }
    .badge-pending   { background: #fef9c3; color: #ca8a04; }
    .badge-cancelled { background: #fee2e2; color: #dc2626; }

    /* ── Booking ID ── */
    .booking-id {
        font-weight: 700;
        color: #6366f1;
        font-size: 13px;
    }

    /* ── Responsive table scroll ── */
    @media (max-width: 768px) {
        .data-table-card { overflow-x: auto; }
        .data-table-card table { min-width: 580px; }
    }
</style>

<!-- ══ STAT CARDS ══ -->
<div class="row g-4 mb-4">

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="--card-color:#6366f1;">
            <div class="stat-icon" style="background:#ede9fe; color:#6366f1;">
                <i class="fa fa-plane"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Flights</div>
                <div class="stat-value">24</div>
                <div class="stat-sub"><i class="fa fa-arrow-up"></i> 3 this week</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="--card-color:#22c55e;">
            <div class="stat-icon" style="background:#dcfce7; color:#16a34a;">
                <i class="fa fa-ticket-alt"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Bookings Today</div>
                <div class="stat-value">8</div>
                <div class="stat-sub"><i class="fa fa-arrow-up"></i> 2 from yesterday</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="--card-color:#8b5cf6;">
            <div class="stat-icon" style="background:#f3e8ff; color:#8b5cf6;">
                <i class="fa fa-users"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Users</div>
                <div class="stat-value">142</div>
                <div class="stat-sub"><i class="fa fa-arrow-up"></i> 12 this month</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="--card-color:#f97316;">
            <div class="stat-icon" style="background:#fff7ed; color:#f97316;">
                <i class="fa fa-rupee-sign"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Revenue</div>
                <div class="stat-value">₹52K</div>
                <div class="stat-sub"><i class="fa fa-arrow-up"></i> ₹8K this month</div>
            </div>
        </div>
    </div>

</div>

<!-- ══ RECENT BOOKINGS ══ -->
<div class="section-header">
    <div class="section-title">Recent Bookings</div>
    <a href="<?= base_url('admin/bookings') ?>" class="section-link">
        View All <i class="fa fa-arrow-right"></i>
    </a>
</div>

<div class="data-table-card">
    <table class="table table-borderless mb-0">
        <thead>
            <tr>
                <th>Booking #</th>
                <th>Passenger</th>
                <th>Flight</th>
                <th>Route</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><span class="booking-id">#1042</span></td>
                <td>
                    <div class="passenger-cell">
                        <div class="p-avatar" style="background: linear-gradient(135deg,#6366f1,#8b5cf6);">R</div>
                        Rahul Kapoor
                    </div>
                </td>
                <td><span class="flight-chip"><i class="fa fa-plane"></i> IndiGo 6E-204</span></td>
                <td><span class="route-text">BOM → DEL</span></td>
                <td>17 Mar 2026</td>
                <td><span class="badge-pill badge-active">● Active</span></td>
            </tr>
            <tr>
                <td><span class="booking-id">#1041</span></td>
                <td>
                    <div class="passenger-cell">
                        <div class="p-avatar" style="background: linear-gradient(135deg,#0ea5e9,#38bdf8);">P</div>
                        Priya Sharma
                    </div>
                </td>
                <td><span class="flight-chip"><i class="fa fa-plane"></i> Air India AI-101</span></td>
                <td><span class="route-text">BLR → BOM</span></td>
                <td>16 Mar 2026</td>
                <td><span class="badge-pill badge-pending">● Pending</span></td>
            </tr>
            <tr>
                <td><span class="booking-id">#1040</span></td>
                <td>
                    <div class="passenger-cell">
                        <div class="p-avatar" style="background: linear-gradient(135deg,#f97316,#fb923c);">A</div>
                        Arjun Mehta
                    </div>
                </td>
                <td><span class="flight-chip"><i class="fa fa-plane"></i> SpiceJet SG-8169</span></td>
                <td><span class="route-text">DEL → HYD</span></td>
                <td>15 Mar 2026</td>
                <td><span class="badge-pill badge-cancelled">● Cancelled</span></td>
            </tr>
        </tbody>
    </table>
</div>
