<x-layouts.app :title="$title" :workspace="true">
<div class="yi-shell yard-unified {{ in_array($role, ['office','admin'], true) ? (request()->routeIs('office.dashboard') ? 'office-unified office-dashboard-shell' : 'office-unified') : '' }} {{ $role==='admin'?'admin-unified':'' }} {{ $inspection ? 'yard-task-mode' : 'yard-standard-mode' }}" id="yi-shell" data-collapsed="true">
  <header class="yi-header">
    <button type="button" id="yi-menu" class="yi-icon-button" aria-label="Expand navigation" aria-expanded="false" aria-controls="yi-sidebar"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
    <div class="brand yi-brand"><span class="brand__mark" aria-hidden="true">P</span><span>PrairieRentals</span><span class="workspace-role">{{ $roleLabel }}</span></div>
    @if($inspection)
    <span class="yi-header-ref">Returns / {{ $reference }}</span>
    @endif
    <div class="yi-progress" id="yi-progress-slot"></div>
    <span class="yi-save" id="yi-save-status" role="status" aria-live="polite"></span>
    <details class="yi-theme"><summary aria-label="Appearance"><x-ui.icon name="sun"/><span class="yr-sr">Appearance</span></summary><div class="yi-theme-panel"><x-navigation.theme-switcher/></div></details>
    <details class="yard-unified-account"><summary aria-label="Staff account"><span class="profile-avatar" aria-hidden="true">{{ $avatarLabel }}</span></summary><div class="yi-theme-panel"><strong>{{ $roleLabel }}</strong><p>{{ session('demo_staff.email') }}</p>@if(in_array($role, ['yard','office'], true))
<div class="staff-account-menu">
<a data-draft-exit href="{{ route($role.'.profile') }}"><x-ui.icon name="user-round" size="sm"/> My profile</a>
<a data-draft-exit href="{{ route($role.'.password') }}"><x-ui.icon name="key-round" size="sm"/> Change password</a>
</div>
<style>.staff-account-menu{display:grid;gap:var(--spacing-2);border-block:var(--dimension-1) solid var(--border);padding-block:var(--spacing-2);margin-block:var(--spacing-2)}.staff-account-menu a{display:flex;align-items:center;gap:var(--spacing-2);padding:var(--spacing-2);min-height:var(--layout-touch-target);color:var(--foreground);text-decoration:none;border-radius:var(--radius-md)}.staff-account-menu a:hover{background:var(--surface-muted)}.staff-account-menu a:focus-visible{outline:var(--dimension-2) solid var(--focus)}</style>
@endif
<form method="post" action="{{ $logoutUrl }}">@csrf<x-ui.button type="submit" variant="ghost">Sign out</x-ui.button></form>@if($role === 'yard')<details><summary>Demo settings</summary><form method="post" action="{{ route('yard.reset') }}" onsubmit="return confirm('Reset shared demo data? This cannot be undone.')">@csrf<x-ui.button type="submit" variant="ghost">Reset demo data</x-ui.button></form></details>@endif</div></details>
  </header>
  <aside id="yi-sidebar" class="yi-sidebar" aria-label="{{ $workspaceLabel }} navigation">
    <nav aria-label="{{ $roleLabel }} tasks">
      <?php foreach($navigation as $item): ?>
      <a data-draft-exit href="{{ $item['url'] }}" aria-label="{{ $item['label'] }}" <?php if($item['current']??false): ?>aria-current="page"<?php endif; ?>>@if(in_array($role, ['office','admin'], true))<x-ui.icon :name="$item['icon']"/>@else @include('components.layouts.yard-nav-icon', ['label'=>$item['label']]) @endif<span>{{ $item['label'] }}</span></a>
      <?php endforeach; ?>
    </nav>
  </aside>
  <dialog class="yi-mobile-menu" id="yi-mobile-menu" aria-labelledby="yi-mobile-title">
    <div class="yi-menu-head"><h2 id="yi-mobile-title">{{ $workspaceLabel }}</h2><button type="button" id="yi-menu-close" class="yi-icon-button" aria-label="Close navigation"><x-ui.icon name="x"/></button></div>
    <nav aria-label="Mobile {{ $roleLabel }} tasks">
      <?php foreach($navigation as $item): ?><a data-draft-exit href="{{ $item['url'] }}" <?php if($item['current']??false): ?>aria-current="page"<?php endif; ?>>@if(in_array($role, ['office','admin'], true))<x-ui.icon :name="$item['icon']"/>@else @include('components.layouts.yard-nav-icon', ['label'=>$item['label']]) @endif<span>{{ $item['label'] }}</span></a><?php endforeach; ?>
    </nav>
    <section class="yi-mobile-appearance" aria-label="Appearance"><h3>Appearance</h3><x-navigation.theme-switcher /></section>
    <div class="yi-mobile-actions">
      @if(in_array($role, ['yard','office'], true))<a data-draft-exit href="{{ route($role.'.profile') }}">My profile</a><a data-draft-exit href="{{ route($role.'.password') }}">Change password</a>@endif
      <form method="post" action="{{ $logoutUrl }}">@csrf<x-ui.button type="submit" variant="ghost">Sign out</x-ui.button></form>
      @if($role === 'yard')<form method="post" action="{{ route('yard.reset') }}" onsubmit="return confirm('Reset shared demo data? This cannot be undone.')">@csrf<x-ui.button type="submit" variant="ghost">Reset demo data</x-ui.button></form>@endif
    </div>
  </dialog>
  <section class="yi-workspace" aria-label="{{ $workspaceLabel }}">
    <div class="yi-scroll" id="yi-scroll" tabindex="-1">@unless($inspection || request()->routeIs('office.dashboard'))<h1 class="yard-unified-title">{{ $title }}</h1>@endunless{{ $slot }}</div>
    <div class="yi-footer" id="yi-footer" hidden></div>
  </section>
</div>
@include('components.layouts.yard-unified-styles')
@unless($inspection)
@include('components.layouts.yard-unified-script')
@endunless
<script>
(() => {
    const shell = document.getElementById('yi-shell');
    if (!shell) return;
    const menus = [...shell.querySelectorAll('.yi-header > details.yi-theme, .yi-header > details.yard-unified-account')];
    const close = (menu, restoreFocus = false) => {
        if (!menu.open) return;
        menu.open = false;
        if (restoreFocus) menu.querySelector('summary')?.focus();
    };
    document.addEventListener('click', event => {
        for (const menu of menus) {
            if (!menu.contains(event.target)) close(menu);
        }
    }, true);
    for (const menu of menus) {
        menu.addEventListener('toggle', () => {
            if (menu.open) for (const other of menus) {
                if (other !== menu) close(other);
            }
        });
        menu.addEventListener('click', event => {
            if (event.target.closest('.theme-switcher__option')) close(menu, true);
        });
    }
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || event.defaultPrevented) return;
        const open = menus.find(menu => menu.open);
        if (!open) return;
        event.preventDefault();
        close(open, true);
    });
    window.addEventListener('pagehide', () => menus.forEach(menu => close(menu)));
})();
</script>
</x-layouts.app>
