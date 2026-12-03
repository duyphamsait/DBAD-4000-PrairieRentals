@props(['title'=>'PrairieRentals','workspace'=>false,'staffAuth'=>false])
<!DOCTYPE html>
<html lang="en-CA" data-theme="light">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"><title>{{ $title }} · PrairieRentals</title>
    <script>(function(){try{const c=localStorage.getItem('prairie-theme')||'system';const t=c==='system'?(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'):c;document.documentElement.dataset.theme=t;document.documentElement.style.colorScheme=t}catch(e){}})()</script>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="{{ $workspace ? 'workspace-body' : ($staffAuth ? 'staff-auth-body' : 'public-body') }}"><a class="skip-link" href="#main">Skip to content</a>
@if($staffAuth)
<header class="site-header"><div class="page-shell staff-auth-bar"><a class="brand" href="{{ route('home') }}"><span class="brand__mark" aria-hidden="true">P</span><span>PrairieRentals</span></a><span>Staff Portal</span></div></header>
@elseif(!$workspace)
<header class="site-header"><div class="page-shell site-header__inner"><a class="brand" href="{{ route('home') }}"><span class="brand__mark" aria-hidden="true">P</span><span>PrairieRentals</span></a><nav class="public-nav" aria-label="Primary"><a href="{{ route('vehicles.index') }}">Vehicles</a><a href="{{ route('locations') }}">Locations</a><a href="{{ route('about') }}">About</a><a href="{{ route('faq') }}">FAQ</a>
@if(request()->routeIs('home','vehicles.*','vehicle.show','locations','about','faq','contact'))
<button class="header-help" type="button" data-global-help aria-haspopup="dialog" aria-controls="rental-help" aria-expanded="false" aria-label="Open Help Center"><i data-lucide="circle-help" aria-hidden="true"></i><span>Help</span></button>
@endif
@if(session()->has('demo_client') || auth()->check())<a href="{{ route('account.dashboard') }}">My account</a>
@else
<a href="{{ route('login') }}">Sign in</a>
@endif
</nav>
@if(request()->routeIs('home','vehicles.*','vehicle.show','locations','about','faq','contact'))
<button class="header-help home-mobile-help" type="button" data-global-help aria-haspopup="dialog" aria-controls="rental-help" aria-expanded="false" aria-label="Open Help Center"><i data-lucide="circle-help" aria-hidden="true"></i><span>Help</span></button>
@endif
<x-navigation.mobile-menu label="Public navigation" :items="[['label'=>'Vehicles','url'=>route('vehicles.index')],['label'=>'Locations','url'=>route('locations')],['label'=>'About','url'=>route('about')],['label'=>'FAQ','url'=>route('faq')],['label'=>(session()->has('demo_client') || auth()->check())?'My account':'Sign in','url'=>(session()->has('demo_client') || auth()->check())?route('account.dashboard'):route('login')]]" /></div></header>
@endif
<main id="main">{{ $slot }}</main>
@if($staffAuth)
<footer class="site-footer staff-auth-footer"><div class="page-shell staff-auth-bar"><span>© {{ date('Y') }} PrairieRentals · Staff Portal</span><div class="footer-appearance"><p class="footer-appearance__label">Appearance</p><x-navigation.theme-switcher /></div></div></footer>
@elseif(!$workspace)
<footer class="site-footer"><div class="page-shell public-footer"><span>PrairieRentals · Vehicle rentals across Western Canada</span><nav aria-label="Footer"><a href="{{ route('contact') }}">Contact</a><a href="{{ route('yard.login') }}">Yard Staff</a><a href="{{ route('office.login') }}">Office Staff</a><a href="{{ route('design-system') }}">Design System</a></nav><div class="footer-appearance"><p class="footer-appearance__label">Appearance</p><x-navigation.theme-switcher /></div></div></footer>
@endif
@if(!$workspace && !$staffAuth && request()->routeIs('home','vehicles.*','vehicle.show','locations','about','faq','contact'))
    <x-navigation.help-center />
@endif
</body></html>
