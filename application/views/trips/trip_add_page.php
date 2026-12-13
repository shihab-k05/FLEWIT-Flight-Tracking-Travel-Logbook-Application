<?php $use_stepper = isset($use_stepper) ? $use_stepper : false; ?>
<link rel="stylesheet" href="<?= base_url() ?>assets/css/trips.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<!-- TOP BAR -->
<div style="margin-top:24px; margin-bottom:24px;">
    <a href="<?= base_url('trips') ?>" class="at-back">
        <img src="<?= base_url() ?>assets/icons/back-icon.svg" style="width:20px;height:20px;"> Add Trip
    </a>
</div>

<!-- HERO MAP -->
<div class="at-hero" id="atHero">
    <div id="atHeroMap" style="width:100%;height:100%;position:absolute;inset:0;z-index:0;"></div>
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

<form id="addTripForm" enctype="multipart/form-data">

<?php if ($use_stepper): ?>
<!-- STEP 1 — Trip Info -->
<div class="at-step active" data-step="1">
    <div class="at-step-header">
        <div><div class="at-step-title">Trip Info</div><div class="at-step-sub">Name your trip and describe it</div></div>
        <div class="at-progress-ring">
            <svg width="52" height="52" viewBox="0 0 52 52"><circle class="at-progress-ring-bg" cx="26" cy="26" r="22"/><circle class="at-progress-ring-fg" cx="26" cy="26" r="22" stroke-dasharray="138.2" stroke-dashoffset="92.13"/></svg>
            <div class="at-progress-label">1/3</div>
        </div>
    </div>
<?php endif; ?>

    <!-- TRIP DETAILS -->
    <div class="at-section">
        <div class="at-section-title">Trip Details</div>
        <div class="at-group">
            <label class="at-label">Trip Title <span class="req">*</span></label>
            <input type="text" name="title" class="at-input" placeholder="Summer in Tokyo" required>
        </div>
        <div class="at-group">
            <label class="at-label">Trip Description</label>
            <textarea name="description" class="at-textarea" placeholder="Describe your trip..."></textarea>
        </div>
        <div class="at-row">
            <div class="at-group">
                <label class="at-label">Start Date</label>
                <input type="date" name="start_date" class="at-input">
            </div>
            <div class="at-group">
                <label class="at-label">End Date</label>
                <input type="date" name="end_date" class="at-input">
            </div>
        </div>
    </div>

    <!-- BANNER AD -->
    <div class="tr-banner-ad tr-banner-ad-list" style="margin-bottom:28px;">Banner Ad</div>

<?php if ($use_stepper): ?>
    <div class="at-step-actions">
        <a href="<?= base_url('trips') ?>" class="at-btn-cancel">Cancel-</a>
        <button type="button" class="at-btn-save" onclick="goStep(2)">Next</button>
    </div>
</div>

<!-- STEP 2 — Flights & People -->
<div class="at-step" data-step="2">
    <div class="at-step-header">
        <div><div class="at-step-title">Flights & People</div><div class="at-step-sub">Add flights and companions</div></div>
        <div class="at-progress-ring">
            <svg width="52" height="52" viewBox="0 0 52 52"><circle class="at-progress-ring-bg" cx="26" cy="26" r="22"/><circle class="at-progress-ring-fg" cx="26" cy="26" r="22" stroke-dasharray="138.2" stroke-dashoffset="46.07"/></svg>
            <div class="at-progress-label">2/3</div>
        </div>
    </div>
<?php endif; ?>

    <!-- INCLUDE FLIGHTS -->
    <div class="at-section">
        <div class="at-section-title">Include Flights in this Trip</div>
        <div class="at-flight-search">
            <i class="bi bi-search at-flight-search-icon"></i>
            <input type="text" id="flightSearchInput" class="at-input at-flight-input" placeholder="Search flights...">
            <div class="at-flight-dropdown" id="flightDropdown"></div>
        </div>
        <div class="at-selected-flights" id="selectedFlights"></div>
        <!-- Hidden inputs for selected flight IDs -->
        <div id="flightIdInputs"></div>
    </div>

    <!-- BANNER AD -->
    <div class="tr-banner-ad tr-banner-ad-list" style="margin-bottom:28px;">Banner Ad</div>

    <!-- TRAVEL COMPANIONS -->
    <div class="at-section">
        <div class="at-section-title">Travel Companions</div>
        <div id="companionsContainer">
            <div class="at-companion-row">
                <div class="at-group" style="flex:1;margin-bottom:0;">
                    <label class="at-label" style="font-size:11px;color:var(--sky-blue);">Travel Companion 1</label>
                    <input type="text" name="companions[]" class="at-input" placeholder="Firstname Lastname">
                </div>
                <button type="button" class="at-companion-remove" onclick="removeCompanionRow(this)"><i class="bi bi-dash-lg"></i></button>
            </div>
        </div>
        <input type="hidden" name="companions" id="companionsHidden">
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

<!-- STEP 3 — Memories -->
<div class="at-step" data-step="3">
    <div class="at-step-header">
        <div><div class="at-step-title">Memories</div><div class="at-step-sub">Tags, photos and notes</div></div>
        <div class="at-progress-ring">
            <svg width="52" height="52" viewBox="0 0 52 52"><circle class="at-progress-ring-bg" cx="26" cy="26" r="22"/><circle class="at-progress-ring-fg" cx="26" cy="26" r="22" stroke-dasharray="138.2" stroke-dashoffset="0"/></svg>
            <div class="at-progress-label">3/3</div>
        </div>
    </div>
<?php endif; ?>

    <!-- TAGS -->
    <div class="at-section">
        <div class="at-section-title">Tags</div>
        <div class="at-tags-wrap" id="tagsWrap" onclick="document.getElementById('tagTextInput').focus()">
            <input type="text" id="tagTextInput" class="at-tag-input" placeholder="Type a tag, separate by comma..">
        </div>
        <input type="hidden" name="tags" id="tagsHidden">
    </div>

    <!-- BANNER AD -->
    <div class="tr-banner-ad tr-banner-ad-list" style="margin-bottom:28px;">Banner Ad</div>

    <!-- ADD PHOTOS -->
    <div class="at-section">
        <div class="at-section-title">Add Photos</div>
        <div class="at-photo-zone">
            <input type="file" name="banner_photo" id="bannerInput" accept=".jpg,.jpeg,.png,.webp">
            <div class="at-photo-icon"><img src="<?= base_url() ?>assets/icons/icon-ionicons-filled-airplane-1.svg" style="width:48px;height:48px;"></div>
            <div class="at-photo-title">Upload photos or Take a Photo</div>
            <div class="at-photo-sub">JPG, JPEG, PNG and WEBP &middot; Max 4 MB</div>
        </div>
        <div id="photoPreviewsWrap" style="display:flex;gap:12px;margin-top:12px;flex-wrap:wrap;"></div>
    </div>

    <!-- NOTES -->
    <div class="at-section">
        <div class="at-section-title">Notes</div>
        <textarea name="notes" class="at-textarea" placeholder="Add any notes about this trip..."></textarea>
    </div>

<?php if ($use_stepper): ?>
    <div class="at-step-actions">
        <button type="button" class="at-btn-cancel" onclick="goStep(2)">Back</button>
        <button type="submit" class="at-btn-save" id="saveBtn">Save</button>
    </div>
</div>

<?php else: ?>
    <div class="at-actions">
        <a href="<?= base_url('trips') ?>" class="at-btn-cancel">Cancel</a>
        <button type="submit" class="at-btn-save" id="saveBtn">Save</button>
    </div>
<?php endif; ?>

</form>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
/* Hero map */
var heroMap=L.map('atHeroMap',{center:[20,100],zoom:2,zoomControl:false,attributionControl:false,dragging:false,scrollWheelZoom:false,doubleClickZoom:false,touchZoom:false,keyboard:false});
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'',maxZoom:19}).addTo(heroMap);

<?php if ($use_stepper): ?>
var currentStep=1;
function goStep(n){
    if(currentStep===1&&n>1){
        var t=document.querySelector('input[name="title"]');
        if(!t.value.trim()){t.reportValidity();return;}
    }
    document.querySelectorAll('.at-step').forEach(function(s){s.classList.remove('active');});
    document.querySelector('.at-step[data-step="'+n+'"]').classList.add('active');
    var dots=document.querySelectorAll('#stepDots .at-step-dot');
    dots.forEach(function(d,i){d.classList.remove('active','done');if(i+1===n)d.classList.add('active');else if(i+1<n)d.classList.add('done');});
    currentStep=n;
    window.scrollTo({top:0,behavior:'smooth'});
}
<?php endif; ?>

/* Flight search */
var selectedFlightIds=[];
document.getElementById('flightSearchInput').addEventListener('input',function(){
    var q=this.value.trim();
    if(q.length<1){document.getElementById('flightDropdown').classList.remove('open');return;}
    fetch('<?= base_url('trips/flight_search') ?>?q='+encodeURIComponent(q))
        .then(function(r){return r.json();}).then(function(data){
            var dd=document.getElementById('flightDropdown');
            dd.innerHTML='';
            data.forEach(function(f){
                if(selectedFlightIds.indexOf(f.id)!==-1)return;
                var item=document.createElement('div');
                item.className='at-flight-drop-item';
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
    // Visible row
    var row=document.createElement('div');row.className='at-selected-flight';row.id='sfrow_'+f.id;
    row.innerHTML='<div class="at-selected-flight-logo"><img src="<?= base_url() ?>assets/icons/image-1.png" style="width:100%;height:100%;object-fit:contain;padding:4px;"></div>'+
        '<div class="at-selected-flight-info"><div class="at-selected-flight-meta">'+f.meta+'</div><div class="at-selected-flight-route">'+f.route+'</div></div>'+
        '<button type="button" class="at-selected-flight-remove" onclick="removeFlight('+f.id+')"><i class="bi bi-x-lg"></i></button>';
    document.getElementById('selectedFlights').appendChild(row);
    // Hidden input
    var inp=document.createElement('input');inp.type='hidden';inp.name='flight_ids[]';inp.value=f.id;inp.id='finp_'+f.id;
    document.getElementById('flightIdInputs').appendChild(inp);
}

function removeFlight(id){
    selectedFlightIds.splice(selectedFlightIds.indexOf(id),1);
    var r=document.getElementById('sfrow_'+id);if(r)r.remove();
    var i=document.getElementById('finp_'+id);if(i)i.remove();
}

document.addEventListener('click',function(e){if(!e.target.closest('.at-flight-search'))document.getElementById('flightDropdown').classList.remove('open');});

/* Tags */
var tagsList=[];
var tagInput=document.getElementById('tagTextInput');
var tagsWrap=document.getElementById('tagsWrap');
tagInput.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===','){e.preventDefault();var v=this.value.trim().replace(/,/g,'');if(v)addTag(v);this.value='';}});
function addTag(val){if(!val||tagsList.includes(val))return;tagsList.push(val);var chip=document.createElement('span');chip.className='at-tag-chip';chip.innerHTML=val+'<span class="at-tag-x" onclick="removeTag(this,\''+val+'\')">×</span>';tagsWrap.insertBefore(chip,tagInput);document.getElementById('tagsHidden').value=tagsList.join(',');}
function removeTag(el,val){tagsList.splice(tagsList.indexOf(val),1);el.closest('.at-tag-chip').remove();document.getElementById('tagsHidden').value=tagsList.join(',');}

/* Companions */
var companionCount=1;
function addCompanionRow(){companionCount++;var div=document.createElement('div');div.className='at-companion-row';div.innerHTML='<div class="at-group" style="flex:1;margin-bottom:0;"><label class="at-label" style="font-size:11px;color:var(--sky-blue);">Travel Companion '+companionCount+'</label><input type="text" name="companions[]" class="at-input" placeholder="Firstname Lastname"></div><button type="button" class="at-companion-remove" onclick="removeCompanionRow(this)"><i class="bi bi-dash-lg"></i></button>';document.getElementById('companionsContainer').appendChild(div);}
function removeCompanionRow(btn){btn.closest('.at-companion-row').remove();}

/* Photo */
document.getElementById('bannerInput').addEventListener('change',function(){
    var files=Array.from(this.files);var wrap=document.getElementById('photoPreviewsWrap');
    files.forEach(function(file){var reader=new FileReader();reader.onload=function(e){var div=document.createElement('div');div.style.cssText='position:relative;width:calc(50% - 6px);border-radius:10px;overflow:hidden;background:var(--blue-10);';div.innerHTML='<img src="'+e.target.result+'" style="width:100%;height:120px;object-fit:cover;display:block;"><button type="button" onclick="this.closest(\'div\').remove()" style="position:absolute;top:6px;right:6px;width:22px;height:22px;border-radius:50%;background:rgba(0,0,0,.5);border:none;color:white;display:flex;align-items:center;justify-content:center;font-size:12px;cursor:pointer;"><i class="bi bi-x"></i></button>';wrap.appendChild(div);};reader.readAsDataURL(file);});
});

/* Submit */
$('#addTripForm').submit(function(e){
    e.preventDefault();
    var companions=[];document.querySelectorAll('input[name="companions[]"]').forEach(function(inp){if(inp.value.trim())companions.push(inp.value.trim());});
    document.getElementById('companionsHidden').value=companions.join(',');
    var btn=document.getElementById('saveBtn');btn.disabled=true;btn.textContent='Saving...';
    var formData=new FormData(this);
    $.ajax({url:'<?= base_url('trips/store') ?>',type:'POST',data:formData,processData:false,contentType:false,dataType:'json',
        success:function(res){if(res.status==='success'){showAlert.success('Trip Added!','Your trip has been saved.',res.redirect);}else{showAlert.error('Error',res.message||'Something went wrong.');btn.disabled=false;btn.textContent='Save';}},
        error:function(){showAlert.error('Error','Could not save. Please try again.');btn.disabled=false;btn.textContent='Save';}
    });
});
</script>