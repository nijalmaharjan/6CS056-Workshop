{{--
    Classic layout used by pages that write @extends('layouts.app') (the Course views).
    It does not repeat any HTML: it simply wraps the page in the <x-layouts.app> component,
    so the navbar, alert, footer and <head> still live in one place only (DRY).
--}}
<x-layouts.app :title="$__env->yieldContent('title', 'Home')">
    @yield('content')
</x-layouts.app>
