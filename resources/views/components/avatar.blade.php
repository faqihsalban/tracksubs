@props(['name', 'class' => ''])

@php
    $initials = collect(explode(' ', $name ?? ''))
        ->map(fn ($word) => strtoupper(Str::substr($word, 0, 1)))
        ->take(2)
        ->implode('');

    $gradients = [
        'from-indigo-500 to-violet-500',
        'from-emerald-500 to-teal-500',
        'from-amber-500 to-orange-500',
        'from-rose-500 to-pink-500',
        'from-sky-500 to-blue-500',
        'from-fuchsia-500 to-purple-500',
        'from-cyan-500 to-sky-600',
        'from-lime-500 to-emerald-600',
    ];

    $gradient = $gradients[crc32($name ?: '?') % count($gradients)];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br text-xs font-bold text-white '.$gradient.' '.$class]) }}>
    {{ $initials ?: '?' }}
</span>
