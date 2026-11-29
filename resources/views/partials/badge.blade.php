@php
    $map = [
        'tersedia'    => ['Tersedia',    'bg-emerald-50 text-emerald-700 ring-emerald-200'],
        'tersalurkan' => ['Tersalurkan', 'bg-slate-100 text-slate-600 ring-slate-200'],
        'nonaktif'    => ['Nonaktif',    'bg-red-50 text-red-700 ring-red-200'],
        'pending'     => ['Pending',     'bg-amber-50 text-amber-700 ring-amber-200'],
        'diterima'    => ['Diterima',    'bg-emerald-50 text-emerald-700 ring-emerald-200'],
        'ditolak'     => ['Ditolak',     'bg-red-50 text-red-700 ring-red-200'],
    ];
    [$badgeText, $badgeClass] = $map[$s] ?? [ucfirst($s), 'bg-slate-100 text-slate-600 ring-slate-200'];
@endphp
<span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $badgeClass }}">{{ $badgeText }}</span>
