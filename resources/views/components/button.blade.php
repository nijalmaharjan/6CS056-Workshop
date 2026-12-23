{{--
    Workshop 6: one place for the button styles, used instead of the old "btn" class.
    With an href it renders a link, otherwise a <button>. Type, id, disabled, etc. are passed through.
--}}
@props(['variant' => 'primary', 'href' => null])

@php
    $classes = 'inline-flex cursor-pointer items-center justify-center rounded-md border px-4 py-2 text-sm font-medium '
        . 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 '
        . 'disabled:cursor-not-allowed disabled:opacity-50 '
        . match ($variant) {
            'secondary' => 'border-gray-300 bg-white text-gray-700 hover:bg-gray-100',
            default     => 'border-transparent bg-blue-600 text-white hover:bg-blue-700',
        };
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
