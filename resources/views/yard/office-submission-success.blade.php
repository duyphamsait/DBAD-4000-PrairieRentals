<dialog id="yard-office-success" class="yard-office-success" aria-labelledby="yard-office-success-title" aria-describedby="yard-office-success-description yard-office-success-next">
  <div class="yard-office-success-content">
    <div class="yard-office-success-icon" aria-hidden="true"><x-ui.icon name="circle-check" size="lg"/></div>
    <h2 id="yard-office-success-title">Report submitted successfully</h2>
    <p id="yard-office-success-description">The inspection report has been sent to Office Staff for review.</p>
    <span class="yr-badge yr-warning"><x-ui.icon name="clock-3" size="sm"/> Pending decision</span>
    <p id="yard-office-success-next">No further action is required from Yard Staff.</p>
    <a autofocus class="ui-button ui-button--primary" href="{{ route('yard.queue') }}">Back to return queue</a>
  </div>
</dialog>
<style>
#yard-office-success{position:fixed;inset:0;margin:auto;box-sizing:border-box;width:min(440px,calc(100% - 32px));max-height:calc(100dvh - 32px);overflow:auto;padding:0;border:1px solid var(--border);border-radius:16px;background:var(--surface);color:var(--foreground);font:inherit;box-shadow:0 20px 60px #0004}
#yard-office-success:not([open]){display:none}
#yard-office-success::backdrop{background:rgba(0,0,0,.55)}
.yard-office-success-content{display:flex;flex-direction:column;align-items:center;text-align:center;gap:16px;padding:28px}
.yard-office-success-content h2{font-size:22px;line-height:1.3;font-weight:700;margin:0;color:var(--foreground)}
.yard-office-success-content p{font-size:14px;line-height:1.5;color:var(--foreground-muted);margin:0}
.yard-office-success-icon{display:grid;place-items:center;width:64px;height:64px;border-radius:50%;color:var(--success);background:var(--surface-muted)}
.yard-office-success-icon svg{width:36px;height:36px}
.yard-office-success-content>.ui-button{width:100%;min-height:48px;white-space:normal;margin-top:4px}
@media(max-width:480px){.yard-office-success-content{padding:20px;gap:14px}.yard-office-success-content h2{font-size:20px}}
</style>
<script>
(()=>{const dialog=document.getElementById('yard-office-success');if(!dialog)return;dialog.addEventListener('cancel',event=>{event.preventDefault();location.assign(dialog.querySelector('a').href);});if(typeof dialog.showModal==='function'){dialog.showModal();dialog.querySelector('a').focus({preventScroll:true});}else{dialog.setAttribute('open','');}})();
</script>
