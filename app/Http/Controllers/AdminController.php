<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $base = Claim::whereHas('item', fn ($q) => $q->where('user_id', Auth::id()));

        $counts = [
            'semua' => (clone $base)->count(),
            'pending' => (clone $base)->where('status', 'pending')->count(),
            'diterima' => (clone $base)->where('status', 'diterima')->count(),
            'ditolak' => (clone $base)->where('status', 'ditolak')->count(),
        ];

        $claims = (clone $base)
            ->with(['item.images', 'item.category', 'applicant'])
            ->when(in_array($request->status, ['pending', 'diterima', 'ditolak']), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('item'), fn ($q) => $q->where('item_id', $request->item))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('incoming.index', compact('claims', 'counts'));
    }

    /**
     * Terima klaim:
     *  1. status klaim -> diterima
     *  2. status barang -> tersalurkan (otomatis hilang dari katalog)
     *  3. semua klaim pending lain untuk barang yang sama -> ditolak
     * Semuanya dalam satu transaksi database + row lock agar tidak ada dua klaim diterima bersamaan.
     */
    public function accept(Claim $claim)
    {
        DB::transaction(function () use ($claim) {
            $item = Item::lockForUpdate()->findOrFail($claim->item_id);
            abort_unless($item->user_id === Auth::id(), 403);

            $claim = Claim::lockForUpdate()->findOrFail($claim->id);
            if ($claim->status !== 'pending' || $item->status !== 'tersedia') {
                abort(422, 'Pengajuan ini sudah tidak dapat diproses.');
            }

            $claim->update(['status' => 'diterima']);
            $item->update(['status' => 'tersalurkan']);

            Claim::where('item_id', $item->id)
                ->where('id', '!=', $claim->id)
                ->where('status', 'pending')
                ->update(['status' => 'ditolak']);
        });

        return back()->with('success', 'Pengajuan diterima. Barang otomatis keluar dari katalog dan pengajuan lain ditolak.');
    }

    public function reject(Claim $claim)
    {
        abort_unless($claim->item->user_id === Auth::id(), 403);

        if ($claim->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $claim->update(['status' => 'ditolak']);

        return back()->with('success', 'Pengajuan ditolak.');
    }
}
