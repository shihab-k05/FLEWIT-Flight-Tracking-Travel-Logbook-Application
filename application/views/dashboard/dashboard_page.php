<style>
    /* ── ROOT ────────────────────────────────────────────────────── */
    :root {
        --blue-1: #2563eb;
        --indigo: #4f46e5;
        --violet: #7c3aed;
        --ink: #0a0f1e;
        --muted: #64748b;
        --border: #e4e8f0;
        --bg: #f4f6fb;
        --grad-brand: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #7c3aed 100%);
        --blue-glow: rgba(37, 99, 235, .20);
        --shadow-sm: 0 2px 14px rgba(10, 15, 30, .07);
        --shadow-md: 0 8px 32px rgba(10, 15, 30, .11);
    }

    /* ── WIDGET GRID — 4 columns max ─────────────────────────────── */
    #dashboardWidgets {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        position: relative;
        transition: background .2s;
    }

    /* Grid lines — only during drag */
    #dashboardWidgets.is-dragging {
        background-image:
            linear-gradient(to right, rgba(79, 70, 229, .10) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(79, 70, 229, .06) 1px, transparent 1px);
        background-size: 25% 80px;
    }

    /* 4-col span system */
    .widget-block[data-w="4"] {
        grid-column: span 4;
    }

    .widget-block[data-w="3"] {
        grid-column: span 3;
    }

    .widget-block[data-w="2"] {
        grid-column: span 2;
    }

    .widget-block[data-w="1"] {
        grid-column: span 1;
    }

    /* Legacy 12-col DB compat */
    .widget-block[data-w="12"] {
        grid-column: span 4;
    }

    .widget-block[data-w="9"] {
        grid-column: span 3;
    }

    .widget-block[data-w="6"] {
        grid-column: span 2;
    }

    /* ── WIDGET BLOCK ────────────────────────────────────────────── */
    .widget-block {
        position: relative;
        animation: fadeUp .4s ease both;
        transition: box-shadow .2s, transform .15s;
    }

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

    .widget-block:nth-child(1) {
        animation-delay: .04s
    }

    .widget-block:nth-child(2) {
        animation-delay: .09s
    }

    .widget-block:nth-child(3) {
        animation-delay: .14s
    }

    .widget-block:nth-child(4) {
        animation-delay: .19s
    }

    .widget-block:nth-child(5) {
        animation-delay: .24s
    }

    .widget-block:nth-child(6) {
        animation-delay: .29s
    }

    .widget-block:nth-child(7) {
        animation-delay: .34s
    }

    .widget-block:nth-child(8) {
        animation-delay: .39s
    }

    /* ── DRAG HANDLE ─────────────────────────────────────────────── */
    .widget-drag-handle {
        position: absolute;
        top: 12px;
        right: 50px;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(0, 0, 0, .08);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: #64748b;
        cursor: grab;
        transition: opacity .18s, background .18s, box-shadow .18s, transform .18s;
        z-index: 10;
        opacity: 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .10);
    }

    .widget-drag-handle:active {
        cursor: grabbing;
        transform: scale(.95);
    }

    .widget-block:hover .widget-drag-handle {
        opacity: 1;
    }

    .widget-drag-handle:hover {
        background: white;
        color: #4f46e5;
        box-shadow: 0 4px 14px rgba(79, 70, 229, .22);
    }

    /* ── 3-DOT MENU ─────────────────────────────────────────────── */
    .widget-menu-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(0, 0, 0, .08);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        color: #64748b;
        cursor: pointer;
        transition: opacity .18s, background .18s, box-shadow .18s;
        z-index: 10;
        opacity: 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .10);
    }

    .widget-block:hover .widget-menu-btn {
        opacity: 1;
    }

    .widget-menu-btn:hover {
        background: white;
        color: #0a0f1e;
        box-shadow: 0 4px 14px rgba(0, 0, 0, .14);
    }

    /* ── DRAG STATES ─────────────────────────────────────────────── */
    .drag-ghost {
        opacity: .35;
        background: rgba(79, 70, 229, .05);
        border-radius: 18px;
        outline: 2px dashed rgba(79, 70, 229, .4);
        outline-offset: 2px;
    }

    .drag-chosen {
        cursor: grabbing !important;
        box-shadow: 0 20px 56px rgba(10, 15, 30, .22) !important;
        transform: scale(1.02) rotate(.4deg) !important;
        border-radius: 18px;
        z-index: 999;
    }

    /* ── DROPDOWN ────────────────────────────────────────────────── */
    .widget-dropdown {
        position: absolute;
        top: 46px;
        right: 12px;
        background: white;
        border: 1px solid #e4e8f0;
        border-radius: 14px;
        box-shadow: 0 8px 32px rgba(10, 15, 30, .14);
        z-index: 2000;
        min-width: 170px;
        overflow: hidden;
        display: none;
    }

    .widget-dropdown.open {
        display: block;
        animation: dropIn .18s ease both;
    }

    @keyframes dropIn {
        from {
            opacity: 0;
            transform: translateY(-6px) scale(.97);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .widget-dd-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 600;
        color: #1e2740;
        cursor: pointer;
        transition: .15s;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        font-family: 'Manrope', sans-serif;
    }

    .widget-dd-item:hover {
        background: #f4f6fb;
    }

    .widget-dd-item i {
        font-size: 14px;
        width: 16px;
        text-align: center;
    }

    .widget-dd-item.danger {
        color: #ef4444;
    }

    .widget-dd-item.danger:hover {
        background: #fff5f5;
    }

    .widget-dd-divider {
        height: 1px;
        background: #e4e8f0;
        margin: 4px 0;
    }

    /* ── ADD WIDGETS BUTTON ─────────────────────────────────────── */
    .add-widgets-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 16px;
        margin-top: 32px;
        margin-bottom: 48px;
        border: 2px var(--border);
        border-radius: 12px;
        /* background: none; */
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: white;    
        background: linear-gradient(140deg, rgba(0, 113, 206, 0.8) 4%, rgb(0, 90, 182) 30%, rgb(6, 47, 135) 57%);
        cursor: pointer;
        transition: .22s;
    }

    .add-widgets-btn:hover {
        opacity:.92; transform:translateY(-1px); color:white;
    }

    /* ── PICKER DRAWER ───────────────────────────────────────────── */
    .picker-overlay {
        position: fixed;
        inset: 0;
        background: rgba(10, 15, 30, .5);
        backdrop-filter: blur(6px);
        z-index: 2000;
        opacity: 0;
        visibility: hidden;
        transition: .3s ease;
    }

    .picker-overlay.open {
        opacity: 1;
        visibility: visible;
    }

    .picker-drawer {
        position: fixed;
        top: 0;
        right: 0;
        width: 420px;
        height: 100vh;
        background: #fff;
        z-index: 2001;
        transform: translateX(100%);
        transition: .32s cubic-bezier(.4, 0, .2, 1);
        display: flex;
        flex-direction: column;
        box-shadow: -20px 0 60px rgba(10, 15, 30, .15);
        overflow: hidden;
    }

    .picker-drawer.open {
        transform: translateX(0);
    }

    .picker-header {
        padding: 22px 24px 18px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .picker-header-title {
        font-family: 'Clash Display', sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: var(--ink);
    }

    .picker-header-sub {
        font-size: 12.5px;
        color: var(--muted);
        margin-top: 2px;
    }

    .picker-close {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: 1.5px solid var(--border);
        background: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        color: var(--muted);
        cursor: pointer;
        transition: .18s;
    }

    .picker-close:hover {
        background: var(--bg);
        color: var(--ink);
    }

    .picker-list {
        flex: 1;
        overflow-y: auto;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .picker-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 16px;
        border-radius: 14px;
        border: 2px solid var(--border);
        background: white;
        cursor: pointer;
        transition: .2s;
        user-select: none;
        position: relative;
    }

    .picker-item:hover {
        border-color: rgba(37, 99, 235, .3);
        background: rgba(37, 99, 235, .02);
    }

    .picker-item.active {
        border-color: var(--blue-1);
        background: rgba(37, 99, 235, .04);
    }

    .drag-handle {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--muted);
        font-size: 14px;
        cursor: grab;
        padding: 2px 0;
        flex-shrink: 0;
        opacity: .4;
        transition: .18s;
    }

    .picker-item:hover .drag-handle {
        opacity: 1;
    }

    .drag-handle:active {
        cursor: grabbing;
    }

    .picker-item-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: rgba(37, 99, 235, .08);
        color: var(--blue-1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
        transition: .2s;
    }

    .picker-item.active .picker-item-icon {
        background: var(--grad-brand);
        color: white;
    }

    .picker-item-info {
        flex: 1;
        min-width: 0;
    }

    .picker-item-label {
        font-size: 14px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 2px;
    }

    .picker-item-desc {
        font-size: 12px;
        color: var(--muted);
    }

    .picker-toggle {
        width: 44px;
        height: 24px;
        border-radius: 40px;
        background: var(--border);
        position: relative;
        transition: .22s;
        flex-shrink: 0;
    }

    .picker-toggle::after {
        content: '';
        position: absolute;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: white;
        top: 3px;
        left: 3px;
        transition: .22s;
        box-shadow: 0 2px 6px rgba(0, 0, 0, .2);
    }

    .picker-item.active .picker-toggle {
        background: var(--blue-1);
    }

    .picker-item.active .picker-toggle::after {
        left: 23px;
    }

    .always-on-tag {
        font-size: 10px;
        font-weight: 700;
        background: rgba(16, 185, 129, .12);
        color: #10b981;
        padding: 2px 8px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .picker-footer {
        padding: 16px 20px;
        border-top: 1px solid var(--border);
        flex-shrink: 0;
    }

    .picker-save-btn {
        width: 100%;
        padding: 13px;
        background: var(--grad-brand);
        color: white;
        border: none;
        border-radius: 40px;
        font-family: 'Manrope', sans-serif;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: .22s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 6px 20px var(--blue-glow);
    }

    .picker-save-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 28px var(--blue-glow);
    }

    .picker-save-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
        transform: none;
    }

    @media(max-width:700px) {
        .picker-drawer {
            width: 100%;
        }
    }

    /* ══ WIDGET PLACEMENT MODAL ════════════════════════════════════ */
    .wp-overlay {
        position: fixed;
        inset: 0;
        background: rgba(10, 15, 30, .55);
        backdrop-filter: blur(8px);
        z-index: 3500;
        opacity: 0;
        visibility: hidden;
        transition: .25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .wp-overlay.open {
        opacity: 1;
        visibility: visible;
    }

    .wp-modal {
        background: white;
        border-radius: 24px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 24px 64px rgba(10, 15, 30, .24);
        transform: translateY(18px) scale(.96);
        transition: .3s cubic-bezier(.4, 0, .2, 1);
        overflow: hidden;
    }

    .wp-overlay.open .wp-modal {
        transform: translateY(0) scale(1);
    }

    .wp-header {
        padding: 22px 24px 16px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .wp-title {
        font-family: 'Clash Display', sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: var(--ink);
    }

    .wp-sub {
        font-size: 12.5px;
        color: var(--muted);
        margin-top: 2px;
    }

    .wp-close {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        border: 1.5px solid var(--border);
        background: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        color: var(--muted);
        cursor: pointer;
        transition: .18s;
    }

    .wp-close:hover {
        background: var(--bg);
        color: var(--ink);
    }

    .wp-body {
        padding: 22px 24px;
    }

    .wp-label {
        font-family: 'Clash Display', sans-serif;
        font-size: 13px;
        font-weight: 700;
        color: var(--ink);
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 12px;
    }

    .wp-sizes {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 22px;
    }

    .wp-size-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        padding: 12px 8px;
        border-radius: 14px;
        border: 2px solid var(--border);
        background: white;
        cursor: pointer;
        transition: .2s;
        font-family: 'Manrope', sans-serif;
    }

    .wp-size-btn:hover {
        border-color: rgba(37, 99, 235, .35);
        background: rgba(37, 99, 235, .03);
    }

    .wp-size-btn.selected {
        border-color: var(--blue-1);
        background: rgba(37, 99, 235, .06);
    }

    .wp-size-vis {
        height: 22px;
        border-radius: 6px;
        background: linear-gradient(135deg, rgba(37, 99, 235, .18), rgba(79, 70, 229, .18));
        width: 100%;
        transition: background .2s;
    }

    .wp-size-btn.selected .wp-size-vis {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
    }

    .wp-size-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
    }

    .wp-size-btn.selected .wp-size-label {
        color: var(--blue-1);
    }

    .wp-positions {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 4px;
    }

    .wp-pos-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 14px;
        border: 2px solid var(--border);
        background: white;
        cursor: pointer;
        transition: .2s;
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
    }

    .wp-pos-btn:hover {
        border-color: rgba(37, 99, 235, .35);
        background: rgba(37, 99, 235, .03);
    }

    .wp-pos-btn.selected {
        border-color: var(--blue-1);
        background: rgba(37, 99, 235, .06);
        color: var(--blue-1);
    }

    .wp-pos-btn i {
        font-size: 15px;
    }

    .wp-footer {
        padding: 16px 24px 20px;
        border-top: 1px solid var(--border);
        display: flex;
        gap: 10px;
    }

    .wp-btn-cancel {
        flex: 1;
        padding: 11px;
        border: 1.5px solid var(--border);
        background: white;
        border-radius: 40px;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: var(--muted);
        cursor: pointer;
        transition: .18s;
    }

    .wp-btn-cancel:hover {
        border-color: var(--ink);
        color: var(--ink);
    }

    .wp-btn-add {
        flex: 2;
        padding: 11px;
        background: var(--grad-brand);
        color: white;
        border: none;
        border-radius: 40px;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: .22s;
        box-shadow: 0 4px 16px var(--blue-glow);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }

    .wp-btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px var(--blue-glow);
    }

    /* ══ WIDGET SETTINGS MODAL ════════════════════════════════════ */
    .ws-overlay {
        position: fixed;
        inset: 0;
        background: rgba(10, 15, 30, .5);
        backdrop-filter: blur(6px);
        z-index: 3000;
        opacity: 0;
        visibility: hidden;
        transition: .25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .ws-overlay.open {
        opacity: 1;
        visibility: visible;
    }

    .ws-modal {
        background: white;
        border-radius: 20px;
        width: 100%;
        max-width: 480px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 24px 64px rgba(10, 15, 30, .22);
        transform: translateY(16px) scale(.97);
        transition: .28s cubic-bezier(.4, 0, .2, 1);
        display: flex;
        flex-direction: column;
    }

    .ws-overlay.open .ws-modal {
        transform: translateY(0) scale(1);
    }

    .ws-modal-header {
        padding: 20px 24px 16px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
        position: sticky;
        top: 0;
        background: white;
        z-index: 1;
        border-radius: 20px 20px 0 0;
    }

    .ws-modal-title {
        font-family: 'Clash Display', sans-serif;
        font-size: 17px;
        font-weight: 700;
        color: var(--ink);
    }

    .ws-close {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        border: 1.5px solid var(--border);
        background: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        color: var(--muted);
        cursor: pointer;
        transition: .18s;
    }

    .ws-close:hover {
        background: var(--bg);
        color: var(--ink);
    }

    .ws-modal-body {
        padding: 22px 24px;
        flex: 1;
    }

    .ws-section {
        margin-bottom: 28px;
    }

    .ws-section:last-child {
        margin-bottom: 0;
    }

    .ws-section-title {
        font-family: 'Clash Display', sans-serif;
        font-size: 15px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 4px;
    }

    .ws-section-desc {
        font-size: 12px;
        color: var(--muted);
        margin-bottom: 16px;
        line-height: 1.5;
    }

    .ws-option {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 12px 14px;
        border-radius: 12px;
        border: 1.5px solid var(--border);
        margin-bottom: 8px;
        cursor: pointer;
        transition: .18s;
        gap: 12px;
        background: white;
    }

    .ws-option:last-child {
        margin-bottom: 0;
    }

    .ws-option:hover {
        border-color: rgba(37, 99, 235, .3);
        background: rgba(37, 99, 235, .02);
    }

    .ws-option.selected {
        border-color: var(--blue-1);
        background: rgba(37, 99, 235, .04);
    }

    .ws-option-left {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        flex: 1;
    }

    .ws-option-thumb {
        width: 52px;
        height: 42px;
        border-radius: 8px;
        background: var(--bg);
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: var(--muted);
        flex-shrink: 0;
        transition: .18s;
    }

    .ws-option.selected .ws-option-thumb {
        background: rgba(37, 99, 235, .08);
        color: var(--blue-1);
        border-color: rgba(37, 99, 235, .2);
    }

    .ws-option-label {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 2px;
    }

    .ws-option-sub {
        font-size: 11.5px;
        color: var(--muted);
        line-height: 1.4;
    }

    .ws-radio {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 2px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
        transition: .18s;
    }

    .ws-option.selected .ws-radio {
        border-color: var(--blue-1);
        background: var(--blue-1);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
    }

    .ws-option.selected .ws-radio::after {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: white;
    }

    .ws-date-preset-wrap {
        margin-top: 10px;
        display: none;
    }

    .ws-date-preset-wrap.visible {
        display: block;
    }

    .ws-date-preset {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        color: var(--ink);
        background: var(--bg);
        outline: none;
        cursor: pointer;
        transition: .18s;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%2364748b' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
    }

    .ws-date-preset:focus {
        border-color: var(--blue-1);
        background-color: white;
    }

    .ws-date-row {
        display: none;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 10px;
    }

    .ws-date-row.visible {
        display: grid;
    }

    .ws-date-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 5px;
        display: block;
    }

    .ws-date-input {
        width: 100%;
        padding: 9px 12px;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        color: var(--ink);
        background: var(--bg);
        outline: none;
        transition: .18s;
    }

    .ws-date-input:focus {
        border-color: var(--blue-1);
        background: white;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .ws-modal-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--border);
        display: flex;
        gap: 10px;
        flex-shrink: 0;
        position: sticky;
        bottom: 0;
        background: white;
        border-radius: 0 0 20px 20px;
    }

    .ws-btn-reset {
        flex: 1;
        padding: 11px;
        border: 1.5px solid var(--border);
        background: white;
        border-radius: 40px;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: var(--muted);
        cursor: pointer;
        transition: .18s;
    }

    .ws-btn-reset:hover {
        border-color: var(--ink);
        color: var(--ink);
    }

    .ws-btn-save {
        flex: 2;
        padding: 11px;
        background: var(--grad-brand);
        color: white;
        border: none;
        border-radius: 40px;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: .22s;
        box-shadow: 0 4px 16px var(--blue-glow);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }

    .ws-btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px var(--blue-glow);
    }

    .ws-btn-save:disabled {
        opacity: .6;
        cursor: not-allowed;
        transform: none;
    }

    /* Layout visual grid */
    .ws-layout-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
    }

    .ws-layout-opt {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        padding: 10px 6px;
        border-radius: 12px;
        border: 1.5px solid var(--border);
        background: white;
        cursor: pointer;
        transition: .18s;
    }

    .ws-layout-opt:hover {
        border-color: rgba(37, 99, 235, .35);
        background: rgba(37, 99, 235, .03);
    }

    .ws-layout-opt.selected {
        border-color: var(--blue-1);
        background: rgba(37, 99, 235, .06);
    }

    .ws-layout-bar {
        height: 16px;
        border-radius: 5px;
        width: 100%;
        background: rgba(37, 99, 235, .15);
        transition: background .2s;
    }

    .ws-layout-opt.selected .ws-layout-bar {
        background: linear-gradient(90deg, #2563eb, #4f46e5);
    }

    .ws-layout-name {
        font-size: 10px;
        font-weight: 700;
        color: var(--muted);
    }

    .ws-layout-opt.selected .ws-layout-name {
        color: var(--blue-1);
    }


    @media(max-width:768px) {
        .widget-block {
            grid-column: span 4 !important;
        }

        #dashboardWidgets {
            grid-template-columns: 1fr;
        }

        .wp-sizes {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<?php $this->load->view("widgets/welcome.php"); ?>
<?php $this->load->view("widgets/map.php"); ?>

<!-- ══ WIDGET PLACEMENT MODAL ════════════════════════════════════ -->
<div class="wp-overlay" id="wpOverlay">
    <div class="wp-modal" id="wpModal">
        <div class="wp-header">
            <div>
                <div class="wp-title" id="wpTitle">Add Widget</div>
                <div class="wp-sub">Choose size &amp; where to place it</div>
            </div>
            <button class="wp-close" onclick="closePlacement()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="wp-body">
            <div class="wp-label">Width</div>
            <div class="wp-sizes">
                <div class="wp-size-btn selected" data-cols="4" onclick="selectPlacementSize(this)">
                    <div class="wp-size-vis" style="width:100%;"></div>
                    <div class="wp-size-label">Full</div>
                </div>
                <div class="wp-size-btn" data-cols="3" onclick="selectPlacementSize(this)">
                    <div class="wp-size-vis" style="width:75%;"></div>
                    <div class="wp-size-label">3/4</div>
                </div>
                <div class="wp-size-btn" data-cols="2" onclick="selectPlacementSize(this)">
                    <div class="wp-size-vis" style="width:50%;"></div>
                    <div class="wp-size-label">Half</div>
                </div>
                <div class="wp-size-btn" data-cols="1" onclick="selectPlacementSize(this)">
                    <div class="wp-size-vis" style="width:25%;"></div>
                    <div class="wp-size-label">Small</div>
                </div>
            </div>
            <div class="wp-label">Position</div>
            <div class="wp-positions">
                <div class="wp-pos-btn selected" data-pos="end" onclick="selectPlacementPos(this)">
                    <i class="bi bi-arrow-down-circle"></i> Add at Bottom
                </div>
                <div class="wp-pos-btn" data-pos="start" onclick="selectPlacementPos(this)">
                    <i class="bi bi-arrow-up-circle"></i> Add at Top
                </div>
            </div>
        </div>
        <div class="wp-footer">
            <button class="wp-btn-cancel" onclick="closePlacement()">Cancel</button>
            <button class="wp-btn-add" id="wpAddBtn" onclick="confirmPlacement()">
                <i class="bi bi-plus-circle-fill"></i> Add Widget
            </button>
        </div>
    </div>
</div>

<!-- ══ WIDGET SETTINGS MODAL ════════════════════════════════════ -->
<div class="ws-overlay" id="wsOverlay">
    <div class="ws-modal" id="wsModal">
        <div class="ws-modal-header">
            <div class="ws-modal-title" id="wsModalTitle">Widget Settings</div>
            <button class="ws-close" onclick="closeSettings()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="ws-modal-body">

            <!-- DATA OPTION -->
            <div class="ws-section" id="wsDataSection">
                <div class="ws-section-title">Data Option</div>
                <div class="ws-section-desc">Choose what data range this widget displays.</div>
                <div class="ws-option" data-val="all" onclick="selectOption(this,'data_option')">
                    <div class="ws-option-left">
                        <div>
                            <div class="ws-option-label">All</div>
                            <div class="ws-option-sub">Show all available data</div>
                        </div>
                    </div>
                    <div class="ws-radio"></div>
                </div>
                <div class="ws-option" data-val="top" onclick="selectOption(this,'data_option')">
                    <div class="ws-option-left">
                        <div>
                            <div class="ws-option-label">Top</div>
                            <div class="ws-option-sub">Show only the top 5 results</div>
                        </div>
                    </div>
                    <div class="ws-radio"></div>
                </div>
                <div class="ws-option" data-val="date" onclick="selectOption(this,'data_option')">
                    <div class="ws-option-left">
                        <div>
                            <div class="ws-option-label">Date</div>
                            <div class="ws-option-sub">Filter by a specific date range</div>
                        </div>
                    </div>
                    <div class="ws-radio"></div>
                </div>
                <div class="ws-date-preset-wrap" id="wsDatePresetWrap">
                    <select class="ws-date-preset" id="wsDatePreset" onchange="applyDatePreset(this.value)">
                        <option value="custom">Custom range</option>
                        <option value="7">Last 7 days</option>
                        <option value="30">Last 30 days</option>
                        <option value="90">Last 3 months</option>
                        <option value="365">Last 12 months</option>
                    </select>
                </div>
                <div class="ws-date-row" id="wsDateRow">
                    <div>
                        <label class="ws-date-label">From</label>
                        <input type="date" class="ws-date-input" id="wsDateFrom">
                    </div>
                    <div>
                        <label class="ws-date-label">To</label>
                        <input type="date" class="ws-date-input" id="wsDateTo">
                    </div>
                </div>
            </div>

            <!-- CHART TYPE -->
            <div class="ws-section" id="wsChartSection">
                <div class="ws-section-title">Chart Type</div>
                <div class="ws-section-desc">Choose how the data is displayed in this widget.</div>
                <div class="ws-option" data-val="list" onclick="selectOption(this,'chart_type')">
                    <div class="ws-option-left">
                        <div class="ws-option-thumb"><i class="bi bi-list-ul"></i></div>
                        <div>
                            <div class="ws-option-label">List</div>
                            <div class="ws-option-sub">Rows with labels and values</div>
                        </div>
                    </div>
                    <div class="ws-radio"></div>
                </div>
                <div class="ws-option" data-val="chart" onclick="selectOption(this,'chart_type')">
                    <div class="ws-option-left">
                        <div class="ws-option-thumb"><i class="bi bi-bar-chart-fill"></i></div>
                        <div>
                            <div class="ws-option-label">Chart</div>
                            <div class="ws-option-sub">Visual bar or pie chart</div>
                        </div>
                    </div>
                    <div class="ws-radio"></div>
                </div>
                <div class="ws-option" data-val="map" onclick="selectOption(this,'chart_type')">
                    <div class="ws-option-left">
                        <div class="ws-option-thumb"><i class="bi bi-map-fill"></i></div>
                        <div>
                            <div class="ws-option-label">Map</div>
                            <div class="ws-option-sub">Display on an interactive map</div>
                        </div>
                    </div>
                    <div class="ws-radio"></div>
                </div>
            </div>

            <!-- LAYOUT -->
            <div class="ws-section" id="wsLayoutSection">
                <div class="ws-section-title">Layout Width</div>
                <div class="ws-section-desc">How wide this widget appears on your dashboard (max 4 per row).</div>
                <div class="ws-layout-grid">
                    <div class="ws-layout-opt" data-val="4" onclick="selectLayoutOpt(this)">
                        <div class="ws-layout-bar" style="width:100%"></div>
                        <div class="ws-layout-name">Full</div>
                    </div>
                    <div class="ws-layout-opt" data-val="3" onclick="selectLayoutOpt(this)">
                        <div class="ws-layout-bar" style="width:75%"></div>
                        <div class="ws-layout-name">3/4</div>
                    </div>
                    <div class="ws-layout-opt" data-val="2" onclick="selectLayoutOpt(this)">
                        <div class="ws-layout-bar" style="width:50%"></div>
                        <div class="ws-layout-name">Half</div>
                    </div>
                    <div class="ws-layout-opt" data-val="1" onclick="selectLayoutOpt(this)">
                        <div class="ws-layout-bar" style="width:25%"></div>
                        <div class="ws-layout-name">Small</div>
                    </div>
                </div>
            </div>

        </div>
        <div class="ws-modal-footer">
            <button class="ws-btn-reset" onclick="resetSettings()">Reset</button>
            <button class="ws-btn-save" id="wsSaveBtn" onclick="saveSettings()">
                <i class="bi bi-check2-circle"></i> Apply / Save
            </button>
        </div>
    </div>
</div>

<!-- ══ WIDGET PICKER DRAWER ════════════════════════════════════ -->
<div class="picker-overlay" id="pickerOverlay"></div>
<div class="picker-drawer" id="pickerDrawer">
    <div class="picker-header">
        <div>
            <div class="picker-header-title">Customize Dashboard</div>
            <div class="picker-header-sub">Toggle on/off · Drag to reorder</div>
        </div>
        <button class="picker-close" id="pickerClose"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="picker-list" id="pickerList">
        <?php /*
            $count = 0;
            foreach ($picker_widgets as $w): 
                if (!is_pro_user() && $count >= 3) 
                {
                    break;
                }
                $count++;
        ?>
            <div class="picker-item <?= $w['is_active'] ? 'active' : '' ?>"
                data-key="<?= htmlspecialchars($w['key']) ?>"
                data-name="<?= htmlspecialchars($w['name']) ?>"
                data-locked="<?= ($w['key'] === 'welcome') ? '1' : '0' ?>"
                draggable="true"
                onclick="toggleWidget(this)">
                <div class="drag-handle" onclick="event.stopPropagation()">
                    <i class="bi bi-grip-vertical"></i>
                </div>
                <div class="picker-item-icon">
                    <i class="bi <?= htmlspecialchars($w['icon']) ?>"></i>
                </div>
                <div class="picker-item-info">
                    <div class="picker-item-label"><?= htmlspecialchars($w['name']) ?></div>
                    <div class="picker-item-desc"><?= htmlspecialchars($w['desc'] ?? '') ?></div>
                </div>
                <?php if ($w['key'] === 'welcome'): ?>
                    <span class="always-on-tag">Always On</span>
                <?php else: ?>
                    <div class="picker-toggle"></div>
                <?php endif; ?>
            </div>
        <?php endforeach; */?>
        <?php 
            $count = 0;

            foreach ($picker_widgets as $w): 
                $is_locked = (!is_pro_user() && $count >= 3);
                if (!$is_locked) {
                    $count++;
                }
        ?>
            <div class="picker-item <?= $w['is_active'] ? 'active' : '' ?> <?= $is_locked ? 'locked' : '' ?>"
                data-key="<?= htmlspecialchars($w['key']) ?>"
                data-name="<?= htmlspecialchars($w['name']) ?>"
                data-locked="<?= $is_locked ? '1' : '0' ?>"
                draggable="<?= $is_locked ? 'false' : 'true' ?>"
                onclick="<?= $is_locked ? 'showUpgradePopup()' : 'toggleWidget(this)' ?>">

                <!-- Drag Handle -->
                <div class="drag-handle" onclick="event.stopPropagation()">
                    <i class="bi bi-grip-vertical"></i>
                </div>

                <!-- Icon -->
                <div class="picker-item-icon">
                    <i class="bi <?= htmlspecialchars($w['icon']) ?>"></i>
                </div>

                <!-- Info -->
                <div class="picker-item-info">
                    <div class="picker-item-label"><?= htmlspecialchars($w['name']) ?></div>
                    <div class="picker-item-desc"><?= htmlspecialchars($w['desc'] ?? '') ?></div>
                </div>

                <!-- Tags -->
                <?php if ($w['key'] === 'welcome'): ?>
                    <span class="always-on-tag">Always On</span>

                <?php elseif ($is_locked): ?>
                    <span class="always-on-tag">🔒 Pro</span>

                <?php else: ?>
                    <div class="picker-toggle"></div>
                <?php endif; ?>

            </div>
        <?php endforeach; ?>
    </div>
    <div class="picker-footer">
        <button class="picker-save-btn" id="pickerSaveBtn" onclick="saveWidgets()">
            <i class="bi bi-check2-circle"></i> Save Changes
        </button>
    </div>
</div>

<!-- ══ DASHBOARD CONTENT ═══════════════════════════════════════ -->
 <style>
    .dashboards_wig_sec {
        position: relative;
        z-index: 999;
        margin-top: -20px;
        padding: 15px;
        border-radius: 18px 18px 0 0;
        background-color: #fdfffe;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .empty-content{
        align-content: center;
    }
    .content-text-top{
        text-align: center;
    }

    .wig_heading{
        display: flex;
        justify-content: space-between;
    }
    .right_data{
        display: flex;
        gap: 8px;
    }

    .icon_size{
        font-size: 15px;
    }

    .btn-widgets{
        display: flex;
        height: 42px;
        padding: 13px 16px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border: 2px var(--border);
        border-radius: 8px;
        background: var(--Neutrals-Cloud-Blue, #F1F7FE);
    }

    .btn-text-css{
        text-align: center;
        font-family: var(--font-family-body, "DM Sans");
        font-size: 14px;
        font-style: normal;
        font-weight: 600;
        line-height: 120%; 
        letter-spacing: 0.28px;

        background: var(--Core-Skyline-Gradient, linear-gradient(124deg, rgba(0, 113, 206, 0.80) -8.3%, #005AB6 43.6%, #062F87 97.5%));
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .widgets-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 24px 0 32px 0;
    }

    .widgets-filter > div {
        display: inline-flex;
    }

    .widgets-filter > div select {
        width: auto; 
        padding: 4px ;
        border-radius: 20px;
        border: 1px solid #ddd;
        background: #fff;
        cursor: pointer;
    }


</style>
<?php if (empty($active_widgets)): ?>
    <div class="dashboards_wig_sec">
        <h4 class="user_details">Dashboard</h4>
        <p>Lorem ipsum dolor sit</p>
        <div class="empty-content">
            <img src="">
            <div class="content-text-top">
                <h3 class="user_details" style="font-weight: 600; line-height: 120%; font-size: 20px; letter-spacing: 2%;">You don't have any flights yet.</h3>
                <p style="font-weight: 400; font-style: normal; font-size: 14px; line-height: 125%; letter-spacing: 2%; color: #626262; margin-top: 8px;">Starts by adding your first flight.</p>
                <div style="margin-top: 32px; margin-bottom:48px;">
                    <button onclick="openPicker()" class="btn-add-flight">
                        <i class="bi bi-plus-lg"></i> Add Widgets
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- <div style="text-align:center; padding:80px 24px;">
        <div style="font-size:52px; margin-bottom:16px;">✈️</div>
        <div style="font-family:'Clash Display',sans-serif; font-size:24px; font-weight:700; color:#0a0f1e; margin-bottom:8px;">Welcome to FLEWLT!</div>
        <div style="font-size:14px; color:#64748b; margin-bottom:28px;">Your dashboard is empty. Add widgets to start tracking your flights.</div>
        <button onclick="openPicker()" style="display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#2563eb,#4f46e5,#7c3aed);color:white;border:none;padding:12px 28px;border-radius:40px;font-family:'Manrope',sans-serif;font-size:15px;font-weight:700;cursor:pointer;box-shadow:0 6px 20px rgba(37,99,235,.25);">
            <i class="bi bi-plus-circle-fill"></i> Add Widgets
        </button>
    </div> -->
<?php else: ?>

    <div class="dashboards_wig_sec">
        <div class="wig_heading">
            <div class="left_info">
                <h4 class="user_details">Dashboard</h4>
                <p>Lorem ipsum dolor sit</p>
            </div>
            <div class="right_data">
                <div>
                    <button onclick="openPicker()" class="btn-widgets">
                        <span class="btn-text-css"><i class="bi bi-pencil-square icon_size"></i> Edit Widgets</span>
                    </button>
                </div>
                <div>
                    <button onclick="openPicker()" class="btn-widgets">
                        <span class="btn-text-css"><i class="bi bi-plus-lg icon_size"></i> Add Widgets</span>
                    </button>
                </div>
            </div>
        </div>
        <div class="widgets-filter">

            <div class="year">
                <select>
                    <option>Year</option>
                    <option>Option 1</option>
                    <option>Option 2</option>
                    <option>Option 3</option>
                    <option>Option 4</option>
                </select>
            </div>

            <div class="airline">
                <select>
                    <option>Airline</option>
                    <option>Option 1</option>
                    <option>Option 2</option>
                    <option>Option 3</option>
                    <option>Option 4</option>
                </select>
            </div>

            <div class="class">
                <select>
                    <option>Class</option>
                    <option>Option 1</option>
                    <option>Option 2</option>
                    <option>Option 3</option>
                    <option>Option 4</option>
                </select>
            </div>

            <div class="country">
                <select>
                    <option>Country</option>
                    <option>Option 1</option>
                    <option>Option 2</option>
                    <option>Option 3</option>
                    <option>Option 4</option>
                </select>
            </div>

            <div class="tag">
                <select>
                    <option>Tag</option>
                    <option>Option 1</option>
                    <option>Option 2</option>
                    <option>Option 3</option>
                    <option>Option 4</option>
                </select>
            </div>

            <div class="travel-companion">
                <select>
                    <option>Travel Companion</option>
                    <option>Option 1</option>
                    <option>Option 2</option>
                    <option>Option 3</option>
                    <option>Option 4</option>
                </select>
            </div>

        </div>

        <div id="dashboardWidgets">
            <script>
                window.widgetSchemas = <?= json_encode($widget_schemas, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
            </script>

            <?php foreach ($active_widgets as $idx => $wkey):
                if (empty($widget_files[$wkey])) continue;
                $widget_file = $widget_files[$wkey];
                if (!file_exists($widget_file)) continue;

                $settings = $widget_settings[$wkey] ?? [
                    'data_option' => 'all',
                    'date_from'   => '',
                    'date_to'     => '',
                    'chart_type'  => 'list',
                ];

                $widget_name = '';
                foreach ($picker_widgets as $pw) {
                    if ($pw['key'] === $wkey) {
                        $widget_name = $pw['name'];
                        break;
                    }
                }

                $layout = $widget_layouts[$wkey] ?? ['w' => 4];
                $raw_w  = is_array($layout) ? ($layout['w'] ?? 4) : 4;

                // Normalize old 12-col values → 4-col
                $col_map = [12 => 4, 9 => 3, 6 => 2, 4 => 1, 3 => 1];
                $w = isset($col_map[$raw_w]) ? $col_map[$raw_w] : (in_array($raw_w, [1, 2, 3, 4]) ? $raw_w : 4);

                $settings_with_layout = $settings;
                $settings_with_layout['layout_width'] = $w;
            ?>
                <div class="widget-block" data-key="<?= $wkey ?>" data-w="<?= $w ?>">

                    <!-- <div class="widget-drag-handle" title="Drag to reorder">
                        <i class="bi bi-grip-vertical"></i>
                    </div> -->

                    <!-- <button class="widget-menu-btn" onclick="toggleWidgetMenu(this, event)" title="Widget options">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button> -->

                    <div class="widget-dropdown">
                        <button class="widget-dd-item"
                            onclick="openSettings('<?= $wkey ?>','<?= htmlspecialchars($widget_name, ENT_QUOTES) ?>',<?= htmlspecialchars(json_encode($settings_with_layout), ENT_QUOTES) ?>)">
                            <i class="bi bi-sliders" style="color:#4f46e5;"></i> Settings
                        </button>
                        <div class="widget-dd-divider"></div>
                        <?php if ($wkey !== 'welcome'): ?>
                            <button class="widget-dd-item danger" onclick="removeWidget('<?= $wkey ?>')">
                                <i class="bi bi-x-circle"></i> Remove Widget
                            </button>
                        <?php else: ?>
                            <button class="widget-dd-item" style="color:#94a3b8;cursor:default;" disabled>
                                <i class="bi bi-lock"></i> Always Visible
                            </button>
                        <?php endif; ?>
                    </div>

                    <?php include $widget_file; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <button class="add-widgets-btn" onclick="openPicker()">
            <i class="bi bi-plus-lg"></i> Add Widgets
        </button>
    </div>

    

<?php endif; ?>

<!-- ══ SCRIPTS ═════════════════════════════════════════════════ -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
function showUpgradePopup() {
    Swal.fire({
        icon: 'info',
        title: 'Upgrade Required',
        text: 'Unlock all widgets with Pro version 🚀',
        confirmButtonText: 'Upgrade Now'
    });
}
    // ── Picker open / close ───────────────────────────────────────
    function openPicker() {
        document.getElementById('pickerOverlay').classList.add('open');
        document.getElementById('pickerDrawer').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closePicker() {
        document.getElementById('pickerOverlay').classList.remove('open');
        document.getElementById('pickerDrawer').classList.remove('open');
        document.body.style.overflow = '';
    }
    document.getElementById('pickerClose').addEventListener('click', closePicker);
    document.getElementById('pickerOverlay').addEventListener('click', closePicker);
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closePicker();
            closeSettings();
            closePlacement();
        }
    });

    // ── Toggle widget — enabling asks placement ───────────────────
    function toggleWidget(el) {
        if (el.dataset.locked === '1') return;
        if (!el.classList.contains('active')) {
            openPlacement(el); // enable → ask size/position first
        } else {
            el.classList.remove('active'); // disable → instant
        }
    }

    // ── SortableJS — dashboard ────────────────────────────────────
    const dashContainer = document.getElementById('dashboardWidgets');
    if (dashContainer) {
        new Sortable(dashContainer, {
            animation: 220,
            easing: 'cubic-bezier(0.25, 1, 0.5, 1)',
            handle: '.widget-drag-handle',
            ghostClass: 'drag-ghost',
            chosenClass: 'drag-chosen',
            dragClass: 'drag-chosen',
            scroll: true,
            scrollSensitivity: 80,
            scrollSpeed: 12,
            onStart: function() {
                dashContainer.classList.add('is-dragging');
            },
            onEnd: function() {
                dashContainer.classList.remove('is-dragging');
                const widgets = [];
                dashContainer.querySelectorAll('.widget-block[data-key]').forEach(function(el, i) {
                    widgets.push({
                        key: el.dataset.key,
                        active: 1,
                        position: i
                    });
                });
                $.post('<?= base_url('dashboard/save_widgets') ?>', {
                    widgets
                });
            }
        });
    }

    // ── SortableJS — picker list ──────────────────────────────────
    const pickerList = document.getElementById('pickerList');
    if (pickerList) {
        new Sortable(pickerList, {
            animation: 180,
            handle: '.drag-handle',
            ghostClass: 'dragging',
            easing: 'cubic-bezier(0.25, 1, 0.5, 1)',
        });
    }

    // ── 3-dot menu ────────────────────────────────────────────────
    function toggleWidgetMenu(btn, e) {
        e.stopPropagation();
        const dd = btn.nextElementSibling;
        const isOpen = dd.classList.contains('open');
        document.querySelectorAll('.widget-dropdown.open').forEach(d => d.classList.remove('open'));
        if (!isOpen) dd.classList.add('open');
    }
    document.addEventListener('click', function() {
        document.querySelectorAll('.widget-dropdown.open').forEach(d => d.classList.remove('open'));
    });

    // ── Remove widget ─────────────────────────────────────────────
    function removeWidget(key) {
        document.querySelectorAll('.widget-dropdown.open').forEach(d => d.classList.remove('open'));
        const blocks = Array.from(document.querySelectorAll('.widget-block[data-key]'));
        const widgets = blocks.map((b, i) => ({
            key: b.dataset.key,
            active: b.dataset.key === key ? 0 : 1,
            position: i
        }));
        $.ajax({
            url: '<?= base_url('dashboard/save_widgets') ?>',
            type: 'POST',
            data: {
                widgets
            },
            dataType: 'json',
            success: res => {
                if (res.status === 'success') window.location.reload();
            }
        });
    }

    // ── Save widgets (picker footer Save Changes) ─────────────────
    function saveWidgets() {
        const btn = document.getElementById('pickerSaveBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Saving...';
        const widgets = [];
        document.querySelectorAll('#pickerList .picker-item').forEach(function(item, i) {
            widgets.push({
                key: item.dataset.key,
                active: item.classList.contains('active') ? 1 : 0,
                position: i
            });
        });
        $.ajax({
            url: '<?= base_url('dashboard/save_widgets') ?>',
            type: 'POST',
            data: {
                widgets
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    closePicker();
                    setTimeout(() => window.location.reload(), 300);
                } else {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-check2-circle"></i> Save Changes';
                    alert('Something went wrong.');
                }
            },
            error: function() {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check2-circle"></i> Save Changes';
                alert('Network error. Please try again.');
            }
        });
    }

    // ══════════════════════════════════════════════════════════════
    // WIDGET PLACEMENT MODAL
    // ══════════════════════════════════════════════════════════════
    let _placementItem = null;
    let _placementCols = 4;
    let _placementPos = 'end';

    function openPlacement(pickerItemEl) {
        _placementItem = pickerItemEl;
        _placementCols = 4;
        _placementPos = 'end';

        const name = pickerItemEl.dataset.name || 'Widget';
        document.getElementById('wpTitle').textContent = 'Add "' + name + '"';

        document.querySelectorAll('.wp-size-btn').forEach(b => b.classList.remove('selected'));
        document.querySelector('.wp-size-btn[data-cols="4"]').classList.add('selected');
        document.querySelectorAll('.wp-pos-btn').forEach(b => b.classList.remove('selected'));
        document.querySelector('.wp-pos-btn[data-pos="end"]').classList.add('selected');

        const btn = document.getElementById('wpAddBtn');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-plus-circle-fill"></i> Add Widget';

        document.getElementById('wpOverlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closePlacement() {
        document.getElementById('wpOverlay').classList.remove('open');
        document.body.style.overflow = '';
        _placementItem = null;
    }

    document.getElementById('wpOverlay').addEventListener('click', function(e) {
        if (e.target === this) closePlacement();
    });

    function selectPlacementSize(btn) {
        document.querySelectorAll('.wp-size-btn').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
        _placementCols = parseInt(btn.dataset.cols);
    }

    function selectPlacementPos(btn) {
        document.querySelectorAll('.wp-pos-btn').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
        _placementPos = btn.dataset.pos;
    }

    function confirmPlacement() {
        if (!_placementItem) return;
        const btn = document.getElementById('wpAddBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Adding...';

        _placementItem.classList.add('active');
        const key = _placementItem.dataset.key;

        const allWidgets = [];
        document.querySelectorAll('#pickerList .picker-item').forEach(function(item, i) {
            allWidgets.push({
                key: item.dataset.key,
                active: item.classList.contains('active') ? 1 : 0,
                position: i
            });
        });

        $.ajax({
            url: '<?= base_url('dashboard/save_widgets') ?>',
            type: 'POST',
            data: {
                widgets: allWidgets
            },
            dataType: 'json',
            success: function() {
                const colToLegacy = {
                    4: 12,
                    3: 9,
                    2: 6,
                    1: 4
                };
                const legacyW = colToLegacy[_placementCols] || 12;
                $.ajax({
                    url: '<?= base_url('dashboard/save_widget_settings') ?>',
                    type: 'POST',
                    data: {
                        widget_key: key,
                        layout_width: legacyW
                    },
                    dataType: 'json',
                    success: function() {
                        closePlacement();
                        closePicker();
                        setTimeout(() => window.location.reload(), 280);
                    }
                });
            },
            error: function() {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-plus-circle-fill"></i> Add Widget';
                alert('Network error. Please try again.');
            }
        });
    }

    // ══════════════════════════════════════════════════════════════
    // WIDGET SETTINGS MODAL
    // ══════════════════════════════════════════════════════════════
    let _currentWidgetKey = null;
    let _currentWidgetSchema = null;

    function openSettings(key, name, settings) {
        document.querySelectorAll('.widget-dropdown.open').forEach(d => d.classList.remove('open'));
        _currentWidgetKey = key;

        const schema = window.widgetSchemas?.[key] || {
            data_option: true,
            date_range: true,
            chart_type: true
        };
        _currentWidgetSchema = schema;

        document.getElementById('wsDataSection').style.display = schema.data_option ? 'block' : 'none';
        document.getElementById('wsChartSection').style.display = schema.chart_type ? 'block' : 'none';
        document.getElementById('wsModalTitle').textContent = name + ' — Settings';

        if (schema.data_option) {
            const dataOpt = settings.data_option || 'all';
            document.querySelectorAll('#wsDataSection .ws-option').forEach(o => {
                o.classList.toggle('selected', o.dataset.val === dataOpt);
            });
            toggleDateFields(dataOpt);
        } else {
            toggleDateFields('all');
        }

        if (schema.date_range) {
            document.getElementById('wsDateFrom').value = settings.date_from || '';
            document.getElementById('wsDateTo').value = settings.date_to || '';
            document.getElementById('wsDatePreset').value = 'custom';
        }

        if (schema.chart_type) {
            const chartType = settings.chart_type || 'list';
            document.querySelectorAll('#wsChartSection .ws-option').forEach(o => {
                o.classList.toggle('selected', o.dataset.val === chartType);
            });
        }

        const lw = settings.layout_width || 4;
        document.querySelectorAll('#wsLayoutSection .ws-layout-opt').forEach(o => {
            o.classList.toggle('selected', parseInt(o.dataset.val) === parseInt(lw));
        });

        const saveBtn = document.getElementById('wsSaveBtn');
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="bi bi-check2-circle"></i> Apply / Save';

        document.getElementById('wsOverlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeSettings() {
        document.getElementById('wsOverlay').classList.remove('open');
        document.body.style.overflow = '';
        _currentWidgetKey = null;
    }
    document.getElementById('wsOverlay').addEventListener('click', function(e) {
        if (e.target === this) closeSettings();
    });

    function selectOption(el, group) {
        el.closest('.ws-section').querySelectorAll('.ws-option').forEach(o => o.classList.remove('selected'));
        el.classList.add('selected');
        if (group === 'data_option') toggleDateFields(el.dataset.val);
    }

    function selectLayoutOpt(el) {
        document.querySelectorAll('#wsLayoutSection .ws-layout-opt').forEach(o => o.classList.remove('selected'));
        el.classList.add('selected');
    }

    function toggleDateFields(val) {
        if (!_currentWidgetSchema?.date_range) {
            document.getElementById('wsDatePresetWrap').classList.remove('visible');
            document.getElementById('wsDateRow').classList.remove('visible');
            return;
        }
        document.getElementById('wsDatePresetWrap').classList.toggle('visible', val === 'date');
        document.getElementById('wsDateRow').classList.toggle('visible', val === 'date');
    }

    function applyDatePreset(days) {
        if (days === 'custom') return;
        const to = new Date(),
            from = new Date();
        from.setDate(from.getDate() - parseInt(days));
        document.getElementById('wsDateFrom').value = from.toISOString().split('T')[0];
        document.getElementById('wsDateTo').value = to.toISOString().split('T')[0];
    }

    function resetSettings() {
        document.querySelectorAll('#wsDataSection .ws-option').forEach(o => {
            o.classList.toggle('selected', o.dataset.val === 'all');
        });
        document.querySelectorAll('#wsChartSection .ws-option').forEach(o => {
            o.classList.toggle('selected', o.dataset.val === 'list');
        });
        document.getElementById('wsDateFrom').value = '';
        document.getElementById('wsDateTo').value = '';
        document.getElementById('wsDatePreset').value = 'custom';
        toggleDateFields('all');
        document.querySelectorAll('#wsLayoutSection .ws-layout-opt').forEach(o => {
            o.classList.toggle('selected', o.dataset.val == '4');
        });
    }

    function saveSettings() {
        if (!_currentWidgetKey) return;
        const btn = document.getElementById('wsSaveBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Saving...';

        const dataOptEl = document.querySelector('#wsDataSection .ws-option.selected');
        const chartOptEl = document.querySelector('#wsChartSection .ws-option.selected');
        const layoutEl = document.querySelector('#wsLayoutSection .ws-layout-opt.selected');

        const colToLegacy = {
            4: 12,
            3: 9,
            2: 6,
            1: 4
        };
        const newCols = layoutEl ? parseInt(layoutEl.dataset.val) : 4;

        const payload = {
            widget_key: _currentWidgetKey,
            layout_width: colToLegacy[newCols] || 12,
        };

        if (_currentWidgetSchema?.data_option) payload.data_option = dataOptEl ? dataOptEl.dataset.val : 'all';
        if (_currentWidgetSchema?.chart_type) payload.chart_type = chartOptEl ? chartOptEl.dataset.val : 'list';
        if (_currentWidgetSchema?.date_range) {
            payload.date_from = document.getElementById('wsDateFrom').value;
            payload.date_to = document.getElementById('wsDateTo').value;
        }

        $.ajax({
            url: '<?= base_url('dashboard/save_widget_settings') ?>',
            type: 'POST',
            data: payload,
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    closeSettings();
                    window.location.reload();
                } else {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-check2-circle"></i> Apply / Save';
                    alert('Something went wrong.');
                }
            },
            error: function() {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check2-circle"></i> Apply / Save';
                alert('Network error. Please try again.');
            }
        });
    }
</script>