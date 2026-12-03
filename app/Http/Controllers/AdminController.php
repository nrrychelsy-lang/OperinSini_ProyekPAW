<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::where('role', 'mahasiswa')->count(),
                'items' => Item::count(),
                'tersalurkan' => Item::where('status', 'tersalurkan')->count(),
                'tersedia' => Item::where('status', 'tersedia')->count(),
                'reports' => Report::where('status', 'baru')->count(),
            ],
            'categories' => Category::withCount('items')->orderBy('name')->get(),
            'reports' => Report::with(['item.donor', 'reporter'])->where('status', 'baru')->latest()->get(),
        ]);
    }

    // Kategori
    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:60', 'unique:categories,name']]);
        Category::create($data);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('categories', 'name')->ignore($category->id)],
        ]);
        $category->update($data);

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->items()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh barang donasi, tidak bisa dihapus.');
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    // Laporan penyalahgunaan
    public function ignoreReport(Report $report)
    {
        $report->update(['status' => 'diabaikan']);

        return back()->with('success', 'Laporan diabaikan.');
    }

    public function deactivateItem(Report $report)
    {
        DB::transaction(function () use ($report) {
            $item = $report->item;

            if ($item->status === 'tersedia') {
                $item->update(['status' => 'nonaktif']);
                Claim::where('item_id', $item->id)->where('status', 'pending')->update(['status' => 'ditolak']);
            }

            Report::where('item_id', $item->id)->where('status', 'baru')->update(['status' => 'divalidasi']);
        });

        return back()->with('success', 'Barang dinonaktifkan dan dihapus dari katalog.');
    }
}
