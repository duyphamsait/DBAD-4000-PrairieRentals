@props(['title'=>'Staff portal','navigation'=>[],'inspection'=>false,'reference'=>'','role'=>'yard','roleLabel'=>'Yard Staff','workspaceLabel'=>'Yard workspace','avatarLabel'=>'YS','logoutUrl'=>null])
@php
$role = request()->is('office*') ? 'office' : $role;
if (request()->is('admin*')) $role = 'admin';
if ($role === 'office') {
    $roleLabel = 'Office Staff';
    $workspaceLabel = 'Office workspace';
    $avatarLabel = 'OS';
}
if ($role === 'admin') { $roleLabel = 'Administrator'; $workspaceLabel = 'Admin workspace'; $avatarLabel = 'AD'; }
$navigation = array_values($navigation);
if ($role === 'yard' && !collect($navigation)->contains(fn($item) => $item['url'] === route('yard.detailing'))) array_splice($navigation, 2, 0, [['label'=>'Detailing','url'=>route('yard.detailing'),'current'=>request()->routeIs('yard.detailing*'),'icon'=>'car-front']]);
foreach ($navigation as &$item) {
    if ($role === 'yard' && ($item['url'] ?? null) === route('yard.detailing')) {
        $item['label'] = 'Detailing';
    }
}
unset($item);
$logoutUrl ??= route($role === 'admin' ? 'admin.logout' : ($role === 'office' ? 'office.logout' : 'yard.logout'));
@endphp
@include('components.layouts.inspection-workspace')
