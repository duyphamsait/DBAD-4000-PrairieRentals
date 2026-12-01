@props(['title'=>'Sign in'])
<x-layouts.app :title="$title"><section class="auth-shell"><div class="auth-shell__card">{{ $slot }}</div></section></x-layouts.app>
