@props(['formId','title'=>'Unsaved changes','message'=>'Your changes have not been saved.'])
<style>
#unsaved-guard { position:fixed; inset:0; margin:auto; width:min(calc(100% - var(--spacing-8)),var(--dimension-560)); max-height:85vh; overflow:auto; }
#unsaved-guard:not([open]) { display:none; }
#unsaved-guard .ui-dialog__header h3 { font-weight:700; }
#unsaved-guard [data-error]:not([hidden]) { margin-top:var(--spacing-3); }
</style>
<dialog id="unsaved-guard" class="ui-dialog" aria-labelledby="unsaved-title" aria-describedby="unsaved-message" data-form-id="{{ $formId }}">
 <div class="ui-dialog__header"><h3 id="unsaved-title">{{ $title }}</h3><button type="button" class="ui-dialog__close" data-cancel aria-label="Close"><x-ui.icon name="x"/></button></div>
 <p id="unsaved-message">{{ $message }}</p><p role="alert" data-error hidden></p>
 <div class="ui-dialog__actions" style="flex-wrap:wrap">
 <button type="button" class="ui-button ui-button--secondary" data-cancel autofocus>Cancel</button>
 <button type="button" class="ui-button ui-button--danger" data-discard>Discard &amp; leave</button>
 <button type="button" class="ui-button ui-button--primary" data-save>Save &amp; leave</button>
 </div>
</dialog>
<script>
(()=>{
 const dialog=document.getElementById('unsaved-guard'), form=document.getElementById(dialog.dataset.formId);
 if(!form)return;
 let dirty=true,busy=false,destination=null;
 const error=dialog.querySelector('[data-error]');
 const buttons=[...dialog.querySelectorAll('button')];
 const unload=e=>{if(dirty){e.preventDefault();e.returnValue='';}};
 window.addEventListener('beforeunload',unload);
 const leave=()=>{dirty=false;const target=destination;dialog.close();if(target)window.location.assign(target);};
 document.addEventListener('click',e=>{
  const a=e.target.closest?.('a[href]');
  if(!dirty||!a||e.defaultPrevented||e.button!==0||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey||a.download||a.hasAttribute('download')||(a.target&&a.target!=='_self'))return;
  const url=new URL(a.href,location.href);
  if(!['http:','https:'].includes(url.protocol)||url.href===location.href|| (url.pathname===location.pathname&&url.search===location.search&&url.hash)|| (url.origin===location.origin&&url.pathname===location.pathname&&url.searchParams.get('mode')==='csv'))return;
  e.preventDefault();e.stopImmediatePropagation();if(busy||dialog.open)return;
  destination=url.href;error.hidden=true;dialog.showModal();
 },true);
 dialog.querySelectorAll('[data-cancel]').forEach(b=>b.addEventListener('click',()=>{if(!busy)dialog.close();}));
 dialog.addEventListener('cancel',e=>{if(busy)e.preventDefault();});
 dialog.querySelector('[data-discard]').addEventListener('click',leave);
 async function save(next){
  if(busy)return;busy=true;buttons.forEach(b=>b.disabled=true);error.hidden=true;
  const submit=form.querySelector('button');const saveButton=dialog.querySelector('[data-save]');const original=saveButton.textContent;const originalSubmit=submit?.textContent;saveButton.textContent='Saving…';if(submit){submit.disabled=true;submit.textContent='Saving…';}
  try{
   const response=await fetch(form.getAttribute('action')||window.location.href,{method:'POST',body:new FormData(form),headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'},credentials:'same-origin'});
   if(!response.ok||(await response.json()).saved!==true)throw Error('Save failed (HTTP '+response.status+')');
   dirty=false;const status=document.getElementById('rc-save-status');if(status)status.textContent='Saved';
   if(next)leave();else {const url=new URL(location.href);url.search='?mode=history';location.assign(url.href);}
  }catch(e){error.textContent='Unable to save the report. Please try again.';console.error('Report save failed',e);error.hidden=false;if(!dialog.open){const alert=document.createElement('p');alert.setAttribute('role','alert');alert.textContent=error.textContent;form.append(alert);}}
  finally{busy=false;buttons.forEach(b=>b.disabled=false);saveButton.textContent=original;if(submit){submit.disabled=false;submit.textContent=originalSubmit;}}
 }
 dialog.querySelector('[data-save]').addEventListener('click',()=>save(true));
 form.addEventListener('submit',e=>{e.preventDefault();save(false);});
})();
</script>
