@props(['disabled' => false, 'type' => 'text'])

@if($type === 'textarea')
    <textarea {!! $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm']) !!}></textarea>
@else
    <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['type' => $type, 'class' => 'border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm']) !!}>
@endif
