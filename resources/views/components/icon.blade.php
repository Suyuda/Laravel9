@props(['name'])
<svg class="icon" width="20" height="20" fill="currentColor" aria-hidden="true">
    <use href="{{ asset('assets/icons.svg') }}#{{ $name }}"></use>
</svg>
