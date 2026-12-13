<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * View: application/views/admin/languages.php
 *
 * Controller passes:
 *   $languages      array  — language rows with user_count attached
 *   $lang_keys      array  — [ key => EN value ] from get_all_lang_keys()
 *   $groups         array  — from get_language_groups($db)
 *   $unmapped_keys  array  — keys not in any group [ key => EN value ]
 *
 * Helper functions available (loaded by controller):
 *   groups_to_tab_map($groups)  — slug → [label, desc, id]
 *   build_key_group_map($groups) — key → slug
 */

$total_keys  = count($lang_keys);
$tab_map     = groups_to_tab_map($groups);
$key_grp_map = build_key_group_map($groups);

function lm_count_translated($json) {
    $t = json_decode($json, true);
    return is_array($t) ? count(array_filter($t, function($v){ return trim($v) !== ''; })) : 0;
}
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
.lm-input,.lm-select{padding:9px 13px;border:1.5px solid #e8edf5;border-radius:9px;font-size:14px;color:#1e293b;background:#fff;font-family:inherit;outline:none;transition:border .15s,box-shadow .15s;width:100%}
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
.lm-trans-search{padding:7px 12px;border:1.5px solid #e8edf5;border-radius:8px;font-size:15px;font-family:inherit;color:#1e293b;background:#f8faff;outline:none;width:220px;transition:border .15s}
.lm-trans-search:focus{border-color:#6366f1;background:#fff}
.lm-gtabs{display:flex;gap:5px;flex-wrap:wrap}
.lm-gtab{padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;border:1.5px solid #e2e8f0;background:transparent;color:#64748b;cursor:pointer;font-family:inherit;transition:all .15s}
.lm-gtab:hover,.lm-gtab.active{background:#ede9fe;border-color:#c4b5fd;color:#6366f1}
/* ── Trans grid ── */
.lm-trans-sec-head{grid-column:1/-1;padding:12px 0 8px;border-bottom:1px solid #e8edf5;margin-bottom:4px}
.lm-trans-sec-title{font-size:15px;font-weight:700;color:#6366f1;text-transform:uppercase;letter-spacing:.5px}
.lm-trans-sec-desc{font-size:11px;color:#94a3b8;margin-top:3px;line-height:1.4}
.lm-trans-grid{padding-right:2px}
.lm-trans-grid::-webkit-scrollbar{width:4px}
.lm-trans-grid::-webkit-scrollbar-thumb{background:#e2e8f0;border-radius:2px}
.lm-trans-item{background:#fff;border:1.5px solid #e8edf5;border-radius:10px;padding:10px 12px;display:flex;  align-items: center; gap:20px}
.lm-trans-key{width:200px; font-size:14px;font-family:'Courier New',monospace;color:#6366f1;font-weight:700}
.lm-trans-en{width:200px; font-size:14px;color:#94a3b8;line-height:1.4}
.lm-trans-en b{font-weight:600;color:#64748b}
.lm-trans-input{padding:7px 10px;border:1.5px solid #e8edf5;border-radius:7px;font-size:14px;font-family:inherit;color:#1e293b;background:#f8faff;outline:none;width:100%;transition:border .15s;margin-top:2px}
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
.gm-card-name{font-size:13px;font-weight:700;color:#1e293b}
.gm-card-slug{font-size:10px;font-family:'Courier New',monospace;color:#6366f1;background:#ede9fe;padding:1px 6px;border-radius:4px}
.gm-sys-badge{font-size:10px;background:#f1f5f9;color:#94a3b8;padding:1px 6px;border-radius:4px}
.gm-card-acts{margin-left:auto;display:flex;gap:5px}
.gm-card-desc{padding:8px 14px 4px;font-size:11px;color:#94a3b8}
.gm-keys-wrap{padding:8px 14px 14px;min-height:44px}
.gm-drop-hint{text-align:center;padding:12px;font-size:12px;color:#c4cfe0;border:2px dashed #e2e8f0;border-radius:8px}
.gm-keys-list{display:flex;flex-wrap:wrap;gap:5px}
.gm-key-chip{display:inline-flex;align-items:center;gap:5px;padding:3px 8px;background:#f8faff;border:1px solid #e8edf5;border-radius:6px;font-size:11px;font-family:'Courier New',monospace;color:#6366f1;cursor:grab;user-select:none;transition:all .15s;max-width:180px}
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
.gm-pool-chip{display:inline-flex;align-items:center;padding:3px 8px;background:#fff9f0;border:1px solid #fde68a;border-radius:6px;font-size:11px;font-family:'Courier New',monospace;color:#92400e;cursor:pointer;transition:all .15s}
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


<!-- ═══ 1. LANGUAGES TABLE ═══════════════════════════════════ -->
<div class="lm-card">
    <div class="lm-card-head">
        <div class="lm-head-icon purple"><i class="fa fa-language"></i></div>
        <div>
            <div class="lm-head-title">Language management</div>
            <div class="lm-head-sub">Control which languages are available to users</div>
        </div>
        <div class="lm-ms-auto" style="display:flex;gap:8px;">
            <button class="lm-btn lm-btn-primary" onclick="lmOpen('lmAddPanel')">
                <i class="fa fa-plus"></i> Add language
            </button>
            <button class="lm-btn lm-btn-primary" onclick="window.location.href='<?= base_url('admin/language_groups_page') ?>'">
                <i class="fa fa-tags"></i> Manage labels
            </button>
        </div>
    </div>

    <?php if (empty($languages)): ?>
    <div class="lm-empty"><i class="fa fa-globe"></i><p>No languages added yet.</p></div>
    <?php else: ?>
    <table class="lm-table">
        <thead>
            <tr><th>Language</th><th>Code</th><th>Progress</th><th>Users</th><th>Active</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($languages as $lang):
            $tr     = lm_count_translated($lang['translations']);
            $pct    = $total_keys > 0 ? round(($tr / $total_keys) * 100) : 0;
            $is_en  = ($lang['code'] === 'en');
            $hasimg = !empty($lang['flag']) && strpos($lang['flag'], '.') !== false;
        ?>
        <tr>
            <td>
                <div class="lm-lang-cell">
                    <div class="lm-flag">
                        <?php if ($hasimg): ?><img src="<?= base_url($lang['flag']) ?>" alt="">
                        <?php else: ?><span class="lm-flag-fb"><?= htmlspecialchars($lang['flag'] ?: '🌐') ?></span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="lm-lang-name"><?= htmlspecialchars($lang['name']) ?></div>
                        <div class="lm-lang-note"><?= $is_en ? 'Default fallback — always required' : 'Added '.date('d M Y', strtotime($lang['created_at'])) ?></div>
                    </div>
                </div>
            </td>
            <td><span class="lm-badge"><?= strtoupper($lang['code']) ?></span></td>
            <td>
                <div class="lm-prog-wrap">
                    <div class="lm-prog-bar"><div class="lm-prog-fill" style="width:<?= $pct ?>%"></div></div>
                    <span class="lm-prog-label"><?= $tr ?>/<?= $total_keys ?></span>
                </div>
            </td>
            <td><span class="lm-badge lm-badge-gray"><i class="fa fa-users" style="font-size:10px;margin-right:3px;"></i><?= (int)$lang['user_count'] ?></span></td>
            <td>
                <label class="lm-toggle" title="<?= $is_en ? 'English cannot be deactivated' : '' ?>">
                    <input type="checkbox" <?= $lang['is_active'] ? 'checked' : '' ?> <?= $is_en ? 'disabled' : '' ?>
                           onchange="lmToggleLang(<?= (int)$lang['id'] ?>, this)">
                    <span class="lm-toggle-sl"></span>
                </label>
            </td>
            <td>
                <div class="lm-actions">
                    <a href="<?= base_url('admin/language_edit/'.$lang['id']) ?>" class="lm-btn lm-btn-edit"><i class="fa fa-edit"></i> Edit</a>
                    <?php if (!$is_en): ?>
                    <a href="<?= base_url('admin/language_delete/'.$lang['id']) ?>" class="lm-btn lm-btn-del"
                       onclick="return confirm('Delete <?= addslashes($lang['name']) ?>?\nAffected users will be reset to English.')">
                        <i class="fa fa-trash"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>


<!-- ═══ 2. ADD LANGUAGE PANEL ════════════════════════════════ -->
<div class="lm-card lm-panel" id="lmAddPanel">
    <div class="lm-card-head">
        <div class="lm-head-icon green"><i class="fa fa-plus-circle"></i></div>
        <div>
            <div class="lm-head-title">Add new language</div>
            <div class="lm-head-sub">Translations can be updated any time after saving</div>
        </div>
        <button class="lm-btn-cancel lm-ms-auto" onclick="lmClose('lmAddPanel')"><i class="fa fa-times"></i> Cancel</button>
    </div>
    <form method="post" action="<?= base_url('admin/language_add') ?>" enctype="multipart/form-data">
        <div class="lm-form-body">

            <div class="lm-fgroup">
                <div class="lm-fgroup-head">
                    <div class="lm-fgroup-num">1</div>
                    <div>
                        <div class="lm-fgroup-title">Basic identity</div>
                        <div class="lm-fgroup-desc">The language code is stored in <code>users.language_code</code> — permanent once set.</div>
                    </div>
                </div>
                <div class="lm-row lm-row-3">
                    <div class="lm-field">
                        <label class="lm-label">Language name <span style="color:#ef4444">*</span></label>
                        <input type="text" name="name" class="lm-input" placeholder="e.g. French" required>
                    </div>
                    <div class="lm-field">
                        <label class="lm-label">Language code <span style="color:#ef4444">*</span></label>
                        <input type="text" name="code" class="lm-input lm-input-mono" placeholder="e.g. fr" maxlength="10" required>
                        <span class="lm-hint"><i class="fa fa-info-circle"></i> 2–10 lowercase letters. Permanent once saved.</span>
                    </div>
                    <div class="lm-field">
                        <label class="lm-label">Flag image</label>
                        <input type="file" name="flag_image" class="lm-input" accept="image/png,image/jpeg,image/gif"
                               onchange="lmPreviewFlag(this,'lmAddFlagWrap','lmAddFlagImg')">
                        <span class="lm-hint"><i class="fa fa-info-circle"></i> PNG/JPG/GIF, max 500 KB.</span>
                        <div class="lm-flag-preview" id="lmAddFlagWrap">
                            <div class="lm-flag-preview-thumb"><img id="lmAddFlagImg" src="" alt=""></div>
                            <span style="font-size:11px;color:#94a3b8;">Preview</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lm-fgroup">
                <div class="lm-fgroup-head">
                    <div class="lm-fgroup-num">2</div>
                    <div>
                        <div class="lm-fgroup-title">Translations <small style="font-weight:400;color:#94a3b8">(<?= $total_keys ?> keys)</small></div>
                        <div class="lm-fgroup-desc">Leave blank to fall back to English automatically.</div>
                    </div>
                </div>
                <div class="lm-trans-toolbar">
                    <input type="text" class="lm-trans-search" placeholder="Search keys…"
                           oninput="lmFilterTrans(this.value,'lmAddGrid','lmAddCnt')">
                    <div class="lm-gtabs">
                        <button type="button" class="lm-gtab active" onclick="lmSetGroup('all',this,'lmAddGrid','lmAddCnt')">All</button>
                        <?php foreach ($tab_map as $gk => $gv): ?>
                        <button type="button" class="lm-gtab" data-group="<?= $gk ?>"
                                onclick="lmSetGroup('<?= $gk ?>',this,'lmAddGrid','lmAddCnt')"><?= htmlspecialchars($gv['label']) ?></button>
                        <?php endforeach; ?>
                        <?php if (!empty($unmapped_keys)): ?>
                        <button type="button" class="lm-gtab" data-group="__un__"
                                onclick="lmSetGroup('__un__',this,'lmAddGrid','lmAddCnt')">Ungrouped</button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="lm-trans-grid" id="lmAddGrid">
                    <?php foreach ($groups as $g):
                        $gkeys = [];
                        foreach ($g['keys'] as $km) {
                            if (isset($lang_keys[$km['key_name']])) $gkeys[$km['key_name']] = $lang_keys[$km['key_name']];
                        }
                        if (empty($gkeys)) continue;
                    ?>
                    <div class="lm-trans-sec-head" data-sg="<?= $g['group_slug'] ?>">
                        <div class="lm-trans-sec-title"><?= htmlspecialchars($g['group_name']) ?></div>
                        <?php if (!empty($g['group_description'])): ?>
                        <div class="lm-trans-sec-desc"><?= htmlspecialchars($g['group_description']) ?></div>
                        <?php endif; ?>
                    </div>
                    <?php foreach ($gkeys as $key => $en_val): ?>
                    <div class="lm-trans-item" data-key="<?= $key ?>" data-group="<?= $g['group_slug'] ?>" data-en="<?= htmlspecialchars(strtolower($en_val)) ?>">
                        <span class="lm-trans-key"><?= htmlspecialchars($key) ?></span>
                        <span class="lm-trans-en"><b>EN: <?= htmlspecialchars($en_val) ?></b></span>
                        <input type="text" name="trans_<?= $key ?>" class="lm-trans-input" placeholder="<?= htmlspecialchars($en_val) ?>">
                    </div>
                    <?php endforeach; endforeach; ?>
                    <?php if (!empty($unmapped_keys)): ?>
                    <div class="lm-trans-sec-head" data-sg="__un__">
                        <div class="lm-trans-sec-title" style="color:#d97706;">Ungrouped</div>
                        <div class="lm-trans-sec-desc">Not yet assigned to a group.</div>
                    </div>
                    <?php foreach ($unmapped_keys as $key => $en_val): ?>
                    <div class="lm-trans-item" data-key="<?= $key ?>" data-group="__un__" data-en="<?= htmlspecialchars(strtolower($en_val)) ?>">
                        <span class="lm-trans-key" style="color:#d97706;"><?= htmlspecialchars($key) ?></span>
                        <span class="lm-trans-en"><b>EN:</b> <?= htmlspecialchars($en_val) ?></span>
                        <input type="text" name="trans_<?= $key ?>" class="lm-trans-input" placeholder="<?= htmlspecialchars($en_val) ?>">
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>

        </div>
        <div class="lm-form-footer">
            <button type="submit" class="lm-btn lm-btn-primary"><i class="fa fa-check"></i> Save language</button>
            <button type="button" class="lm-btn-cancel" onclick="lmClose('lmAddPanel')"><i class="fa fa-times"></i> Cancel</button>
            <span class="lm-key-count" id="lmAddCnt"><?= $total_keys ?> keys</span>
        </div>
    </form>
</div>

</div><!-- /lm-wrap -->

<script>
(function(){
'use strict';
var BASE = '<?= base_url() ?>';

/* ─── Panels ───────────────────────────────── */
window.lmOpen = function(id){
    var p = document.getElementById(id);
    p.classList.add('open');
    setTimeout(function(){ p.scrollIntoView({behavior:'smooth',block:'start'}); }, 50);
};
window.lmClose = function(id){ document.getElementById(id).classList.remove('open'); };

/* ─── Toggle language ──────────────────────── */
window.lmToggleLang = function(id, cb){
    _ajax(BASE+'admin/language_toggle','id='+id+'&active='+(cb.checked?1:0),function(r){
        if(r.status==='error'){ alert(r.message); cb.checked=!cb.checked; }
    });
};

/* ─── Flag preview ─────────────────────────── */
window.lmPreviewFlag = function(input, wrapId, imgId){
    var w=document.getElementById(wrapId), i=document.getElementById(imgId);
    if(input.files&&input.files[0]){
        var r=new FileReader();
        r.onload=function(e){ i.src=e.target.result; w.classList.add('show'); };
        r.readAsDataURL(input.files[0]);
    } else w.classList.remove('show');
};

/* ─── Trans filter ─────────────────────────── */
var _grp={}, _srch={};
window.lmSetGroup = function(g, btn, gridId, cntId){
    _grp[gridId]=g;
    btn.closest('.lm-gtabs').querySelectorAll('.lm-gtab').forEach(function(t){ t.classList.remove('active'); });
    btn.classList.add('active');
    _filter(gridId, cntId);
};
window.lmFilterTrans = function(v, gridId, cntId){ _srch[gridId]=v.toLowerCase().trim(); _filter(gridId, cntId); };
function _filter(gridId, cntId){
    var grid=document.getElementById(gridId); if(!grid) return;
    var g=_grp[gridId]||'all', s=_srch[gridId]||'', vis=0, byG={};
    grid.querySelectorAll('.lm-trans-item').forEach(function(item){
        var ig=item.dataset.group, key=item.dataset.key, en=item.dataset.en;
        var show=(g==='all'||g===ig)&&(!s||key.includes(s)||en.includes(s));
        item.style.display=show?'':'none';
        if(show){ vis++; byG[ig]=(byG[ig]||0)+1; }
    });
    grid.querySelectorAll('.lm-trans-sec-head').forEach(function(h){ h.style.display=byG[h.dataset.sg]?'':'none'; });
    var p=document.getElementById(cntId); if(p) p.textContent=vis+' key'+(vis===1?'':'s');
}

/* helpers */
function _ajax(url, body, cb){
    fetch(url,{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:body})
        .then(function(r){ return r.json(); }).then(cb)
        .catch(function(){ alert('Network error. Please try again.'); });
}
})();
</script>