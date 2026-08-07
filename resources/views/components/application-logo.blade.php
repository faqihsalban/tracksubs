<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
    {{-- Gradient rounded square --}}
    <defs>
        <linearGradient id="tracksubs-brand" x1="0" y1="0" x2="24" y2="24" gradientUnits="userSpaceOnUse">
            <stop stop-color="#6366f1"/>
            <stop offset="0.55" stop-color="#8b5cf6"/>
            <stop offset="1" stop-color="#a855f7"/>
        </linearGradient>
    </defs>
    <rect x="0.5" y="0.5" width="23" height="23" rx="6.5" fill="url(#tracksubs-brand)"/>
    {{-- Recurring / cycle arrows --}}
    <path d="M16.5 8.25h-4.5m4.5 0L15 6.75m1.5 1.5L15 9.75M7.5 15.75h4.5m-4.5 0L9 17.25m-1.5-1.5L9 14.25" stroke="white" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
    <circle cx="12" cy="12" r="2.4" fill="white"/>
</svg>
