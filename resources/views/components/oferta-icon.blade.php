@props(['name' => 'building'])

@php
    $icons = [
        'building' => '<path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/><path d="M3 21h18"/><path d="M9 7h1"/><path d="M14 7h1"/><path d="M9 11h1"/><path d="M14 11h1"/><path d="M9 15h1"/><path d="M14 15h1"/>',
        'warehouse' => '<path d="M4 21V9l8-5 8 5v12"/><path d="M8 21v-7h8v7"/><path d="M8 10h8"/>',
        'map' => '<path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z"/><path d="M9 3v15"/><path d="M15 6v15"/>',
        'network' => '<circle cx="12" cy="12" r="3"/><circle cx="4" cy="12" r="2"/><circle cx="20" cy="12" r="2"/><circle cx="12" cy="4" r="2"/><circle cx="12" cy="20" r="2"/><path d="M6 12h3"/><path d="M15 12h3"/><path d="M12 6v3"/><path d="M12 15v3"/>',
        'truck' => '<path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'port' => '<path d="M4 18h16"/><path d="M6 18V8h12v10"/><path d="M8 8V5h8v3"/><path d="M9 12h2"/><path d="M13 12h2"/>',
        'plane' => '<path d="M10 21v-6L3 11V8l7 2V4a2 2 0 1 1 4 0v6l7-2v3l-7 4v6l-4 2z"/>',
        'road' => '<path d="M6 21 10 3h4l4 18"/><path d="M12 8v3"/><path d="M12 15v3"/>',
    ];
@endphp

<svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}
    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    {!! $icons[$name] ?? $icons['building'] !!}
</svg>
