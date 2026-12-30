@props(['status'])

@php
    $classes = match ($status) {
        'paid', 'delivered' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'processing' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
        'shipped' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'cancelled', 'failed' => 'bg-red-50 text-red-700 ring-red-600/20',
        default => 'bg-slate-50 text-slate-600 ring-slate-500/20',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset ' . $classes]) }}>
    {{ ucfirst($status) }}
</span>
