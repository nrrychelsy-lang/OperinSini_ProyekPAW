<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $status = 'tersedia';

        $items = Item::with(['category', 'donor', 'images'])
            ->where('status', $status)
            ->when($request->filled('q'), function ($q) use ($request) {
                $kw = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('name', 'like', $kw)->orWhere('description', 'like', $kw));
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('catalog.index', [
            'items' => $items,
            'categories' => Category::orderBy('name')->get(),
            'status' => $status,
        ]);
    }

    public function show(Item $item)
    {
        abort_if($item->status === 'nonaktif', 404);

        $item->load(['category', 'donor', 'images']);

        return view('catalog.show', [
            'item' => $item,
            'isOwner' => $item->user_id === Auth::id(),
            'myClaim' => Claim::where('item_id', $item->id)->where('user_id', Auth::id())->first(),
            'myReport' => Report::where('item_id', $item->id)->where('user_id', Auth::id())->first(),
        ]);
    }
}
