<x-layouts.staff :title="$title" role="admin" :navigation="$navigation"><div class="admin-page account-form-page"><a class="text-link" href="{{ route('admin.'.$section.'.index') }}">← Back to {{ $section }}</a>
<p class="account-form-note">Changes apply to isolated demo records only.</p>
@if($errors->any())<x-ui.alert variant="error" title="Check the form">{{ $errors->first() }}</x-ui.alert>@endif
<div class="admin-form-layout"><x-ui.card class="account-form-panel"><form class="admin-form" method="post" enctype="multipart/form-data" action="{{ $id===null?route('admin.'.$section.'.store'):route('admin.'.$section.'.update',$id) }}">@csrf @if($id!==null)@method('PUT')@endif
@if($section==='accounts')
<fieldset class="account-form-group"><legend>Account information</legend><div class="account-form-grid">
<x-forms.input name="name" label="Name" :value="old('name',$record['name']??'')" required /><x-forms.input name="email" label="Email" type="email" :value="old('email',$record['email']??'')" :readonly="$id!==null" required />
</div></fieldset>
<fieldset class="account-form-group"><legend>Access and assignment</legend><div class="account-form-grid"><label>Role<select name="role" data-help-role required>@foreach($roles as $role)<option value="{{ $role }}" @selected(old('role',$record['role']??'client')===$role)>{{ ucwords(str_replace('_',' ',$role)) }}</option>@endforeach</select></label>
<label>Account status<select name="active"><option value="1" @selected(old('active',($record['active']??true)?'1':'0')==='1')>Active</option><option value="0" @selected(old('active',($record['active']??true)?'1':'0')==='0')>Inactive</option></select></label>
<label>Assigned location<select name="location_id"><option value="">Not assigned</option>@foreach($locations as $location)<option value="{{ $location['id'] }}" @selected((string)old('location_id',$record['location_id']??'')===(string)$location['id'])>{{ $location['name'] }}</option>@endforeach</select></label>
</div></fieldset>
<fieldset class="account-form-group"><legend>Security</legend><div class="account-form-grid"><x-forms.input name="password" label="{{ $id===null?'Temporary password':'New password (leave blank to keep current)' }}" type="password" :required="$id===null" autocomplete="new-password" help="Use at least 8 characters." />
</div></fieldset>
@elseif($section==='vehicles')
<x-forms.input name="manufacturer" label="Make" :value="old('manufacturer',$record['manufacturer']??'')" required /><x-forms.input name="model" label="Model" :value="old('model',$record['model']??'')" required /><x-forms.input name="year" label="Year" type="number" :value="old('year',$record['year']??now()->year)" required />
<x-forms.input name="vin" label="VIN / vehicle identifier" :value="old('vin',$record['vin']??'')" /><x-forms.input name="license_plate" label="Licence plate" :value="old('license_plate',$record['license_plate']??'')" />
<label>Category<select name="category" required>@foreach($categories as $category)<option value="{{ $category }}" @selected(old('category',$record['category']??'')===$category)>{{ $category }}</option>@endforeach</select></label>
<label>Location<select name="location_id" required>@foreach($locations as $location)<option value="{{ $location['id'] }}" @selected((string)old('location_id',$record['location_id']??'')===(string)$location['id'])>{{ $location['name'] }}</option>@endforeach</select></label>
<x-forms.input name="transmission" label="Transmission" :value="old('transmission',$record['transmission']??'')" /><x-forms.input name="fuel_type" label="Fuel type" :value="old('fuel_type',$record['fuel_type']??'')" /><x-forms.input name="seats" label="Seating capacity" type="number" :value="old('seats',$record['seats']??'')" /><x-forms.input name="mileage" label="Mileage (km)" type="number" :value="old('mileage',$record['mileage']??'')" />
<x-forms.input name="rate" label="Daily rate (CAD)" type="number" step="0.01" :value="old('rate',$record['rate']??'')" required /><x-forms.input name="condition" label="Vehicle condition" :value="old('condition',$record['condition']??'')" />
<label class="admin-form__wide">Features (comma separated)<textarea name="features" rows="3">{{ old('features',implode(', ',$record['features']??[])) }}</textarea></label><x-admin.vehicle-image-upload :vehicle-id="$id" :name="$record['name']??''" :category="$record['category']??''"/>
@elseif($section==='categories')
<x-forms.input name="name" label="Category name" :value="old('name',$record['name']??'')" :readonly="$id!==null" required /><label class="admin-form__wide">Description<textarea name="description" rows="3">{{ old('description',$record['description']??'') }}</textarea></label>
@else
<x-forms.input name="name" label="Location name" :value="old('name',$record['name']??'')" required /><x-forms.input name="city" label="City" :value="old('city',$record['city']??'')" required /><x-forms.input name="province" label="Province" :value="old('province',$record['province']??'')" required /><x-forms.input name="address" label="Address" :value="old('address',$record['address']??'')" /><x-forms.input name="postalcode" label="Postal code" :value="old('postalcode',$record['postalcode']??'')" /><x-forms.input name="email" label="Contact email" type="email" :value="old('email',$record['email']??'')" /><x-forms.input name="phone" label="Phone" :value="old('phone',$record['phone']??'')" />
@endif
<div class="admin-form__actions"><a class="ui-button ui-button--outline" href="{{ route('admin.'.$section.'.index') }}">Cancel</a><x-ui.button type="submit" variant="primary">Save {{ rtrim($section,'s') }}</x-ui.button></div>
</form></x-ui.card>
<aside class="admin-form-help" aria-label="Form guidance">
@if($section==='accounts')
@php
$roleHelp = [
 'admin'=>['Administrator','Manage accounts, vehicles, locations and pricing.'],
 'office_staff'=>['Office Staff','Manage reservations and review inspection reports.'],
 'yard_staff'=>['Yard Staff','Manage assigned tasks, inspections and vehicle preparation.'],
 'client'=>['Client','Manage personal reservations and rental records.'],
];
$selectedRole = old('role',$record['role']??'client');
@endphp
<x-ui.card class="admin-help-card"><h2>Role permissions</h2><div aria-live="polite" data-role-help>
@foreach($roleHelp as $key=>$info)
<div data-role-description="{{ $key }}" @if($key!==$selectedRole) hidden @endif><h3>{{ $info[0] }}</h3><p>{{ $info[1] }}</p></div>
@endforeach
</div><p class="admin-help-muted">Assign only the access needed for the user's responsibilities.</p></x-ui.card>
@endif
<x-ui.card class="admin-help-card"><h2>Helpful tips</h2>
@php
$tips = match($section) {
 'accounts'=>['Location assignment'=>'Check the staff member’s branch before assigning a location.','Account status'=>'Use Active for accounts that should have access.','Password security'=>'Use a unique temporary password of at least 8 characters.'],
 'vehicles'=>['Vehicle identity'=>'Verify the make, model and identifier against the vehicle record.','Daily rate'=>'Enter the rental rate in Canadian dollars.','Location'=>'Select the branch responsible for this vehicle.'],
 'categories'=>['Category name'=>'Use a clear, consistent name that describes the vehicle class.','Description'=>'Explain the main characteristics of this category.'],
 default=>['Location name'=>'Use a recognizable branch name.','Contact details'=>'Verify the address and contact information before saving.'],
};
@endphp
<dl>@foreach($tips as $heading=>$tip)<div><dt>{{ $heading }}</dt><dd>{{ $tip }}</dd></div>@endforeach</dl></x-ui.card>
</aside></div></div>
<script>
(()=>{const root=document.querySelector('.account-form-page');const select=root?.querySelector('[data-help-role]');if(!select)return;const update=()=>root.querySelectorAll('[data-role-description]').forEach(item=>{item.hidden=item.dataset.roleDescription!==select.value;});select.addEventListener('change',update);update();})();
</script><style>
.admin-page.account-form-page{width:100%;max-width:none;margin-inline:0;padding-block:0;gap:var(--spacing-3);min-width:0}
.account-form-page .account-form-note{margin:0;color:var(--foreground-muted);font-size:var(--text-sm)}
.account-form-page .account-form-panel{padding:var(--spacing-6);min-width:0;box-sizing:border-box}
.account-form-page .admin-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-6)}
.account-form-group{grid-column:1/-1;border:0;padding:0;margin:0;min-width:0}
.account-form-group legend{padding:0;margin-bottom:var(--spacing-3);font-size:var(--text-lg);font-weight:var(--font-weight-semibold);color:var(--foreground)}
.account-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-4);align-items:start}
.account-form-grid>label,.account-form-grid .ui-field{display:grid;gap:var(--spacing-1);min-width:0;font-size:var(--text-sm);font-weight:var(--font-weight-medium)}
.account-form-grid .ui-label{font-size:var(--text-sm);font-weight:var(--font-weight-medium)}
.account-form-grid :is(input,select){width:100%;min-width:0;box-sizing:border-box;font-size:var(--text-base);font-weight:var(--font-weight-normal);min-height:var(--layout-touch-target)}
.account-form-page .admin-form__actions{justify-content:flex-end;border-top:var(--dimension-1) solid var(--border);padding-top:var(--spacing-4);flex-direction:row}
@media(max-width:767px){.account-form-page .account-form-panel{padding:var(--spacing-4)}.account-form-grid{grid-template-columns:minmax(0,1fr);gap:var(--spacing-3)}.account-form-page .admin-form{gap:var(--spacing-4)}.account-form-page .admin-form__actions{display:flex;flex-wrap:wrap}.account-form-page .admin-form__actions button{flex:1}.account-form-page .admin-form__actions a{flex:1}}

.admin-form-layout{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,1fr);gap:var(--spacing-4);align-items:start;min-width:0}
.admin-form-help{display:grid;gap:var(--spacing-4);min-width:0}
.admin-help-card.ui-card{padding:var(--spacing-4);min-width:0}
.admin-help-card h2{font-size:var(--text-lg);font-weight:var(--font-weight-semibold);margin:0 0 var(--spacing-3)}
.admin-help-card h3,.admin-help-card dt{font-size:var(--text-sm);font-weight:var(--font-weight-semibold);margin:0}
.admin-help-card p,.admin-help-card dd{font-size:var(--text-sm);color:var(--foreground-muted);margin:var(--spacing-1) 0 0;overflow-wrap:anywhere}
.admin-help-card dl{display:grid;gap:var(--spacing-3);margin:0}
.admin-help-card dl>div+div{border-top:var(--dimension-1) solid var(--border);padding-top:var(--spacing-3)}
.admin-help-card .admin-help-muted{margin-top:var(--spacing-3)}
.admin-help-card [hidden]{display:none}
@media(max-width:1023px){.admin-form-layout{grid-template-columns:minmax(0,1fr)}}
@media(max-width:767px){.account-form-page .admin-form{grid-template-columns:minmax(0,1fr)}}
 .account-form-page .admin-form>label{display:grid;gap:var(--spacing-2);min-width:0;font-size:var(--text-sm);font-weight:var(--font-weight-medium)}
.account-form-page .admin-form>label :is(select,textarea){width:100%;min-width:0;box-sizing:border-box;font-weight:var(--font-weight-normal)}
.account-form-page .admin-form__wide,.account-form-page .admin-form__actions{grid-column:1/-1}
</style>@include('admin.shared-ui')
</x-layouts.staff>
