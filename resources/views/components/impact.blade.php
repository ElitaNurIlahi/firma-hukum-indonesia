@props(['level'])

<span {{ $attributes->merge(['class' => 'impact']) }} data-level="{{ $level }}">
    <span class="impact-dot" aria-hidden="true"></span>
    <span class="impact-bars" aria-hidden="true"><i></i><i></i><i></i></span>
    <span>{{ __('portal.impact.label') }}: {{ __('portal.impact.'.$level) }}</span>
</span>
