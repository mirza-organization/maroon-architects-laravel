@props(['text'])

@php
    /* Brand heading colours: the first word is Blue Teal, the rest keeps the heading's Royal Purple. */
    $words = explode(' ', $text, 2);
@endphp

@if (count($words) === 2)
    <span {{ $attributes->merge(['class' => 'text-(--standard-teal-blue)']) }}>{{ $words[0] }}</span> {{ $words[1] }}
@else
    {{ $text }}
@endif
