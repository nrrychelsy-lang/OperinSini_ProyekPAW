@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h1 class="mb-5 text-2xl font-extrabold text-slate-900">Dashboard Admin</h1>

<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="card p-4"><p class="text-sm text-slate-500">Total pengguna</p><p class="text-3xl font-extrabold">{{ number_format($stats['users']) }}</p><p class="text-xs text-slate-500">mahasiswa terdaftar</p></div>
    <div class="card p-4"><p class="text-sm text-slate-500">Total barang donasi</p><p class="text-3xl font-extrabold">{{ number_format($stats['items']) }}</p>
        <p class="text-xs text-slate-500">{{ $stats['tersalurkan'] }} tersalurkan - {{ $stats['tersedia'] }} tersedia</p></div>
    <div class="card p-4"><p class="text-sm text-slate-500">Laporan masuk</p><p class="text-3xl font-extrabold text-red-600">{{ $stats['reports'] }}</p><p class="text-xs text-slate-500">perlu divalidasi</p></div>
</div>

<div class="grid gap-6 lg:grid-cols-5">
    <section class="card p-4 lg:col-span-2">
        <h2 class="font-bold text-slate-900">Kelola Kategori</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="my-3 flex gap-2">@csrf
            <input name="name" class="input" placeholder="Nama kategori baru" aria-label="Nama kategori baru" required maxlength="60">
            <button class="btn-primary">Tambah</button>
        </form>
        <ul class="divide-y text-sm">
        @foreach($categories as $cat)
            <li class="flex flex-wrap items-center gap-2 py-2">
                <form method="POST" action="{{ route('admin.categories.update', $cat) }}" class="flex flex-1 gap-2">@csrf @method('PUT')
                    <input name="name" value="{{ $cat->name }}" aria-label="Nama kategori" class="input" required maxlength="60">
                    <button class="btn-light btn-sm">Simpan</button>
                </form>
                <span class="text-xs text-slate-500">{{ $cat->items_count }} item</span>
                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">@csrf @method('DELETE')
                    <button class="btn-danger btn-sm">Hapus</button></form>
            </li>
        @endforeach
        </ul>
    </section>

    <section class="card p-4 lg:col-span-3">
        <h2 class="font-bold text-slate-900">Laporan Penyalahgunaan</h2>
        <p class="mb-3 text-xs text-slate-500">{{ $reports->count() }} laporan menunggu penanganan.</p>
        <div class="space-y-3">
        @forelse($reports as $r)
            <article class="rounded-xl border border-slate-200 p-3">
                <div class="flex flex-wrap items-center justify-between gap-1">
                    <a href="{{ route('catalog.show', $r->item) }}" target="_blank" class="font-semibold text-brand-700 hover:underline">{{ $r->item->name }}</a>
                    <span class="text-xs text-slate-500">{{ $r->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-xs text-slate-500">Donatur: {{ $r->item->donor->name }} - Pelapor: {{ $r->reporter->name }}</p>
                <p class="mt-2 rounded-lg bg-slate-50 p-2 text-sm text-slate-700">{{ $r->reason }}</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('admin.reports.ignore', $r) }}">@csrf @method('PATCH')<button class="btn-light btn-sm">Abaikan</button></form>
                    <form method="POST" action="{{ route('admin.reports.deactivate', $r) }}" onsubmit="return confirm('Nonaktifkan barang ini dari katalog?')">@csrf @method('PATCH')<button class="btn-danger btn-sm">Nonaktifkan Barang</button></form>
                </div>
            </article>
        @empty
            <p class="py-8 text-center text-sm text-slate-500">Tidak ada laporan yang perlu ditangani.</p>
        @endforelse
        </div>
    </section>
</div>
@endsection
