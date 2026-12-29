<div>
    <!-- Simplicity is an acquired taste. - Katharine Gerould -->
</div>
@props(['name'])

<svg {{ $attributes->merge([
    'class' => 'icon',
    'viewBox' => '0 0 24 24',
    'width' => 18,
    'height' => 18,
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => 1.8,
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
]) }} aria-hidden="true" focusable="false">
    @switch($name)
        @case('dashboard')
            <rect x="3" y="3" width="8" height="8" rx="2" />
            <rect x="13" y="3" width="8" height="5" rx="2" />
            <rect x="13" y="10" width="8" height="11" rx="2" />
            <rect x="3" y="13" width="8" height="8" rx="2" />
            @break
        @case('wallet')
            <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H19a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a3 3 0 0 1-3-3V7a.5.5 0 0 1 1 0v.5h15" />
            <path d="M15 13h6" />
            <circle cx="15.5" cy="13" r=".5" fill="currentColor" />
            @break
        @case('tasks')
            <rect x="4" y="4" width="16" height="17" rx="2" />
            <path d="m8 10 1.5 1.5L12 9m2 2h3m-9 5 1.5 1.5L12 15m2 2h3" />
            @break
        @case('notes')
            <path d="M6 3h9l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
            <path d="M14 3v5h5M8 12h8m-8 4h8" />
            @break
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2" />
            <path d="M16 3v4M8 3v4M3 10h18m-13 4h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01" />
            @break
        @case('target')
            <circle cx="12" cy="12" r="9" />
            <circle cx="12" cy="12" r="5" />
            <circle cx="12" cy="12" r="1" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 2" />
            @break
        @case('chart')
            <path d="M4 20V4m0 16h17" />
            <rect x="7" y="12" width="3" height="5" rx="1" />
            <rect x="13" y="8" width="3" height="9" rx="1" />
            <rect x="19" y="5" width="2" height="12" rx="1" />
            @break
        @case('sparkles')
            <path d="m12 3 1.5 5.5L19 10l-5.5 1.5L12 17l-1.5-5.5L5 10l5.5-1.5L12 3Z" />
            <path d="m19 14 .8 2.2L22 17l-2.2.8L19 20l-.8-2.2L16 17l2.2-.8L19 14ZM5 3l.6 1.4L7 5l-1.4.6L5 7l-.6-1.4L3 5l1.4-.6L5 3Z" />
            @break
        @case('settings')
            <circle cx="12" cy="12" r="3" />
            <path d="m19.4 15 .1.1 1.2.9-1.2 2.1-1.5-.5a8 8 0 0 1-1.5.9l-.3 1.5h-2.4l-.3-1.5a8 8 0 0 1-1.6-.9l-1.4.5-1.2-2.1 1.2-.9a8 8 0 0 1 0-1.8l-1.2-.9 1.2-2.1 1.4.5a8 8 0 0 1 1.6-.9l.3-1.5h2.4l.3 1.5a8 8 0 0 1 1.5.9l1.5-.5 1.2 2.1-1.2.9a8 8 0 0 1-.1 1.7Z" transform="translate(-1 -1)" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('arrow-up-right')
            <path d="M7 17 17 7M7 7h10v10" />
            @break
        @case('check')
            <path d="m5 12 4 4L19 6" />
            @break
        @case('search')
            <circle cx="10.8" cy="10.8" r="6.8" />
            <path d="m16 16 4.5 4.5" />
            @break
        @case('bell')
            <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4" />
            @break
        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16" />
            @break
        @case('chevron-right')
            <path d="m9 18 6-6-6-6" />
            @break
        @case('chevron-left')
            <path d="m15 18-6-6 6-6" />
            @break
        @case('ellipsis')
            <circle cx="5" cy="12" r="1" fill="currentColor" />
            <circle cx="12" cy="12" r="1" fill="currentColor" />
            <circle cx="19" cy="12" r="1" fill="currentColor" />
            @break
        @case('pin')
            <path d="m16 4 4 4-3 1-3 4v4l-2 2-2-5-5-2 2-2h4l4-3 1-3ZM7 17l-4 4" />
            @break
        @case('droplet')
            <path d="M12 3s7 7.2 7 12a7 7 0 0 1-14 0c0-4.8 7-12 7-12Z" />
            @break
        @case('book-open')
            <path d="M12 7v14m0-14C9 4 5 4 3 5v14c2-1 6-1 9 2m0-14c3-3 7-3 9-2v14c-2-1-6-1-9 2" />
            @break
        @case('users')
            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m12-13a4 4 0 0 1 0 8m4 5v-2a4 4 0 0 0-3-3.9" />
            <circle cx="10" cy="7" r="4" />
            @break
        @case('circle-dollar')
            <circle cx="12" cy="12" r="9" />
            <path d="M16 8.5c-.7-.8-1.7-1.2-3-1.2-1.6 0-2.7.8-2.7 2s1 1.7 2.7 2 2.8.8 2.8 2.2-1.2 2.3-3 2.3c-1.4 0-2.6-.5-3.4-1.4M12.5 5.5v13" />
            @break
        @case('lightbulb')
            <path d="M9 18h6m-5 3h4m-2-20a7 7 0 0 0-4 12.7c.8.5 1 1.3 1 2.3h6c0-1 .2-1.8 1-2.3A7 7 0 0 0 12 1Z" />
            @break
        @case('info')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v5m0-8h.01" />
            @break
        @case('download')
            <path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4" />
            @break
        @case('circle-check')
            <circle cx="12" cy="12" r="9" />
            <path d="m8 12 2.5 2.5L16 9" />
            @break
        @case('house')
            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7h-6v7H4a1 1 0 0 1-1-1V10Z" />
            @break
        @case('flame')
            <path d="M12 22a7 7 0 0 0 7-7c0-4-3-6-4-9-.5 2-1.5 3-3 4-1-3-3-5-4-7 0 4-4 7-4 12a8 8 0 0 0 8 7Z" />
            <path d="M12 22a4 4 0 0 0 4-4c0-2-1.5-3.2-2.5-4.5-.3 1.2-1 2-2 2.5-.5-1.3-1.4-2.2-2-3.5-.2 2.2-1.5 3.2-1.5 5.5a4 4 0 0 0 4 4Z" />
            @break
        @case('filter')
            <path d="M4 6h16M7 12h10m-7 6h4" />
            @break
        @case('credit-card')
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="M3 10h18m-14 5h4" />
            @break
        @default
            <circle cx="12" cy="12" r="9" />
    @endswitch
</svg>
