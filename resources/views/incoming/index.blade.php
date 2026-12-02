@extends('layouts.app')
@section('title', 'Permintaan Masuk')
@section('content')
<div class="mb-5">
    <h1 class="text-2xl font-extrabold text-slate-900">Permintaan Masuk</h1>
    <p class="text-sm text-slate-500">Pengajuan dari pemohon untuk barang donasi Anda.</p>
</div>

<div class="mb-5 grid gap-4 sm:grid-cols-3">
    <div class="card p-4"><p class="text-sm text-slate-500">Perlu tindakan</p><p class="text-3xl font-extrabold text-amber-600">{{ $counts['pending'] }}</p><p class="text-xs text-slate-500">pengajuan pending</p></div>
    <div class="card p-4"><p class="text-sm text-slate-500">Telah disetujui</p><p class="text-3xl font-extrabold text-emerald-600">{{ $counts['diterima'] }}</p><p class="text-xs text-slate-500">barang</p></div>
    <div class="card p-4"><p class="text-sm text-slate-500">Total pengajuan masuk</p><p class="text-3xl font-extrabold">{{ $counts['semua'] }}</p></div>
</div>

@php $tabs = ['' => 'Semua', 'pending' => 'Pending', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak']; @endphp
<div class="mb-3 flex flex-wrap gap-2">
    @foreach($tabs as $val => $label)
        <a href="{{ route('incoming.index', array_filter(['status' => $val, 'item' => request('item')])) }}"
           class="rounded-full px-3 py-1 text-sm font-semibold {{ request('status', '') === $val ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">{{ $label }}</a>
    @endforeach
</div>

<section class="card overflow-x-auto p-4">
    <table class="w-full min-w-[820px] text-left text-sm">
        <thead class="border-b text-xs text-slate-500"><tr>
            <th class="py-2 pr-3">Pemohon</th><th class="pr-3">Barang Donasi</th><th class="pr-3">Alasan Kebutuhan</th><th class="pr-3">Tanggal</th><th class="pr-3">Status</th><th class="text-right">Aksi</th>
        </tr></thead>
        <tbody class="divide-y">
        @forelse($claims as $c)
            <tr class="align-top">
                <td class="py-3 pr-3"><p class="font-semibold">{{ $c->applicant->name }}</p><p class="text-xs text-slate-500">{{ $c->applicant->email }}</p></td>
                <td class="pr-3">
                    <div class="flex items-center gap-2">@include('partials.thumb', ['item' => $c->item, 'class' => 'h-10 w-10'])
                        <div><p class="font-semibold">{{ $c->item->name }}</p><p class="text-xs text-slate-500">{{ $c->item->category->name }}</p></div></div>
                </td>
                <td class="max-w-xs pr-3"><p class="line-clamp-3 text-slate-700" title="{{ $c->reason }}">{{ $c->reason }}</p></td>
                <td class="whitespace-nowrap pr-3">{{ $c->created_at->translatedFormat('d M Y') }}</td>
                <td class="pr-3">@include('partials.badge', ['s' => $c->status])</td>
                <td class="py-3">
                    <div class="flex justify-end gap-1.5">
                    @if($c->status === 'pending')
                        <form method="POST" action="{{ route('incoming.accept', $c) }}" onsubmit="return confirm('Terima pengajuan ini? Pengajuan lain untuk barang yang sama akan otomatis ditolak.')">@csrf
                            <button class="btn-primary btn-sm">Terima</button></form>
                        <form method="POST" action="{{ route('incoming.reject', $c) }}" onsubmit="return confirm('Tolak pengajuan ini?')">@csrf
                            <button class="btn-danger btn-sm">Tolak</button></form>
                    @elseif($c->status === 'diterima')
                        <button type="button" data-open="detail{{ $c->id }}" class="btn-light btn-sm">Detail Donasi</button>
                    @else
                        <span class="text-xs text-slate-400">-</span>
                    @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada permintaan masuk untuk filter ini.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $claims->links() }}</div>
</section>

<p class="mt-3 rounded-lg bg-brand-50 p-3 text-xs text-brand-900"><b>Catatan:</b> Menerima permintaan otomatis mengubah barang menjadi Tersalurkan (hilang dari katalog) dan menolak pengajuan lain untuk barang yang sama. Statusnya langsung tampil di Riwayat Klaim pemohon.</p>

@foreach($claims->where('status', 'diterima') as $c)
<dialog id="detail{{ $c->id }}" class="w-full max-w-md rounded-2xl p-0 backdrop:bg-slate-900/50">
    <div class="p-5">
        <h2 class="text-lg font-bold">Detail Donasi</h2>
        <dl class="mt-3 space-y-2 text-sm">
            <div><dt class="text-xs text-slate-500">Barang</dt><dd class="font-semibold">{{ $c->item->name }}</dd></div>
            <div><dt class="text-xs text-slate-500">Penerima</dt><dd class="font-semibold">{{ $c->applicant->name }} ({{ $c->applicant->email }})</dd></div>
            <div><dt class="text-xs text-slate-500">Disetujui pada</dt><dd>{{ $c->updated_at->translatedFormat('d F Y, H:i') }}</dd></div>
            <div><dt class="text-xs text-slate-500">Alasan penerima</dt><dd class="whitespace-pre-line">{{ $c->reason }}</dd></div>
        </dl>
        <div class="mt-4 flex justify-end gap-2">
            <button type="button" data-close class="btn-light">Tutup</button>
            @if($wa = $c->applicant->whatsappLink('Halo ' . $c->applicant->name . ', saya donatur ' . $c->item->name . ' di OperinSini. Kapan bisa mengambil barangnya?'))
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn-primary">Chat Penerima (WhatsApp)</a>
            @endif
        </div>
    </div>
</dialog>
@endforeach
@endsection