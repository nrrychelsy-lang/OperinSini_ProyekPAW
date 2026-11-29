@extends('layouts.app')
@section('title', 'Katalog Barang Donasi')
@section('content')
<div class="mb-5 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Katalog Barang Donasi</h1>
        <p class="text-sm text-slate-500">Temukan perlengkapan kuliah dan kos gratis dari sesama mahasiswa.</p>
    </div>
</div>

<form method="GET" action="{{ route('catalog.index') }}" class="card mb-5 flex flex-wrap gap-2 p-3">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari buku, kipas, meja belajar, jaket..." aria-label="Cari barang" class="input min-w-[200px] flex-1">
    <select name="category" aria-label="Kategori" class="input w-auto">
        <option value="">Semua Kategori</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <button class="btn-primary">Cari</button>
    @if(request()->hasAny(['q','category']))
        <a href="{{ route('catalog.index') }}" class="btn-light">Reset</a>
    @endif
</form>

@if($items->isEmpty())
    <div class="card p-10 text-center">
        <p class="font-semibold text-slate-700">Belum ada barang yang cocok.</p>
        <p class="mb-4 text-sm text-slate-500">Ubah kata kunci atau filter, atau jadilah yang pertama mengoper barang.</p>
        <a href="{{ route('my-items.create') }}" class="btn-primary">Oper Barang</a>
    </div>
@else
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($items as $item)
    <article class="card flex flex-col overflow-hidden">
        <a href="{{ route('catalog.show', $item) }}" class="block">
            @include('partials.thumb', ['item' => $item, 'class' => 'h-48 w-full !rounded-none'])
        </a>
        <div class="flex flex-1 flex-col p-4">
            <div class="mb-1 flex items-center justify-between text-xs text-slate-500">
                <span>{{ $item->category->name }}</span><span>{{ $item->created_at->diffForHumans() }}</span>
            </div>
            <h2 class="font-bold text-slate-900">{{ $item->name }}</h2>
            <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $item->description }}</p>
            <div class="mt-3 flex flex-wrap gap-1.5">
                <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700">Kondisi: {{ $item->condition }}</span>
            </div>
            <div class="mt-auto flex items-center justify-between pt-4">
                <span class="text-xs text-slate-500">{{ $item->donor->name }}</span>
                @if($item->user_id === auth()->id())
                    <span class="text-xs font-semibold text-amber-600">Barang Anda</span>
                @else
                    <a href="{{ route('catalog.show', $item) }}" class="btn-light btn-sm">Lihat Detail</a>
                @endif
            </div>
        </div>
    </article>
    @endforeach
</div>

<div class="mt-6">
    <p class="mb-2 text-center text-xs text-slate-500">Menampilkan {{ $items->firstItem() }}-{{ $items->lastItem() }} dari {{ $items->total() }} barang</p>
    {{ $items->links() }}
</div>
@endif
@endsection
