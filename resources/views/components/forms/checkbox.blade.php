@props(['label','name','checked'=>false,'help'=>null,'value'=>'1'])
@php $id=$attributes->get('id',$name);$key=str_replace('[]','',$name);$previous=old($key,$checked);$isChecked=is_array($previous)?in_array((string)$value,array_map('strval',$previous),true):(bool)$previous; @endphp
<div class="ui-choice"><input id="{{ $id }}" name="{{ $name }}" type="checkbox" value="{{ $value }}" @checked($isChecked) {{ $attributes->except(['id']) }}><div><label for="{{ $id }}">{{ $label }}</label>@if($help)<p class="ui-field__help">{{ $help }}</p>@endif</div></div>
