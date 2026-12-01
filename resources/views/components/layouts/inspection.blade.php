@props(['title'=>'Vehicle inspection','navigation'=>[],'reference'=>''])
<x-layouts.staff :title="$title" :navigation="$navigation" :reference="$reference" :inspection="true">{{ $slot }}</x-layouts.staff>
