@php
    $sections = ['general'=>'General','appearance'=>'Appearance','account'=>'Account','system'=>'System'];
    $tab = request()->query('tab', 'general');
    $tab = is_string($tab) && isset($sections[$tab]) ? $tab : 'general';
    $email = $account['email'] ?? session('demo_staff.email');
    $name = $account['name'] ?? 'Administrator';
@endphp
<x-layouts.staff :title="$title" role="admin" :navigation="$navigation">
<div class="admin-page admin-refined settings-page">
    <p class="ar-muted">Manage application information, appearance and your account.</p>
    <nav class="settings-tabs" aria-label="Settings sections">
        @foreach($sections as $key => $label)
            <a href="{{ route('admin.settings', ['tab'=>$key]) }}" @if($tab === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    @if($tab === 'general')
        <x-ui.card>
            <div class="settings-heading"><h2>General information</h2><p class="ar-muted">Application identity and regional configuration.</p></div>
            <dl class="ar-fields settings-fields">
                <div><dt>Application name</dt><dd>{{ config('app.name') }}</dd></div>
                <div><dt>Default currency</dt><dd>CAD — Canadian Dollar</dd></div>
                <div><dt>Time zone</dt><dd>{{ config('app.timezone') }}</dd></div>
                <div><dt>Application locale</dt><dd>{{ config('app.locale') }}</dd></div>
            </dl>
            <p class="settings-note ar-muted">These values are managed by the application configuration.</p>
        </x-ui.card>
    @elseif($tab === 'appearance')
        <x-ui.card>
            <div class="settings-heading"><h2>Color theme</h2><p class="ar-muted">Choose the appearance of PrairieRentals on this device.</p></div>
            <div class="settings-themes" x-data role="group" aria-label="Color theme">
                @foreach(['light'=>'Light','dark'=>'Dark','system'=>'System'] as $choice=>$label)
                    <button type="button" class="settings-theme" x-bind:aria-pressed="$store.theme.choice === '{{ $choice }}'" x-on:click="$store.theme.set('{{ $choice }}')">
                        <span class="settings-preview settings-preview--{{ $choice }}" aria-hidden="true">
                            <span class="settings-preview-head"></span><span class="settings-preview-side"><span></span></span><span class="settings-preview-body"><span></span><span></span><span></span></span>
                        </span>
                        <span class="settings-theme-label"><strong>{{ $label }}</strong><span class="settings-theme-check" aria-hidden="true"><x-ui.icon name="check-circle" size="sm"/></span></span>
                        <span class="ar-muted">{{ ['light'=>'Light appearance','dark'=>'Dark appearance','system'=>'Follow device settings'][$choice] }}</span>
                    </button>
                @endforeach
            </div>
            <p class="settings-note ar-muted">Changes apply immediately and are saved on this device.</p>
        </x-ui.card>
    @elseif($tab === 'account')
        <x-ui.card>
            <div class="settings-heading"><h2>Administrator profile</h2><p class="ar-muted">Your account information and access role.</p></div>
            <div class="settings-profile"><span class="settings-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($name,0,1)) }}</span><div><strong>{{ $name }}</strong><p class="ar-muted">Administrator</p></div></div>
            <dl class="ar-fields settings-fields"><div><dt>Full name</dt><dd>{{ $name }}</dd></div><div><dt>Email address</dt><dd>{{ $email }}</dd></div><div><dt>Account role</dt><dd>Administrator</dd></div></dl>
            @if($email)
                <div class="settings-actions"><a class="ui-button ui-button--outline" href="{{ route('admin.accounts.show', ['id'=>$email]) }}"><x-ui.icon name="eye" size="sm"/> View account details</a></div>
            @endif
        </x-ui.card>
    @else
        <x-ui.card>
            <div class="settings-heading"><h2>System information</h2><p class="ar-muted">Application runtime and data access information.</p></div>
            <dl class="ar-fields settings-fields"><div><dt>Application</dt><dd>{{ config('app.name') }}</dd></div><div><dt>Framework</dt><dd>Laravel {{ app()->version() }}</dd></div><div><dt>PHP version</dt><dd>{{ PHP_VERSION }}</dd></div><div><dt>Data access</dt><dd>Isolated demo · PostgreSQL read-only</dd></div></dl>
        </x-ui.card>
    @endif
</div>
@include('admin.refined-ui')
@include('admin.shared-ui')
<style>
.settings-page .settings-tabs{display:flex;gap:var(--spacing-3);flex-wrap:wrap;overflow-x:auto;border-bottom:var(--dimension-1) solid var(--border);min-width:0}
.settings-page .settings-tabs a{background:transparent;box-shadow:none;border-radius:0;display:flex;align-items:center;white-space:nowrap;min-height:var(--layout-touch-target);padding-inline:var(--spacing-3);border-bottom:var(--dimension-2) solid transparent;color:var(--foreground-muted);text-decoration:none}
.settings-page .settings-tabs a[aria-current="page"]{background:transparent;border-color:var(--action);color:var(--action);font-weight:var(--font-weight-semibold)}
.settings-heading{padding-bottom:var(--spacing-4);border-bottom:var(--dimension-1) solid var(--border)}
.settings-page{min-width:0;max-width:100%}.settings-page .settings-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));overflow-wrap:anywhere;margin-block:var(--spacing-4);gap:var(--spacing-6)}
.settings-page .settings-note{border-top:var(--dimension-1) solid var(--border);padding-top:var(--spacing-4);margin-top:var(--spacing-4)}
.settings-themes{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:var(--spacing-4);margin-top:var(--spacing-4)}
.settings-theme{display:grid;gap:var(--spacing-2);text-align:left;min-width:0;background:var(--surface);color:var(--foreground);border:var(--dimension-1) solid var(--component-field-border);border-radius:var(--radius-md);padding:var(--spacing-3);cursor:pointer}
.settings-theme[aria-pressed=true]{border-color:var(--action);box-shadow:inset 0 0 0 var(--dimension-1) var(--action)}
.settings-theme:focus-visible,.settings-tabs a:focus-visible{outline:var(--dimension-2) solid var(--focus);outline-offset:var(--dimension-2)}
.settings-theme-label{display:flex;justify-content:space-between;align-items:center}.settings-theme-check{visibility:hidden;color:var(--action)}.settings-theme[aria-pressed=true] .settings-theme-check{visibility:visible}
.settings-preview{--preview-bg:var(--color-neutral-50);--preview-card:var(--color-neutral-0);display:grid;grid-template-columns:1fr 3fr;grid-template-rows:1fr 5fr;aspect-ratio:16/9;overflow:hidden;border:var(--dimension-1) solid var(--border);border-radius:var(--radius-sm);background:var(--preview-bg)}
.settings-preview--dark{--preview-bg:var(--color-graphite-950);--preview-card:var(--color-graphite-800)}.settings-preview--system{--preview-bg:var(--color-neutral-50);--preview-card:var(--color-graphite-800)}
.settings-preview-head{grid-column:1/-1;background:var(--preview-card);border-bottom:var(--dimension-1) solid var(--preview-bg)}.settings-preview-side{background:var(--preview-card);padding:var(--spacing-2)}.settings-preview-side span{display:block;background:var(--color-emerald-500);height:var(--dimension-10);border-radius:var(--radius-sm)}.settings-preview-body{display:grid;grid-template-columns:1fr 1fr;gap:var(--spacing-2);padding:var(--spacing-2)}.settings-preview-body span{background:var(--preview-card);border-radius:var(--radius-sm)}.settings-preview-body span:last-child{grid-column:1/-1}
.settings-profile{display:flex;align-items:center;gap:var(--spacing-3);margin-top:var(--spacing-4)}.settings-avatar{display:grid;place-items:center;width:var(--dimension-56);height:var(--dimension-56);border-radius:var(--radius-full);background:color-mix(in srgb,var(--action) 14%,var(--surface));color:var(--action);font-size:var(--text-xl);font-weight:var(--font-weight-semibold)}.settings-actions{display:flex;justify-content:flex-end;border-top:var(--dimension-1) solid var(--border);padding-top:var(--spacing-4)}
@media(max-width:600px){.settings-page .settings-fields{grid-template-columns:minmax(0,1fr)}.settings-page .settings-tabs{gap:0}.settings-page .settings-tabs a{padding-inline:var(--spacing-2)}.settings-themes{grid-template-columns:minmax(0,1fr)}.settings-preview{max-height:var(--dimension-120)}.settings-actions a{width:100%;justify-content:center}}
</style>
</x-layouts.staff>
