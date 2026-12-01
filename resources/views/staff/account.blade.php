<x-layouts.staff :title="match($mode){'edit'=>'Edit profile','password'=>'Change password',default=>'My profile'}" :role="$role" :navigation="$navigation">
<div class="staff-profile">
<a class="staff-back" href="{{ route($role.($mode==='view'?'.dashboard':'.profile')) }}"><x-ui.icon name="chevron-left" size="sm"/> {{ $mode==='view'?'Back to overview':'Back to profile' }}</a>
@if(session('staff_saved'))
<x-ui.admin-toast :message="session('staff_saved')"/>
@endif
@if($mode==='view')
<x-ui.card>
<div class="staff-heading"><span class="profile-avatar staff-avatar">{{ mb_strtoupper(mb_substr($account['name'],0,1)) }}</span><div class="staff-grow"><h2>{{ $account['name'] }}</h2><p class="staff-muted">{{ $role==='yard'?'Yard Staff':'Office Staff' }}</p></div><x-ui.button variant="secondary" :href="route($role.'.profile.edit')"><x-slot:icon><x-ui.icon name="pencil" size="sm"/></x-slot:icon> Edit profile</x-ui.button></div>
<hr><h2>Personal information</h2>
<dl class="staff-grid"><div><dt>Full name</dt><dd>{{ $account['name'] }}</dd></div><div><dt>Email address</dt><dd>{{ $account['email'] }}</dd></div><div><dt>Phone number</dt><dd>{{ $account['phone'] ?? 'Not provided' }}</dd></div><div><dt>Assigned location ID</dt><dd>{{ $account['location_id'] ?? 'Not assigned' }}</dd></div><div><dt>Account status</dt><dd>Active</dd></div></dl>
</x-ui.card>
<x-ui.card><div class="staff-heading"><div class="staff-grow"><h2>Account security</h2><p class="staff-muted">Keep your account secure by updating your password.</p></div><x-ui.button variant="outline" :href="route($role.'.password')"><x-slot:icon><x-ui.icon name="key-round" size="sm"/></x-slot:icon> Change password</x-ui.button></div></x-ui.card>
@else
<x-ui.card class="staff-form-card">
<h2>{{ $mode==='edit'?'Personal information':'Password security' }}</h2>
<p class="staff-muted">{{ $mode==='edit'?'Update your name and phone number. Contact an administrator to change your sign-in email or assignment.':'Enter your current password and choose a new password.' }}</p>
@if($errors->any())
<x-ui.alert variant="error" title="Please review your information">Correct the highlighted fields and try again.</x-ui.alert>
@endif
<form id="staff-account-form" method="post" action="{{ route($role.($mode==='edit'?'.profile.update':'.password.update')) }}">
@csrf
@if($mode==='edit')
<x-forms.input label="Full name" name="name" :value="$account['name']" required maxlength="120" autocomplete="name"/>
<x-forms.input label="Phone number" name="phone" type="tel" :value="$account['phone'] ?? ''" maxlength="40" autocomplete="tel"/>
@else
@foreach(['current_password'=>'Current password','password'=>'New password','password_confirmation'=>'Confirm new password'] as $field=>$label)
<div class="ui-field"><label class="ui-label" for="{{ $field }}">{{ $label }}</label><div class="staff-password"><input class="ui-input" id="{{ $field }}" name="{{ $field }}" type="password" required maxlength="{{ $field==='current_password'?200:72 }}" autocomplete="{{ $field==='current_password'?'current-password':'new-password' }}" @if($field!=='current_password') minlength="8" @endif @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror><button type="button" class="ui-button ui-button--secondary" data-password-toggle aria-controls="{{ $field }}" aria-label="Show {{ strtolower($label) }}" aria-pressed="false"><x-ui.icon name="eye" size="sm"/></button></div>@error($field)<p id="{{ $field }}-error" class="ui-field__error" role="alert">{{ $message }}</p>@enderror</div>
@endforeach
<p class="staff-muted">Use at least 8 characters. Your new password must differ from your current password.</p>
@endif
<div class="staff-actions"><x-ui.button variant="secondary" :href="route($role.'.profile')">Cancel</x-ui.button><x-ui.button type="submit">{{ $mode==='edit'?'Save changes':'Update password' }}</x-ui.button></div>
</form>
</x-ui.card>
<dialog id="staff-leave" class="ui-dialog" aria-labelledby="staff-leave-title"><h2 id="staff-leave-title">Unsaved changes</h2><p>Your changes have not been saved. Discard them and leave?</p><div class="staff-actions"><button type="button" class="ui-button ui-button--secondary" data-stay autofocus>Keep editing</button><button type="button" class="ui-button ui-button--danger" data-leave>Discard &amp; leave</button></div></dialog>
<script>
(()=>{const form=document.getElementById('staff-account-form'),dialog=document.getElementById('staff-leave');let submitting=false,destination=null;const snapshot=()=>JSON.stringify([...new FormData(form)]);const initial=snapshot();const dirty=()=>!submitting&&snapshot()!==initial;window.addEventListener('beforeunload',e=>{if(dirty()){e.preventDefault();e.returnValue='';}});form.addEventListener('submit',()=>{submitting=true;form.querySelector('[type=submit]').disabled=true;});window.addEventListener('pageshow',()=>{submitting=false;form.querySelector('[type=submit]').disabled=false;});document.addEventListener('click',e=>{const a=e.target.closest('a[href]');if(!a||!dirty()||e.defaultPrevented||e.button!==0||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey||a.target||a.download)return;const url=new URL(a.href,location.href);if(url.href===location.href)return;e.preventDefault();destination=()=>location.assign(url.href);if(!dialog.open)dialog.showModal();},true);document.addEventListener('submit',e=>{if(e.target===form||!dirty()||!e.target.closest('.yard-unified-account'))return;e.preventDefault();const target=e.target;destination=()=>target.requestSubmit();if(!dialog.open)dialog.showModal();},true);dialog.querySelector('[data-stay]').onclick=()=>dialog.close();dialog.querySelector('[data-leave]').onclick=()=>{submitting=true;dialog.close();destination?.();};form.querySelectorAll('[data-password-toggle]').forEach(b=>b.onclick=()=>{const input=document.getElementById(b.getAttribute('aria-controls'));const show=input.type==='password';input.type=show?'text':'password';b.setAttribute('aria-pressed',String(show));b.setAttribute('aria-label',`${show?'Hide':'Show'} ${input.labels[0].textContent.toLowerCase()}`);});})();
</script>
@endif
</div>
<style>
.staff-profile{display:grid;gap:var(--spacing-4);min-width:0}.staff-profile h2{font-size:var(--text-xl);font-weight:var(--font-weight-semibold);margin:0}.staff-back{display:flex;align-items:center;gap:var(--spacing-2);color:var(--action);font-weight:var(--font-weight-semibold);width:fit-content}.staff-heading{display:flex;align-items:center;gap:var(--spacing-4);flex-wrap:wrap}.staff-grow{flex:1;min-width:0}.staff-avatar{width:var(--dimension-56);height:var(--dimension-56)}.staff-muted,.staff-grid dt{color:var(--foreground-muted)}.staff-profile hr{border:0;border-top:var(--dimension-1) solid var(--border);margin-block:var(--spacing-4)}.staff-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-4);margin-top:var(--spacing-4)}.staff-grid dd{margin:var(--spacing-2) 0 0;overflow-wrap:anywhere}.staff-form-card{width:100%;max-width:var(--dimension-560)}#staff-account-form{display:grid;gap:var(--spacing-4);margin-top:var(--spacing-4)}.staff-password{display:flex;gap:var(--spacing-2);align-items:center}.staff-password input{flex:1;min-width:0}.staff-actions{display:flex;justify-content:flex-end;gap:var(--spacing-2);flex-wrap:wrap;margin-top:var(--spacing-4)}#staff-leave{position:fixed;inset:0;margin:auto;width:min(calc(100% - var(--spacing-8)),var(--dimension-560));max-height:85vh;overflow:auto}#staff-leave:not([open]){display:none}@media(max-width:767px){.staff-grid{grid-template-columns:1fr}.staff-heading>.ui-button{margin-inline-start:auto}.staff-actions>.ui-button{flex:1}}
</style>
</x-layouts.staff>
