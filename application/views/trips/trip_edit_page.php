<?php $use_stepper = isset($use_stepper) ? $use_stepper : false; ?>
<link rel="stylesheet" href="<?= base_url() ?>assets/css/trips.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<!-- TOP BAR -->
<div style="margin-bottom:8px;">
    <a href="<?= base_url('trips/view/'.$trip->id) ?>" class="at-back">
        <img src="<?= base_url() ?>assets/icons/back-icon.svg" style="width:20px;height:20px;">
        <span style="font-weight:700;"><?= htmlspecialchars($trip->title) ?></span>
    </a>
</div>

<!-- HERO MAP / BANNER -->
<div class="at-hero" id="atHero">
    <?php if (!empty($trip->banner_photo)): ?>
        <img src="<?= base_url('uploads/banners/'.$trip->banner_photo) ?>" alt="" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
    <?php else: ?>
        <div id="atHeroMap" style="width:100%;height:100%;position:absolute;inset:0;z-index:0;"></div>
    <?php endif; ?>
    <div class="at-hero-dots">
        <div class="at-hero-dot active"></div>
        <div class="at-hero-dot"></div>
        <div class="at-hero-dot"></div>
    </div>
</div>

<div class="at-card">

<?php if ($use_stepper): ?>
<div class="at-step-dots" id="stepDots">
    <div class="at-step-dot active"></div>
    <div class="at-step-dot"></div>
    <div class="at-step-dot"></div>
</div>
<?php endif; ?>

<form id="editTripForm" enctype="multipart/form-data">

<?php if ($use_stepper): ?>
<div class="at-step active" data-step="1">
    <div class="at-step-header">
        <div><div class="at-step-title">Trip Info</div><div class="at-step-sub">Name your trip and describe it</div></div>
        <div class="at-progress-ring">
            <svg width="52" height="52" viewBox="0 0 52 52"><circle class="at-progress-ring-bg" cx="26" cy="26" r="22"/><circle class="at-progress-ring-fg" cx="26" cy="26" r="22" stroke-dasharray="138.2" stroke-dashoffset="92.13"/></svg>
            <div class="at-progress-label">1/3</div>
        </div>
    </div>
<?php endif; ?>

    <div class="at-section">
        <div class="at-section-title">Trip Details</div>
        <div class="at-group">
            <label class="at-label">Trip Title <span class="req">*</span></label>
            <input type="text" name="title" class="at-input" value="<?= htmlspecialchars($trip->title) ?>" required>
        </div>
        <div class="at-group">
            <label class="at-label">Trip Description</label>
            <textarea name="description" class="at-textarea"><?= htmlspecialchars($trip->description??'') ?></textarea>
        </div>
        <div class="at-row">
            <div class="at-group">
                <label class="at-label">Start Date</label>
                <input type="date" name="start_date" class="at-input" value="<?= $trip->start_date ?>">
            </div>
            <div class="at-group">
                <label class="at-label">End Date</label>
                <input type="date" name="end_date" class="at-input" value="<?= $trip->end_date ?>">
            </div>
        </div>
    </div>

    <div class="tr-banner-ad tr-banner-ad-list" style="margin-bottom:28px;">Banner Ad</div>

<?php if ($use_stepper): ?>
    <div class="at-step-actions">
        <a href="<?= base_url('trips/view/'.$trip->id) ?>" class="at-btn-cancel">Cancel</a>
        <button type="button" class="at-btn-save" onclick="goStep(2)">Next</button>
    </div>
</div>

<div class="at-step" data-step="2">
    <div class="at-step-header">
        <div><div class="at-step-title">Flights & People</div><div class="at-step-sub">Add flights and companions</div></div>
        <div class="at-progress-ring">
            <svg width="52" height="52" viewBox="0 0 52 52"><circle class="at-progress-ring-bg" cx="26" cy="26" r="22"/><circle class="at-progress-ring-fg" cx="26" cy="26" r="22" stroke-dasharray="138.2" stroke-dashoffset="46.07"/></svg>
            <div class="at-progress-label">2/3</div>
        </div>
    </div>
<?php endif; ?>

    <div class="at-section">
        <div class="at-section-title">Include Flights in this Trip</div>
        <div class="at-flight-search">
            <i class="bi bi-search at-flight-search-icon"></i>
            <input type="text" id="flightSearchInput" class="at-input at-flight-input" placeholder="Search flights...">
            <div class="at-flight-dropdown" id="flightDropdown"></div>
        </div>
        <div class="at-selected-flights" id="selectedFlights">
            <?php foreach ($trip_flights as $f): ?>
            <div class="at-selected-flight" id="sfrow_<?= $f->id ?>">
                <div class="at-selected-flight-logo"><img src="<?= base_url() ?>assets/icons/image-1.png" style="width:100%;height:100%;object-fit:contain;padding:4px;"></div>
                <div class="at-selected-flight-info">
                    <div class="at-selected-flight-meta"><?= $f->departure_datetime?date('M d, Y',strtotime($f->departure_datetime)):'—' ?><?= $f->flight_number?' • '.htmlspecialchars($f->flight_number):'' ?></div>
                    <div class="at-selected-flight-route"><?= strtoupper($f->departure_airport) ?> → <?= strtoupper($f->arrival_airport) ?></div>
                </div>
                <button type="button" class="at-selected-flight-remove" onclick="removeFlight(<?= $f->id ?>)"><i class="bi bi-x-lg"></i></button>
            </div>
            <?php endforeach; ?>
        </div>
        <div id="flightIdInputs">
            <?php foreach ($trip_flights as $f): ?>
            <input type="hidden" name="flight_ids[]" value="<?= $f->id ?>" id="finp_<?= $f->id ?>">
            <?php endforeach; ?>
        </div>
    </div>

    <div class="tr-banner-ad tr-banner-ad-list" style="margin-bottom:28px;">Banner Ad</div>

    <div class="at-section">
        <div class="at-section-title">Travel Companions</div>
        <div id="companionsContainer">
            <?php
            $comp_list = $trip->companions ? array_filter(array_map('trim', explode(',', $trip->companions))) : [''];
            foreach ($comp_list as $ci => $comp_val): ?>
            <div class="at-companion-row">
                <div class="at-group" style="flex:1;margin-bottom:0;">
                    <label class="at-label" style="font-size:11px;color:var(--sky-blue);">Travel Companion <?= $ci+1 ?></label>
                    <input type="text" name="companions[]" class="at-input" value="<?= htmlspecialchars($comp_val) ?>" placeholder="Firstname Lastname">
                </div>
                <button type="button" class="at-companion-remove" onclick="removeCompanionRow(this)"><i class="bi bi-dash-lg"></i></button>
            </div>
            <?php endforeach; ?>
        </div>
        <input type="hidden" name="companions" id="companionsHidden" value="<?= htmlspecialchars($trip->companions??'') ?>">
        <button type="button" class="at-add-companion-btn" onclick="addCompanionRow()">
            <i class="bi bi-plus-lg"></i> Add another travel companion
        </button>
    </div>

<?php if ($use_stepper): ?>
    <div class="at-step-actions">
        <button type="button" class="at-btn-cancel" onclick="goStep(1)">Back</button>
        <button type="button" class="at-btn-save" onclick="goStep(3)">Next</button>
    </div>
</div>

<div class="at-step" data-step="3">
    <div class="at-step-header">
        <div><div class="at-step-title">Memories</div><div class="at-step-sub">Tags, photos and notes</div></div>
        <div class="at-progress-ring">
            <svg width="52" height="52" viewBox="0 0 52 52"><circle class="at-progress-ring-bg" cx="26" cy="26" r="22"/><circle class="at-progress-ring-fg" cx="26" cy="26" r="22" stroke-dasharray="138.2" stroke-dashoffset="0"/></svg>
            <div class="at-progress-label">3/3</div>
        </div>
    </div>
<?php endif; ?>

    <div class="at-section">
        <div class="at-section-title">Tags</div>
        <div class="at-tags-wrap" id="tagsWrap" onclick="document.getElementById('tagTextInput').focus()">
            <input type="text" id="tagTextInput" class="at-tag-input" placeholder="Type a tag, separate by comma..">
        </div>
        <input type="hidden" name="tags" id="tagsHidden" value="<?= htmlspecialchars($trip->tags??'') ?>">
    </div>

    <div class="tr-banner-ad tr-banner-ad-list" style="margin-bottom:28px;">Banner Ad</div>

    <div class="at-section">
        <div class="at-section-title">Add Photos</div>
        <div class="at-photo-zone">
            <input type="file" name="banner_photo" id="bannerInput" accept=".jpg,.jpeg,.png,.webp">
            <div class="at-photo-icon"><img src="<?= base_url() ?>assets/icons/icon-ionicons-filled-airplane-1.svg" style="width:48px;height:48px;"></div>
            <div class="at-photo-title">Upload photos or Take a Photo</div>
            <div class="at-photo-sub">JPG, JPEG, PNG and WEBP &middot; Max 4 MB</div>
        </div>
        <div id="photoPreviewsWrap" style="display:flex;gap:12px;margin-top:12px;flex-wrap:wrap;">
            <?php if (!empty($trip->banner_photo)): ?>
            <div style="position:relative;width:calc(50% - 6px);border-radius:10px;overflow:hidden;">
                <img src="<?= base_url('uploads/banners/'.$trip->banner_photo) ?>" style="width:100%;height:120px;object-fit:cover;display:block;">
                <button type="button" onclick="this.closest('div').remove()" style="position:absolute;top:6px;right:6px;width:22px;height:22px;border-radius:50%;background:rgba(0,0,0,.5);border:none;color:white;display:flex;align-items:center;justify-content:center;font-size:12px;cursor:pointer;"><i class="bi bi-x"></i></button>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="at-section">
        <div class="at-section-title">Notes</div>
        <textarea name="notes" class="at-textarea"><?= htmlspecialchars($trip->notes??'') ?></textarea>
    </div>

<?php if ($use_stepper): ?>
    <div class="at-step-actions">
        <button type="button" class="at-btn-cancel" onclick="goStep(2)">Back</button>
        <button type="submit" class="at-btn-save" id="saveBtn">Save Changes</button>
    </div>
</div>

<?php else: ?>
    <div class="at-actions">
        <button type="button" class="tv-btn-delete" onclick="if(confirm('Delete this trip?')) window.location='<?= base_url('trips/delete/'.$trip->id) ?>'">
            <img src="<?= base_url() ?>assets/icons/delete-icon.svg" style="width:16px;height:16px;"> Delete Trip
        </button>
        <button type="submit" class="at-btn-save" id="saveBtn">Save Changes</button>
    </div>
<?php endif; ?>

</form>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
<?php if (empty($trip->banner_photo)): ?>
var heroMap=L.map('atHeroMap',{center:[20,100],zoom:2,zoomControl:false,attributionControl:false,dragging:false,scrollWheelZoom:false,doubleClickZoom:false,touchZoom:false,keyboard:false});
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'',maxZoom:19}).addTo(heroMap);
<?php endif; ?>

<?php if ($use_stepper): ?>
var currentStep=1;
function goStep(n){
    if(currentStep===1&&n>1){var t=document.querySelector('input[name="title"]');if(!t.value.trim()){t.reportValidity();return;}}
    document.querySelectorAll('.at-step').forEach(function(s){s.classList.remove('active');});
    document.querySelector('.at-step[data-step="'+n+'"]').classList.add('active');
    var dots=document.querySelectorAll('#stepDots .at-step-dot');
    dots.forEach(function(d,i){d.classList.remove('active','done');if(i+1===n)d.classList.add('active');else if(i+1<n)d.classList.add('done');});
    currentStep=n;window.scrollTo({top:0,behavior:'smooth'});
}
<?php endif; ?>

/* Flight search — pre-loaded selected IDs */
var selectedFlightIds=[<?= implode(',', array_map(fn($f)=>$f->id, $trip_flights)) ?>];
document.getElementById('flightSearchInput').addEventListener('input',function(){
    var q=this.value.trim();
    if(q.length<1){document.getElementById('flightDropdown').classList.remove('open');return;}
    fetch('<?= base_url('trips/flight_search') ?>?q='+encodeURIComponent(q))
        .then(function(r){return r.json();}).then(function(data){
            var dd=document.getElementById('flightDropdown');dd.innerHTML='';
            data.forEach(function(f){
                if(selectedFlightIds.indexOf(f.id)!==-1)return;
                var item=document.createElement('div');item.className='at-flight-drop-item';
                item.innerHTML='<div class="at-flight-drop-meta">'+f.meta+'</div><div class="at-flight-drop-route">'+f.route+'</div>';
                item.addEventListener('click',function(){addFlight(f);document.getElementById('flightSearchInput').value='';dd.classList.remove('open');});
                dd.appendChild(item);
            });
            dd.classList.toggle('open',data.length>0);
        });
});

function addFlight(f){
    if(selectedFlightIds.indexOf(f.id)!==-1)return;
    selectedFlightIds.push(f.id);
    var row=document.createElement('div');row.className='at-selected-flight';row.id='sfrow_'+f.id;
    row.innerHTML='<div class="at-selected-flight-logo"><img src="<?= base_url() ?>assets/icons/image-1.png" style="width:100%;height:100%;object-fit:contain;padding:4px;"></div>'+
        '<div class="at-selected-flight-info"><div class="at-selected-flight-meta">'+f.meta+'</div><div class="at-selected-flight-route">'+f.route+'</div></div>'+
        '<button type="button" class="at-selected-flight-remove" onclick="removeFlight('+f.id+')"><i class="bi bi-x-lg"></i></button>';
    document.getElementById('selectedFlights').appendChild(row);
    var inp=document.createElement('input');inp.type='hidden';inp.name='flight_ids[]';inp.value=f.id;inp.id='finp_'+f.id;
    document.getElementById('flightIdInputs').appendChild(inp);
}
function removeFlight(id){
    selectedFlightIds.splice(selectedFlightIds.indexOf(id),1);
    var r=document.getElementById('sfrow_'+id);if(r)r.remove();
    var i=document.getElementById('finp_'+id);if(i)i.remove();
}
document.addEventListener('click',function(e){if(!e.target.closest('.at-flight-search'))document.getElementById('flightDropdown').classList.remove('open');});

/* Tags pre-fill */
var tagsList=[];
var tagInput=document.getElementById('tagTextInput');
var tagsWrap=document.getElementById('tagsWrap');
var existingTags=document.getElementById('tagsHidden').value;
if(existingTags){existingTags.split(',').forEach(function(t){if(t.trim())addTag(t.trim());});}
tagInput.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===','){e.preventDefault();var v=this.value.trim().replace(/,/g,'');if(v)addTag(v);this.value='';}});
function addTag(val){if(!val||tagsList.includes(val))return;tagsList.push(val);var chip=document.createElement('span');chip.className='at-tag-chip';chip.innerHTML=val+'<span class="at-tag-x" onclick="removeTag(this,\''+val+'\')">×</span>';tagsWrap.insertBefore(chip,tagInput);document.getElementById('tagsHidden').value=tagsList.join(',');}
function removeTag(el,val){tagsList.splice(tagsList.indexOf(val),1);el.closest('.at-tag-chip').remove();document.getElementById('tagsHidden').value=tagsList.join(',');}

/* Companions */
var companionCount=document.querySelectorAll('#companionsContainer .at-companion-row').length;
function addCompanionRow(){companionCount++;var div=document.createElement('div');div.className='at-companion-row';div.innerHTML='<div class="at-group" style="flex:1;margin-bottom:0;"><label class="at-label" style="font-size:11px;color:var(--sky-blue);">Travel Companion '+companionCount+'</label><input type="text" name="companions[]" class="at-input" placeholder="Firstname Lastname"></div><button type="button" class="at-companion-remove" onclick="removeCompanionRow(this)"><i class="bi bi-dash-lg"></i></button>';document.getElementById('companionsContainer').appendChild(div);}
function removeCompanionRow(btn){btn.closest('.at-companion-row').remove();}

/* Photo */
document.getElementById('bannerInput').addEventListener('change',function(){
    var files=Array.from(this.files);var wrap=document.getElementById('photoPreviewsWrap');
    files.forEach(function(file){var reader=new FileReader();reader.onload=function(e){var div=document.createElement('div');div.style.cssText='position:relative;width:calc(50% - 6px);border-radius:10px;overflow:hidden;';div.innerHTML='<img src="'+e.target.result+'" style="width:100%;height:120px;object-fit:cover;display:block;"><button type="button" onclick="this.closest(\'div\').remove()" style="position:absolute;top:6px;right:6px;width:22px;height:22px;border-radius:50%;background:rgba(0,0,0,.5);border:none;color:white;font-size:12px;cursor:pointer;display:flex;align-items:center;justify-content:center;"><i class="bi bi-x"></i></button>';wrap.appendChild(div);};reader.readAsDataURL(file);});
});

/* Submit */
$('#editTripForm').submit(function(e){
    e.preventDefault();
    var companions=[];document.querySelectorAll('input[name="companions[]"]').forEach(function(inp){if(inp.value.trim())companions.push(inp.value.trim());});
    document.getElementById('companionsHidden').value=companions.join(',');
    var btn=document.getElementById('saveBtn');btn.disabled=true;btn.textContent='Saving...';
    var formData=new FormData(this);
    $.ajax({url:'<?= base_url('trips/update/'.$trip->id) ?>',type:'POST',data:formData,processData:false,contentType:false,dataType:'json',
        success:function(res){if(res.status==='success'){showAlert.success('Trip Updated!','Your trip has been updated.',res.redirect);}else{showAlert.error('Error',res.message||'Something went wrong.');btn.disabled=false;btn.textContent='Save Changes';}},
        error:function(){showAlert.error('Error','Could not save. Please try again.');btn.disabled=false;btn.textContent='Save Changes';}
    });
});
</script>