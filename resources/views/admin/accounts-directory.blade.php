@php
$display=request()->query('view')==='cards'?'cards':'table';
$roles=['admin'=>'Administrator','office_staff'=>'Office Staff','yard_staff'=>'Yard Staff','client'=>'Client'];
$params=['q'=>$q,'role'=>$role,'view'=>$display,'per_page'=>$rows->perPage()];
$rows->appends($params);
@endphp
<div class="admin-accounts-directory">
@if(session('status'))<x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>@endif
<section class="accounts-panel" aria-labelledby="accounts-directory-title">
<div class="accounts-heading"><h2 id="accounts-directory-title">Account directory</h2><a class="ui-button ui-button--primary" href="{{ route('admin.accounts.create') }}"><x-ui.icon name="plus" size="sm"/>Add account</a></div>
<div class="accounts-toolbar">
<form method="get" action="{{ route('admin.accounts.index') }}" class="accounts-filter"><input type="hidden" name="per_page" value="{{ $rows->perPage() }}">
<input type="hidden" name="view" value="{{ $display }}">
<div><label for="account-search">Search accounts</label><input id="account-search" type="search" name="q" value="{{ $q }}" placeholder="Name, email or ID"></div>
<div><label for="account-role">Role</label><select id="account-role" name="role"><option value="">All roles</option>@foreach($roles as $value=>$label)<option value="{{ $value }}" @selected($role===$value)>{{ $label }}</option>@endforeach</select></div>
<button type="submit" class="ui-button ui-button--secondary"><x-ui.icon name="search" size="sm"/><span>Search</span></button>
@if($q!=='' || $role!=='')<a class="ui-button ui-button--outline" href="{{ route('admin.accounts.index',['view'=>$display]) }}">Clear</a>@endif
</form>
<nav class="accounts-view" aria-label="Display mode">@foreach(['table'=>'Table view','cards'=>'Card view'] as $mode=>$label)<a class="ui-button ui-button--sm {{ $display===$mode?'ui-button--primary':'ui-button--outline' }}" href="{{ route('admin.accounts.index',array_merge($params,['view'=>$mode])) }}" @if($display===$mode) aria-current="true" @endif><x-ui.icon :name="$mode==='table'?'clipboard-list':'layout-dashboard'" size="sm"/>{{ $label }}</a>@endforeach</nav>
</div>
@if($rows->count())
@if($display==='table')<table class="accounts-table"><thead><tr>@foreach(['Account','Email','Role','Status','Action'] as $label)<th scope="col">{{ $label }}</th>@endforeach</tr></thead><tbody>@else<div class="accounts-grid">@endif
@foreach($rows as $row)
@php $name=$row['name']??$row['email']; $id=$row['email']??$row['id']; $roleLabel=$roles[$row['role']]??ucwords(str_replace('_',' ',$row['role'])); @endphp
@if($display==='table')<tr><td data-label="Account">@else<article class="accounts-card">@endif
<div class="accounts-identity"><span class="accounts-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($name,0,1)) }}</span><strong>{{ $name }}</strong></div>
@if($display==='table')</td><td data-label="Email">{{ $row['email'] }}</td><td data-label="Role">{{ $roleLabel }}</td><td data-label="Status">@else<dl class="accounts-fields"><div><dt>Email</dt><dd>{{ $row['email'] }}</dd></div><div><dt>Role</dt><dd>{{ $roleLabel }}</dd></div><div><dt>Status</dt><dd>@endif
<x-ui.badge :variant="$row['active']?'success':'neutral'">{{ $row['active']?'Active':'Inactive' }}</x-ui.badge>
@if($display==='table')</td><td data-label="Action">@else</dd></div></dl>@endif
<div class="accounts-actions"><a class="ui-button ui-button--outline ui-button--sm" href="{{ route('admin.accounts.show',$id) }}" aria-label="View {{ $name }}"><x-ui.icon name="eye" size="sm"/>View details</a><a class="ui-button ui-button--secondary ui-button--sm" href="{{ route('admin.accounts.edit',$id) }}" aria-label="Edit {{ $name }}"><x-ui.icon name="pencil" size="sm"/>Edit</a></div>
@if($display==='table')</td></tr>@else</article>@endif
@endforeach
@if($display==='table')</tbody></table>@else</div>@endif
@else<x-ui.empty-state title="No matching accounts" description="Try another search or role." icon="user-round"/>@endif
@include('admin.pagination',['recordLabel'=>'accounts'])</section></div>
<style>
.admin-accounts-directory{width:100%;min-width:0;color:var(--foreground)}
.accounts-panel{background:var(--surface);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-lg);padding:var(--spacing-3);min-width:0;display:grid;gap:var(--spacing-4)}
.accounts-heading,.accounts-toolbar,.accounts-footer{display:flex;align-items:center;justify-content:space-between;gap:var(--spacing-3);flex-wrap:wrap;min-width:0}
.accounts-heading h2{font-size:var(--text-xl);font-weight:var(--font-weight-semibold);margin:0}
.accounts-filter{display:flex;align-items:end;gap:var(--spacing-2);flex-wrap:wrap;flex:1;min-width:0}
.accounts-filter>div{display:grid;gap:var(--spacing-1);min-width:0}.accounts-filter>div:first-child{flex:1;min-width:min(100%,var(--dimension-200))}
.accounts-filter label{font-size:var(--text-sm);font-weight:var(--font-weight-medium)}
.accounts-filter :is(input,select){width:100%;min-width:0;min-height:var(--dimension-40);padding:var(--spacing-2);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);background:var(--surface);color:var(--foreground);font-size:var(--text-base)}
.accounts-view,.accounts-actions,.accounts-pagination{display:flex;gap:var(--spacing-2);align-items:center;flex-wrap:wrap}
.accounts-table{width:100%;border-collapse:collapse;table-layout:auto;font-size:var(--text-sm)}
.accounts-table :is(th,td){text-align:start;padding:var(--spacing-3);overflow-wrap:anywhere;border-bottom:var(--dimension-1) solid var(--border)}
.accounts-table th{background:var(--surface-muted);color:var(--foreground-muted);font-weight:var(--font-weight-semibold)}
.accounts-table tbody tr:nth-child(even){background:var(--surface-muted)}
.accounts-table :is(th,td):last-child{text-align:end}.accounts-table .accounts-actions{justify-content:end}
.accounts-identity{display:flex;align-items:center;gap:var(--spacing-2);min-width:0;overflow-wrap:anywhere}
.accounts-avatar{display:grid;place-items:center;flex:none;width:var(--dimension-36);height:var(--dimension-36);border-radius:var(--radius-full);background:var(--surface-muted);color:var(--action);font-weight:var(--font-weight-semibold)}
.accounts-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,var(--dimension-320)),1fr));gap:var(--spacing-3)}
.accounts-card{border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);padding:var(--spacing-3);display:grid;gap:var(--spacing-3);min-width:0}
.accounts-fields{display:grid;gap:var(--spacing-2);margin:0;font-size:var(--text-sm)}.accounts-fields>div{display:grid;grid-template-columns:auto minmax(0,1fr);gap:var(--spacing-3)}.accounts-fields dt{color:var(--foreground-muted)}.accounts-fields dd{margin:0;text-align:end;overflow-wrap:anywhere}
.accounts-footer p{margin:0;font-size:var(--text-sm);color:var(--foreground-muted)}
@media(max-width:767px){
.accounts-view{display:none}.accounts-filter{flex-basis:100%}.accounts-filter>div:first-child{flex-basis:100%}.accounts-filter>div:nth-child(2){flex:1}.accounts-heading{align-items:center}.accounts-heading h2{font-size:var(--text-lg)}
.accounts-table,.accounts-table tbody{display:block;width:100%;min-width:0}.accounts-table thead{position:absolute;width:var(--dimension-1);height:var(--dimension-1);overflow:hidden;clip-path:inset(50%)}
.accounts-table tbody{display:grid;gap:var(--spacing-3)}.accounts-table tr{display:grid;border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);padding:var(--spacing-3);gap:var(--spacing-2);min-width:0}
.accounts-table td{display:grid;grid-template-columns:auto minmax(0,1fr);gap:var(--spacing-3);padding:0;border:0;text-align:end;align-items:center}.accounts-table td::before{content:attr(data-label);color:var(--foreground-muted);text-align:start}.accounts-table td:first-child,.accounts-table td:last-child{display:block;text-align:start}.accounts-table td:first-child::before,.accounts-table td:last-child::before{display:none}.accounts-table .accounts-actions,.accounts-card .accounts-actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));margin-top:var(--spacing-2)}.accounts-table td .ui-badge{justify-self:end}.accounts-footer{align-items:flex-start;flex-direction:column}.accounts-pagination{max-width:100%}
}
</style>
