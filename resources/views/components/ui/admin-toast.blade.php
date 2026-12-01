@props(['message','variant'=>'success'])
<div class="admin-toast" data-admin-toast data-variant="{{ $variant }}">
 <div role="{{ $variant==='error'?'alert':'status' }}" class="admin-toast-message"><x-ui.icon :name="$variant==='error'?'circle-alert':'circle-check'" size="md"/><span>{{ $message }}</span></div>
 <button type="button" aria-label="Close notification" data-toast-close><span aria-hidden="true">×</span></button>
</div>
<style>
.admin-toast{position:fixed;inset-block-start:var(--spacing-16);inset-inline-end:var(--spacing-4);z-index:100;display:flex;align-items:center;gap:var(--spacing-3);padding:var(--spacing-3);max-width:min(var(--dimension-560),calc(100% - var(--spacing-8)));background:var(--surface);color:var(--foreground);border:var(--dimension-1) solid var(--border);border-inline-start:var(--dimension-3) solid var(--success);border-radius:var(--radius-md);box-shadow:var(--shadow-md)}
.admin-toast[hidden]{display:none}.admin-toast[data-variant=error]{border-inline-start-color:var(--error)}.admin-toast-message{display:flex;align-items:center;gap:var(--spacing-2);overflow-wrap:anywhere}.admin-toast-message svg{color:var(--success);flex-shrink:0}.admin-toast[data-variant=error] svg{color:var(--error)}.admin-toast button{flex-shrink:0;min-width:var(--layout-touch-target);min-height:var(--layout-touch-target);background:transparent;color:var(--foreground);border:0;border-radius:var(--radius-md);font-size:var(--text-2xl);cursor:pointer}.admin-toast button:focus-visible{outline:var(--dimension-2) solid var(--focus)}
@media(max-width:767px){.admin-toast{inset-block-start:auto;inset-block-end:calc(var(--spacing-4) + env(safe-area-inset-bottom));inset-inline:var(--spacing-4);max-width:none}}
</style>
<script>
(()=>{const toast=document.querySelector('[data-admin-toast]:not([data-toast-ready])');if(!toast)return;toast.dataset.toastReady='true';let timer;const stop=()=>clearTimeout(timer);const close=()=>{stop();const focused=toast.contains(document.activeElement);toast.hidden=true;if(focused)document.querySelector('[data-detail-back]')?.focus();};const start=()=>{stop();if(toast.dataset.variant==='success'&&!toast.matches(':hover,:focus-within'))timer=setTimeout(close,6000);};toast.querySelector('[data-toast-close]').addEventListener('click',close);toast.addEventListener('mouseenter',stop);toast.addEventListener('mouseleave',start);toast.addEventListener('focusin',stop);toast.addEventListener('focusout',()=>setTimeout(start,0));start();})();
</script>
