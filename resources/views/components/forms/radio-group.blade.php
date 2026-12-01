@props(['label','name','options'=>[]])
@php $id=$attributes->get('id',$name); @endphp
<fieldset class="ui-radio-group" {{ $attributes }}><legend>{{ $label }}</legend>@foreach($options as $value=>$text)<div class="ui-choice"><input id="{{ $id }}-{{ $loop->index }}" name="{{ $name }}" type="radio" value="{{ $value }}" @checked(old($name)==(string)$value)><label for="{{ $id }}-{{ $loop->index }}">{{ $text }}</label></div>@endforeach</fieldset>
