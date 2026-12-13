<style>
    :root {
        --blue-1: #2563eb;
        --blue-2: #1e40af;
        --indigo: #4f46e5;
        --ink: #0a0f1e;
        --ink-2: #1e2740;
        --muted: #64748b;
        --border: #e4e8f0;
        --bg: #f4f6fb;
        --card: #ffffff;
        --red: #ef4444;
        --grad-brand: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #7c3aed 100%);
        --blue-glow: rgba(37, 99, 235, .20);
        --shadow-sm: 0 2px 14px rgba(10, 15, 30, .07);
        --r-lg: 24px;
    }

    body {
        background: var(--bg);
        font-family: 'Manrope', sans-serif;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    /* ── WRAPPER ────────────────────────────────────────────────── */
    .flight-form-wrapper {
        max-width: 720px;
        margin: 0 auto;
        padding: 8px 0 48px;
    }

    /* ── HEADER ─────────────────────────────────────────────────── */
    .form-header {
        margin-bottom: 24px;
    }

    .form-header h1 {
        font-family: 'Clash Display', sans-serif;
        font-size: clamp(22px, 4vw, 28px);
        font-weight: 700;
        background: var(--grad-brand);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -.3px;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-header p {
        font-size: 14px;
        color: var(--muted);
    }

    /* ── STEP INDICATORS ────────────────────────────────────────── */
    .step-indicators {
        display: flex;
        align-items: center;
        margin-bottom: 24px;
    }

    .step-dot {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        flex: 1;
        position: relative;
    }

    .step-dot::after {
        content: '';
        position: absolute;
        top: 16px;
        left: 50%;
        right: -50%;
        height: 2px;
        background: var(--border);
        z-index: 0;
        transition: .3s;
    }

    .step-dot:last-child::after {
        display: none;
    }

    .step-dot.done::after {
        background: var(--blue-1);
    }

    .step-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 2px solid var(--border);
        background: var(--card);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        color: var(--muted);
        position: relative;
        z-index: 1;
        transition: .3s;
    }

    .step-dot.active .step-circle {
        background: var(--grad-brand);
        border-color: transparent;
        color: white;
        box-shadow: 0 4px 12px var(--blue-glow);
    }

    .step-dot.done .step-circle {
        background: var(--blue-1);
        border-color: transparent;
        color: white;
    }

    .step-label {
        font-size: 10px;
        font-weight: 600;
        color: var(--muted);
        text-align: center;
        white-space: nowrap;
    }

    .step-dot.active .step-label {
        color: var(--blue-1);
    }

    /* ── PROGRESS BAR ───────────────────────────────────────────── */
    .progress-bar-wrapper {
        width: 100%;
        height: 5px;
        background: var(--border);
        border-radius: 40px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        width: 20%;
        background: var(--grad-brand);
        transition: .4s ease;
        border-radius: 40px;
    }

    /* ── FORM STEP ──────────────────────────────────────────────── */
    .form-step {
        display: none;
    }

    .form-step.active {
        display: block;
        animation: fadeSlide .35s ease;
    }

    @keyframes fadeSlide {
        from {
            opacity: 0;
            transform: translateX(20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* ── FORM SECTION ───────────────────────────────────────────── */
    .form-section {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--r-lg);
        padding: 28px 30px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    .form-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--grad-brand);
    }

    /* ── SECTION TITLE ──────────────────────────────────────────── */
    .section-title {
        font-family: 'Clash Display', sans-serif;
        font-size: 17px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title i {
        color: var(--blue-1);
    }

    /* ── FORM LAYOUT ────────────────────────────────────────────── */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }

    .form-group label {
        font-size: 12px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    /* ── INPUTS ─────────────────────────────────────────────────── */
    .form-section input,
    .form-section select,
    .form-section textarea {
        width: 100%;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1.5px solid var(--border);
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        color: var(--ink);
        background: var(--bg);
        transition: .22s;
        outline: none;
        -webkit-appearance: none;
    }

    .form-section input:focus,
    .form-section select:focus,
    .form-section textarea:focus {
        border-color: var(--blue-1);
        background: white;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .form-section input.error {
        border-color: var(--red) !important;
        background: #fff5f5 !important;
    }

    .form-section input::placeholder,
    .form-section textarea::placeholder {
        color: #b0bac9;
    }

    .form-section textarea {
        min-height: 130px;
        resize: vertical;
    }

    /* ── STEP ACTIONS ───────────────────────────────────────────── */
    .step-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 24px;
        gap: 12px;
    }

    .btn-next,
    button[type="submit"] {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--grad-brand);
        color: white;
        border: none;
        padding: 11px 24px;
        border-radius: 40px;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 16px var(--blue-glow);
        transition: .22s ease;
    }

    .btn-next:hover,
    button[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px var(--blue-glow);
    }

    .btn-prev {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--card);
        border: 1.5px solid var(--border);
        color: var(--ink-2);
        padding: 11px 22px;
        border-radius: 40px;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: .22s ease;
    }

    .btn-prev:hover {
        background: var(--bg);
        border-color: var(--blue-1);
        color: var(--blue-1);
    }

    /* ── ANIMATIONS ─────────────────────────────────────────────── */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .anim {
        animation: fadeUp .4s ease both;
    }

    /* ── RESPONSIVE ─────────────────────────────────────────────── */
    @media (max-width: 600px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .form-section {
            padding: 20px;
        }

        .step-actions {
            flex-direction: column-reverse;
        }

        .btn-next,
        button[type="submit"],
        .btn-prev {
            width: 100%;
            justify-content: center;
        }

        .step-label {
            display: none;
        }
    }
</style>


<div class="flight-form-wrapper anim">

    <!-- ═══ HEADER ═══════════════════════════════════════════════ -->
    <div class="form-header">
        <h1><i class="bi bi-plus-circle-fill"></i> Add New Flight</h1>
        <p>Step-by-step flight entry — takes less than a minute</p>
    </div>

    <!-- ═══ STEP INDICATORS ══════════════════════════════════════ -->
    <div class="step-indicators" id="stepIndicators">
        <div class="step-dot active" data-step="0">
            <div class="step-circle">1</div>
            <span class="step-label">Details</span>
        </div>
        <div class="step-dot" data-step="1">
            <div class="step-circle">2</div>
            <span class="step-label">Route</span>
        </div>
        <div class="step-dot" data-step="2">
            <div class="step-circle">3</div>
            <span class="step-label">Cabin</span>
        </div>
        <div class="step-dot" data-step="3">
            <div class="step-circle">4</div>
            <span class="step-label">Extras</span>
        </div>
        <div class="step-dot" data-step="4">
            <div class="step-circle">5</div>
            <span class="step-label">Notes</span>
        </div>
    </div>

    <!-- ═══ PROGRESS BAR ═════════════════════════════════════════ -->
    <div class="progress-bar-wrapper">
        <div class="progress-bar" id="progressBar"></div>
    </div>

    <!-- ═══ FORM ═════════════════════════════════════════════════ -->
    <form id="flightForm">

        <!-- STEP 1 — Flight Details -->
        <div class="form-step active">
            <div class="form-section">
                <div class="section-title"><i class="bi bi-airplane-fill"></i> Flight Details</div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Flight Number</label>
                        <input type="text" name="flight_number" placeholder="e.g. 6E-202" required>
                    </div>
                    <div class="form-group">
                        <label>Airline</label>
                        <input type="text" name="airline" placeholder="e.g. IndiGo">
                    </div>
                </div>

                <div class="form-group">
                    <label>Aircraft</label>
                    <input type="text" name="aircraft" placeholder="e.g. Airbus A320">
                </div>

                <div class="form-group">
                    <label>Trip</label>
                    <select name="trip_id">
                        <option value="">— No Trip —</option>
                        <?php foreach ($trips as $trip): ?>
                            <option value="<?= $trip->id ?>"><?= $trip->title ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="step-actions">
                    <span></span>
                    <button type="button" class="btn-next">
                        Next <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- STEP 2 — Route & Schedule -->
        <div class="form-step">
            <div class="form-section">
                <div class="section-title"><i class="bi bi-map-fill"></i> Route & Schedule</div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Departure Airport</label>
                        <input type="text" name="departure_airport" placeholder="e.g. BOM" required>
                    </div>
                    <div class="form-group">
                        <label>Arrival Airport</label>
                        <input type="text" name="arrival_airport" placeholder="e.g. DXB" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Departure Date & Time</label>
                        <input type="datetime-local" name="departure_datetime" required>
                    </div>
                    <div class="form-group">
                        <label>Arrival Date & Time</label>
                        <input type="datetime-local" name="arrival_datetime" required>
                    </div>
                </div>

                <div class="step-actions">
                    <button type="button" class="btn-prev">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                    <button type="button" class="btn-next">
                        Next <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- STEP 3 — Seat & Cabin -->
        <div class="form-step">
            <div class="form-section">
                <div class="section-title"><i class="bi bi-grid-fill"></i> Seat & Cabin</div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Seat Number</label>
                        <input type="text" name="seat_number" placeholder="e.g. 14A">
                    </div>
                    <div class="form-group">
                        <label>Cabin Class</label>
                        <select name="cabin_class">
                            <option value="">— Select —</option>
                            <option value="economy">Economy</option>
                            <option value="premium">Premium Economy</option>
                            <option value="business">Business</option>
                            <option value="first">First Class</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Ticket Price ($)</label>
                        <input type="number" name="price" placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label>Distance (mi)</label>
                        <input type="number" name="distance" placeholder="0">
                    </div>
                </div>

                <div class="step-actions">
                    <button type="button" class="btn-prev">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                    <button type="button" class="btn-next">
                        Next <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- STEP 4 — Additional -->
        <div class="form-step">
            <div class="form-section">
                <div class="section-title"><i class="bi bi-stars"></i> Additional Details</div>

                <div class="form-group">
                    <label>Meals</label>
                    <input type="text" name="meals" placeholder="e.g. Vegetarian, Window snack">
                </div>

                <div class="form-group">
                    <label>Travel Companions</label>
                    <input type="text" name="companions" placeholder="Comma separated names">
                </div>

                <div class="step-actions">
                    <button type="button" class="btn-prev">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                    <button type="button" class="btn-next">
                        Next <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- STEP 5 — Notes -->
        <div class="form-step">
            <div class="form-section">
                <div class="section-title"><i class="bi bi-journal-text"></i> Notes & Memories</div>

                <div class="form-group">
                    <label>Your Notes</label>
                    <textarea name="notes" placeholder="Write anything memorable about this flight..."></textarea>
                </div>

                <div class="step-actions">
                    <button type="button" class="btn-prev">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                    <button type="submit">
                        <i class="bi bi-check-circle-fill"></i> Add Flight
                    </button>
                </div>
            </div>
        </div>

    </form>

</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {

        let currentStep = 0;
        const steps = $('.form-step');
        const dots = $('.step-dot');
        const totalSteps = steps.length;

        function showStep(i) {
            steps.removeClass('active');
            steps.eq(i).addClass('active');

            dots.removeClass('active done');
            dots.each(function(idx) {
                if (idx < i) $(this).addClass('done');
                if (idx === i) $(this).addClass('active');
            });

            let percent = ((i + 1) / totalSteps) * 100;
            $('#progressBar').css('width', percent + '%');
        }

        // NEXT
        $('.btn-next').click(function() {
            let inputs = steps.eq(currentStep).find('[required]');
            let valid = true;

            inputs.each(function() {
                if ($(this).val() === '') {
                    $(this).addClass('error');
                    valid = false;
                } else {
                    $(this).removeClass('error');
                }
            });

            if (!valid) return;
            currentStep++;
            showStep(currentStep);
        });

        // BACK
        $('.btn-prev').click(function() {
            currentStep--;
            showStep(currentStep);
        });

        // AJAX SUBMIT
        $('#flightForm').submit(function(e) {
            e.preventDefault();

            $.ajax({
                url: "<?= base_url('flights/store') ?>",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    showAlert.success('Flight Added! ✈️', 'Your flight has been successfully added to your logbook.', "<?= base_url('flights') ?>");
                },
                error: function() {
                    showAlert.error('Save Failed', 'Could not save the flight. Please check your details and try again.');
                }
            });
        });

        // Init
        showStep(0);
    });
</script>