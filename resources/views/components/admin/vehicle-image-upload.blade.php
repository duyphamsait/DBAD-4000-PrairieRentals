@props(['vehicleId'=>null,'name'=>'','category'=>''])
@php($current = $vehicleId !== null ? app(\App\Services\VehicleImageCatalog::class)->find($vehicleId,$name,$category) : null)
<fieldset class="account-form-group av-image-upload" data-image-upload>
<legend>Vehicle image</legend>
<p class="av-image-help">Image displayed in the vehicle catalog.</p>
<div class="av-image-box">
<div data-image-current @if(!$current) hidden @endif>
@if($current)<x-domain.vehicle-image :vehicle-id="$vehicleId" :name="$name" :category="$category" size="lg" :show-caption="false"/>@endif
</div>
<img data-image-preview hidden alt="Selected vehicle image preview">
<div class="av-image-empty" data-image-empty @if($current) hidden @endif><x-ui.icon name="car-front" size="lg"/><span>No image selected</span></div>
<div class="av-image-controls">
<label for="vehicle-image-file" class="av-image-label">{{ $current ? 'Replace image' : 'Upload image' }}</label>
<input id="vehicle-image-file" type="file" name="vehicle_image" accept="image/jpeg,image/png,image/webp" aria-describedby="vehicle-image-help">
@if($current)<label class="av-image-remove"><input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Remove current image</label>@endif
<button type="button" class="ui-button ui-button--outline" data-image-reset hidden>Undo image changes</button>
</div>
<p id="vehicle-image-help" class="av-image-help">JPG, PNG or WebP · Maximum 5 MB. Changes apply when you save.</p>
<p data-image-message role="status" class="av-image-help"></p>
@error('vehicle_image')<p role="alert">{{ $message }}</p>@enderror
</div></fieldset>
<script>
(()=>{const root=document.querySelector('[data-image-upload]');if(!root)return;const f=root.querySelector('input[type=file]'),r=root.querySelector('[name=remove_image]'),p=root.querySelector('[data-image-preview]'),c=root.querySelector('[data-image-current]'),e=root.querySelector('[data-image-empty]'),u=root.querySelector('[data-image-reset]'),m=root.querySelector('[data-image-message]');const hasCurrent=!!c.querySelector('img');let url;function render(){if(url){URL.revokeObjectURL(url);url=null;}const file=f.files[0];const removed=!!r?.checked;p.hidden=!file;c.hidden=!!file||removed||!hasCurrent;e.hidden=!!file||(!removed&&hasCurrent);u.hidden=!file&&!removed;if(file){url=URL.createObjectURL(file);p.src=url;}else p.removeAttribute('src');m.textContent=file?'New image selected. Save to apply.':removed?'Image will be removed when you save.':'';}f.addEventListener('change',()=>{if(f.files.length&&r)r.checked=false;render();});r?.addEventListener('change',()=>{if(r.checked)f.value='';render();});u.addEventListener('click',()=>{f.value='';if(r)r.checked=false;render();f.focus();});render();})();
</script>
<style>
.av-image-upload [hidden]{display:none!important}.av-image-upload .av-image-box{display:grid;gap:var(--spacing-3);padding:var(--spacing-4);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);min-width:0}.av-image-upload .av-image-help{margin:0;color:var(--foreground-muted);font-size:var(--text-sm);overflow-wrap:anywhere}.av-image-upload> .av-image-help{margin-bottom:var(--spacing-3)}.av-image-upload :is(figure,[data-image-preview]){margin:0;width:100%;max-width:24rem;aspect-ratio:16/9;border-radius:var(--radius-md);overflow:hidden;object-fit:contain}.av-image-upload figure img{width:100%;height:100%;object-fit:contain}.av-image-upload .av-image-empty{display:grid;place-items:center;gap:var(--spacing-2);padding:var(--spacing-6);color:var(--foreground-muted)}.av-image-upload .av-image-controls{display:grid;gap:var(--spacing-2);min-width:0;justify-items:start}.av-image-upload input[type=file]{width:100%;max-width:100%;min-width:0;box-sizing:border-box;font-size:var(--text-sm)}.av-image-upload .av-image-remove{display:flex;align-items:center;gap:var(--spacing-2);min-height:var(--layout-touch-target);font-size:var(--text-sm)}.av-image-upload .av-image-remove input{width:auto;min-height:0;flex:none}.av-image-upload [data-image-message]:empty{display:none}
</style>
