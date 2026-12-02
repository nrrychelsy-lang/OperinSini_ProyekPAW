@extends('layouts.app')
@section('title', 'Barang Saya')
@section('content')
<div class="mb-5 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Barang Saya</h1>
        <p class="text-sm text-slate-500">Pantau stok barang yang siap dioper kepada penerima.</p>
    </div>
    <a href="{{ route('my-items.create') }}" class="btn-warn">+ Tambah Barang Donasi</a>
</div>

<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="card p-4"><p class="text-sm text-slate-500">Total barang saya</p><p class="text-3xl font-extrabold">{{ $stats['total'] }}</p><p class="text-xs text-slate-500">item terdata</p></div>
    <div class="card p-4"><p class="text-sm text-slate-500">Tersedia (siap dioper)</p><p class="text-3xl font-extrabold text-emerald-600">{{ $stats['tersedia'] }}</p><p class="text-xs text-slate-500">siap diklaim penerima</p></div>
    <div class="card p-4"><p class="text-sm text-slate-500">Sudah tersalurkan</p><p class="text-3xl font-extrabold text-brand-700">{{ $stats['tersalurkan'] }}</p><p class="text-xs text-slate-500">selesai diserahkan</p></div>
</div>

<section class="card p-4">
    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-bold text-slate-900">Daftar Barang Donasi</h2>
        <form method="GET" class="flex gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama barang..." aria-label="Cari nama barang" class="input w-56">
            <button class="btn-primary">Cari</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="border-b text-xs text-slate-500"><tr>
                <th class="py-2 pr-3">Foto</th><th class="pr-3">Nama Barang</th><th class="pr-3">Kategori</th><th class="pr-3">Status</th><th class="text-right">Aksi</th>
            </tr></thead>
            <tbody class="divide-y">
            @forelse($items as $item)
                <tr>
                    <td class="py-3 pr-3">@include('partials.thumb', ['item' => $item])</td>
                    <td class="pr-3"><p class="font-semibold">{{ $item->name }}</p><p class="text-xs text-slate-500">Kondisi: {{ $item->condition }}</p></td>
                    <td class="pr-3">{{ $item->category->name }}</td>
                    <td class="pr-3">@include('partials.badge', ['s' => $item->status])</td>
                    <td class="py-3">
                        <div class="flex flex-wrap justify-end gap-1.5">
                            @if($item->pending_claims_count > 0)
                                <a href="{{ route('incoming.index', ['item' => $item->id, 'status' => 'pending']) }}" class="btn-warn btn-sm">Lihat Permintaan ({{ $item->pending_claims_count }})</a>
                            @endif
                            @if($item->status === 'tersalurkan')
                                <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs text-slate-500">Edit terkunci</span>
                            @else
                                <a href="{{ route('my-items.edit', $item) }}" class="btn-light btn-sm">Edit</a>
                                <form method="POST" action="{{ route('my-items.destroy', $item) }}" onsubmit="return confirm('Hapus barang ini dari katalog?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-danger btn-sm">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-10 text-center text-slate-500">Belum ada barang. <a href="{{ route('my-items.create') }}" class="font-semibold text-brand-700 underline">Tambah barang pertama Anda</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p class="mt-3 text-xs text-slate-500">Hapus hanya untuk barang yang belum terikat proses serah terima. Permintaan klaim dapat dilihat di menu Permintaan Masuk.</p>
    <div class="mt-3">{{ $items->links() }}</div>
</section>

<details class="card mt-6 p-5">
    <summary class="cursor-pointer font-bold text-brand-700">Baca Panduan Donasi</summary>
    <ul class="mt-3 list-disc space-y-1.5 pl-5 text-sm text-slate-700">
        <li>Pastikan barang bersih, layak pakai, dan berfungsi sesuai deskripsi.</li>
        <li>Unggah 1 sampai 5 foto yang jelas dari beberapa sisi (maks. 2 MB per foto).</li>
        <li>Tulis kondisi dan kekurangan barang dengan jujur.</li>
        <li>Donasi bersifat gratis. Dilarang meminta bayaran, termasuk ongkos atau uang transport.</li>
        <li>Tinjau alasan setiap pemohon di menu Permintaan Masuk, lalu Terima atau Tolak.</li>
        <li>Setelah satu pengajuan diterima, barang otomatis keluar dari katalog dan pengajuan lain ditolak.</li>
        <li>Hubungi penerima lewat WhatsApp untuk menentukan waktu dan tempat serah terima.</li>
    </ul>
</details>
@endsection