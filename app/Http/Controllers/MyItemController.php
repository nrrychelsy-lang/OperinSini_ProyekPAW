<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MyItemController extends Controller
{
    public function index(Request $request)
    {
        $mine = Item::where('user_id', Auth::id());

        $stats = [
            'total' => (clone $mine)->count(),
            'tersedia' => (clone $mine)->where('status', 'tersedia')->count(),
            'tersalurkan' => (clone $mine)->where('status', 'tersalurkan')->count(),
        ];

        $items = (clone $mine)
            ->with(['category', 'images'])
            ->withCount(['claims as pending_claims_count' => fn ($q) => $q->where('status', 'pending')])
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('my-items.index', compact('items', 'stats'));
    }

    public function create()
    {
        return view('my-items.form', [
            'item' => new Item(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));

        DB::transaction(function () use ($request, $data) {
            $item = Item::create([
                'user_id' => Auth::id(),
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'condition' => $data['condition'],
                'description' => $data['description'],
                'status' => 'tersedia',
            ]);
            $this->saveImages($item, $request->file('images', []));
        });

        return redirect()->route('my-items.index')->with('success', 'Barang donasi berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        $this->authorizeOwner($item);

        if ($item->status === 'tersalurkan') {
            return redirect()->route('my-items.index')->with('error', 'Barang yang sudah tersalurkan tidak bisa diedit.');
        }

        return view('my-items.form', [
            'item' => $item->load('images'),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Item $item)
    {
        $this->authorizeOwner($item);
        abort_if($item->status === 'tersalurkan', 403);

        $data = $request->validate($this->rules(false));

        $removeIds = collect($request->input('remove_images', []))->map(fn ($v) => (int) $v);
        $newFiles = $request->file('images', []);
        $remaining = $item->images()->whereNotIn('id', $removeIds)->count() + count($newFiles);

        if ($remaining < 1 || $remaining > 5) {
            return back()->withInput()->withErrors(['images' => 'Barang harus memiliki 1 sampai 5 foto.']);
        }

        DB::transaction(function () use ($item, $data, $removeIds, $newFiles) {
            $item->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'condition' => $data['condition'],
                'description' => $data['description'],
            ]);

            $item->images()->whereIn('id', $removeIds)->get()->each(function (ItemImage $img) {
                Storage::disk('public')->delete($img->path);
                $img->delete();
            });

            $this->saveImages($item, $newFiles);
        });

        return redirect()->route('my-items.index')->with('success', 'Data barang diperbarui.');
    }

    public function destroy(Item $item)
    {
        $this->authorizeOwner($item);

        // Aturan bisnis: barang yang sudah terikat proses serah terima tidak boleh dihapus
        if ($item->status === 'tersalurkan') {
            return back()->with('error', 'Barang sudah terikat proses serah terima, tidak bisa dihapus.');
        }

        DB::transaction(function () use ($item) {
            foreach ($item->images as $img) {
                Storage::disk('public')->delete($img->path);
            }
            $item->delete();   // klaim, laporan & foto ikut terhapus (cascade di database)
        });

        return back()->with('success', 'Barang dihapus dari katalog.');
    }

    private function rules(bool $creating): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'exists:categories,id'],
            'condition' => ['required', 'in:' . implode(',', Item::CONDITIONS)],
            'description' => ['required', 'string', 'max:2000'],
            'images' => [$creating ? 'required' : 'nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function saveImages(Item $item, array $files): void
    {
        $sort = (int) $item->images()->max('sort');
        foreach ($files as $file) {
            $item->images()->create([
                'path' => $file->store('items', 'public'),
                'sort' => ++$sort,
            ]);
        }
    }

    private function authorizeOwner(Item $item): void
    {
        abort_unless($item->user_id === Auth::id(), 403);
    }
}
