@props(['success'=>null,'error'=>null,'notice'=>null])
@php($message=$error?:($success?:$notice))
@if($message)<dialog class="office-feedback-dialog office-feedback-dialog--{{ $error?'error':($success?'success':'info') }}" aria-labelledby="office-feedback-title" aria-describedby="office-feedback-description" data-office-feedback>
  <div class="office-feedback-dialog__icon" aria-hidden="true"><x-ui.icon :name="$error?'circle-alert':($success?'circle-check':'info')" size="lg"/></div>
  <h2 id="office-feedback-title">{{ $error?'Action not completed':($success?'Update saved':'No changes made') }}</h2>
  <p id="office-feedback-description" role="status" aria-live="polite">{{ $message }}</p>
  @if($error)<p>Your saved review details remain available. Refresh the record before trying again.</p>@endif
  <button class="ui-button ui-button--primary" type="button" data-office-feedback-close>Close</button>
</dialog><script>(()=>{const d=document.querySelector('[data-office-feedback]:not([data-ready])');if(!d)return;d.dataset.ready='1';d.showModal();d.querySelector('[data-office-feedback-close]')?.focus();d.querySelector('[data-office-feedback-close]')?.addEventListener('click',()=>d.close());d.addEventListener('close',()=>{const h=document.querySelector('.office-pages h1');if(h){h.tabIndex=-1;h.focus({preventScroll:true})}})})();</script>@endif
