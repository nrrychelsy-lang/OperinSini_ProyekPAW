<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <title>@yield('title', 'OperinSini') - OperinSini</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-800 antialiased">
@php
    $user = auth()->user();
    $nav = [
        ['Katalog', route('catalog.index'), 'catalog.*'],
        ['Barang Saya', route('my-items.index'), 'my-items.*'],
        ['Permintaan Masuk', route('incoming.index'), 'incoming.*'],
        ['Riwayat Klaim', route('claims.index'), 'claims.*'],
    ];
@endphp
<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
        <a href="{{ url('/') }}" class="text-xl font-extrabold tracking-tight text-brand-900">OperinSini</a>

        @if(!$user->isAdmin())
        <nav class="order-3 flex w-full gap-1 overflow-x-auto md:order-none md:w-auto" aria-label="Menu utama">
            @foreach($nav as [$label, $href, $pattern])
                <a href="{{ $href }}" class="whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-semibold {{ request()->routeIs($pattern) ? 'bg-brand-100 text-brand-700' : 'text-slate-600 hover:bg-slate-100' }}">{{ $label }}</a>
            @endforeach
        </nav>
        @endif

        <div class="flex items-center gap-3">
            <span class="hidden text-sm font-semibold text-slate-700 sm:inline">{{ $user->name }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="btn-light btn-sm">Keluar</button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6">
    @include('partials.alert')
    @yield('content')
</main>

<footer class="mt-10 border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
    <b class="text-brand-900">OperinSini</b> - Platform donasi barang antar-mahasiswa. Gratis, tanpa biaya dan komisi.
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.querySelectorAll('[data-open]').forEach(b => b.addEventListener('click', () => document.getElementById(b.dataset.open).showModal()));
document.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', () => b.closest('dialog').close()));
document.querySelectorAll('textarea[data-words]').forEach(t => {
    const out = document.getElementById(t.dataset.words), max = +t.dataset.max;
    const upd = () => { const n = (t.value.trim().match(/\S+/g) || []).length; out.textContent = n + ' / ' + max + ' kata'; out.classList.toggle('text-red-600', n > max); };
    t.addEventListener('input', upd); upd();
});
</script>
@stack('scripts')
</body>
</html>