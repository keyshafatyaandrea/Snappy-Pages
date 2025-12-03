<?php

namespace App\Http\Controllers;

use App\Models\Magazine;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Exports\MagazinesExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Transaction;


class MagazineController extends Controller
{
    //ADMIN (index)
    public function index()
    {
        $magazines = Magazine::with('category')->paginate(10);
        return view('admin.magazine.index', compact('magazines'));
    }

    //ADMIN (create form)
    public function create()
    {
        $categories = Category::all();
        return view('admin.magazine.create', compact('categories'));
    }

    // --- ADMIN (store) ---
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['title', 'price', 'stock', 'category_id']);
        $data['image'] = $request->file('image')->store('magazines', 'public');

        Magazine::create($data);

        return redirect()->route('admin.magazines.index')->with('success', 'Majalah berhasil ditambahkan!');
    }

    // --- ADMIN (edit form) ---
    public function edit(Magazine $magazine)
    {
        $categories = Category::all();
        return view('admin.magazine.edit', compact('magazine', 'categories'));
    }

    // --- ADMIN (update) ---
    public function update(Request $request, Magazine $magazine)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['title', 'price', 'stock', 'category_id']);

        if ($request->hasFile('image')) {
            if ($magazine->image && Storage::disk('public')->exists($magazine->image)) {
                Storage::disk('public')->delete($magazine->image);
            }
            $data['image'] = $request->file('image')->store('magazines', 'public');
        }

        $magazine->update($data);

        return redirect()->route('admin.magazines.index')->with('success', 'Majalah berhasil diupdate!');
    }

    // --- ADMIN (destroy) ---
    public function destroy(Magazine $magazine)
    {
        if ($magazine->image && Storage::disk('public')->exists($magazine->image)) {
            Storage::disk('public')->delete($magazine->image);
        }

        $magazine->delete();

        return redirect()->route('admin.magazines.index')->with('success', 'Majalah berhasil dihapus!');
    }

    // --- USER (Filter by Category) ---
    public function byCategory($id)
    {
        $category = Category::findOrFail($id);
        $magazines = $category->magazines()->paginate(12);

        return view('magazines.list', compact('magazines', 'category')); // singular
    }

    // --- USER (List All Magazines) ---
    public function userList()
    {
        $magazines = Magazine::with('category')->whereNull('deleted_at')->get();
        return view('magazines.list', compact('magazines')); // singular
    }

    // --- ADMIN (Show Detail Magazine) ---
    public function show($id)
    {
        $magazine = Magazine::with('category')->findOrFail($id);

        $alreadyPurchased = false;

        if (auth()->check()) {
            $alreadyPurchased = Transaction::where('user_id', auth()->id())
                ->where('magazine_id', $id)
                ->where('payment_status', 'success')
                ->exists();
        }

        return view('admin.magazine.show', compact('magazine', 'alreadyPurchased'));
    }

    // --- USER (Show Detail Magazine) ---
    public function userShow($id)
    {
        $magazine = Magazine::with(['category', 'comments.user'])->findOrFail($id);

        $alreadyPurchased = false;

        if (auth()->check()) {
            $alreadyPurchased = Transaction::where('user_id', auth()->id())
                ->where('magazine_id', $id)
                ->where('payment_status', 'success')
                ->exists();
        }

        return view('magazines.detail', compact('magazine', 'alreadyPurchased'));
    }

    public function exportExcel()
    {
        return Excel::download(new MagazinesExport, 'magazines.xlsx');
    }

    // --- ADMIN (Trash Majalah) ---
    public function trash()
    {
        $magazines = Magazine::onlyTrashed()->with('category')->get();
        return view('admin.magazine.trash', compact('magazines'));
    }

    // --- ADMIN (Restore Majalah) ---
    public function restore($id)
    {
        $magazine = Magazine::onlyTrashed()->findOrFail($id);
        $magazine->restore();

        return redirect()->route('admin.magazines.trash')->with('success', 'Majalah berhasil dikembalikan!');
    }

    // --- ADMIN (Force Delete Majalah) ---
    public function forceDelete($id)
    {
        $magazine = Magazine::onlyTrashed()->findOrFail($id);

        // hapus file cover juga kalau ada
        if ($magazine->image && \Storage::disk('public')->exists($magazine->image)) {
            \Storage::disk('public')->delete($magazine->image);
        }

        $magazine->forceDelete();

        return redirect()->route('admin.magazines.trash')->with('success', 'Majalah dihapus permanen!');
    }

    //like
    public function toggleLike($id)
    {
        $user = auth()->user();
        $magazine = Magazine::findOrFail($id);

        if ($user->likes()->where('magazine_id', $id)->exists()) {
            // kalau sudah like → hapus
            $user->likes()->detach($id);
            $status = 'unliked';
        } else {
            // kalau belum like → simpan
            $user->likes()->attach($id);
            $status = 'liked';
        }

        return response()->json(['status' => $status]);
    }


    public function liked()
    {
        $user = auth()->user();
        $magazines = $user->likes()->with('category')->get();

        return view('magazines.liked', compact('magazines'));
    }

    public function read($id)
    {
        $magazine = Magazine::findOrFail($id);
        return view('magazines.read', compact('magazine'));
    }

}