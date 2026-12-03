@props(['items'=>[],'label'=>'Menu','logoutRoute'=>null,'resetRoute'=>null])
<details class="mobile-menu" x-data @keydown.escape.window="if ($el.open) { $el.open = false; $el.querySelector('summary').focus() }" @click.outside="$el.open = false" @toggle.window="if ($el.open && window.innerWidth <= 1024) $el.querySelector('.mobile-menu__panel')?.scrollTo(0, 0)">
    <summary aria-label="Open {{ $label }}"><span class="mobile-menu__text">Menu</span><x-ui.icon name="chevron-down" size="sm" /><svg class="mobile-menu__hamburger" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></summary>
    <div class="mobile-menu__panel"><x-navigation.sidebar :label="$label" :items="$items" />
        <x-navigation.theme-switcher />
        @if($logoutRoute)<form method="post" action="{{ $logoutRoute }}">@csrf<x-ui.button variant="ghost" type="submit">Sign out</x-ui.button></form>@endif
        @if($resetRoute)<form method="post" action="{{ $resetRoute }}" onsubmit="return confirm('Reset shared demo workflow data for all demo roles? This cannot be undone and never changes PostgreSQL.')">@csrf<x-ui.button variant="ghost" type="submit">Reset demo data</x-ui.button></form>@endif
    </div>
</details>
