@extends('layouts.app')
@section('title', $item->name)
@section('content')
<nav class="mb-4 text-sm text-slate-500" aria-label="Breadcrumb">
    <a href="{{ route('catalog.index') }}" class="hover:text-brand-700">Katalog Barang</a> / {{ $item->category->name }} / <span class="text-slate-800">{{ $item->name }}</span>
</nav>

<div class="grid gap-6 lg:grid-cols-2">
    <div class="card overflow-hidden">
        @if($item->images->isEmpty())
            <div class="flex h-80 items-center justify-center bg-slate-100 text-slate-400">Tanpa foto</div>
        @else
            <div class="swiper item-swiper">
                <div class="swiper-wrapper">
                    @foreach($item->images as $img)
                        <div class="swiper-slide"><img src="{{ $img->url }}" alt="{{ $item->name }} - foto {{ $loop->iteration }}" class="h-80 w-full object-cover sm:h-96"></div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        @endif
    </div>

    <div>
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <span class="rounded-full bg-brand-50 px-2.5 py-1 text-brand-700">{{ $item->category->name }}</span>
            <span class="rounded-full bg-brand-50 px-2.5 py-1 text-brand-700">Kondisi: {{ $item->condition }}</span>
        </div>
        <h1 class="mt-3 text-2xl font-extrabold text-slate-900">{{ $item->name }}</h1>
        <p class="mt-1 text-sm text-slate-500">Diunggah {{ $item->created_at->diffForHumans() }} ({{ $item->created_at->translatedFormat('d F Y, H:i') }})</p>

        <div class="card mt-4 flex items-center gap-3 p-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-100 font-bold text-brand-700">{{ strtoupper(substr($item->donor->name, 0, 1)) }}</div>
            <div>
                <p class="text-xs text-slate-500">Donatur</p>
                <p class="font-semibold">{{ $item->donor->name }}</p>
            </div>
        </div>

        <h2 class="mt-5 font-bold text-slate-900">Deskripsi Barang</h2>
        <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $item->description }}</p>
    </div>
</div>

<section class="card mt-6 p-5" aria-labelledby="klaim">
    <h2 id="klaim" class="text-lg font-bold text-slate-900">Ajukan Klaim Donasi</h2>

    @if($isOwner)
        <p class="mt-2 text-sm text-slate-600">Ini barang Anda. <a class="font-semibold text-brand-700 underline" href="{{ route('my-items.index') }}">Kelola di Barang Saya</a>.</p>
    @elseif($item->status !== 'tersedia')
        <p class="mt-2 text-sm text-slate-600">Barang ini sudah tidak tersedia untuk diklaim.</p>
    @elseif($myClaim)
        <p class="mt-2 text-sm text-slate-600">Anda sudah mengajukan klaim ({{ $myClaim->status }}). <a class="font-semibold text-brand-700 underline" href="{{ route('claims.index') }}">Lihat Riwayat Klaim</a>.</p>
    @else
        <p class="text-sm text-slate-500">Tulis alasan kebutuhan dengan jujur dan sopan agar donatur dapat memilih penerima yang tepat.</p>
        <form method="POST" action="{{ route('claims.store', $item) }}" class="mt-3">
            @csrf
            <div class="flex items-center justify-between"><label for="reason" class="lbl">Alasan membutuhkan barang</label><span id="wc" class="text-xs text-slate-500">0 / 500 kata</span></div>
            <textarea id="reason" name="reason" rows="4" data-words="wc" data-max="500" class="input" placeholder="Ceritakan kebutuhan Anda..." required>{{ old('reason') }}</textarea>
            @error('reason')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            <div class="mt-3 flex flex-wrap items-center gap-2">
                <button class="btn-primary">Ajukan Klaim</button>
                <p class="text-xs text-slate-500">Jika disetujui, Anda bisa menghubungi donatur lewat WhatsApp.</p>
            </div>
        </form>
    @endif

    @unless($isOwner)
        <div class="mt-4 border-t border-slate-100 pt-3">
            @if($myReport)
                <p class="text-xs text-slate-500">Anda sudah melaporkan barang ini.</p>
            @else
                <button type="button" data-open="reportDialog" class="btn-danger btn-sm">Laporkan barang</button>
            @endif
        </div>
    @endunless
</section>

@unless($isOwner || $myReport)
<dialog id="reportDialog" class="w-full max-w-md rounded-2xl p-0 backdrop:bg-slate-900/50">
    <form method="POST" action="{{ route('reports.store', $item) }}" class="p-5">
        @csrf
        <h2 class="text-lg font-bold">Laporkan barang</h2>
        <p class="mb-3 text-sm text-slate-500">Misalnya barang diperjualbelikan, tidak sesuai foto, atau diduga hasil kecurangan.</p>
        <label for="rreason" class="lbl">Alasan melapor</label>
        <textarea id="rreason" name="reason" rows="4" class="input" required minlength="10" maxlength="1000"></textarea>
        <div class="mt-4 flex justify-end gap-2">
            <button type="button" data-close class="btn-light">Batal</button>
            <button class="btn-danger">Kirim Laporan</button>
        </div>
    </form>
</dialog>
@endunless
@endsection

@push('scripts')
<script>
if (document.querySelector('.item-swiper')) {
    new Swiper('.item-swiper', {
        pagination: { el: '.swiper-pagination', clickable: true },
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    });
}
</script>
@endpush
