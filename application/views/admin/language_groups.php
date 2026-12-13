<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * View: application/views/admin/language_groups.php
 *
 * Language Groups & Labels Management
 * Extracted from languages.php to provide dedicated interface for:
 *   - Creating and managing translation groups
 *   - Adding new translation labels
 *   - Organizing labels into groups
 *   - Drag-and-drop label assignment
 *
 * Controller passes:
 *   $groups         array  — from get_language_groups($db)
 *   $unmapped_keys  array  — keys not in any group [ key => EN value ]
 *   $lang_keys      array  — [ key => EN value ] from get_all_lang_keys()
 */
?>
<style>
/* ── Base ── */
.lm*{box-sizing:border-box}
.lm-wrap{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;color:#1e293b;padding:8px 0 40px}
/* ── Alerts ── */
.lm-alert{display:flex;align-items:center;gap:8px;padding:11px 16px;border-radius:10px;font-size:13px;font-weight:600;margin-bottom:16px}
.lm-alert.success{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534}
.lm-alert.error{background:#fff5f5;border:1px solid #fecaca;color:#991b1b}
/* ── Card ── */
.lm-card{background:#fff;border:1px solid #e8edf5;border-radius:16px;overflow:hidden;margin-bottom:20px}
.lm-card-head{padding:16px 20px;background:#f8faff;border-bottom:1px solid #e8edf5;display:flex;align-items:center;gap:12px}
.lm-head-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;color:#fff;flex-shrink:0}
.lm-head-icon.purple{background:linear-gradient(135deg,#6366f1,#8b5cf6)}
.lm-head-icon.green{background:linear-gradient(135deg,#10b981,#059669)}
.lm-head-icon.orange{background:linear-gradient(135deg,#f59e0b,#d97706)}
.lm-head-title{font-size:14px;font-weight:700;color:#1e293b;margin:0}
.lm-head-sub{font-size:12px;color:#94a3b8;margin:2px 0 0}
.lm-ms-auto{margin-left:auto}
/* ── Table ── */
.lm-table{width:100%;border-collapse:collapse}
.lm-table th{font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;padding:10px 16px;border-bottom:1px solid #e8edf5;text-align:left;background:#f8faff}
.lm-table td{padding:13px 16px;border-bottom:1px solid #f1f5f9;font-size:13px;vertical-align:middle}
.lm-table tr:last-child td{border-bottom:none}
.lm-table tr:hover td{background:#f8faff}
.lm-lang-cell{display:flex;align-items:center;gap:10px}
.lm-flag{width:36px;height:36px;border-radius:8px;overflow:hidden;background:#f1f5f9;border:1px solid #e8edf5;flex-shrink:0;display:flex;align-items:center;justify-content:center}
.lm-flag img{width:100%;height:100%;object-fit:cover;display:block}
.lm-flag-fb{font-size:20px;line-height:1}
.lm-lang-name{font-weight:700;font-size:13px;color:#1e293b}
.lm-lang-note{font-size:11px;color:#94a3b8;margin-top:1px}
.lm-badge{display:inline-block;padding:2px 8px;border-radius:5px;font-size:11px;font-weight:700;background:#ede9fe;color:#6d28d9}
.lm-badge-gray{background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0}
.lm-prog-wrap{display:flex;align-items:center;gap:8px}
.lm-prog-bar{flex:1;height:5px;background:#f1f5f9;border-radius:3px;overflow:hidden;min-width:60px}
.lm-prog-fill{height:100%;background:#6366f1;border-radius:3px}
.lm-prog-label{font-size:11px;color:#94a3b8;white-space:nowrap}
/* ── Toggle ── */
.lm-toggle{position:relative;display:inline-block;width:40px;height:22px;cursor:pointer}
.lm-toggle input{opacity:0;width:0;height:0}
.lm-toggle-sl{position:absolute;inset:0;background:#e2e8f0;border-radius:11px;transition:.2s}
.lm-toggle-sl::before{content:'';position:absolute;width:16px;height:16px;left:3px;bottom:3px;background:#fff;border-radius:50%;transition:.2s;box-shadow:0 1px 4px rgba(0,0,0,.2)}
.lm-toggle input:checked+.lm-toggle-sl{background:#6366f1}
.lm-toggle input:checked+.lm-toggle-sl::before{transform:translateX(18px)}
.lm-toggle input:disabled+.lm-toggle-sl{opacity:.5;cursor:not-allowed}
/* ── Buttons ── */
.lm-actions{display:flex;gap:6px;align-items:center;flex-wrap:wrap}
.lm-btn{display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;border:1.5px solid;text-decoration:none;transition:.15s;font-family:inherit}
.lm-btn-primary{background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border-color:transparent;padding:8px 18px;font-size:13px;border-radius:30px}
.lm-btn-primary:hover{opacity:.9;transform:translateY(-1px);color:#fff}
.lm-btn-edit{color:#6366f1;border-color:#c7d2fe;background:#f5f3ff}
.lm-btn-edit:hover{background:#ede9fe}
.lm-btn-del{color:#ef4444;border-color:#fecaca;background:#fff5f5}
.lm-btn-del:hover{background:#fee2e2}
.lm-btn-cancel{background:#fff;border:1.5px solid #e2e8f0;color:#64748b;padding:8px 18px;font-size:13px;border-radius:30px;cursor:pointer;font-family:inherit;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:.15s}
.lm-btn-cancel:hover{border-color:#94a3b8;color:#1e293b}
/* ── Panels ── */
.lm-panel{display:none}
.lm-panel.open{display:block}
/* ── Form ── */
.lm-form-body{padding:24px}
.lm-fgroup{margin-bottom:24px;padding:20px;border:1px solid #e8edf5;border-radius:12px;background:#fafbff}
.lm-fgroup:last-child{margin-bottom:0}
.lm-fgroup-head{display:flex;align-items:flex-start;gap:12px;margin-bottom:16px}
.lm-fgroup-num{width:28px;height:28px;border-radius:50%;background:#ede9fe;color:#6366f1;font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px}
.lm-fgroup-title{font-size:14px;font-weight:700;color:#1e293b;margin-bottom:4px}
.lm-fgroup-desc{font-size:12px;color:#64748b;line-height:1.5}
.lm-row{display:grid;gap:14px}
.lm-row-3{grid-template-columns:1fr 1fr 1fr}
.lm-row-2{grid-template-columns:1fr 1fr}
.lm-field{display:flex;flex-direction:column;gap:5px}
.lm-label{font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.4px}
.lm-hint{font-size:11px;color:#94a3b8;display:flex;align-items:flex-start;gap:4px;line-height:1.4;margin-top:2px}
.lm-hint i{flex-shrink:0;font-size:11px;margin-top:1px}
.lm-input,.lm-select{padding:9px 13px;border:1.5px solid #e8edf5;border-radius:9px;font-size:15px;color:#1e293b;background:#fff;font-family:inherit;outline:none;transition:border .15s,box-shadow .15s;width:100%}
.lm-input:focus,.lm-select:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.1)}
.lm-input::placeholder{color:#c4cfe0}
.lm-input-mono{font-family:'Courier New',monospace;font-size:12px}
.lm-select{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 10 10'%3E%3Cpath fill='%236b7280' d='M5 7L0 2h10z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:30px;appearance:none;-webkit-appearance:none}
.lm-flag-preview{display:none;align-items:center;gap:10px;margin-top:8px}
.lm-flag-preview.show{display:flex}
.lm-flag-preview-thumb{width:52px;height:52px;border-radius:10px;border:1.5px solid #e8edf5;overflow:hidden;flex-shrink:0}
.lm-flag-preview-thumb img{width:100%;height:100%;object-fit:cover;display:block}
/* ── Trans toolbar ── */
.lm-trans-toolbar{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:14px;padding:12px 16px;background:#fff;border:1px solid #e8edf5;border-radius:10px}
.lm-trans-search{padding:7px 12px;border:1.5px solid #e8edf5;border-radius:8px;font-size:12px;font-family:inherit;color:#1e293b;background:#f8faff;outline:none;width:220px;transition:border .15s}
.lm-trans-search:focus{border-color:#6366f1;background:#fff}
.lm-gtabs{display:flex;gap:5px;flex-wrap:wrap}
.lm-gtab{padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;border:1.5px solid #e2e8f0;background:transparent;color:#64748b;cursor:pointer;font-family:inherit;transition:all .15s}
.lm-gtab:hover,.lm-gtab.active{background:#ede9fe;border-color:#c4b5fd;color:#6366f1}
/* ── Trans grid ── */
.lm-trans-sec-head{grid-column:1/-1;padding:12px 0 8px;border-bottom:1px solid #e8edf5;margin-bottom:4px}
.lm-trans-sec-title{font-size:12px;font-weight:700;color:#6366f1;text-transform:uppercase;letter-spacing:.5px}
.lm-trans-sec-desc{font-size:11px;color:#94a3b8;margin-top:3px;line-height:1.4}
.lm-trans-grid{padding-right:2px}
.lm-trans-grid::-webkit-scrollbar{width:4px}
.lm-trans-grid::-webkit-scrollbar-thumb{background:#e2e8f0;border-radius:2px}
.lm-trans-item{background:#fff;border:1.5px solid #e8edf5;border-radius:10px;padding:10px 12px;display:flex;flex-direction:column;gap:4px}
.lm-trans-key{font-size:10px;font-family:'Courier New',monospace;color:#6366f1;font-weight:700}
.lm-trans-en{font-size:11px;color:#94a3b8;line-height:1.4}
.lm-trans-en b{font-weight:600;color:#64748b}
.lm-trans-input{padding:7px 10px;border:1.5px solid #e8edf5;border-radius:7px;font-size:12px;font-family:inherit;color:#1e293b;background:#f8faff;outline:none;width:100%;transition:border .15s;margin-top:2px}
.lm-trans-input:focus{border-color:#6366f1;background:#fff}
.lm-trans-input::placeholder{color:#cbd5e1}
.lm-form-footer{padding:16px 24px;border-top:1px solid #e8edf5;background:#f8faff;display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.lm-key-count{margin-left:auto;font-size:11px;background:#ede9fe;padding:3px 10px;border-radius:20px;color:#6366f1;font-weight:600}
/* ── Group manager ── */
.gm-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;padding:20px}
.gm-card{background:#fff;border:1.5px solid #e8edf5;border-radius:12px;transition:border-color .2s}
.gm-card.drag-over{border-color:#6366f1;background:#f5f3ff}
.gm-card-head{padding:12px 14px;background:#f8faff;border-bottom:1px solid #e8edf5;border-radius:12px 12px 0 0;display:flex;align-items:center;gap:8px}
.gm-card-icon{width:30px;height:30px;border-radius:8px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;flex-shrink:0}
.gm-card-icon.sys{background:linear-gradient(135deg,#10b981,#059669)}
.gm-card-name{font-size:15px;font-weight:700;color:#1e293b}
.gm-card-slug{font-size:10px;font-family:'Courier New',monospace;color:#6366f1;background:#ede9fe;padding:1px 6px;border-radius:4px}
.gm-sys-badge{font-size:10px;background:#f1f5f9;color:#94a3b8;padding:1px 6px;border-radius:4px}
.gm-card-acts{margin-left:auto;display:flex;gap:5px}
.gm-card-desc{padding:8px 14px 4px;font-size:11px;color:#94a3b8}
.gm-keys-wrap{padding:8px 14px 14px;min-height:44px}
.gm-drop-hint{text-align:center;padding:12px;font-size:12px;color:#c4cfe0;border:2px dashed #e2e8f0;border-radius:8px}
.gm-keys-list{display:flex;flex-wrap:wrap;gap:5px}
.gm-key-chip{display:inline-flex;align-items:center;gap:5px;padding:3px 8px;background:#f8faff;border:1px solid #e8edf5;border-radius:6px;font-size:15px;font-family:'Courier New',monospace;color:#6366f1;cursor:grab;user-select:none;transition:all .15s;max-width:180px}
.gm-key-chip:hover{background:#ede9fe;border-color:#c7d2fe}
.gm-key-chip.dragging{opacity:.4}
.gm-key-name{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;flex:1}
.gm-chip-btn{color:#c4cfe0;font-size:10px;cursor:pointer;background:none;border:none;padding:0;line-height:1;transition:color .15s;flex-shrink:0}
.gm-chip-btn:hover{color:#6366f1}
.gm-chip-del:hover{color:#ef4444}
.gm-rename-wrap{display:none;align-items:center;gap:6px;padding:10px 14px;background:#f8faff;border-top:1px solid #e8edf5}
.gm-rename-wrap.open{display:flex}
.gm-rename-input{flex:1;padding:6px 10px;border:1.5px solid #e8edf5;border-radius:7px;font-size:13px;font-family:inherit;outline:none}
.gm-rename-input:focus{border-color:#6366f1}
.gm-pool-wrap{padding:14px 20px;border-top:1px solid #f1f5f9}
.gm-pool-title{font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px}
.gm-pool-keys{display:flex;flex-wrap:wrap;gap:5px;max-height:140px;overflow-y:auto}
.gm-pool-chip{display:inline-flex;align-items:center;padding:3px 8px;background:#fff9f0;border:1px solid #fde68a;border-radius:6px;font-size:15px;font-family:'Courier New',monospace;color:#92400e;cursor:pointer;transition:all .15s}
.gm-pool-chip:hover{background:#fef3c7;border-color:#fbbf24}
/* ── Modals ── */
.lm-modal-bg{display:none;position:fixed;inset:0;background:rgba(15,23,42,.4);z-index:9999;align-items:center;justify-content:center}
.lm-modal-bg.open{display:flex}
.lm-modal{background:#fff;border-radius:16px;width:90%;max-width:460px;overflow:hidden}
.lm-modal-head{padding:16px 20px;background:#f8faff;border-bottom:1px solid #e8edf5;display:flex;align-items:center;justify-content:space-between}
.lm-modal-head h3{margin:0;font-size:14px;font-weight:700;color:#1e293b}
.lm-modal-close{background:none;border:none;font-size:22px;cursor:pointer;color:#94a3b8;line-height:1;padding:0}
.lm-modal-close:hover{color:#1e293b}
.lm-modal-body{padding:20px}
.lm-modal-footer{padding:14px 20px;border-top:1px solid #e8edf5;background:#f8faff;display:flex;gap:10px}
.gm-assign-list{display:flex;flex-direction:column;gap:6px}
.gm-assign-btn{width:100%;text-align:left;padding:9px 13px;background:#f8faff;border:1.5px solid #e8edf5;border-radius:8px;cursor:pointer;font-family:inherit;font-size:13px;transition:all .15s;display:flex;align-items:center;justify-content:space-between}
.gm-assign-btn:hover{background:#ede9fe;border-color:#c7d2fe;color:#6366f1}
.gm-assign-count{font-size:11px;color:#94a3b8}
.lm-inline-msg{font-size:12px;font-weight:600;padding:7px 12px;border-radius:8px;margin-top:10px;display:none}
.lm-inline-msg.ok{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534}
.lm-inline-msg.err{background:#fff5f5;border:1px solid #fecaca;color:#991b1b}
.lm-empty{text-align:center;padding:40px 24px}
.lm-empty i{font-size:32px;color:#c4cfe0;display:block;margin-bottom:10px}
.lm-empty p{color:#94a3b8;font-size:13px}
@media(max-width:680px){.lm-row-3,.lm-row-2{grid-template-columns:1fr}.lm-trans-grid{grid-template-columns:1fr}.lm-trans-search{width:100%}.gm-grid{grid-template-columns:1fr}}
</style>

<div class="lm-wrap">

<?php if ($this->session->flashdata('success')): ?>
<div class="lm-alert success"><i class="fa fa-check-circle"></i> <?= htmlspecialchars($this->session->flashdata('success')) ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
<div class="lm-alert error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($this->session->flashdata('error')) ?></div>
<?php endif; ?>


<!-- ═══ 1. ADD NEW LABEL ═════════════════════════════════════ -->
<div class="lm-card">
    <div class="lm-card-head">
        <div class="lm-head-icon green"><i class="fa fa-key"></i></div>
        <div>
            <div class="lm-head-title">Add new label</div>
            <div class="lm-head-sub">Create a translation key, set its English value, assign to a group</div>
        </div>
        <button class="lm-btn lm-btn-primary lm-ms-auto" onclick="lmOpen('lmAddLabelPanel')"><i class="fa fa-plus"></i> New label</button>
    </div>
    <div class="lm-panel" id="lmAddLabelPanel">
        <form method="post" action="<?= base_url('admin/label_add') ?>">
            <div class="lm-form-body">
                <div class="lm-fgroup">
                    <div class="lm-fgroup-head">
                        <div class="lm-fgroup-num">1</div>
                        <div>
                            <div class="lm-fgroup-title">Label details</div>
                            <div class="lm-fgroup-desc">The <strong>key name</strong> is used in code as <code>lang('key_name')</code> — permanent once created. The <strong>English value</strong> is the default and fallback for all other languages.</div>
                        </div>
                    </div>
                    <div class="lm-row lm-row-3">
                        <div class="lm-field">
                            <label class="lm-label">Key name <span style="color:#ef4444">*</span></label>
                            <input type="text" name="key_name" class="lm-input lm-input-mono" placeholder="e.g. booking_confirm" required
                                   oninput="this.value=this.value.toLowerCase().replace(/[^a-z0-9_]/g,'')">
                            <span class="lm-hint"><i class="fa fa-lock"></i> Lowercase, letters/numbers/underscores. Permanent.</span>
                        </div>
                        <div class="lm-field">
                            <label class="lm-label">English value <span style="color:#ef4444">*</span></label>
                            <input type="text" name="en_value" class="lm-input" placeholder="e.g. Confirm Booking" required>
                            <span class="lm-hint"><i class="fa fa-info-circle"></i> Shown in English and as fallback.</span>
                        </div>
                        <div class="lm-field">
                            <label class="lm-label">Assign to group</label>
                            <select name="group_id" class="lm-select">
                                <option value="">— Ungrouped —</option>
                                <?php foreach ($groups as $g): ?>
                                <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['group_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lm-form-footer">
                <button type="submit" class="lm-btn lm-btn-primary"><i class="fa fa-check"></i> Add label</button>
                <button type="button" class="lm-btn-cancel" onclick="lmClose('lmAddLabelPanel')"><i class="fa fa-times"></i> Cancel</button>
            </div>
        </form>
    </div>
</div>


<!-- ═══ 2. GROUP MANAGER ════════════════════════════════════ -->
<div class="lm-card">
    <div class="lm-card-head">
        <div class="lm-head-icon orange"><i class="fa fa-folder-open"></i></div>
        <div>
            <div class="lm-head-title">Group manager</div>
            <div class="lm-head-sub">Create groups · drag labels between groups · rename · reorder</div>
        </div>
        <button class="lm-btn lm-btn-primary lm-ms-auto" onclick="lmOpen('lmNewGrpPanel')"><i class="fa fa-plus"></i> New group</button>
    </div>

    <div class="lm-panel" id="lmNewGrpPanel" style="border-bottom:1px solid #e8edf5;">
        <div class="lm-form-body" style="padding:16px 20px;">
            <div class="lm-row lm-row-3" style="align-items:flex-end;">
                <div class="lm-field">
                    <label class="lm-label">Group name <span style="color:#ef4444">*</span></label>
                    <input type="text" id="ngName" class="lm-input" placeholder="e.g. Onboarding">
                </div>
                <div class="lm-field">
                    <label class="lm-label">Slug <span style="color:#ef4444">*</span></label>
                    <input type="text" id="ngSlug" class="lm-input lm-input-mono" placeholder="e.g. onboarding"
                           oninput="this.value=this.value.toLowerCase().replace(/[^a-z_]/g,'')">
                    <!-- <span class="lm-hint"><i class="fa fa-info-circle"></i> Lowercase + underscores. Permanent once set.</span> -->
                </div>
                <div class="lm-field">
                    <label class="lm-label">Description</label>
                    <input type="text" id="ngDesc" class="lm-input" placeholder="Optional">
                </div>
            </div>
        </div>
        <div class="lm-form-footer" style="padding:12px 20px;">
            <button class="lm-btn lm-btn-primary" onclick="gmCreate()"><i class="fa fa-check"></i> Create</button>
            <button type="button" class="lm-btn-cancel" onclick="lmClose('lmNewGrpPanel')"><i class="fa fa-times"></i> Cancel</button>
            <span id="ngError" style="color:#ef4444;font-size:12px;font-weight:600;"></span>
        </div>
    </div>

    <div class="gm-grid" id="gmGrid"></div>

    <div id="gmPoolSec" style="display:none;">
        <div class="gm-pool-wrap">
            <div class="gm-pool-title"><i class="fa fa-exclamation-triangle" style="color:#f59e0b;margin-right:5px;"></i>Ungrouped labels — click to assign</div>
            <div class="gm-pool-keys" id="gmPool"></div>
        </div>
    </div>
</div>


<!-- ═══ ASSIGN MODAL ════════════════════════════════════════ -->
<div class="lm-modal-bg" id="gmModal">
    <div class="lm-modal">
        <div class="lm-modal-head">
            <h3>Assign label to group</h3>
            <button class="lm-modal-close" onclick="gmCloseModal()">×</button>
        </div>
        <div class="lm-modal-body">
            <p id="gmModalKey" style="font-size:12px;color:#6366f1;font-family:'Courier New',monospace;margin:0 0 14px;"></p>
            <div class="gm-assign-list" id="gmAssignList"></div>
        </div>
    </div>
</div>


<!-- ═══ EDIT LABEL MODAL ════════════════════════════════════ -->
<div class="lm-modal-bg" id="gmEditModal">
    <div class="lm-modal">
        <div class="lm-modal-head">
            <h3>Edit label</h3>
            <button class="lm-modal-close" onclick="gmCloseEdit()">×</button>
        </div>
        <div class="lm-modal-body">
            <input type="hidden" id="gmEditOrig">
            <div class="lm-row" style="gap:12px;">
                <div class="lm-field">
                    <label class="lm-label">Key name</label>
                    <input type="text" id="gmEditKey" class="lm-input lm-input-mono">
                    <span class="lm-hint"><i class="fa fa-info-circle"></i> Renaming updates this key across all language JSONs.</span>
                </div>
                <div class="lm-field">
                    <label class="lm-label">English value</label>
                    <input type="text" id="gmEditVal" class="lm-input">
                    <span class="lm-hint"><i class="fa fa-info-circle"></i> Updates English row only — other translations are kept.</span>
                </div>
            </div>
            <div class="lm-inline-msg" id="gmEditMsg"></div>
        </div>
        <div class="lm-modal-footer">
            <button class="lm-btn lm-btn-primary" onclick="gmSaveLabel()"><i class="fa fa-check"></i> Save</button>
            <button class="lm-btn-cancel" onclick="gmCloseEdit()">Cancel</button>
        </div>
    </div>
</div>

</div><!-- /lm-wrap -->

<script>
(function(){
'use strict';
var BASE = '<?= base_url() ?>';
var _groups = [];
var _unmapped = <?= json_encode(array_keys($unmapped_keys)) ?>;
var _allKeys  = <?= json_encode($lang_keys) ?>;

/* ─── Panels ───────────────────────────────── */
window.lmOpen = function(id){
    var p = document.getElementById(id);
    p.classList.add('open');
    setTimeout(function(){ p.scrollIntoView({behavior:'smooth',block:'start'}); }, 50);
};
window.lmClose = function(id){ document.getElementById(id).classList.remove('open'); };

/* ─── Group manager ────────────────────────── */
window.gmCreate = function(){
    var name=document.getElementById('ngName').value.trim();
    var slug=document.getElementById('ngSlug').value.trim();
    var desc=document.getElementById('ngDesc').value.trim();
    var err=document.getElementById('ngError'); err.textContent='';
    if(!name){ err.textContent='Name is required.'; return; }
    if(!/^[a-z_]{2,50}$/.test(slug)){ err.textContent='Slug: 2–50 lowercase/underscores.'; return; }
    _ajax(BASE+'admin/group_create',
        'group_name='+enc(name)+'&group_slug='+enc(slug)+'&description='+enc(desc),
        function(r){
            if(r.status==='success'){
                document.getElementById('ngName').value='';
                document.getElementById('ngSlug').value='';
                document.getElementById('ngDesc').value='';
                lmClose('lmNewGrpPanel');
                gmLoad();
            } else err.textContent=r.message;
        }
    );
};

window.gmLoad = function(){
    fetch(BASE+'admin/get_groups_data')
        .then(function(r){ return r.json(); })
        .then(function(r){ if(r.status==='success'){ _groups=r.groups; gmRender(); } });
};

function gmRender(){
    var grid=document.getElementById('gmGrid');
    var pool=document.getElementById('gmPool');
    var poolSec=document.getElementById('gmPoolSec');
    grid.innerHTML='';

    _groups.forEach(function(g){
        var sys=!!parseInt(g.is_system), cnt=g.keys?g.keys.length:0;
        var card=document.createElement('div');
        card.className='gm-card'; card.dataset.groupId=g.id;
        card.addEventListener('dragover',function(e){ e.preventDefault(); card.classList.add('drag-over'); });
        card.addEventListener('dragleave',function(e){ if(!card.contains(e.relatedTarget)) card.classList.remove('drag-over'); });
        card.addEventListener('drop',function(e){
            e.preventDefault(); card.classList.remove('drag-over');
            if(!_dk) return;
            var to=parseInt(card.dataset.groupId);
            if(to&&to!==_df) gmAssign(_dk, to);
            _dk=null; _df=null;
        });

        var chips = cnt===0
            ? '<div class="gm-drop-hint"><i class="fa fa-arrow-down"></i> Drop labels here</div>'
            : '<div class="gm-keys-list">'+g.keys.map(function(k){
                return '<div class="gm-key-chip" draggable="true" data-key="'+_e(k.key_name)+'" data-from="'+g.id+'"'
                    +' ondragstart="gmDS(event)" ondragend="gmDE(event)">'
                    +'<span class="gm-key-name" title="'+_e(k.key_name)+'">'+_e(k.key_name)+'</span>'
                    +'<button class="gm-chip-btn" onclick="gmOpenEdit(\''+_e(k.key_name)+'\')" title="Edit"><i class="fa fa-pencil"></i></button>'
                    +'<button class="gm-chip-btn gm-chip-del" onclick="gmUnassign(\''+_e(k.key_name)+'\')" title="Remove"><i class="fa fa-times"></i></button>'
                    +'</div>';
            }).join('')+'</div>';

        card.innerHTML=
            '<div class="gm-card-head">'
                +'<div class="gm-card-icon '+(sys?'sys':'')+'"><i class="fa '+(sys?'fa-shield':'fa-folder')+'"></i></div>'
                +'<div style="flex:1;min-width:0;display:flex;align-items:center;gap:6px;flex-wrap:wrap;">'
                    +'<span class="gm-card-name">'+_e(g.group_name)+'</span>'
                    +'<span class="gm-card-slug">'+_e(g.group_slug)+'</span>'
                    +(sys?'<span class="gm-sys-badge">system</span>':'')
                +'</div>'
                +'<div class="gm-card-acts">'
                    +(!sys
                        ? '<button class="lm-btn lm-btn-edit" style="padding:4px 9px;font-size:11px;" onclick="gmRenameToggle('+g.id+',\''+_e(g.group_name).replace(/'/g,"\\'")+'\')">'
                            +'<i class="fa fa-pencil"></i></button>'
                          +'<button class="lm-btn lm-btn-del" style="padding:4px 9px;font-size:11px;" onclick="gmDelete('+g.id+',\''+_e(g.group_name).replace(/'/g,"\\'")+'\')"><i class="fa fa-trash"></i></button>'
                        : '')
                +'</div>'
            +'</div>'
            +(!sys
                ? '<div class="gm-rename-wrap" id="gmRn_'+g.id+'">'
                    +'<input type="text" class="gm-rename-input" id="gmRnI_'+g.id+'">'
                    +'<button class="lm-btn lm-btn-primary" style="padding:6px 12px;font-size:11px;" onclick="gmRenameSubmit('+g.id+')"><i class="fa fa-check"></i></button>'
                    +'<button class="lm-btn-cancel" style="padding:5px 10px;font-size:11px;" onclick="gmRenameClose('+g.id+')"><i class="fa fa-times"></i></button>'
                    +'</div>'
                : '')
            +(g.group_description?'<div class="gm-card-desc">'+_e(g.group_description)+'</div>':'')
            +'<div class="gm-keys-wrap">'+chips+'</div>';

        grid.appendChild(card);
    });

    if(_unmapped.length>0){
        poolSec.style.display='';
        pool.innerHTML='';
        _unmapped.forEach(function(key){
            var c=document.createElement('span');
            c.className='gm-pool-chip'; c.textContent=key; c.title='Click to assign';
            c.onclick=function(){ gmOpenModal(key,null); };
            pool.appendChild(c);
        });
    } else poolSec.style.display='none';
}

/* rename */
window.gmRenameToggle=function(id,cur){
    var w=document.getElementById('gmRn_'+id), i=document.getElementById('gmRnI_'+id);
    if(!w)return; w.classList.add('open'); if(i){ i.value=cur; i.focus(); }
};
window.gmRenameClose=function(id){ var w=document.getElementById('gmRn_'+id); if(w) w.classList.remove('open'); };
window.gmRenameSubmit=function(id){
    var i=document.getElementById('gmRnI_'+id); if(!i||!i.value.trim())return;
    _ajax(BASE+'admin/group_rename','group_id='+id+'&group_name='+enc(i.value.trim()),function(r){
        if(r.status==='success') gmLoad(); else alert(r.message);
    });
};

/* delete group */
window.gmDelete=function(id,name){
    if(!confirm('Delete group "'+name+'"?\nLabels will become ungrouped.'))return;
    _ajax(BASE+'admin/group_delete','group_id='+id,function(r){
        if(r.status==='success') gmLoad(); else alert(r.message);
    });
};

/* unassign key */
window.gmUnassign=function(key){
    if(!confirm('Remove "'+key+'" from its group?'))return;
    _ajax(BASE+'admin/key_unassign','key_name='+enc(key),function(r){
        if(r.status==='success'){ _unmapped.push(key); gmLoad(); } else alert(r.message);
    });
};

/* assign key to group */
function gmAssign(key, gid){
    _ajax(BASE+'admin/key_to_group','key_name='+enc(key)+'&group_id='+gid,function(r){
        if(r.status==='success'){
            _unmapped=_unmapped.filter(function(k){ return k!==key; });
            gmLoad();
        } else alert(r.message);
    });
}

/* assign modal */
window.gmOpenModal=function(key, fromId){
    document.getElementById('gmModalKey').textContent=key;
    var list=document.getElementById('gmAssignList'); list.innerHTML='';
    _groups.forEach(function(g){
        if(g.id===fromId)return;
        var btn=document.createElement('button');
        btn.className='gm-assign-btn';
        btn.innerHTML='<span>'+_e(g.group_name)+'</span><span class="gm-assign-count">'+(g.keys?g.keys.length:0)+' labels</span>';
        btn.onclick=function(){ gmAssign(key,g.id); gmCloseModal(); };
        list.appendChild(btn);
    });
    document.getElementById('gmModal').classList.add('open');
};
window.gmCloseModal=function(){ document.getElementById('gmModal').classList.remove('open'); };
document.getElementById('gmModal').addEventListener('click',function(e){ if(e.target===this) gmCloseModal(); });

/* edit label modal */
window.gmOpenEdit=function(key){
    document.getElementById('gmEditOrig').value=key;
    document.getElementById('gmEditKey').value=key;
    document.getElementById('gmEditVal').value=_allKeys[key]||'';
    var m=document.getElementById('gmEditMsg'); m.style.display='none'; m.textContent='';
    document.getElementById('gmEditModal').classList.add('open');
    setTimeout(function(){ document.getElementById('gmEditVal').focus(); }, 50);
};
window.gmCloseEdit=function(){ document.getElementById('gmEditModal').classList.remove('open'); };
document.getElementById('gmEditModal').addEventListener('click',function(e){ if(e.target===this) gmCloseEdit(); });
window.gmSaveLabel=function(){
    var orig=document.getElementById('gmEditOrig').value;
    var key=document.getElementById('gmEditKey').value.trim();
    var val=document.getElementById('gmEditVal').value.trim();
    var msg=document.getElementById('gmEditMsg');
    if(!key||!val){ _msg(msg,'err','Both fields are required.'); return; }
    _ajax(BASE+'admin/label_update',
        'key_name='+enc(orig)+'&new_key_name='+enc(key)+'&en_value='+enc(val),
        function(r){
            if(r.status==='success'){
                _allKeys[r.key_name]=r.en_value;
                if(r.key_name!==orig) delete _allKeys[orig];
                _msg(msg,'ok','Saved!');
                setTimeout(function(){ gmCloseEdit(); gmLoad(); }, 600);
            } else _msg(msg,'err',r.message||'Save failed.');
        }
    );
};

/* drag & drop */
var _dk=null, _df=null;
window.gmDS=function(e){ _dk=e.currentTarget.dataset.key; _df=parseInt(e.currentTarget.dataset.from); e.currentTarget.classList.add('dragging'); e.dataTransfer.effectAllowed='move'; };
window.gmDE=function(e){ e.currentTarget.classList.remove('dragging'); document.querySelectorAll('.gm-card').forEach(function(c){ c.classList.remove('drag-over'); }); };

/* helpers */
function _ajax(url, body, cb){
    fetch(url,{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:body})
        .then(function(r){ return r.json(); }).then(cb)
        .catch(function(){ alert('Network error. Please try again.'); });
}
function _e(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;'); }
function enc(s){ return encodeURIComponent(s); }
function _msg(el,type,text){ el.textContent=text; el.className='lm-inline-msg '+(type==='ok'?'ok':'err'); el.style.display='block'; }

document.addEventListener('DOMContentLoaded', gmLoad);
})();
</script>
