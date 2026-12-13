<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * View: application/views/admin/language_edit.php
 *
 * Controller passes:
 *   $language     array  — row with translations_array (decoded JSON)
 *   $lang_keys    array  — [ key => EN value ]
 *   $groups       array  — from get_language_groups($db)
 */
$tab_map     = groups_to_tab_map($groups);
$key_grp_map = build_key_group_map($groups);
$total_keys  = count($lang_keys);
$trans_arr   = $language['translations_array'];
$filled      = count(array_filter($trans_arr, function($v){ return trim($v) !== ''; }));
$pct         = $total_keys > 0 ? round(($filled / $total_keys) * 100) : 0;
$is_en       = ($language['code'] === 'en');
$has_img     = !empty($language['flag']) && strpos($language['flag'], '.') !== false;
?>
<style>
.le-wrap*{box-sizing:border-box}
.le-wrap{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;color:#1e293b;padding:8px 0 40px}
.le-alert{display:flex;align-items:center;gap:8px;padding:11px 16px;border-radius:10px;font-size:13px;font-weight:600;margin-bottom:16px}
.le-alert.success{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534}
.le-alert.error{background:#fff5f5;border:1px solid #fecaca;color:#991b1b}
.le-card{background:#fff;border:1px solid #e8edf5;border-radius:16px;overflow:hidden;margin-bottom:20px}
.le-card-head{padding:16px 20px;background:#f8faff;border-bottom:1px solid #e8edf5;display:flex;align-items:center;gap:12px}
.le-head-icon{border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;overflow:hidden}
.le-head-title{font-size:14px;font-weight:700;color:#1e293b;margin:0}
.le-head-sub{font-size:12px;color:#94a3b8;margin:2px 0 0}
.le-ms-auto{margin-left:auto}
.le-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 18px;border-radius:30px;font-size:13px;font-weight:700;cursor:pointer;border:1.5px solid;text-decoration:none;transition:.15s;font-family:inherit}
.le-btn-primary{background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border-color:transparent}
.le-btn-primary:hover{opacity:.9;transform:translateY(-1px);color:#fff}
.le-btn-outline{background:#fff;color:#64748b;border-color:#e2e8f0}
.le-btn-outline:hover{border-color:#94a3b8;color:#1e293b}
.le-form-body{padding:24px}
.le-fgroup{margin-bottom:28px;padding:20px;border:1px solid #e8edf5;border-radius:12px;background:#fafbff}
.le-fgroup-head{display:flex;align-items:flex-start;gap:12px;margin-bottom:18px}
.le-fgroup-num{width:28px;height:28px;border-radius:50%;background:#ede9fe;color:#6366f1;font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px}
.le-fgroup-title{font-size:14px;font-weight:700;color:#1e293b;margin-bottom:4px}
.le-fgroup-desc{font-size:12px;color:#64748b;line-height:1.5}
.le-row{display:grid;gap:14px}
.le-row-3{grid-template-columns:1fr 1fr 1fr}
.le-field{display:flex;flex-direction:column;gap:5px}
.le-label{font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.4px}
.le-hint{font-size:11px;color:#94a3b8;display:flex;align-items:flex-start;gap:4px;line-height:1.4;margin-top:2px}
.le-hint i{flex-shrink:0;font-size:11px;margin-top:1px}
.le-input{padding:9px 13px;border:1.5px solid #e8edf5;border-radius:9px;font-size:15px;color:#1e293b;background:#fff;font-family:inherit;outline:none;transition:border .15s,box-shadow .15s;width:100%}
.le-input:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.1)}
.le-input::placeholder{color:#c4cfe0}
.le-input-mono{font-family:'Courier New',monospace;font-size:12px}
.le-input[readonly]{background:#f1f5f9;color:#94a3b8;cursor:not-allowed}
.le-flag-current{display:flex;align-items:center;gap:10px;padding:10px 12px;background:#f8faff;border:1px solid #e8edf5;border-radius:9px;margin-top:8px}
.le-flag-thumb{width:48px;height:48px;border-radius:9px;border:1px solid #e8edf5;overflow:hidden;flex-shrink:0}
.le-flag-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.le-flag-fb{width:48px;height:48px;border-radius:9px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0}
.le-flag-info{font-size:12px}
.le-flag-info b{font-weight:600;color:#1e293b;display:block;margin-bottom:2px}
.le-flag-info span{color:#94a3b8}
.le-flag-new{display:none;align-items:center;gap:10px;margin-top:8px;padding:10px 12px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:9px}
.le-flag-new.show{display:flex}
.le-flag-new b{font-size:12px;font-weight:600;color:#166534}
.le-flag-new-thumb{width:48px;height:48px;border-radius:9px;overflow:hidden;flex-shrink:0}
.le-flag-new-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.le-prog-bar-wrap{flex:1;height:6px;background:#e8edf5;border-radius:3px;overflow:hidden;min-width:100px}
.le-prog-bar-fill{height:100%;background:#6366f1;border-radius:3px}
.le-prog-summary{display:flex;align-items:center;gap:10px;padding:10px 14px;background:#f8faff;border:1px solid #e8edf5;border-radius:9px;margin-bottom:14px;flex-wrap:wrap}
.le-prog-text{font-size:12px;color:#64748b;white-space:nowrap}
.le-legend{display:flex;gap:12px;align-items:center;font-size:11px;color:#64748b}
.le-legend-dot{width:7px;height:7px;border-radius:50%;display:inline-block;margin-right:4px}
.le-trans-toolbar{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:14px;padding:12px 16px;background:#fff;border:1px solid #e8edf5;border-radius:10px}
.le-trans-search{padding:7px 12px;border:1.5px solid #e8edf5;border-radius:8px;font-size:15px;font-family:inherit;color:#1e293b;background:#f8faff;outline:none;width:220px;transition:border .15s}
.le-trans-search:focus{border-color:#6366f1;background:#fff}
.le-gtabs{display:flex;gap:5px;flex-wrap:wrap}
.le-gtab{padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;border:1.5px solid #e2e8f0;background:transparent;color:#64748b;cursor:pointer;font-family:inherit;transition:all .15s}
.le-gtab:hover,.le-gtab.active{background:#ede9fe;border-color:#c4b5fd;color:#6366f1}
.le-trans-sec-head{grid-column:1/-1;padding:12px 0 8px;border-bottom:1px solid #e8edf5;margin-bottom:4px}
.le-trans-sec-title{font-size:15px;font-weight:700;color:#6366f1;text-transform:uppercase;letter-spacing:.5px}
.le-trans-sec-desc{font-size:11px;color:#94a3b8;margin-top:3px;line-height:1.4}
.le-key-status{display:inline-block;width:6px;height:6px;border-radius:50%;margin-left:5px;vertical-align:middle;flex-shrink:0}
.le-key-status.filled{background:#10b981}
.le-key-status.fallback{background:#f59e0b}
.le-trans-grid{padding-right:2px}
.le-trans-grid::-webkit-scrollbar{width:4px}
.le-trans-grid::-webkit-scrollbar-thumb{background:#e2e8f0;border-radius:2px}
.le-trans-item{background:#fff;border:1.5px solid #e8edf5;border-radius:10px;padding:10px 12px;display:flex; align-items: center;gap:4px}
.le-trans-item.has-val{border-color:#d1fae5}
.le-trans-key-row{width:200px; display:flex;align-items:center;gap:4px}
.le-trans-key{font-size:14px;font-family:'Courier New',monospace;color:#6366f1;font-weight:700}
.le-trans-en{width: 200px; font-size:14px;color:#94a3b8;line-height:1.4}
.le-trans-en b{font-weight:600;color:#64748b}
.le-trans-input{padding:7px 10px;border:1.5px solid #e8edf5;border-radius:7px;font-size:14px;font-family:inherit;color:#1e293b;background:#f8faff;outline:none;width:100%;transition:border .15s;margin-top:2px}
.le-trans-input:focus{border-color:#6366f1;background:#fff}
.le-trans-input::placeholder{color:#cbd5e1}
.le-form-footer{padding:16px 24px;border-top:1px solid #e8edf5;background:#f8faff;display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.le-key-count{margin-left:auto;font-size:11px;background:#ede9fe;padding:3px 10px;border-radius:20px;color:#6366f1;font-weight:600}
@media(max-width:680px){.le-row-3{grid-template-columns:1fr}.le-trans-grid{grid-template-columns:1fr}.le-trans-search{width:100%}}
</style>

<div class="le-wrap">

<?php if ($this->session->flashdata('success')): ?>
<div class="le-alert success"><i class="fa fa-check-circle"></i> <?= htmlspecialchars($this->session->flashdata('success')) ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
<div class="le-alert error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($this->session->flashdata('error')) ?></div>
<?php endif; ?>

<div class="le-card">
    <div class="le-card-head">
        <div class="le-head-icon" style="width:46px;height:46px;">
            <?php if ($has_img): ?>
                <img src="<?= base_url($language['flag']) ?>" style="width:100%;height:100%;object-fit:cover;border-radius:10px;" alt="">
            <?php else: ?>
                <span style="font-size:26px;line-height:1;"><?= htmlspecialchars($language['flag'] ?: '🌐') ?></span>
            <?php endif; ?>
        </div>
        <div>
            <div class="le-head-title">Edit language: <?= htmlspecialchars($language['name']) ?></div>
            <div class="le-head-sub">
                Code: <strong><?= strtoupper($language['code']) ?></strong>
                &nbsp;·&nbsp; <?= $filled ?>/<?= $total_keys ?> keys translated
                <?php if ($is_en): ?>&nbsp;·&nbsp;<span style="color:#10b981;font-weight:600;">Default language</span><?php endif; ?>
            </div>
        </div>
        <a href="<?= base_url('admin/languages') ?>" class="le-btn le-btn-outline le-ms-auto"><i class="fa fa-arrow-left"></i> Back</a>
    </div>

    <form method="post" action="<?= base_url('admin/language_update/'.$language['id']) ?>" enctype="multipart/form-data">
        <div class="le-form-body">

            <!-- Group 1: Identity -->
            <div class="le-fgroup">
                <div class="le-fgroup-head">
                    <div class="le-fgroup-num">1</div>
                    <div>
                        <div class="le-fgroup-title">Basic identity</div>
                        <div class="le-fgroup-desc">The language <strong>code</strong> is permanent — stored in <code>users.language_code</code>. Update the name and flag any time.</div>
                    </div>
                </div>
                <div class="le-row le-row-3">
                    <div class="le-field">
                        <label class="le-label">Language code</label>
                        <input type="text" class="le-input le-input-mono" value="<?= strtoupper($language['code']) ?>" readonly>
                        <span class="le-hint"><i class="fa fa-lock"></i> Read-only — set at creation.</span>
                    </div>
                    <div class="le-field">
                        <label class="le-label">Language name <span style="color:#ef4444">*</span></label>
                        <input type="text" name="name" class="le-input" value="<?= htmlspecialchars($language['name']) ?>" required>
                    </div>
                    <div class="le-field">
                        <label class="le-label">Flag image</label>
                        <input type="file" name="flag_image" class="le-input" accept="image/png,image/jpeg,image/gif" onchange="lePreviewFlag(this)">
                        <span class="le-hint"><i class="fa fa-info-circle"></i> PNG/JPG/GIF, max 500 KB. Replaces current on save.</span>
                        <?php if ($has_img || $language['flag']): ?>
                        <div class="le-flag-current">
                            <?php if ($has_img): ?>
                                <div class="le-flag-thumb"><img src="<?= base_url($language['flag']) ?>" alt=""></div>
                            <?php else: ?>
                                <div class="le-flag-fb"><?= htmlspecialchars($language['flag']) ?></div>
                            <?php endif; ?>
                            <div class="le-flag-info">
                                <b>Current image</b>
                                <span><?= $has_img ? basename($language['flag']) : 'Emoji flag' ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="le-flag-new" id="leNewFlagWrap">
                            <div class="le-flag-new-thumb"><img id="leNewFlagImg" src="" alt=""></div>
                            <b>New — replaces current on save</b>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Group 2: Translations -->
            <div class="le-fgroup">
                <div class="le-fgroup-head">
                    <div class="le-fgroup-num">2</div>
                    <div>
                        <div class="le-fgroup-title">Translations <small style="font-weight:400;color:#94a3b8">(<?= $total_keys ?> keys)</small></div>
                        <div class="le-fgroup-desc">
                            <span style="color:#10b981;font-weight:700;">Green dot</span> = translated;
                            <span style="color:#f59e0b;font-weight:700;">amber</span> = falling back to English.
                            <?php if ($is_en): ?> <strong style="color:#6366f1;">Note:</strong> These values are the fallback for all other languages.<?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="le-prog-summary">
                    <div class="le-prog-bar-wrap"><div class="le-prog-bar-fill" style="width:<?= $pct ?>%"></div></div>
                    <span class="le-prog-text"><strong><?= $filled ?></strong>/<?= $total_keys ?> translated (<?= $pct ?>%)</span>
                    <div class="le-legend">
                        <span><span class="le-legend-dot" style="background:#10b981;"></span>Translated</span>
                        <span><span class="le-legend-dot" style="background:#f59e0b;"></span>Fallback to EN</span>
                    </div>
                </div>

                <div class="le-trans-toolbar">
                    <input type="text" class="le-trans-search" placeholder="Search keys…" oninput="leFilter(this.value)">
                    <div class="le-gtabs">
                        <button type="button" class="le-gtab active" onclick="leGroup('all',this)">All</button>
                        <?php foreach ($tab_map as $gk => $gv): ?>
                        <button type="button" class="le-gtab" data-group="<?= $gk ?>" onclick="leGroup('<?= $gk ?>',this)"><?= htmlspecialchars($gv['label']) ?></button>
                        <?php endforeach; ?>
                        <?php
                        $un = 0;
                        foreach ($lang_keys as $k => $v) { if (!isset($key_grp_map[$k])) $un++; }
                        if ($un > 0): ?>
                        <button type="button" class="le-gtab" data-group="__un__" onclick="leGroup('__un__',this)">Ungrouped</button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="le-trans-grid" id="leGrid">
                    <?php foreach ($groups as $g):
                        $gkeys = [];
                        foreach ($g['keys'] as $km) {
                            if (isset($lang_keys[$km['key_name']])) $gkeys[$km['key_name']] = $lang_keys[$km['key_name']];
                        }
                        if (empty($gkeys)) continue;
                    ?>
                    <div class="le-trans-sec-head" data-sg="<?= $g['group_slug'] ?>">
                        <div class="le-trans-sec-title"><?= htmlspecialchars($g['group_name']) ?></div>
                        <?php if (!empty($g['group_description'])): ?>
                        <div class="le-trans-sec-desc"><?= htmlspecialchars($g['group_description']) ?></div>
                        <?php endif; ?>
                    </div>
                    <?php foreach ($gkeys as $key => $en_val):
                        $cur = $trans_arr[$key] ?? '';
                        $fk  = trim($cur) !== '';
                    ?>
                    <div class="le-trans-item <?= $fk ? 'has-val' : '' ?>"
                         data-key="<?= $key ?>" data-group="<?= $g['group_slug'] ?>"
                         data-en="<?= htmlspecialchars(strtolower($en_val)) ?>">
                        <div class="le-trans-key-row">
                            <span class="le-trans-key"><?= htmlspecialchars($key) ?></span>
                            <span class="le-key-status <?= $fk ? 'filled' : 'fallback' ?>" title="<?= $fk ? 'Translated' : 'Falling back to English' ?>"></span>
                        </div>
                        <span class="le-trans-en"><b>EN:</b> <?= htmlspecialchars($en_val) ?></span>
                        <input type="text" name="trans_<?= $key ?>" class="le-trans-input"
                               value="<?= htmlspecialchars($cur) ?>"
                               placeholder="<?= htmlspecialchars($en_val) ?>"
                               oninput="leOnInput(this)">
                    </div>
                    <?php endforeach; endforeach; ?>

                    <?php
                    $hu = false;
                    foreach ($lang_keys as $key => $en_val):
                        if (isset($key_grp_map[$key])) continue;
                        if (!$hu): $hu = true; ?>
                    <div class="le-trans-sec-head" data-sg="__un__">
                        <div class="le-trans-sec-title" style="color:#d97706;">Ungrouped</div>
                        <div class="le-trans-sec-desc">Not assigned to any group. Use the Group Manager on the Languages page.</div>
                    </div>
                    <?php endif;
                        $cur = $trans_arr[$key] ?? '';
                        $fk  = trim($cur) !== '';
                    ?>
                    <div class="le-trans-item <?= $fk ? 'has-val' : '' ?>"
                         data-key="<?= $key ?>" data-group="__un__"
                         data-en="<?= htmlspecialchars(strtolower($en_val)) ?>">
                        <div class="le-trans-key-row">
                            <span class="le-trans-key" style="color:#d97706;"><?= htmlspecialchars($key) ?></span>
                            <span class="le-key-status <?= $fk ? 'filled' : 'fallback' ?>" title="<?= $fk ? 'Translated' : 'Falling back to English' ?>"></span>
                        </div>
                        <span class="le-trans-en"><b>EN:</b> <?= htmlspecialchars($en_val) ?></span>
                        <input type="text" name="trans_<?= $key ?>" class="le-trans-input"
                               value="<?= htmlspecialchars($cur) ?>"
                               placeholder="<?= htmlspecialchars($en_val) ?>"
                               oninput="leOnInput(this)">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
        <div class="le-form-footer">
            <button type="submit" class="le-btn le-btn-primary"><i class="fa fa-check"></i> Update language</button>
            <a href="<?= base_url('admin/languages') ?>" class="le-btn le-btn-outline"><i class="fa fa-times"></i> Cancel</a>
            <span class="le-key-count" id="leKeyCnt"><?= $total_keys ?> keys</span>
        </div>
    </form>
</div>

</div><!-- /le-wrap -->

<script>
(function(){
'use strict';
window.lePreviewFlag = function(input){
    var w=document.getElementById('leNewFlagWrap'), i=document.getElementById('leNewFlagImg');
    if(input.files&&input.files[0]){
        var r=new FileReader();
        r.onload=function(e){ i.src=e.target.result; w.classList.add('show'); };
        r.readAsDataURL(input.files[0]);
    } else w.classList.remove('show');
};

window.leOnInput = function(input){
    var item=input.closest('.le-trans-item'), dot=item.querySelector('.le-key-status');
    var f=input.value.trim()!=='';
    item.classList.toggle('has-val',f);
    if(dot){ dot.classList.toggle('filled',f); dot.classList.toggle('fallback',!f); dot.title=f?'Translated':'Falling back to English'; }
};

var _g='all', _s='';
window.leGroup = function(g, btn){
    _g=g;
    document.querySelectorAll('.le-gtab').forEach(function(t){ t.classList.remove('active'); });
    btn.classList.add('active');
    _apply();
};
window.leFilter = function(v){ _s=v.toLowerCase().trim(); _apply(); };
function _apply(){
    var items=document.querySelectorAll('#leGrid .le-trans-item');
    var heads=document.querySelectorAll('#leGrid .le-trans-sec-head');
    var vis=0, byG={};
    items.forEach(function(item){
        var g=item.dataset.group, key=item.dataset.key, en=item.dataset.en;
        var val=(item.querySelector('input')||{}).value||'';
        var show=(_g==='all'||_g===g)&&(!_s||key.includes(_s)||en.includes(_s)||val.toLowerCase().includes(_s));
        item.style.display=show?'':'none';
        if(show){ vis++; byG[g]=(byG[g]||0)+1; }
    });
    heads.forEach(function(h){ h.style.display=byG[h.dataset.sg]?'':'none'; });
    var p=document.getElementById('leKeyCnt'); if(p) p.textContent=vis+' key'+(vis===1?'':'s');
}
})();
</script>